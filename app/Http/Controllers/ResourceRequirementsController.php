<?php

namespace App\Http\Controllers;

use App\Models\ResourceOrganizationalStructure;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

use App\Http\Controllers\UserLogsController;
use App\Http\Controllers\AgencyProfileController;

use App\Models\ICTProjectsModel;
use App\Models\AuditTrailLogsModel;
use App\Models\ProposedISModel;
use App\Models\DatabaseRequiredModel;
use App\Models\ResourceRequirementsModel;
use App\Models\EquipmentDistributionModel;
use App\Models\VisionMissionStatement;
use App\Models\HumanResourceModel;
use App\Models\ISPStatusModel;
use App\Models\RevisionHistoryModel;
use App\Models\ICTOrgStructureDiagram;

use Carbon\Carbon;
use PhpParser\Node\Stmt\ElseIf_;

class ResourceRequirementsController extends Controller
{
    public function index()
    {
        return Inertia::render('PartTwo');
    }

    protected function checkForDuplicates($attribute, $value, $fail, $inputArray)
    {
        // Filter out empty values
        $filteredInput = array_filter($inputArray, fn($item) => !empty($item));

        // Count occurrences of each value
        $occurrences = array_count_values($filteredInput);

        // Get the current index from the attribute
        preg_match('/\d+/', $attribute, $matches);
        $currentIndex = $matches[0] ?? 0;

        // Check if the current value has duplicates
        if (isset($occurrences[$value]) && $occurrences[$value] > 1) {
            // Check if this value has already been validated before this index
            $occurrencesBefore = array_reduce(
                array_slice($filteredInput, 0, $currentIndex),
                fn($count, $item) => $count + ($item === $value ? 1 : 0),
                0
            );

            if ($occurrencesBefore > 0) {
                $fail("This position has already been selected.");
            }
        }
    }

    public function storeResourceICTStruct(Request $request)
    {
        $messages = [
            'required' => 'This field is required.',
        ];

        $validator = Validator::make($request->all(), [
            'existing_ict_org_struct_upload' => 'required',
            'proposed_ict_org_struct_upload' => 'required',
            'placement_ict_org_struct_upload' => 'required',
            //validate existing permanent positions
            'exist_permanent_pos.*.prmnt_pos_desc' => ['required',
                function ($attribute, $value, $fail) use ($request) {
                    $this->checkForDuplicates(
                        $attribute,
                        $value,
                        $fail,
                        $request->input('exist_permanent_pos.*.prmnt_pos_desc')
                    );
                }
            ],
            'exist_permanent_pos.*.prmnt_pos_sg' => 'required',
            'exist_permanent_pos.*.prmnt_pos_personnel' => 'required',
            //validate existing contractual positions
            // 'exist_contractual_pos.*.cos_pos_desc' => 'required',
            'exist_contractual_pos.*.cos_pos_desc' => ['required',
                function ($attribute, $value, $fail) use ($request) {
                    $this->checkForDuplicates(
                        $attribute,
                        $value,
                        $fail,
                        $request->input('exist_contractual_pos.*.cos_pos_desc')
                    );
                }
            ],
            'exist_contractual_pos.*.cos_pos_sg' => 'required',
            'exist_contractual_pos.*.cos_pos_personnel' => 'required',
            //validate proposed permanent positions
            'prop_permanent_pos.*.prmnt_pos_desc2' => ['required',
                function ($attribute, $value, $fail) use ($request) {
                    $this->checkForDuplicates(
                        $attribute,
                        $value,
                        $fail,
                        $request->input('prop_permanent_pos.*.prmnt_pos_desc2')
                    );
                }
            ],
            'prop_permanent_pos.*.prmnt_pos_sg2' => 'required',
            'prop_permanent_pos.*.prmnt_pos_personnel2' => 'required',
            //validate proposed contractual positions
            'prop_contractual_pos.*.cos_pos_desc2' => ['required',
                function ($attribute, $value, $fail) use ($request) {
                    $this->checkForDuplicates(
                        $attribute,
                        $value,
                        $fail,
                        $request->input('prop_contractual_pos.*.cos_pos_desc2')
                    );
                }
            ],
            'prop_contractual_pos.*.cos_pos_sg2' => 'required',
            'prop_contractual_pos.*.cos_pos_personnel2' => 'required',
        ], $messages);

        if ($validator->fails()) {
            return response()->json(['status' => 'validation', 'errors' => $validator->errors()]);
        }

        $data = $request->all();
        $agencyID = $request->agencyID > 0 ? $request->agencyID : auth()->user()->usr_agn_id;
        $startYear = $request->verifyStartYear;
        $endYear = $request->verifyEndYear;

        //Existing ICT Org Struct
        if ($request->hasFile('existing_ict_org_struct_upload')) {
            $originalFile1 = $request->file('existing_ict_org_struct_upload');
            $modifiedFilename1 = $originalFile1->getClientOriginalName();
            $originalFile1->storeAs('public/file_uploads/', $modifiedFilename1);
            $data['existing_ict_org_struct_upload'] = $modifiedFilename1;
        } else {
            if($data['existing_ict_org_struct_upload'] != ''){
                $data['existing_ict_org_struct_upload'] = $data['existing_ict_org_struct_upload'];
            }else{
                $data['existing_ict_org_struct_upload'] = "";
            }
        }

        //Save to Existing ICT Org. Chart
        $cnt_rec = VisionMissionStatement::where('agn_id', $agencyID)->count();
        if($cnt_rec > 0){
            VisionMissionStatement::where('agn_id', $agencyID)
                ->update(
                    [
                        'agn_ict_orgchart' =>  $data['existing_ict_org_struct_upload']
                    ]
                );
        }else{
            VisionMissionStatement::where('agn_id', $agencyID)
                ->create(
                    [
                        'agn_id' => $agencyID,
                        'agn_mndt_legal' => '',
                        'agn_mndt_func' => '',
                        'agn_vision' => '',
                        'agn_mission' => '',
                        'agn_func_chart' => '',
                        'agn_org_chart' => '',
                        'agn_ict_orgchart' =>  $data['existing_ict_org_struct_upload']
                    ]
                );
        }

        //Proposed ICT Org Struct
        if ($request->hasFile('proposed_ict_org_struct_upload')) {
            $originalFile1 = $request->file('proposed_ict_org_struct_upload');
            $modifiedFilename1 = $originalFile1->getClientOriginalName();
            $originalFile1->storeAs('public/file_uploads/', $modifiedFilename1);
            $data['proposed_ict_org_struct_upload'] = $modifiedFilename1;
        } else {
            if($data['proposed_ict_org_struct_upload'] != ''){
                $data['proposed_ict_org_struct_upload'] = $data['proposed_ict_org_struct_upload'];
            }else{
                $data['proposed_ict_org_struct_upload'] = "";
            }
        }
        //Placement ICT Org Struct
        if ($request->hasFile('placement_ict_org_struct_upload')) {
            $originalFile1 = $request->file('placement_ict_org_struct_upload');
            $modifiedFilename1 = $originalFile1->getClientOriginalName();
            $originalFile1->storeAs('public/file_uploads/', $modifiedFilename1);
            $data['placement_ict_org_struct_upload'] = $modifiedFilename1;
        } else {
            if($data['placement_ict_org_struct_upload'] != ''){
                $data['placement_ict_org_struct_upload'] = $data['placement_ict_org_struct_upload'];
            }else{
                $data['placement_ict_org_struct_upload'] = "";
            }
        }
        if($request->ssp_id > 0){
            $sspID = $request->ssp_id;
            //Check previous version/s
            $check_status = new AgencyProfileController();
            $getLastStatus = $check_status->cnt_status($sspID);
            $sts_stat = $getLastStatus;
            $getAlteredData = AuditTrailLogsModel::where('log_ssp_id', $sspID)->orderBy('log_ssp_revision', 'DESC')->first();
            $existingRecord = HumanResourceModel::find($sspID);
            $old_ssp_revision = $getAlteredData->log_ssp_revision;
            //update versions
            if(strpos($existingRecord->ssp_revision, '-curr')){
                // $old_ssp_revision = substr($existingRecord->ssp_revision, 0, -5);
                $new_ssp_revision = $existingRecord->ssp_revision;
            }else{
                // $old_ssp_revision =  $getAlteredData && $getAlteredData->log_ssp_revision > 0 ? $getAlteredData->log_ssp_revision + 1 : 1;
                $new_ssp_revision =  $old_ssp_revision + 1 . '-curr';
            }
            //Modify the verison of the ISSP
            if($getLastStatus === 3){
                $newValues = [
                    'agn_ict_orgchart' => $data['existing_ict_org_struct_upload'],
                    'ssp_ict_orgchart' => $data['proposed_ict_org_struct_upload'],
                    'ssp_ict_orgplcmnt' => $data['placement_ict_org_struct_upload'],
                ];
                // Array to hold altered data
                $alteredData = [];
                $ssp_diagrams = ResourceOrganizationalStructure::join('tblissps', 'tblissps.ssp_id', '=', 'tblissp_diagrams.ssp_id')
                    ->join('tbldost_agency_profiles', 'tbldost_agency_profiles.agn_id', '=', 'tblissps.ssp_agn_id')->where('tblissps.ssp_id', $sspID)->first();
                // Compare existing values with new values
                foreach ($newValues as $column => $newValue) {
                    if($ssp_diagrams->$column != null && $ssp_diagrams->$column !== $newValue) {
                        // Store the previous
                        $alteredData[] = [
                            'ssp_id' => $sspID,
                            'action' => 'Update',
                            'module' => $column == 'agn_ict_orgchart' ? 'ICT Organizational Structure' : ($column == 'ssp_ict_orgchart' ? 'Proposed ICT Organizational Structure' : 'Placement ICT Organizational Structure'),
                            'mod_field' => $column,
                            'old_value' => $ssp_diagrams->$column,
                            'new_value' => $newValue,
                            'log_ssp_revision' => $old_ssp_revision
                        ];
                    }
                }

                // If there are changes, save them to another table
                if (!empty($alteredData)) {
                    foreach ($alteredData as $change) {

                        AuditTrailLogsModel::create(
                            [
                                'log_usr_id' => auth()->user()->usr_id,
                                'log_ssp_id' => $change['ssp_id'],
                                'log_action' => $change['action'],
                                'log_module' => $change['module'],
                                'log_mod_field' => $change['mod_field'],
                                'log_new_value' => $change['new_value'],
                                'log_old_value' => $change['old_value'],
                                'log_ssp_revision' => $change['log_ssp_revision'],
                            ]
                        );
                    }
                }

                //update the revision status
                $existingRecord->ssp_revision = $new_ssp_revision ? $new_ssp_revision : null;
                $existingRecord->save();
            }
            //check if exsit in tblissp_diagrams and update
            ResourceOrganizationalStructure::where('ssp_id', $sspID)
            ->update([
                'ssp_ict_orgchart' => $data['proposed_ict_org_struct_upload'],
                'ssp_ict_orgplcmnt' => $data['placement_ict_org_struct_upload'],
            ]);
      } else {
    $sts_stat = 1;
    
    // **FIXED: Better year handling for SSP record creation**
    $requestedYear = $request->start_year ?? date('Y');
    $year = Carbon::createFromDate($requestedYear, 1, 1)->toDateString();
    
    // **FIXED: More flexible SSP record lookup**
    $ssp_id = HumanResourceModel::where('ssp_agn_id', $agencyID)
        ->where(function($query) use ($requestedYear) {
            $query->whereYear('ssp_date', $requestedYear)
                  ->orWhereBetween('ssp_date', [
                      $requestedYear . '-01-01', 
                      $requestedYear . '-12-31'
                  ]);
        })
        ->value('ssp_id');

    if(!$ssp_id || $ssp_id == 0){
        // **FIXED: Create new record with proper year**
        $newRecord = HumanResourceModel::create([
            'ssp_agn_id' => $agencyID,
            'ssp_date' => $year,
            'ssp_prmnt_male' => 0,
            'ssp_prmnt_female' => 0,
            'ssp_cos_male' => 0,
            'ssp_cos_female' => 0,
            'ssp_nprmnt_male' => 0,
            'ssp_nprmnt_female' => 0,
        ]);
        $sspID = $newRecord->ssp_id;
        
        // **FIXED: Also create corresponding organizational structure record**
        $existingOrgStructure = ResourceOrganizationalStructure::where('ssp_id', $sspID)->first();
        if (!$existingOrgStructure) {
            ResourceOrganizationalStructure::create([
                'ssp_id' => $sspID,
                'ssp_ict_situation' => '',
                'ssp_isdiagram' => '',
                'ssp_ntwrklayout' => '',
                'ssp_ict_orgchart' => '',
                'ssp_ict_orgplcmnt' => '',
            ]);
        }
    } else {
        $sspID = $ssp_id;
    }

    //Save New Added Logs
    AuditTrailLogsModel::create([
        'log_usr_id' => auth()->user()->usr_id,
        'log_ssp_id' => $sspID,
        'log_action' => 'Added ISSP Record for Agency: ' . $agencyID . ' as of: ' . $year . ' with Resource Requirements.',
        'log_module' => 'Strategic Plan / Resource Requirements',
    ]);
}
        // Fetch all existing positions at once
        $existingPositions = ICTOrgStructureDiagram::where('org_ssp_id', $sspID)->get()->keyBy('org_id');

        // Prepare arrays for altered data and logs
        $alteredData_pos = [];
        $newPositions = [];

        // Process Existing Permanent Positions
        foreach ($request->exist_permanent_pos as $exist_prmnt) {
            $prmnt_pos_id = $exist_prmnt['prmnt_pos_id'];
            if (isset($prmnt_pos_id)) {
                $existingPos = $existingPositions[$prmnt_pos_id];
                // Check for differences
                $this->checkAndLogChanges($prmnt_pos_id, $exist_prmnt['prmnt_pos_desc'], $exist_prmnt['prmnt_pos_sg'], $exist_prmnt['prmnt_pos_personnel'], $existingPos, 'Existing Permanent Position', $sspID, $old_ssp_revision, $getLastStatus);
                // Update position
                $existingPos->update([
                    'org_position' => $exist_prmnt['prmnt_pos_desc'],
                    'org_sg' => $exist_prmnt['prmnt_pos_sg'],
                    'org_no_personnel' => $exist_prmnt['prmnt_pos_personnel'],
                ]);
            }else {
                // Create new permanent position if it doesn't exist
                $existingEntry = ICTOrgStructureDiagram::where('org_position', $exist_prmnt['prmnt_pos_desc'])->where('org_sg', $exist_prmnt['prmnt_pos_sg'])->where('org_no_personnel', $exist_prmnt['prmnt_pos_personnel'])->first();
                if(!$existingEntry){
                    $position = $this->saveNewICTPosition($sspID, 'permanent', $exist_prmnt['prmnt_pos_desc'], $exist_prmnt['prmnt_pos_sg'], $exist_prmnt['prmnt_pos_personnel'], 'existing');
                    // Log new position
                    $this->logNewPosition('Existing Permanent Position', $position, $sspID, $old_ssp_revision);
                }
            }
        }

        // Process Existing Contractual Positions
        foreach ($request->exist_contractual_pos as $exist_cos) {
            $cos_pos_id = $exist_cos['cos_pos_id'];
            if (isset($existingPositions[$cos_pos_id])) {
                $existingPos = $existingPositions[$cos_pos_id];

                // Check for differences
                $this->checkAndLogChanges($cos_pos_id, $exist_cos['cos_pos_desc'], $exist_cos['cos_pos_sg'], $exist_cos['cos_pos_personnel'], $existingPos, 'Existing Contractual Position', $sspID, $old_ssp_revision, $getLastStatus);
                // Update position
                $existingPos->update([
                    'org_position' => $exist_cos['cos_pos_desc'],
                    'org_sg' => $exist_cos['cos_pos_sg'],
                    'org_no_personnel' => $exist_cos['cos_pos_personnel'],
                ]);
            } else {
                // Create new contractual position if it doesn't exist
                $existingEntry = ICTOrgStructureDiagram::where('org_position', $exist_cos['cos_pos_desc'])->where('org_sg', $exist_cos['cos_pos_sg'])->where('org_no_personnel', $exist_cos['cos_pos_personnel'])->first();
                if(!$existingEntry){
                    $position = $this->saveNewICTPosition($sspID, 'contractual', $exist_cos['cos_pos_desc'], $exist_cos['cos_pos_sg'], $exist_cos['cos_pos_personnel'], 'existing');
                    // Log new position
                    $this->logNewPosition('Existing Contractual Position', $position, $sspID, $old_ssp_revision);
                }
            }
        }
        // Process Proposed Permanent Positions
        foreach ($request->prop_permanent_pos as $prop_prmnt) {
            $prmnt_pos_id2 = $prop_prmnt['prmnt_pos_id2'];
            if (isset($existingPositions[$prmnt_pos_id2])) {
                $existingPos = $existingPositions[$prmnt_pos_id2];
                // Check for differences
                $this->checkAndLogChanges($prmnt_pos_id2, $prop_prmnt['prmnt_pos_desc2'], $prop_prmnt['prmnt_pos_sg2'], $prop_prmnt['prmnt_pos_personnel2'], $existingPos, 'Proposed Permanent Position', $sspID, $old_ssp_revision, $getLastStatus);

                // Update position
                $existingPos->update([
                    'org_position' => $prop_prmnt['prmnt_pos_desc2'],
                    'org_sg' => $prop_prmnt['prmnt_pos_sg2'],
                    'org_no_personnel' => $prop_prmnt['prmnt_pos_personnel2'],
                ]);
            } else {
                // Create new permanent position if it doesn't exist
                $existingEntry = ICTOrgStructureDiagram::where('org_position', $prop_prmnt['prmnt_pos_desc2'])->where('org_sg', $prop_prmnt['prmnt_pos_sg2'])->where('org_no_personnel', $prop_prmnt['prmnt_pos_personnel2'])->first();
                if(!$existingEntry){
                    $position = $this->saveNewICTPosition($sspID, 'permanent', $prop_prmnt['prmnt_pos_desc2'], $prop_prmnt['prmnt_pos_sg2'], $prop_prmnt['prmnt_pos_personnel2'], 'proposed');
                    // Log new position
                    $this->logNewPosition('Proposed Permanent Position', $position, $sspID, $old_ssp_revision);
                }
            }
        }

        // Process Proposed Contractual Positions
        foreach ($request->prop_contractual_pos as $prop_cos) {
            $cos_pos_id2 = $prop_cos['cos_pos_id2'];
            if (isset($existingPositions[$cos_pos_id2])) {
                $existingPos = $existingPositions[$cos_pos_id2];
                // Check for differences
                $this->checkAndLogChanges($cos_pos_id2, $prop_cos['cos_pos_desc2'], $prop_cos['cos_pos_sg2'], $prop_cos['cos_pos_personnel2'], $existingPos, 'Proposed Contractual Position', $sspID, $old_ssp_revision, $getLastStatus);

                // Update position
                $existingPos->update([
                    'org_position' => $prop_cos['cos_pos_desc2'],
                    'org_sg' => $prop_cos['cos_pos_sg2'],
                    'org_no_personnel' => $prop_cos['cos_pos_personnel2'],
                ]);
            } else {
                // Create new contractual position if it doesn't exist
                $existingEntry = ICTOrgStructureDiagram::where('org_position', $prop_cos['cos_pos_desc2'])->where('org_sg', $prop_cos['cos_pos_sg2'])->where('org_no_personnel', $prop_cos['cos_pos_personnel2'])->first();
                if(!$existingEntry){
                    $position = $this->saveNewICTPosition($sspID, 'contractual', $prop_cos['cos_pos_desc2'], $prop_cos['cos_pos_sg2'], $prop_cos['cos_pos_personnel2'], 'proposed');
                    // Log new position
                    $this->logNewPosition('Proposed Contractual Position', $position, $sspID, $old_ssp_revision);
                }
            }
        }

        // get current status for revision
// Try to find existing record by full primary key
$status = ISPStatusModel::where('sts_agn_id', $agencyID)
    ->where('sts_ssp_id', $sspID)
    ->orderBy('sts_time', 'desc') // if multiple records, get latest
    ->first();

if ($status) {
    // Update without changing sts_time
    $status->sts_stage = $sts_stat ?? 1;
    $status->sts_remarks = '';
    $status->save();
} else {
    // Create new record with current timestamp
    ISPStatusModel::create([
        'sts_agn_id' => $agencyID,
        'sts_ssp_id' => $sspID,
        'sts_time' => date('Y-m-d H:i:s'),
        'sts_stage' => $sts_stat ?? 1,
        'sts_remarks' => '',
    ]);
}

    }
    private function checkAndLogChanges($id, $newPosition, $newSG, $newPersonnel, $oldData, $moduleName, $sspID, $sspRevision, $lastStatus)
    {
        // Check for differences in position fields and log changes
        $matchingOldValue = null;
        $alteredData = [];
        $newSG = is_numeric($newSG) ? intval($newSG) : $newSG;
        $newPersonnel = is_numeric($newPersonnel) ? intval($newPersonnel) : $newPersonnel;
        //$existingDistributions = EquipmentDistributionModel::where('dst_ict_id', $request->rr_id)->get();
        if (isset($oldData->org_position) && isset($oldData->org_sg) && isset($oldData->org_no_personnel) && $oldData->org_id == $id) {
            $matchingOldValue = $oldData;
        }

        // If a matching old ict budget exists, compare the fund source and amount
        if ($matchingOldValue) {
            $oldPosition = $matchingOldValue->org_position;
            $oldSG = $matchingOldValue->org_sg;
            $oldPersonnel = $matchingOldValue->org_no_personnel;
            // If data are different, log the change
            if ($oldPosition != $newPosition) {
                $alteredData[] = [
                    'log_usr_id' => auth()->user()->usr_id,
                    'log_ssp_id' => $sspID,
                    'log_action' => 'Update',
                    'log_module' => $moduleName,
                    'log_mod_field' => 'org_position',
                    'log_mod_id' => $id,
                    'log_old_value' => $oldPosition,
                    'log_new_value' => $newPosition,
                    'log_ssp_revision' => $sspRevision,
                ];
            }
            // If data are different, log the change
            if ($oldSG != $newSG) {
                $alteredData[] = [
                    'log_usr_id' => auth()->user()->usr_id,
                    'log_ssp_id' => $sspID,
                    'log_action' => 'Update',
                    'log_module' => $moduleName,
                    'log_mod_field' => 'org_sg',
                    'log_mod_id' => $id,
                    'log_old_value' => $oldSG,
                    'log_new_value' => $newSG,
                    'log_ssp_revision' => $sspRevision,
                ];
            }

            if($oldPersonnel != $newPersonnel){
                $alteredData[] = [
                    'log_usr_id' => auth()->user()->usr_id,
                    'log_ssp_id' => $sspID,
                    'log_action' => 'Update',
                    'log_module' => $moduleName,
                    'log_mod_field' => 'org_no_personnel',
                    'log_mod_id' => $id,
                    'log_old_value' => $oldPersonnel,
                    'log_new_value' => $newPersonnel,
                    'log_ssp_revision' => $sspRevision,
                ];
            }
        }
        // If there were changes, log them all at once in batch (if necessary)
        if (!empty($alteredData) && $lastStatus === 3) {
            DB::table('tblaudit_trail_logs')->insert($alteredData);
        }
    }

    private function logNewPosition($moduleName, $position, $sspID, $sspRevision)
    {

        AuditTrailLogsModel::create([
            'log_usr_id' => auth()->user()->usr_id,
            'log_ssp_id' => $sspID,
            'log_action' => 'Added New ' . $moduleName . ': <b>' . $position->org_position . '</b>, with salary grade: <b>' . $position->org_sg.'</b> and No. of Personnel: <b>' . $position->org_no_personnel . '</b>',
            // 'log_module' => $moduleName,
            'log_module' => 'Strategic Plan / Resource Requirements / ICT Organization Structure',
            'log_mod_id' => $position->org_id,
            'log_ssp_revision' => $sspRevision
        ]);
    }

    public function getResourceICTStruct()
    {
        $query = ResourceOrganizationalStructure::get();
        return $query;
    }

    //Save Resource Requirements, Office Productivity/Continuing Costs
    public function storeResourceReq(Request $request, UserLogsController $log){
        $messages = [
            'required' => 'This field is required.',
            'res_ict_ongoing.required_if' => 'This field is required.',
            'units.*.rr_prop_unit.gt' => 'Number of units must be greater than 0.',
        ];

        $validator = Validator::make($request->all(), [
            'rr_ict_item' => 'required',
            'rr_allot_class' => 'required',
            'rr_office' => 'required',
            'res_ict_ongoing' => 'required_if:rr_proj_cat, 2',
            'units.*.rr_prop_unit' => 'required|gt:0',
            'units.*.rr_prop_cost' => 'required',
            'units.*.rr_prop_year' => 'required',
        ], $messages);

        $validator->after(function ($validator) use ($request) {
            $years = array_column($request->input('units', []), 'rr_prop_year');
            $duplicateIndexes = $this->getDuplicateIndices($years);

            if (!empty($duplicateIndexes)) {
                foreach ($duplicateIndexes as $index) {
                    $validator->errors()->add("units.$index.rr_prop_year", "Selected year already exists.");
                }
            }
        });
        $agencyID =  $request->agencyID > 0 ? $request->agencyID : auth()->user()->usr_agn_id;
        //validate if entry is exsiting already
        $check_if_existing = ResourceRequirementsModel::where('res_itm_id', $request->rr_ict_item)
        ->where('res_aclass',$request->rr_allot_class)
        ->where('res_category',$request->rr_proj_cat)
        ->where('res_ofc_id',$request->rr_office)
        ->where('res_agn_id',$agencyID)
        ->where('res_ict_ongoing',$request->res_ict_ongoing);

        if($request->rr_id > 0){
            $check_if_existing =  $check_if_existing->where('res_id', '!=', $request->rr_id);
        }

        if($request->action != 'update'){ //add new
            $check_if_existing =  $check_if_existing->exists();

            if($check_if_existing){
                $validator->errors()->add("ict_exist", "ICT Item already exsists in the office allotment class.");
                return response()->json(['status' => 'validation', 'errors' => $validator->errors()]);
            }
        }

        if ($validator->fails()) {
            return response()->json(['status' => 'validation', 'errors' => $validator->errors()]);
        }

        $units = $request->units;
        $proj_category = $request->rr_proj_cat == 1 ? 'Office Productivity' : 'Continuing Costs';
        //Check if the record is existing
        if($request->ssp_id > 0){
            $sspID = $request->ssp_id;
            $check_status = new AgencyProfileController();
            $getLastStatus = $check_status->cnt_status($sspID);
            $sts_stat = $getLastStatus;
            $getAlteredData = AuditTrailLogsModel::where('log_ssp_id', $sspID)->orderBy('log_ssp_revision', 'DESC')->first();
            $issp_record = HumanResourceModel::find($sspID);
            $old_ssp_revision = $getAlteredData->log_ssp_revision;
            $startYear = $request->startYear;
            $endYear = $request->endYear;

            // get rev number
            $get_issp = HumanResourceModel::orderBy('ssp_date', 'DESC')
            ->where('ssp_agn_id', $agencyID)
            ->whereBetween('ssp_date', [$startYear.'-01-01', $endYear.'-12-31'])
            ->select('ssp_id', 'ssp_revision')->first();

            // $sspID = $get_issp->ssp_id;
            $revNo = $get_issp->ssp_revision ?? 0;

            // check if revision no. exist then remove -curr or -done to be stored in audito trail logs
            if($revNo != 0){
                $revNo = substr($revNo, 0, -5);
            }


            $newValues = [];
            $alteredData = [];
            $previousRecord = [];
            if($getLastStatus === 3){
                // Initialize the newValues array from the request
                $newValues += [
                    'res_itm_id' => $request->res_itm_id,
                    'res_aclass' => $request->res_aclass,
                    'res_ofc_id' => $request->res_ofc_id,
                    'res_category' => $request->res_category,
                ];

                // Array to hold altered data for audit trail
                $alteredData = [];

                // Fetch the existing resource record from the database
                $existingRecord = ResourceRequirementsModel::where('res_id', $request->rr_id)->first();
                $previousRecord = $existingRecord ? $existingRecord->toArray() : [];

                if($previousRecord){
                    foreach ($newValues as $column => $newValue) {
                        $newValueInt = is_numeric($newValue) ? intval($newValue) : $newValue;
                        $oldValue = is_numeric($previousRecord[$column]) ? intval($previousRecord[$column]) : $previousRecord[$column];
                        if (isset($previousRecord[$column]) && $previousRecord[$column] != null && $oldValue !== $newValueInt) {
                            // Store the previous
                            $alteredData[] = [
                                'ssp_id' => $sspID,
                                'action' => 'Updated ' . $proj_category,
                                // 'module' => $proj_category . ' Resource Requirements',
                                'module' => 'Strategic Plan / Resource Requirements / ' . $proj_category,
                                'mod_field' => $column,
                                'mod_id' => $request->rr_id,
                                'old_value' => $oldValue,
                                'new_value' => $newValueInt,
                                'log_ssp_revision' => $old_ssp_revision
                            ];
                        }
                    }
                }
                //Loop through the existing records
                foreach ($units as $newDst) {
                    // Ensure 'dst_year' and 'dst_qty' are set in the new data
                    if (isset($newDst['rr_prop_year']) && isset($newDst['rr_prop_unit'])) {
                        $year = $newDst['rr_prop_year'];
                        $newQty = $newDst['rr_prop_unit'];
                        $cost = $newDst['rr_prop_cost'];

                        // Find the corresponding record in the existing data based on dst_year and dst_res_id
                        $matchingOldDst = null;
                        $existingDistributions = EquipmentDistributionModel::where('dst_res_id', $request->rr_id)->get();
                        foreach ($existingDistributions as $oldDst) {
                            if (isset($oldDst['dst_year']) && isset($oldDst['dst_res_id'])
                                && $oldDst['dst_year'] == $year
                                && $oldDst['dst_res_id'] == $request->rr_id) {
                                $matchingOldDst = $oldDst;
                                break;
                            }
                        }

                        // If a matching old distribution exists, compare the qty
                        if ($matchingOldDst) {
                            $oldQty = $matchingOldDst['dst_qty']; // oldQty from existing distribution

                            // If quantities are different, log the change
                            if ($oldQty != $newQty) {
                                $alteredData[] = [
                                    'ssp_id' => $sspID,  // Assuming $sspID is defined elsewhere
                                    'action' => 'Updated ' . $proj_category,
                                    // 'module' => $proj_category . ' Resource Requirements',
                                    'module' => 'Strategic Plan / Resource Requirements / ' . $proj_category,
                                    'mod_field' => 'dst_qty',
                                    'mod_id' => $request->rr_id,
                                    'old_value' => $oldQty,
                                    'new_value' => $newQty,
                                    'ssp_revision' => $old_ssp_revision,
                                ];
                            }
                        }else {
                            // If no matching old record for this year and res_id, it's a new entry
                            $alteredData[] = [
                                'ssp_id' => $sspID,
                                'action' => 'Added ICT item: <b>' . $proj_category . '</b> ,Year: <b>'. $year . '</b> ,Quantity: <b>'. $newQty .'</b>, Cost: <b>₱'. $cost.'</b>',
                                'module' => 'Strategic Plan / Resource Requirements / ' . $proj_category,
                                'mod_field' => 'dst_qty',
                                'mod_id' => $request->rr_id,
                                'ssp_revision' => $old_ssp_revision,
                            ];
                        }
                    } else {
                        // Handle case where dst_year or dst_qty is missing in the new data
                        \Log::error("Missing dst_year or dst_qty in new data", ['data' => $newDst]);
                    }
                }

                // If there are changes, save them to the audit trail log
                if (!empty($alteredData)) {
                    foreach ($alteredData as $change) {

                        AuditTrailLogsModel::create(
                            [
                                'log_usr_id' => auth()->user()->usr_id,
                                'log_ssp_id' => $change['ssp_id'],
                                'log_action' => $change['action'],
                                'log_module' => $change['module'],
                                'log_mod_field' => $change['mod_field'],
                                'log_mod_id' => $change['mod_id'],
                                'log_new_value' => $change['new_value'] ?? '',
                                'log_old_value' => $change['old_value'] ?? '',
                                'log_ssp_revision' => $change['ssp_revision'] ?? $old_ssp_revision,
                            ]
                        );
                    foreach ($alteredData as $change) {

                        //TODO: add update audit trail log

                        $auditTrail = AuditTrailLogsModel::select('log_old_value')->where('log_mod_field', $change['mod_field'])
                        ->where('log_ssp_revision', $revNo)
                        ->where('log_usr_id', auth()->user()->usr_id)
                        ->where('log_ssp_id', $sspID)->first();

                        if($auditTrail){
                            // update new value only if old value is not empty
                            if($auditTrail->log_old_value){
                                // update trail log
                                AuditTrailLogsModel::where([
                                    'log_usr_id' => auth()->user()->usr_id,
                                    'log_ssp_id' => $change['ssp_id'],
                                    'log_ssp_revision' => $revNo,
                                    'log_mod_field' => $change['mod_field'],
                                ])->update([
                                    'log_new_value' => $change['new_value'] ?? '',
                                ]);
                            }else{
                                // update trail log and set old value only if old value is empty
                                AuditTrailLogsModel::where([
                                    'log_usr_id' => auth()->user()->usr_id,
                                    'log_ssp_id' => $change['ssp_id'],
                                    'log_ssp_revision' => $revNo,
                                    'log_mod_field' => $change['mod_field'],
                                ])->update([
                                    'log_new_value' => $change['new_value'] ?? '',
                                    'log_old_value' => $change['old_value'] ?? '',
                                ]);
                            }
                        }else{
                            // insert trail log
                            AuditTrailLogsModel::create(
                                [
                                    'log_usr_id' => auth()->user()->usr_id,
                                    'log_ssp_id' => $change['ssp_id'],
                                    'log_action' => $change['action'],
                                    'log_module' => $change['module'],
                                    'log_mod_field' => $change['mod_field'],
                                    'log_mod_id' => $change['mod_id'],
                                    'log_new_value' => $change['new_value'] ?? '',
                                    'log_old_value' => $change['old_value'] ?? '',
                                    'log_ssp_revision' => $change['ssp_revision'] ?? $old_ssp_revision,
                                ]
                            );
                        }
                    }
                }
            }
        }else{
            $sspID = 0;
        }
        $post = ResourceRequirementsModel::updateOrCreate(
            ['res_id' => $request->rr_id],
            [
                'res_itm_id' => $request->rr_ict_item,
                'res_aclass' => $request->rr_allot_class,
                'res_ofc_id' => $request->rr_office,
                'res_category' => $request->rr_proj_cat,
                'res_agn_id' => $agencyID,
                'res_name' => $request->rr_item_name,
                'res_ict_ongoing' => $request->res_ict_ongoing,
            ]
        );
        $lastInsertedId = $post->res_id;
        // Find the record by its ID
        if($request->rr_id > 0){
            $unit = EquipmentDistributionModel::where('dst_res_id', $request->rr_id);
            $unit->delete();
        }else{
            $itm_class = ($request->rr_allot_class == 1) ? 'A. Capital Outlay' : 'B. Maintenance and Other Operating';
            //Save New Added Logs

            AuditTrailLogsModel::create(
                [
                    'log_usr_id' => auth()->user()->usr_id,
                    'log_ssp_id' => $sspID,
                    'log_action' => 'Added Resource Requirement under Item class:<b>' . $itm_class . '</b> for <b>' .$proj_category.' Resource Requirements</b> with ICT Name: <b>' . $post->rr_item_name . '</b',
                    // 'log_action' => 'Added Item Class:<b>' . $itm_class . '</b> with ICT Name: <b>' . $post->rr_item_name . '</b',
                    'log_module' => 'Strategic Plan / Resource Requirements / ' . $proj_category,
                    'log_mod_id' => $lastInsertedId,
                    'log_ssp_revision' => $old_ssp_revision ?? 0
                ]
            );
        }
        //Save Resource Requirements Distribution Model
        foreach($units as $row){
            $unit = new EquipmentDistributionModel();
            $unit->dst_res_id = $lastInsertedId;
            $unit->dst_year = $row['rr_prop_year'];
            $unit->dst_qty = $row['rr_prop_unit'];
            $unit->dst_cost = preg_replace('/[^\d.]/', '', $row['rr_prop_cost']);
            $unit->save();
        }
        //Save or update status of submission
        ISPStatusModel::create(
            [
                'sts_agn_id' => $agencyID,
                'sts_ssp_id' => $sspID,
                'sts_time' => date('Y-m-d H:i:s'),
                'sts_stage' =>  $sts_stat ?? 1,
                'sts_remarks' => '',
                'sts_usr_id' => auth()->user()->usr_id,
            ]
        );
    }
    }

    // Function to get duplicate indices
    private function getDuplicateIndices(array $values){
        $valueCount = array_count_values($values);
        $duplicates = array_filter($valueCount, function($count) {
            return $count > 1;
        });

        $duplicateIndices = [];
        foreach ($duplicates as $value => $count) {
            $indices = array_keys($values, $value);
            if (count($indices) > 1) {
                $duplicateIndices = array_merge($duplicateIndices, $indices);
            }
        }

        return $duplicateIndices;
    }

    //Get resourcer requirements OP/CC
//Get resourcer requirements OP/CC
public function getResourceRequirements(int $id, $startCY, $endCY, string $search = null, int $agencyID, int $classID, int $catID, $revision_no = null, int $ictCategoryID){
    $proj_category = $ictCategoryID == 1 ? 'Office Productivity' : 'Continuing Costs';
    $section = 'Strategic Plan / Resource Requirements / ' . $proj_category;
    $agencyID = $agencyID > 0 ? $agencyID : auth()->user()->usr_agn_id;

    // **FIXED: Use the requested year range instead of duration from equipment distributions**
    $start = $startCY;
    $end = $endCY;

    // **FIXED: More flexible SSP ID retrieval**
    // First try to find SSP record in the exact requested range
    $ssp_rec = DB::table('tblissps')
        ->select('ssp_id','ssp_revision')
        ->where('ssp_agn_id', $agencyID)
        ->whereBetween('ssp_date', [$start . '-01-01', $end . '-12-31'])
        ->orderBy('ssp_date', 'DESC')
        ->first();

    // **FIXED: If no record found in range, try to find the most recent one before the range**
    if (!$ssp_rec) {
        $ssp_rec = DB::table('tblissps')
            ->select('ssp_id','ssp_revision')
            ->where('ssp_agn_id', $agencyID)
            ->where('ssp_date', '<', $start . '-01-01')
            ->orderBy('ssp_date', 'DESC')
            ->first();
    }

    // **FIXED: If still no record, try to find any record for this agency**
    if (!$ssp_rec) {
        $ssp_rec = DB::table('tblissps')
            ->select('ssp_id','ssp_revision')
            ->where('ssp_agn_id', $agencyID)
            ->orderBy('ssp_date', 'DESC')
            ->first();
    }

    //Get current ISSP version if any
    $currentVersion = isset($ssp_rec->ssp_revision) ? intval(substr($ssp_rec->ssp_revision, 0, -5)) : null;
    $nestedArray = [];

    if($ssp_rec){
        //Get original data
        if(($revision_no === '') || ($revision_no >= 0 && $currentVersion == $revision_no)){
            $resources = ResourceRequirementsModel::select('res_id', 'res_ict_ongoing', 'res_aclass as allot', 'itm_name as ict_item', 'cat_name as ict_group', 'ofc_code as office')
                ->join('tblobject_items', 'res_itm_id', '=', 'itm_id')
                ->join('tbl_library_item_category', 'itm_cat_id', '=', 'cat_id')
                ->join('tbldost_agency_offices', 'res_ofc_id', '=', 'ofc_id')
                ->where('res_agn_id', $agencyID);

            // **FIXED: Always use the requested year range for filtering**
            if($startCY > 0 && $endCY > 0){
                $resources = $resources->leftJoin('tblict_equipment_distributions', 'res_id', '=', 'dst_res_id')
                    ->whereBetween('dst_year' ,[$startCY, $endCY]);
            }

            //search resource requirements
            $search = ($search === 'null' || $search === null || $search === '') ? null : $search;
            if(!is_null($search)){

                $index = false;
                $allotClassArray = ['A. Capital Outlay', 'B. Maintenance and Other Operating Expenses'];
                $allot = 0;

                foreach ($allotClassArray as $key => $value) {
                    if (stripos($value, $search) !== false) {
                        $index = $key;
                        break;
                    }
                }

                if ($index !== false) {
                    $allot = $index + 1;
                } else {
                    // echo "Keyword not found in the array.";
                }

                $resources = $resources->where(function ($query) use ($search, $allot) {
                    $query->where('ofc_code', 'LIKE', '%' . $search . '%')
                        ->orWhere('res_name', 'LIKE', '%' . $search . '%')
                        ->orWhere('cat_name', 'LIKE', '%' . $search . '%')
                        ->orWhere('res_aclass', 'LIKE', $allot)
                        ->orWhere('res_ict_ongoing', 'LIKE', '%' . $search . '%');
                });
            }

            //filter by allotment class
            if($classID > 0){
                $resources = $resources->where('res_aclass', $classID);
            }

            //filter by item category
            if($catID > 0){
                $resources = $resources->where('itm_cat_id', $catID);
            }

            $resources = $resources->where('res_category', $id)
                ->orderBy('res_ict_ongoing', 'asc')
                ->orderBy('res_aclass', 'asc')
                ->orderBy('cat_name', 'asc')
                ->orderBy('itm_name', 'asc')
                ->orderBy('ofc_code', 'asc')
                ->get();
        }else{
            // Step 1: Get ict_ids that were changed in this revision
            $changedIctIds = AuditTrailLogsModel::where('log_ssp_id', $ssp_rec->ssp_id)
                ->where('log_ssp_revision', $revision_no)
                ->where('log_module', $section)
                ->whereIn('log_mod_field', [
                    'res_aclass',
                    'res_name',
                    'res_itm_id',
                    'res_ofc_id',
                    'res_ict_ongoing',
                ])
                ->pluck('log_mod_id')
                ->unique()
                ->toArray();

            // Step 2: Load all ICT resources under this project ID
            $resources = ResourceRequirementsModel::select('res_id', 'res_ict_ongoing', 'res_aclass as allot', 'itm_name as ict_item', 'cat_name as ict_group', 'ofc_code as office')
                ->join('tblobject_items', 'res_itm_id', '=', 'itm_id')
                ->join('tbl_library_item_category', 'itm_cat_id', '=', 'cat_id')
                ->join('tbldost_agency_offices', 'res_ofc_id', '=', 'ofc_id')
                ->where('res_agn_id', $agencyID)
                ->where('res_category', $id);

            // **FIXED: Use requested year range consistently**
            if($startCY > 0 && $endCY > 0){
                $resources = $resources->leftJoin('tblict_equipment_distributions', 'res_id', '=', 'dst_res_id')
                    ->whereBetween('dst_year' ,[$startCY, $endCY]);
            }

            // Optional filters
            if ($classID > 0) {
                $resources->where('res_aclass', $classID);
            }
            if ($catID > 0) {
                $resources->where('itm_cat_id', $catID);
            }

            // Execute query
            $resources = $resources
                ->orderBy('res_ict_ongoing', 'asc')
                ->orderBy('res_aclass', 'asc')
                ->orderBy('cat_name', 'asc')
                ->orderBy('itm_name', 'asc')
                ->orderBy('ofc_code', 'asc')
                ->get();

            // Step 3: Get logs and group by ict_id (log_mod_id)
            $logs = AuditTrailLogsModel::where('log_ssp_id', $ssp_rec->ssp_id)
                ->where('log_ssp_revision', $revision_no)
                ->where('log_module', $section)
                ->whereIn('log_mod_field', [
                    'res_aclass',
                    'res_name',
                    'res_itm_id',
                    'res_ofc_id',
                    'res_ict_ongoing'
                ])
                ->get()
                ->groupBy('log_mod_id');

            // Step 4: Apply overrides to only the changed records
            $resources->transform(function ($project) use ($logs) {
                if (isset($logs[$project->res_id])) {
                    foreach ($logs[$project->res_id] as $log) {
                        $field = $log->log_mod_field;
                        $value = is_numeric($log->log_new_value) ? (int) $log->log_new_value : $log->log_new_value;

                        switch ($field) {
                            case 'res_itm_id':
                                $item = DB::table('tblobject_items')->where('itm_id', $value)->first();
                                $project->ict_item = $item ? $item->itm_name : $project->ict_item;
                                break;
                            case 'res_ofc_id':
                                $office = DB::table('tbldost_agency_offices')->where('ofc_id', $value)->first();
                                if ($office) $project->office = $office->ofc_code;
                                break;
                            case 'res_aclass':
                                $project->allot = $value;
                                break;
                            case 'res_name':
                                $project->ict_item = $value;
                                break;
                            case 'res_ict_ongoing':
                                $project->res_ict_ongoing = $value;
                                break;
                        }
                    }
                }
                return $project;
            });

            // **FIXED: Apply search after override**
            $search = ($search === 'null' || $search === null || $search === '') ? null : $search;
            if (!is_null($search)) {
                $allotClassArray = ['A. Capital Outlay', 'B. Maintenance and Other Operating Expenses'];
                $allotIndex = collect($allotClassArray)->search(fn($item) => stripos($item, $search) !== false);
                $allotMatch = $allotIndex !== false ? $allotIndex + 1 : null;

                $resources = $resources->filter(function ($project) use ($search, $allotMatch) {
                    return str_contains(strtolower($project->office), strtolower($search)) ||
                        str_contains(strtolower($project->ict_group), strtolower($search)) ||
                        ($allotMatch && $project->allot == $allotMatch) ||
                        str_contains(strtolower($project->ict_item), strtolower($search)) ||
                        str_contains(strtolower($project->res_ict_ongoing), strtolower($search));
                })->values();
            }
        }
    }else{
        // **FIXED: Even if no SSP record, allow showing resources for the agency**
        $resources = ResourceRequirementsModel::select('res_id', 'res_ict_ongoing', 'res_aclass as allot', 'itm_name as ict_item', 'cat_name as ict_group', 'ofc_code as office')
            ->join('tblobject_items', 'res_itm_id', '=', 'itm_id')
            ->join('tbl_library_item_category', 'itm_cat_id', '=', 'cat_id')
            ->join('tbldost_agency_offices', 'res_ofc_id', '=', 'ofc_id')
            ->where('res_agn_id', $agencyID)
            ->where('res_category', $id);

        if($startCY > 0 && $endCY > 0){
            $resources = $resources->leftJoin('tblict_equipment_distributions', 'res_id', '=', 'dst_res_id')
                ->whereBetween('dst_year' ,[$startCY, $endCY]);
        }

        if($classID > 0){
            $resources = $resources->where('res_aclass', $classID);
        }

        if($catID > 0){
            $resources = $resources->where('itm_cat_id', $catID);
        }

        $resources = $resources->orderBy('res_ict_ongoing', 'asc')
            ->orderBy('res_aclass', 'asc')
            ->orderBy('cat_name', 'asc')
            ->orderBy('itm_name', 'asc')
            ->orderBy('ofc_code', 'asc')
            ->get();
    }

    // Rest of the method remains the same...
    // [Continue with the existing nested array building logic]

    //office productivity
    if($id == 1){
        foreach ($resources as $row) {
            $category = ($row['allot'] == 1) ? 'A. Capital Outlay' : 'B. Maintenance and Other Operating Expenses';
            $subCategory = $row['ict_group'];
            $item = $row['ict_item'];
            $resId = $row['res_id'];
            $officeId = md5($resId . $row['office'] . $row['ict_item']);

            $office = [
                'item' => $row['ict_item'],
                'office' => $row['office'],
                'res_id' => $resId,
                'start' => $startCY, // **FIXED: Use requested years**
                'end' => $endCY,     // **FIXED: Use requested years**
                'years' => $this->getYears($id, $resId, $startCY, $endCY, $revision_no, $section),
            ];

            if (!isset($nestedArray[$category])) {
                $nestedArray[$category] = [];
            }

            if (!isset($nestedArray[$category][$subCategory])) {
                $nestedArray[$category][$subCategory] = [];
            }

            if (!isset($nestedArray[$category][$subCategory][$item])) {
                $nestedArray[$category][$subCategory][$item] = [];
            }

            $exists = false;
            foreach ($nestedArray[$category][$subCategory][$item] as $existingOffice) {
                if (md5($existingOffice['res_id'] . $existingOffice['office'] . $existingOffice['item']) === $officeId) {
                    $exists = true;
                    break;
                }
            }

            if (!$exists) {
                $nestedArray[$category][$subCategory][$item][] = $office;
            }
        }
    }else{
        //continuing costs
        foreach ($resources as $row) {
            $main = $row['res_ict_ongoing'];
            $category = ($row['allot'] == 1) ? 'A. Capital Outlay' : 'B. Maintenance and Other Operating Expenses';
            $subCategory = $row['ict_group'];
            $item = $row['ict_item'];
            $resId = $row['res_id'];
            $officeId = md5($resId . $row['office'] . $row['ict_item']);

            $office = [
                'item' => $row['ict_item'],
                'office' => $row['office'],
                'res_id' => $resId,
                'start' => $startCY, // **FIXED: Use requested years**
                'end' => $endCY,     // **FIXED: Use requested years**
                'years' => $this->getYears($id, $resId, $startCY, $endCY, $revision_no, $section),
            ];

            if (!isset($nestedArray[$main])) {
                $nestedArray[$main] = [];
            }

            if (!isset($nestedArray[$main][$category])) {
                $nestedArray[$main][$category] = [];
            }

            if (!isset($nestedArray[$main][$category][$subCategory])) {
                $nestedArray[$main][$category][$subCategory] = [];
            }

            if (!isset($nestedArray[$main][$category][$subCategory][$item])) {
                $nestedArray[$main][$category][$subCategory][$item] = [];
            }

            $exists = false;
            foreach ($nestedArray[$main][$category][$subCategory][$item] as $existingOffice) {
                if (md5($existingOffice['res_id'] . $existingOffice['office'] . $existingOffice['item']) === $officeId) {
                    $exists = true;
                    break;
                }
            }

            if (!$exists) {
                $nestedArray[$main][$category][$subCategory][$item][] = $office;
            }
        }
    }

    // **FIXED: Use requested year range for diagram queries**
    $get_strat_isp = DB::table('tblissps AS isp')
            ->select('isp.ssp_date', 'diagram.ssp_ict_orgchart', 'diagram.ssp_ict_orgplcmnt', 'isp.ssp_id as sspID')
            ->join('tblissp_diagrams AS diagram', 'isp.ssp_id', '=', 'diagram.ssp_id')
            ->where('isp.ssp_agn_id', $agencyID);
    $get_strat_original = $get_strat_isp->whereBetween('isp.ssp_date', [$startCY . '-01-01', $endCY . '-12-31'])
            ->orderBy('isp.ssp_date', 'DESC')
            ->first();

    // If no record is found, get the latest record before the range
    if (!$get_strat_original) {
        $get_strat = DB::table('tblissps AS isp')
            ->select('isp.ssp_date', 'diagram.ssp_ict_orgchart', 'diagram.ssp_ict_orgplcmnt', 'isp.ssp_id as sspID')
            ->join('tblissp_diagrams AS diagram', 'isp.ssp_id', '=', 'diagram.ssp_id')
            ->where('isp.ssp_agn_id', $agencyID)
            ->where('isp.ssp_date', '<', $startCY . '-01-01')
            ->orderBy('isp.ssp_date', 'DESC')
            ->first();
    }else{
        $get_strat = $get_strat_original;
    }

    // Rest of the existing diagram logic...
    $latest_entry = null;
    if($get_strat && (is_null($get_strat->ssp_ict_orgchart) || $get_strat->ssp_ict_orgchart == "") && (is_null($get_strat->ssp_ict_orgplcmnt) || $get_strat->ssp_ict_orgplcmnt == "")) {
        $get_strat_diagrams = DB::table('tblissps AS isp')
            ->select('diagram.ssp_ict_orgchart', 'diagram.ssp_ict_orgplcmnt', 'isp.ssp_id as sspID')
            ->join('tblissp_diagrams AS diagram', 'isp.ssp_id', '=', 'diagram.ssp_id')
            ->where('isp.ssp_agn_id', $agencyID)
            ->where('isp.ssp_date', '<', $get_strat->ssp_date)
            ->orderBy('isp.ssp_date', 'DESC')
            ->get();

        foreach ($get_strat_diagrams as $record) {
            if ($record->ssp_ict_orgchart && $record->ssp_ict_orgplcmnt) {
                $latest_entry = $record;
                break;
            }
        }
    }
    if ($latest_entry) {
        $get_strat->ssp_ict_orgchart = $latest_entry->ssp_ict_orgchart;
        $get_strat->ssp_ict_orgplcmnt = $latest_entry->ssp_ict_orgplcmnt;
    }

    $get_existng_org_chart = DB::table('tbldost_agency_profiles')->select('agn_ict_orgchart')->where('agn_id', $agencyID)->first();
    $ssp_agn_orgchart = $get_existng_org_chart ? $get_existng_org_chart->agn_ict_orgchart : null;

    $latestRecordData = $get_strat ? (array) $get_strat : [];
    $latestRecordData['agn_ict_orgchart'] = $ssp_agn_orgchart;

    if(!$latestRecordData){
        $latestRecordData = null;
    }

    //Check status
    $check_status = new AgencyProfileController();
    // **FIXED: Use the found SSP record or create fallback**
    $ssp_rec_for_status = $ssp_rec ?: (object)['ssp_id' => 0];
    
    $nestedArray = (!$ssp_rec_for_status && auth()->user()->usr_level != 3) || ($ssp_rec_for_status && $check_status->check_access($check_status->cnt_status($ssp_rec_for_status->ssp_id))) ? [] : $nestedArray;
    $latestRecordData = (!$ssp_rec_for_status && auth()->user()->usr_level != 3) || ($ssp_rec_for_status && $check_status->check_access($check_status->cnt_status($ssp_rec_for_status->ssp_id))) ? [] : $latestRecordData;
    
    // Existing org chart data
    $get_permanent_pos1 = ICTOrgStructureDiagram::where('org_ssp_id', $ssp_rec_for_status ? $ssp_rec_for_status->ssp_id : 0)->where('org_chart_type', 'existing')->where('org_pos_type', 'permanent')->orderBy('org_sg', 'DESC')->get();
    $get_permanent_pos1 = (!$ssp_rec_for_status && auth()->user()->usr_level != 3) || ($ssp_rec_for_status && $check_status->check_access($check_status->cnt_status($ssp_rec_for_status->ssp_id))) ? [] : $get_permanent_pos1;
$sspId = $ssp_rec_for_status ? $ssp_rec_for_status->ssp_id : 0;
$get_cos_pos1 = ICTOrgStructureDiagram::where('org_ssp_id', $sspId)
    ->where('org_chart_type', 'existing')
    ->where('org_pos_type', 'contractual')
    ->orderBy('org_sg', 'DESC')
    ->get();

// Debug logging (remove in production)
\Log::info('Retrieving existing contractual positions', [
    'ssp_id' => $sspId,
    'count' => $get_cos_pos1->count(),
    'positions' => $get_cos_pos1->pluck('org_position')->toArray()
]);    $get_cos_pos1 = (!$ssp_rec_for_status && auth()->user()->usr_level != 3) || ($ssp_rec_for_status && $check_status->check_access($check_status->cnt_status($ssp_rec_for_status->ssp_id))) ? [] : $get_cos_pos1;
    $get_permanent_pos2 = ICTOrgStructureDiagram::where('org_ssp_id', $ssp_rec_for_status ? $ssp_rec_for_status->ssp_id : 0)->where('org_chart_type', 'proposed')->where('org_pos_type', 'permanent')->orderBy('org_sg', 'DESC')->get();
    $get_permanent_pos2 = (!$ssp_rec_for_status && auth()->user()->usr_level != 3) || ($ssp_rec_for_status && $check_status->check_access($check_status->cnt_status($ssp_rec_for_status->ssp_id))) ? [] : $get_permanent_pos2;
    $get_cos_pos2 = ICTOrgStructureDiagram::where('org_ssp_id', $ssp_rec_for_status ? $ssp_rec_for_status->ssp_id : 0)->where('org_chart_type', 'proposed')->where('org_pos_type', 'contractual')->orderBy('org_sg', 'DESC')->get();
    $get_cos_pos2 = (!$ssp_rec_for_status && auth()->user()->usr_level != 3) || ($ssp_rec_for_status && $check_status->check_access($check_status->cnt_status($ssp_rec_for_status->ssp_id))) ? [] : $get_cos_pos2;

    return response()->json(['resources' => $nestedArray, 'diagrams' => $latestRecordData, 'existing_permanent' => $get_permanent_pos1, 'existing_contractual' => $get_cos_pos1,
    'proposed_permanent' => $get_permanent_pos2, 'proposed_contractual' => $get_cos_pos2]);
}
    public function getYears(int $catID, int $resourceID, $start, $end, $revision_no, $section){

        // Step 1: Get unit distribution
        $unitLogs = AuditTrailLogsModel::where('log_ssp_revision', $revision_no)
            ->where('log_mod_id', $resourceID)
            ->where('log_module', 'LIKE', '%'.$section.'%')
            ->whereIn('log_mod_field', ['dst_year', 'dst_qty', 'dst_cost'])
            ->get()
            ->groupBy('log_mod_id'); // Group by dst_res_id

        // Fetch data from database for the specified range of years
        $data = EquipmentDistributionModel::where('dst_res_id', $resourceID)->whereBetween('dst_year', [$start, $end])
        ->orderBy('dst_year')
        ->get();

        if($unitLogs){
            // Step 2: Apply field overrides if present
            $data->transform(function ($unit) use ($unitLogs) {
                if (isset($unitLogs[$unit->dst_res_id])) {
                    foreach ($unitLogs[$unit->dst_res_id] as $log) {
                        $field = $log->log_mod_field;
                        $value = is_numeric($log->log_new_value) ? (float) $log->log_new_value : $log->log_new_value;

                        switch ($field) {
                            case 'dst_year':
                                $unit->dst_year = $value;
                                break;
                            case 'dst_qty':
                                $unit->dst_qty = $value;
                                break;
                            case 'dst_cost':
                                $unit->dst_cost = $value;
                                break;
                        }
                    }
                }
                return $unit;
            });
        }
        // Extract years and values from the fetched data
        $yearsWithValues = $data->keyBy('dst_year')->map(function ($item) {
            return [
                'year' => $item->dst_year,   // Assuming dst_year represents the value
                'value' => $item->dst_qty,   // Assuming dst_qty represents the value
                'cost' => $item->dst_cost    // Assuming dst_cost represents the cost
            ];
        })->toArray();
        // Create an array containing all years within the range
        $allYears = range($start, $end);

        // Initialize an array to store the final result
        $result = [];

        // Loop through all years and populate the result array
        foreach ($allYears as $year) {
            // Check if the year has a corresponding value in the fetched data
            if (isset($yearsWithValues[$year])) {
                $result[] = [
                    'year' => $year,
                    'value' => $yearsWithValues[$year]['value'],
                    'cost' => $yearsWithValues[$year]['cost'],
                ];
            } else {
                // If no corresponding value found, add a default or null value
                $result[] = [
                    'year' => $year,
                    'value' => '-',  // or any default value you want to set
                    'cost' => '-',  // or any default value you want to set
                ];
            }
        }

        return $result;
    }

    //Get resource requirements total
    public function getResourceTotal(int $catID, string $search = null, $agencyID, $start, $end){
        $years = range($start, $end);
        $agencyID =  $agencyID > 0 ? $agencyID : auth()->user()->usr_agn_id;
        $coTotal = EquipmentDistributionModel::selectRaw('dst_year, SUM(dst_cost) as total')
        ->join('tblresource_requirements', 'dst_res_id','=','res_id')
        ->join('tblobject_items', 'res_itm_id', '=', 'itm_id')
        ->join('tbl_library_item_category', 'itm_cat_id', '=', 'cat_id')
        ->join('tbldost_agency_offices', 'res_ofc_id', '=', 'ofc_id')
        ->where('res_category', $catID)
        ->where('res_aclass', 1)
        ->whereBetween('dst_year', [$start, $end])
        ->where('res_agn_id', $agencyID);
        //search resource requirements
        $search = ($search === 'null' || $search === null || $search === '') ? null : $search;
        if(!is_null($search)){

            $coTotal = $coTotal->where(function ($query) use ($search) {
                $query->where('ofc_code', 'LIKE', '%' . $search . '%')
                    ->orWhere('res_name', 'LIKE', '%' . $search . '%')
                    ->orWhere('cat_name', 'LIKE', '%' . $search . '%')
                    ->orWhere('res_ict_ongoing', 'LIKE', '%' . $search . '%');
            });
        }

        $coTotal = $coTotal->groupBy('dst_year')
        ->orderBy('dst_year', 'asc')
        ->get()
        ->keyBy('dst_year');

        // Ensure all years are included
        $coTotal = collect($years)->map(function($year) use ($coTotal) {
            return [
                'year' => $year,
                'total' => $coTotal->has($year) ? $coTotal->get($year)->total : 0
            ];
        });

        $mooeTotal = EquipmentDistributionModel::selectRaw('dst_year, SUM(dst_cost) as total')
        ->join('tblresource_requirements', 'dst_res_id','=','res_id')
        ->join('tblobject_items', 'res_itm_id', '=', 'itm_id')
        ->join('tbl_library_item_category', 'itm_cat_id', '=', 'cat_id')
        ->join('tbldost_agency_offices', 'res_ofc_id', '=', 'ofc_id')
        ->where('res_category', $catID)
        ->where('res_aclass', 2)
        ->whereBetween('dst_year', [$start, $end])
        ->where('res_agn_id', $agencyID);

        //search resource requirements
        $search = ($search === 'null' || $search === null || $search === '') ? null : $search;
        if(!is_null($search)){
            $mooeTotal = $mooeTotal->where(function ($query) use ($search) {
                $query->where('ofc_code', 'LIKE', '%' . $search . '%')
                    ->orWhere('res_name', 'LIKE', '%' . $search . '%')
                    ->orWhere('cat_name', 'LIKE', '%' . $search . '%')
                    ->orWhere('res_ict_ongoing', 'LIKE', '%' . $search . '%');
            });
        }

        $mooeTotal = $mooeTotal->groupBy('dst_year')
        ->orderBy('dst_year', 'asc')
        ->get()
        ->keyBy('dst_year');

        // Ensure all years are included
        $mooeTotal = collect($years)->map(function($year) use ($mooeTotal) {
            return [
                'year' => $year,
                'total' => $mooeTotal->has($year) ? $mooeTotal->get($year)->total : 0
            ];
        });

        $grandTotal = EquipmentDistributionModel::selectRaw('dst_year, SUM(dst_cost) as total')
        ->leftJoin('tblresource_requirements', 'dst_res_id','=','res_id')
        ->join('tblobject_items', 'res_itm_id', '=', 'itm_id')
        ->join('tbl_library_item_category', 'itm_cat_id', '=', 'cat_id')
        ->join('tbldost_agency_offices', 'res_ofc_id', '=', 'ofc_id')
        ->where('res_category', $catID)
        ->whereBetween('dst_year', [$start, $end])
        ->where('res_agn_id', $agencyID);

        //search resource requirements
        $search = ($search === 'null' || $search === null || $search === '') ? null : $search;
        if(!is_null($search)){

            $index = false;
            $allotClassArray = ['A. Capital Outlay', 'B. Maintenance and Other Operating Expenses'];
            $allot = 0;

            foreach ($allotClassArray as $key => $value) {
                if (stripos($value, $search) !== false) {
                    $index = $key;
                    break;
                }
            }

            if ($index !== false) {
                $allot = $index + 1;
            } else {
                // echo "Keyword not found in the array.";
            }

            $grandTotal = $grandTotal->where(function ($query) use ($search, $allot) {
                $query->where('ofc_code', 'LIKE', '%' . $search . '%')
                    ->orWhere('res_name', 'LIKE', '%' . $search . '%')
                    ->orWhere('cat_name', 'LIKE', '%' . $search . '%')
                    ->orWhere('res_aclass', 'LIKE', $allot)
                    ->orWhere('res_ict_ongoing', 'LIKE', '%' . $search . '%');
            });
        }

        $grandTotal = $grandTotal->groupBy('dst_year')
        ->orderBy('dst_year', 'asc')
        ->get()
        ->keyBy('dst_year');

        // Ensure all years are included
        $grandTotal = collect($years)->map(function($year) use ($grandTotal) {
            return [
                'year' => $year,
                'total' => $grandTotal->has($year) ? $grandTotal->get($year)->total : 0
            ];
        });


        return response()->json(["co"=>$coTotal, "mooe"=>$mooeTotal, "gtotal"=>$grandTotal]);

    }

     //Get resource requirement info
     public function getResourceInfo(int $id, $revision_no = null){
        // Step 1: Get original item details
        $item = ResourceRequirementsModel::selectRaw('tblresource_requirements.*, itm_cost')
        ->join('tblobject_items', 'res_itm_id', '=', 'itm_id')
        ->where('res_id', $id)
        ->first(); // only one row expected

        $proj_category = $item->res_category == 1 ? 'Office Productivity' : 'Continuing Costs';
        $section = 'Strategic Plan / Resource Requirements / ' . $proj_category;

        // Step 2: Apply changes from audit trail if applicable
        $logs = AuditTrailLogsModel::where('log_ssp_revision', $revision_no)
        ->where('log_mod_id', $id)
        ->where('log_module', $section)
        ->whereIn('log_mod_field', [
            'res_aclass',
            'res_name',
            'res_itm_id',
            'res_ofc_id',
            'res_agn_id',
        ])
        ->get();

        if ($item && $logs->isNotEmpty()) {
            foreach ($logs as $log) {
                $field = $log->log_mod_field;
                $value = is_numeric($log->log_new_value) ? (int) $log->log_new_value : $log->log_new_value;

                switch ($field) {
                    case 'res_itm_id':
                        $newItem = DB::table('tblobject_items')->where('itm_id', $value)->first();
                        if ($newItem) {
                            $item->res_itm_id = $value;
                            $item->itm_cost = $newItem->itm_cost;
                            $item->res_name = $newItem->itm_name;
                        }
                        break;

                    case 'res_name':
                        $item->res_name = $value;
                        break;

                    case 'res_aclass':
                        $item->res_aclass = $value;
                        break;

                    case 'res_yr_start':
                        $item->res_yr_start = $value;
                        break;

                    case 'res_yr_end':
                        $item->res_yr_end = $value;
                        break;

                    case 'res_ofc_id':
                        $item->res_ofc_id = $value;
                        break;

                    case 'res_ict_ongoing':
                        $item->res_ict_ongoing = $value;
                        break;
                }
            }
        }

        // Step 3: Get unit distribution
        $unitLogs = AuditTrailLogsModel::where('log_ssp_revision', $revision_no)
            ->where('log_mod_id', $id)
            ->where('log_module', $section)
            ->whereIn('log_mod_field', ['dst_year', 'dst_qty', 'dst_cost'])
            ->get()
            ->groupBy('log_mod_id'); // Group by dst_ict_id

        // Step 3: Get unit distribution
        $units = EquipmentDistributionModel::where('dst_res_id', $id)->get();

        // Step 4: Apply field overrides if present
        $units->transform(function ($unit) use ($unitLogs) {
            if (isset($unitLogs[$unit->dst_res_id])) {
                foreach ($unitLogs[$unit->dst_res_id] as $log) {
                    $field = $log->log_mod_field;
                    $value = is_numeric($log->log_new_value) ? (float) $log->log_new_value : $log->log_new_value;

                    switch ($field) {
                        case 'dst_year':
                            $unit->dst_year = $value;
                            break;
                        case 'dst_qty':
                            $unit->dst_qty = $value;
                            break;
                        case 'dst_cost':
                            $unit->dst_cost = $value;
                            break;
                    }
                }
            }
            return $unit;
        });

        // Final output
        return response()->json(['item' => $item, 'units' => $units]);
     }

    //Delete resource requirement
    public function destroyResourceReq(int $id, UserLogsController $log){
        try {

            $resource = ResourceRequirementsModel::where('res_id', $id);
            $resource->delete();

            $units = EquipmentDistributionModel::where('dst_res_id', $id);
            $units->delete();

            $log->save_logs('Deleted a Resource Requirements entry');
            return response()->json(['success' => true, 'message' => 'Item deleted successfully.']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Item deletion failed.'], 500);
        }
    }

    //Delete resource requirement
    public function deletePosition(int $id, $type, UserLogsController $log){
        try {
            $position = ICTOrgStructureDiagram::where('org_id', $id)->first();
            $sspID = $position->org_ssp_id;
            $chartType = ($position->org_chart_type == 'existing') ? 'Existing' : 'Proposed';

            // Strategic Plan / Resource Requirements / ICT Organizational Stucture

            $module = 'Strategic Plan / Resource Requirements / ' . $chartType . ' ICT Organizational Structure';

            // get ssp revision
            $existingISSPRecord = HumanResourceModel::find($sspID);
            $sspRevision = $existingISSPRecord->ssp_revision;
            if(strpos($existingISSPRecord->ssp_revision, '-curr')){
                $old_ssp_revision = substr($sspRevision, 0, -5);
                $sspRevision = $old_ssp_revision;
            }else{
                $old_ssp_revision = substr($sspRevision, 0, -5);
                $sspRevision =  $old_ssp_revision;
            }

            // save log
            AuditTrailLogsModel::create(
                [
                    'log_usr_id' => auth()->user()->usr_id,
                    'log_ssp_id' => $sspID,
                    'log_action' => 'Deleted ' . $type,
                    'log_module' => $module,
                    'log_ssp_revision' => $sspRevision ?? '',
                ]
            );

            $position->delete();

            // $log->save_logs('Deleted ' . $type . ' entry.');

            return response()->json(['success' => true, 'message' => $type. ' deleted successfully.']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Item deletion failed.'], 500);
        }
    }

    //Auto save as draft per field
    public function saveAsDraftResReqs(Request $request){
        // return $request->all();
        $agencyID = $request->agencyID > 0 ? $request->agencyID : auth()->user()->usr_agn_id;
        $field = $request->field;
        $module = $request->module;
        $startYear = $request->startYear;
        $endYear = $request->endYear;
        $sspID = $request->sspID;
        $rowID = $request->rowID;
        $updatedValue = $request->updatedValue;
        $autosave_field = '';

        // get issp
        $get_issp = HumanResourceModel::orderBy('ssp_date', 'DESC')
        ->where('ssp_agn_id', $agencyID)
        ->whereBetween('ssp_date', [$startYear.'-01-01', $endYear.'-12-31'])
        ->select('ssp_id', 'ssp_revision')->first();

        // $sspID = $get_issp->ssp_id;
        $revNo = $get_issp->ssp_revision ?? 0;

        // check if revision no. exist then remove -curr or -done to be stored in audito trail logs
        if($revNo != 0){
            $revNo = substr($revNo, 0, -5);
        }

        // get current status for revision
        $get_status = ISPStatusModel::orderBy('sts_time', 'DESC')
        ->where('sts_agn_id', $agencyID)
        ->where('sts_ssp_id', $sspID)
        ->whereBetween('sts_time', [$startYear.'-01-01', $endYear.'-12-31'])
        ->select('sts_stage', 'sts_agn_id', 'sts_ssp_id', 'sts_usr_id', 'sts_time')->first();

        $sts_stat = $get_status ? $get_status->sts_stage : null;

        if($sts_stat == 3){
            //Save or update status of submission
            ISPStatusModel::create(
                [
                    'sts_agn_id' => $agencyID,
                    'sts_ssp_id' => $sspID,
                    'sts_usr_id' => auth()->user()->usr_id,
                    'sts_stage' => 1,
                    'sts_time' => now(),
                    'sts_remarks' => ''
                ]
            );
        }

        //check for existing SSP ID and latest status if ISSP
        $check_status = new AgencyProfileController();
        $getLastStatus = $check_status->cnt_status($sspID);
        if($sspID > 0){
            $sspID = $sspID;
            $getAlteredData = AuditTrailLogsModel::where('log_ssp_id', $sspID)->orderBy('log_ssp_revision', 'DESC')->first();
            $existingISSPRecord = HumanResourceModel::find($sspID);
            $old_ssp_revision = $getAlteredData->log_ssp_revision;
            //update versions
            // if(strpos($existingISSPRecord->ssp_revision, '-curr')){
            //     $old_ssp_revision = substr($existingISSPRecord->ssp_revision, 0, -5);
            //     $new_ssp_revision = $existingISSPRecord->ssp_revision;
            // }else{
            //     $old_ssp_revision =  $getAlteredData && $getAlteredData->log_ssp_revision > 0 ? $getAlteredData->log_ssp_revision + 1 : 1;
            //     $new_ssp_revision =  $old_ssp_revision + 1 . '-curr';
            // }
        }else{
            //save new ssp record
            $humanResource = HumanResourceModel::create([
                'ssp_agn_id' => $agencyID,
                'ssp_date' => $startYear == date('Y') ? date('Y-m-d') : $startYear . '-01-01',
                'ssp_prmnt_male' => 0,
                'ssp_prmnt_female' => 0,
                'ssp_cos_male' => 0,
                'ssp_cos_female' => 0,
                'ssp_nprmnt_male' => 0,
                'ssp_nprmnt_female' => 0,
            ]);
            $sspID = $humanResource->ssp_id;
            ResourceOrganizationalStructure::create([
                'ssp_id' => $sspID,
                'ssp_ict_situation' => '',
                'ssp_isdiagram' => '',
                'ssp_ntwrklayout' => '',
                'ssp_ict_orgchart' => '',
                'ssp_ict_orgplcmnt' => '',
            ]);
        }

        $addedRowID = 0; // for added permanent/contratual positions

        if($module == 'ict_chart'){
            // Perform the update if a valid field is found
            $newValues = [];
            if($field == 'existing_ict_org_struct_upload'){
                if($request->hasFile('existing_ict_org_struct_upload')) {
                    $originalFile = $request->file('existing_ict_org_struct_upload');
                    $modifiedFilename = $originalFile->getClientOriginalName();
                    $originalFile->storeAs('public/file_uploads/', $modifiedFilename);
                    $updatedValue = $modifiedFilename;
                }else{
                    $updatedValue = $request->existing_ict_org_struct_upload;
                }
                //store new values
                $newValues = [
                    'agn_ict_orgchart' => $updatedValue,
                ];

                $ssp_diagrams = VisionMissionStatement::find($agencyID);
                $oldValue = VisionMissionStatement::where('agn_id', $agencyID)->first()->agn_ict_orgchart;

                VisionMissionStatement::where('agn_id', $agencyID)
                    ->update([
                        'agn_ict_orgchart' => $updatedValue
                    ]);

                $mod_field = "Existing ICT Organization Structure";
                $table_field = "agn_ict_orgchart";
            }else if($field == 'proposed_ict_org_struct_upload'){
                if($request->hasFile('proposed_ict_org_struct_upload')) {
                    $originalFile = $request->file('proposed_ict_org_struct_upload');
                    $modifiedFilename = $originalFile->getClientOriginalName();
                    $originalFile->storeAs('public/file_uploads/', $modifiedFilename);
                    $updatedValue = $modifiedFilename;
                }else{
                    $updatedValue = $request->proposed_ict_org_struct_upload;
                }
                //store new values
                $newValues = [
                    'ssp_ict_orgchart' => $updatedValue,
                ];

                $ssp_diagrams = ResourceOrganizationalStructure::find($sspID);
                $oldValue = ResourceOrganizationalStructure::where('ssp_id', $agencyID)->first()->ssp_ict_orgchart;

                ResourceOrganizationalStructure::where('ssp_id', $sspID)
                    ->update([
                        'ssp_ict_orgchart' => $updatedValue
                ]);

                $mod_field = "Proposed ICT Organization Structure";
                $table_field = "ssp_ict_orgchart";
            }else {
                //Update the record from the database based on teh field given
                if($request->hasFile('placement_ict_org_struct_upload')) {
                    $originalFile2 = $request->file('placement_ict_org_struct_upload');
                    $modifiedFilename2 = $originalFile2->getClientOriginalName();
                    $originalFile2->storeAs('public/file_uploads/', $modifiedFilename2);
                    $updatedValue = $modifiedFilename2;
                }else{
                    $updatedValue = $request->placement_ict_org_struct_upload;
                }
                //store new values
                $newValues = [
                    'ssp_ict_orgplcmnt' => $updatedValue,
                ];
                $ssp_diagrams = ResourceOrganizationalStructure::find($sspID);
                $oldValue = ResourceOrganizationalStructure::where('ssp_id', $agencyID)->first()->ssp_ict_orgplcmnt;

                ResourceOrganizationalStructure::where('ssp_id', $sspID)
                    ->update([
                        'ssp_ict_orgplcmnt' => $updatedValue
                ]);

                $mod_field = "Placement ICT Organization Structure";
                $table_field = "ssp_ict_orgplcmnt";
            }

            $autosave_field = $field;
            // Compare existing values with new values
            // if($getLastStatus === 3){
            //     //update the revision status of ISSP
            //     $existingISSPRecord->ssp_revision = $new_ssp_revision ? $new_ssp_revision : null;
            //     $existingISSPRecord->save();

            //     foreach ($newValues as $column => $newValue) {
            //         $oldValue = $ssp_diagrams->$column;
            //         if($ssp_diagrams->$column != null && $oldValue !== $newValue) {
            //             // Store the previous
            //             $action = $column == 'agn_ict_orgchart' ? 'ICT Organizational Structure Chart' : ($column == 'ssp_ict_orgchart' ? 'Proposed ICT Organizational Structure Chart' : 'Placement ICT Organizational Structure Chart');
            //             AuditTrailLogsModel::create(
            //                 [
            //                     'log_usr_id' => auth()->user()->usr_id,
            //                     'log_ssp_id' => $sspID,
            //                     'log_action' => 'Updated ' . $action,
            //                     'log_module' => 'Strategic Plan / Resource Requirements',
            //                     'log_mod_field' => $column,
            //                     'log_new_value' => $newValue,
            //                     'log_old_value' => $oldValue,
            //                     'log_ssp_revision' => $old_ssp_revision,
            //                 ]
            //             );
            //         }
            //     }
            // }
            if($oldValue != $updatedValue){

                $auditTrail = AuditTrailLogsModel::select('log_old_value')->where('log_mod_field', $table_field)
                ->where('log_ssp_revision', $revNo)
                ->where('log_usr_id', auth()->user()->usr_id)
                ->where('log_ssp_id', $sspID)->first();

                if($auditTrail){
                    // update new value only if old value is not empty
                    if($auditTrail->log_old_value){
                        // update trail log
                        AuditTrailLogsModel::where([
                            'log_usr_id' => auth()->user()->usr_id,
                            'log_ssp_id' => $sspID,
                            'log_ssp_revision' => $revNo,
                            'log_mod_field' => $table_field,
                        ])->update([
                            'log_new_value' => $updatedValue,
                            // 'log_old_value' => $oldValue,
                        ]);
                    }else{
                        // update trail log and set old value only if old value is empty
                        AuditTrailLogsModel::where([
                            'log_usr_id' => auth()->user()->usr_id,
                            'log_ssp_id' => $sspID,
                            'log_ssp_revision' => $revNo,
                            'log_mod_field' => $table_field,
                        ])->update([
                            'log_new_value' => $updatedValue,
                            'log_old_value' => $oldValue,
                        ]);
                    }
                }else{
                    // insert trail log
                    AuditTrailLogsModel::create(
                        [
                            'log_usr_id' => auth()->user()->usr_id,
                            'log_ssp_id' =>  $sspID,
                            'log_action' => 'Updated ' . $mod_field,
                            'log_module' => 'Strategic Plan / Resource Requirements',
                            'log_mod_field' => $table_field,
                            'log_new_value' => $updatedValue,
                            'log_ssp_revision' => $revNo ?? '',
                        ]
                    );

                }
            }
        }else{

            $fieldMappingsForAudit = [
                "prmnt_pos_desc" => 'Permanent Position',
                "prmnt_pos_sg" => 'Permanent Salary Grade',
                "prmnt_pos_personnel" => 'No. of Permanent Personnel',
                "cos_pos_desc" => 'Contractual Position',
                "cos_pos_sg" => 'Contractual Salary Grade',
                "cos_pos_personnel" => 'No. of Contractual Personnel',
                "prmnt_pos_desc2" => 'Permanent Position',
                "prmnt_pos_sg2" => 'Permanent Salary Grade',
                "prmnt_pos_personnel2" => 'No. of Permanent Personnel',
                "cos_pos_desc2" => 'Contractual Position',
                "cos_pos_sg2" => 'Contractual Salary Grade',
                "cos_pos_personnel2" => 'No. of Contractual Personnel',
            ];

            $mod_field = $fieldMappingsForAudit[$field] ?? $field;

            $fieldMappings = [
                "prmnt_pos_desc" => "org_position",
                "prmnt_pos_sg" => "org_sg",
                "prmnt_pos_personnel" => "org_no_personnel",
                "cos_pos_desc" => "org_position",
                "cos_pos_sg" => "org_sg",
                "cos_pos_personnel" => "org_no_personnel",
                "prmnt_pos_desc2" => "org_position",
                "prmnt_pos_sg2" => "org_sg",
                "prmnt_pos_personnel2" => "org_no_personnel",
                "cos_pos_desc2" => "org_position",
                "cos_pos_sg2" => "org_sg",
                "cos_pos_personnel2" => "org_no_personnel",
            ];

            $table_field = $fieldMappings[$field] ?? $field;

            //Save to Draft per altered position - Existing/Proposed Permanent/Contractual Positions
            if ($module === 'exist_prmnt') {

                $updatedValue = $request->updatedValue;
                $exist_permanent_pos = $request->exist_permanent_pos;
                $newFiltered = collect($exist_permanent_pos)->where('prmnt_pos_id', null)->values();

                if($rowID > 0){
                    // check if existing and get old value for updating
                    $existingPosition = ICTOrgStructureDiagram::where('org_ssp_id', $sspID)->where('org_id', $rowID)->first();
                    $oldValue = $existingPosition->$table_field;

                }else{
                    // insert
                    if(count($newFiltered) > 0){
                        foreach ($newFiltered as $exist_prmnt) {
                            if($exist_prmnt['prmnt_pos_id'] == null)
                            if (isset($exist_prmnt['prmnt_pos_desc']) && isset($exist_prmnt['prmnt_pos_sg']) && isset($exist_prmnt['prmnt_pos_personnel'])) {
                                $existingPosition = ICTOrgStructureDiagram::where('org_ssp_id', $sspID)->where('org_id', $exist_prmnt['prmnt_pos_id'])->first();
                                if(!$existingPosition){
                                    $addedRowID = $this->saveNewICTPosition($sspID, 'permanent', $exist_prmnt['prmnt_pos_desc'], $exist_prmnt['prmnt_pos_sg'], $exist_prmnt['prmnt_pos_personnel'], 'existing');
                                }
                            }
                        }

                        // audit trail logs values
                        $module_name = 'Strategic Plan / Resource Requirements / ICT Organizational Stucture';
                        $log_action = 'Added Existing Permanent Position, Salary Grade, and No. of Personnel';

                        // Store the previous
                        AuditTrailLogsModel::create(
                            [
                                'log_usr_id' => auth()->user()->usr_id,
                                'log_ssp_id' => $sspID,
                                'log_action' => $log_action,
                                'log_module' => $module_name,
                                'log_mod_id' => $addedRowID,
                                'log_mod_field' => $column ?? '',
                                'log_new_value' => $newValueInt ?? '',
                                'log_old_value' => $oldValue ?? '',
                                'log_ssp_revision' => $old_ssp_revision,
                            ]
                        );
                    }
                }

            }else if ($module === 'exist_cos') {

                $exist_contractual_pos = $request->exist_contractual_pos;
                $newFiltered = collect($exist_contractual_pos)->where('cos_pos_id', null)->values();

                if($rowID > 0){

                    $existingPosition = ICTOrgStructureDiagram::where('org_ssp_id', $sspID)->where('org_id', $rowID)->first();
                    $oldValue = $existingPosition->$table_field;

                }else{

                    if(count($newFiltered) > 0){
                        foreach ($newFiltered as $exist_cos) {
                            if($exist_cos['cos_pos_id'] == null)
                            if (isset($exist_cos['cos_pos_desc']) && isset($exist_cos['cos_pos_sg']) && isset($exist_cos['cos_pos_personnel'])) {
                                $existingPosition = ICTOrgStructureDiagram::where('org_ssp_id', $sspID)->where('org_id', $exist_cos['cos_pos_id'])->first();
                                if(!$existingPosition){
        $addedRowID = $this->saveNewICTPosition($sspID, 'contractual', $exist_cos['cos_pos_desc'], $exist_cos['cos_pos_sg'], $exist_cos['cos_pos_personnel'], 'existing');
                                }
                            }
                        }

                        // audit trail logs values
                        $module_name = 'Strategic Plan / Resource Requirements / ICT Organizational Stucture';
                        $log_action = 'Added Existing Permanent Position, Salary Grade, and No. of Personnel';

                        // Store the previous
                        AuditTrailLogsModel::create(
                            [
                                'log_usr_id' => auth()->user()->usr_id,
                                'log_ssp_id' => $sspID,
                                'log_action' => $log_action,
                                'log_module' => $module_name,
                                'log_mod_id' => $addedRowID,
                                'log_mod_field' => $column ?? '',
                                'log_new_value' => $newValueInt ?? '',
                                'log_old_value' => $oldValue ?? '',
                                'log_ssp_revision' => $old_ssp_revision,
                            ]
                        );
                    }
                }

            }else if ($module === 'prop_prmnt') {

                $prop_permanent_pos = $request->prop_permanent_pos;
                $newFiltered = collect($prop_permanent_pos)->where('prmnt_pos_id2', null)->values();

                if($rowID > 0){
                    // check if existing and get old value for updating
                    $existingPosition = ICTOrgStructureDiagram::where('org_ssp_id', $sspID)->where('org_id', $rowID)->first();
                    $oldValue = $existingPosition->$table_field;

                }else{

                    if(count($newFiltered) > 0){
                        foreach ($newFiltered as $prop_prmnt) {
                            if (isset($prop_prmnt['prmnt_pos_desc2']) && isset($prop_prmnt['prmnt_pos_sg2']) && isset($prop_prmnt['prmnt_pos_personnel2'])) {
                                $existingPosition = ICTOrgStructureDiagram::where('org_ssp_id', $sspID)->where('org_id', $prop_prmnt['prmnt_pos_id2'])->first();
                                if(!$existingPosition){
                                    $addedRowID = $this->saveNewICTPosition($sspID, 'permanent', $prop_prmnt['prmnt_pos_desc2'], $prop_prmnt['prmnt_pos_sg2'], $prop_prmnt['prmnt_pos_personnel2'], 'proposed');
                                }
                            }
                        }

                        // audit trail logs values
                        $module_name = 'Strategic Plan / Resource Requirements / ICT Organizational Stucture';
                        $log_action = 'Added Proposed Permanent Position, Salary Grade, and No. of Personnel';

                        // Store the previous
                        AuditTrailLogsModel::create(
                            [
                                'log_usr_id' => auth()->user()->usr_id,
                                'log_ssp_id' => $sspID,
                                'log_action' => $log_action,
                                'log_module' => $module_name,
                                'log_mod_id' => $addedRowID,
                                'log_mod_field' => $column ?? '',
                                'log_new_value' => $newValueInt ?? '',
                                'log_old_value' => $oldValue ?? '',
                                'log_ssp_revision' => $old_ssp_revision,
                            ]
                        );
                    }
                }

            }else {

                $prop_contractual_pos = $request->prop_contractual_pos;
                $newFiltered = collect($prop_contractual_pos)->where('cos_pos_id2', null)->values();

                if($rowID > 0){
                    // check if existing and get old value for updating
                    $existingPosition = ICTOrgStructureDiagram::where('org_ssp_id', $sspID)->where('org_id', $rowID)->first();
                    $oldValue = $existingPosition->$table_field;

                }else{

                    if(count($newFiltered) > 0){
                        foreach ($newFiltered as $prop_cos) {
                            if (isset($prop_cos['cos_pos_desc2']) && isset($prop_cos['cos_pos_sg2']) && isset($prop_cos['cos_pos_personnel2'])) {
                                $existingPosition = ICTOrgStructureDiagram::where('org_ssp_id', $sspID)->where('org_id', $prop_cos['cos_pos_id2'])->first();
                                if(!$existingPosition){
                                    $addedRowID = $this->saveNewICTPosition($sspID, 'contractual', $prop_cos['cos_pos_desc2'], $prop_cos['cos_pos_sg2'], $prop_cos['cos_pos_personnel2'], 'proposed');
                                }
                            }
                        }

                        // audit trail logs values
                        $module_name = 'Strategic Plan / Resource Requirements / ICT Organizational Stucture';
                        $log_action = 'Added Proposed Contractual Position, Salary Grade, and No. of Personnel';

                        // Store the previous
                        AuditTrailLogsModel::create(
                            [
                                'log_usr_id' => auth()->user()->usr_id,
                                'log_ssp_id' => $sspID,
                                'log_action' => $log_action,
                                'log_module' => $module_name,
                                'log_mod_id' => $addedRowID,
                                'log_mod_field' => $column ?? '',
                                'log_new_value' => $newValueInt ?? '',
                                'log_old_value' => $oldValue ?? '',
                                'log_ssp_revision' => $old_ssp_revision,
                            ]
                        );
                    }
                }
            }

            if($rowID > 0 && $existingPosition->$table_field != $updatedValue){

                // audit trail logs values
                $module_name = 'Strategic Plan / Resource Requirements / ICT Organizational Stucture';

                $auditTrail = AuditTrailLogsModel::select('log_old_value')->where('log_mod_field', $table_field)
                ->where('log_ssp_revision', $revNo)
                ->where('log_usr_id', auth()->user()->usr_id)
                ->where('log_mod_id', $rowID)
                ->where('log_ssp_id', $sspID)->first();

                if($auditTrail){
                    // update new value only if old value is not empty
                    if($auditTrail->log_old_value){
                        // update trail log
                        AuditTrailLogsModel::where([
                            'log_usr_id' => auth()->user()->usr_id,
                            'log_ssp_id' => $sspID,
                            'log_ssp_revision' => $revNo,
                            'log_mod_field' => $table_field,
                            'log_mod_id' => $rowID
                        ])->update([
                            'log_new_value' => $updatedValue,
                        ]);

                    }else{
                        // update trail log and set old value only if old value is empty
                        AuditTrailLogsModel::where([
                            'log_usr_id' => auth()->user()->usr_id,
                            'log_ssp_id' => $sspID,
                            'log_ssp_revision' => $revNo,
                            'log_mod_field' => $table_field,
                            'log_mod_id' => $rowID
                        ])->update([
                            'log_new_value' => $updatedValue,
                            'log_old_value' => $oldValue,
                        ]);
                    }
                }else{
                    // insert trail log
                    AuditTrailLogsModel::create(
                        [
                            'log_usr_id' => auth()->user()->usr_id,
                            'log_ssp_id' =>  $sspID,
                            'log_action' => 'Updated ' . $mod_field,
                            'log_module' => $module_name,
                            'log_mod_id' => $rowID,
                            'log_mod_field' => $table_field,
                            'log_new_value' => $updatedValue,
                            'log_ssp_revision' => $revNo ?? '',
                        ]
                    );

                }
// Add this at the end of the saveAsDraftResReqs method, before the return statement
if($sspID > 0) {
    // Update or create status record
    $existingStatus = ISPStatusModel::where('sts_agn_id', $agencyID)
        ->where('sts_ssp_id', $sspID)
        ->orderBy('sts_time', 'desc')
        ->first();
    
    if ($existingStatus && $existingStatus->sts_stage != 1) {
        // Create new status entry if current status is not draft
        ISPStatusModel::create([
            'sts_agn_id' => $agencyID,
            'sts_ssp_id' => $sspID,
            'sts_time' => date('Y-m-d H:i:s'),
            'sts_stage' => 1, // Set to draft
            'sts_remarks' => '',
            'sts_usr_id' => auth()->user()->usr_id,
        ]);
    } elseif (!$existingStatus) {
        // Create first status entry
        ISPStatusModel::create([
            'sts_agn_id' => $agencyID,
            'sts_ssp_id' => $sspID,
            'sts_time' => date('Y-m-d H:i:s'),
            'sts_stage' => 1,
            'sts_remarks' => '',
            'sts_usr_id' => auth()->user()->usr_id,
        ]);
    }
}
                // Update position
                ICTOrgStructureDiagram::where('org_id', $rowID)
                ->update([$table_field => $updatedValue]);

            }
        }

        $updatedField = [
            $autosave_field => "Successfully saved as draft as of: " . Carbon::now()->format('M d, Y | h:i A'),
        ];

        return response()->json(['updatedField' => $updatedField, 'sspID' => $sspID ,'addedRowID' => $addedRowID]);
    }

    public function saveNewICTPosition($sspID, $pos_type, $pos_desc, $pos_sg, $pos_personnel, $pos_chart){

        $orgStructure = ICTOrgStructureDiagram::create([
            'org_ssp_id' => $sspID,
            'org_pos_type' => $pos_type,
            'org_position' => $pos_desc,
            'org_sg' => $pos_sg,
            'org_no_personnel' => $pos_personnel,
            'org_chart_type' => $pos_chart,
        ]);

        $lastInsertedId = $orgStructure->org_id; // Get the last inserted ID

        return $lastInsertedId;
    }
}
