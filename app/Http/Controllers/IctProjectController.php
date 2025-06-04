<?php
namespace App\Http\Controllers;

use Exception;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;

use App\Http\Controllers\UserLogsController;
use App\Http\Controllers\AgencyProfileController;
use App\Models\AuditTrailLogsModel;
use App\Models\LibraryICTItemGroupsModel;
use App\Models\LibraryICTItemsModel;
use App\Models\EquipmentDistributionModel;
use App\Models\LibraryOffices;
use App\Models\AgencyProfileModel;
use App\Models\LibraryICTCategory;
use App\Models\PmfModel;
use App\Models\ICTProjectsModel;
use App\Models\HumanResourceModel;
use App\Models\ICTEquipmentServices;
use App\Models\ProjectOvisModel;
use App\Models\RevisionHistoryModel;
use App\Models\ISPStatusModel;
use Illuminate\Support\Facades\DB;

class IctProjectController extends Controller
{
    # Save ICT Project Entries
    public function saveICTProject(Request $request, UserLogsController $log)
    {
        $messages = [
            'required' => 'This field is required.',
            'ict_proj_name.unique' => 'Name / Title of ICT Project already exists.',
            'ict_yr_from.before_or_equal' => 'Start Year should be earlier than or equal to End Year.',
            'ict_yr_to.after_or_equal' => 'End Year should be later than or equal to Start Year.',
        ];

        // Define common validation rules
        $commonRules = [
            'ict_proj_name' => 'required',
            'ict_yr_from' => 'required|before_or_equal:ict_yr_to',
            'ict_yr_to' => 'required|after_or_equal:ict_yr_from',
            'ict_objectives' => 'required',
            'ict_deliverables' => [
                'required',
                function ($attribute, $value, $fail) {
                    if (preg_match('/^\s*•\s*$/', $value)) {
                        $fail('This field is required.');
                    }
                }
            ],
        ];
        //Check validation for Existing record
        if ($request->ict_proj_id == 0) {
            $commonRules['ict_proj_name'] .= '|unique:tblict_projects,prj_name';
        }
        // Additional rules for ict_project == Cross Agency
        $additionalRules = $request->ict_project == 3 ? [
            'ict_lead_agency' => 'required',
            'ict_imp_agencies' => 'required',
        ] : [];

        // Merge common rules and additional rules
        $rules = array_merge($commonRules, $additionalRules);
        // Create validator instance
        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->fails()) {
            return response()->json(['status' => 'validation', 'errors' => $validator->errors()]);
        }
        // Access request data
        $data = $request->all();
        $deliverable = isset($data['ict_deliverables']) && !preg_match('/^\s*•\s*$/', $data['ict_deliverables']) ? $data['ict_deliverables'] : '';
        // $agencyID = auth()->user()->usr_agn_id;
        $agencyID =  $data['agencyID'] > 0 ? $data['agencyID'] : auth()->user()->usr_agn_id;
        if (auth()->user()->usr_id) {
            //Check if affiliated agency of the user is existing or not
            if(AgencyProfileModel::where('agn_id',  $agencyID)->count() > 0){
                //Check previous version/s
                $proj_category = $data['ict_project'] == 1 ? 'Internal' :
                    ($data['ict_project'] == 2 ? 'GIA' :
                    ($data['ict_project'] == 3 ? 'Cross-Agency' : 'GAA'));
                $checkIfExist = HumanResourceModel::where('ssp_agn_id',  $agencyID)->whereBetween('ssp_date', [$data['ict_yr_from'].'-01-01', $data['ict_yr_to'].'-12-31'])->orderBy('ssp_date', 'DESC')->first();
                if($checkIfExist){
                    $check_status = new AgencyProfileController();
                    $getLastStatus = $check_status->cnt_status($checkIfExist->ssp_id);
                    $sts_stat = $getLastStatus;
                    $getAlteredData = AuditTrailLogsModel::where('log_ssp_id', $checkIfExist->ssp_id)->orderBy('log_ssp_revision', 'DESC')->first();
                    $old_ssp_revision = $getAlteredData->log_ssp_revision;
                    // if(strpos($checkIfExist->ssp_revision, '-curr')){
                    //     $old_ssp_revision = substr($checkIfExist->ssp_revision, 0, -5);
                    // }else{
                    //     $old_ssp_revision =  $getAlteredData && $getAlteredData->log_ssp_revision > 0 ? $getAlteredData->log_ssp_revision + 1 : 1;
                    // }
                    $newValues = [];
                    if($getLastStatus === 3){
                        $newValues += [
                            'prj_agn_id' => $agencyID,
                            'prj_name' => $data['ict_proj_name'],
                            'prj_objectives' => $data['ict_objectives'],
                            'prj_yr_start' => $data['ict_yr_from'],
                            'prj_yr_end' => $data['ict_yr_to'],
                            'prj_deliverables' => $deliverable,
                            'prj_category' => $data['ict_project'],
                        ];
                        if($data['ict_project'] == 3){
                            $newValues += [
                                'prj_lead_agn_id' => $data['ict_lead_agency'],
                                'prj_implmnt_agncy' => $data['ict_imp_agencies'],
                            ];
                        }
                        // Array to hold altered data
                        $existingRecord = ICTProjectsModel::find($data['ict_proj_id']);
                        // Array to hold altered data
                        $alteredData = [];

                        if($existingRecord){
                            // Compare existing values with new values
                            foreach ($newValues as $column => $newValue) {
                                $newValueInt = is_numeric($newValue) ? intval($newValue) : $newValue;
                                $oldValue = is_numeric($existingRecord->$column) ? intval($existingRecord->$column) : $existingRecord->$column;
                                if ($existingRecord->$column != null && $oldValue !== $newValueInt) {
                                    // Store the previous
                                    $alteredData[] = [
                                        'ssp_id' => $checkIfExist->ssp_id,
                                        'action' => 'Updated ' . $proj_category . ' ICT Project',
                                        'module' => 'Strategic Plan / ICT Projects',
                                        // 'module' => $proj_category . ' ICT Project',
                                        'mod_field' => $column,
                                        'mod_id' => $data['ict_proj_id'],
                                        'old_value' => $oldValue,
                                        'new_value' => $newValueInt,
                                        'log_ssp_revision' => $old_ssp_revision
                                    ];
                                }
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
                                        'log_mod_id' => $change['mod_id'],
                                        'log_new_value' => $change['new_value'],
                                        'log_old_value' => $change['old_value'],
                                        'log_ssp_revision' => $change['log_ssp_revision'],
                                    ]
                                );
                            }
                        }
                    }
                }
                //Save or update ICT project data
                $ict_project = ICTProjectsModel::updateOrCreate(
                    ['prj_id' => $data['ict_proj_id']],
                    [
                        'prj_agn_id' => $agencyID,
                        'prj_name' => $data['ict_proj_name'],
                        'prj_objectives' => $data['ict_objectives'],
                        'prj_yr_start' => $data['ict_yr_from'],
                        'prj_yr_end' => $data['ict_yr_to'],
                        'prj_deliverables' => $deliverable,
                        'prj_category' => $data['ict_project'],
                        'prj_lead_agn_id' => 0,
                        'prj_implmnt_agncy' => '',
                    ]
                );
                //Set ranking
                //$get_rank = ICTProjectsModel::where()->first;
                if($data['ict_proj_id'] == 0){
                    // Calculate rank for new project within this agency
                    $ict_project->prj_rank = ICTProjectsModel::calculateRank($data['ict_project'], $agencyID);
                    $ict_project->save();
                    // Update ranks for all projects in this category and agency
                    ICTProjectsModel::updateRanks($data['ict_project'], $agencyID);
                    //Save New Added Logs
                    AuditTrailLogsModel::create(
                        [
                            'log_usr_id' => auth()->user()->usr_id,
                            'log_ssp_id' => $checkIfExist ? $checkIfExist->ssp_id : 0,
                            'log_action' => 'Added <b>' . $proj_category . ' ICT Project</b> with Project name: <b>'. $ict_project->prj_name . '</b>, for Cycle Year: <b>' . $ict_project->prj_yr_start . '-'. $ict_project->prj_yr_end.'</b>' ,
                            // 'log_module' => $proj_category . ' ICT Project',
                            'log_module' => 'Strategic Plan / ICT Projects',
                            'log_mod_id' => $ict_project->prj_id,
                            'log_ssp_revision' => $old_ssp_revision ?? 0
                        ]
                    );
                }
                //Update Lead agencies for Cross agency ICT Project
                if($data['ict_project'] == 3){
                    ICTProjectsModel::where('prj_id', '=', $ict_project->prj_id)
                    ->update(
                        [
                            'prj_lead_agn_id' => $data['ict_lead_agency'],
                            'prj_implmnt_agncy' => $data['ict_imp_agencies'],
                        ]
                    );
                }
                //Save or update status of submission
                ISPStatusModel::create(
                    [
                        'sts_agn_id' => $agencyID,
                        'sts_ssp_id' => 0,
                        'sts_time' => date('Y-m-d H:i:s'),
                        'sts_stage' =>  $sts_stat ?? 1,
                        'sts_remarks' => '',
                        'sts_usr_id' => auth()->user()->usr_id,
                    ]
                );

                return response()->json(['status' => 'success', 'data' => null]);
            }else{
                return response()->json(['status' => 'invalid', 'error' => "Please contact System Administrator or update your affiliated Agency instead."]);
            }
        }
    }

    //Get List of ICT Projects
    public function getICTProjects($start, $end, $agencyID)
    {
        try {
            $agencyID = $agencyID > 0 ? $agencyID : auth()->user()->usr_agn_id;
            //$query = ICTProjectsModel::orderBy('prj_category', 'ASC')->orderBy('prj_rank', 'ASC');
            $query = ICTProjectsModel::orderByRaw(
                'CASE
                    WHEN prj_rank IS NOT NULL THEN 0
                    ELSE 1
                END'
            )
            ->orderBy('prj_rank', 'ASC')
            ->orderBy('prj_id', 'ASC');

            if($start > 0 && $end > 0){
                //Query to select rows where year_column is between min and max years
                $query = $query->where('prj_yr_start', '<=', $end)
                ->where('prj_yr_end', '>=', $start);
            }
            $query = $query->where('prj_agn_id', $agencyID);

            $query =  $query->get();
            $check_status = new AgencyProfileController();
            $ssp_rec = DB::table('tblissps')->select('ssp_id')->where('ssp_agn_id', $agencyID)->whereBetween('ssp_date', [$start . '-01-01', $end . '-12-31'])->orderBy('ssp_date', 'DESC')->first();
            return (!$ssp_rec && auth()->user()->usr_level != 3) || ($ssp_rec && $check_status->check_access($check_status->cnt_status($ssp_rec->ssp_id))) ? [] : $query;

        }catch (\Exception $e) {
            // Display the error message
            return $e->getMessage();
        }
    }
    //Get List of Resource Requirements
    public function getResourceReqsList()
    {
        $query = PmfModel::orderBy('hierarchy_targeted', 'asc')->get();
        return $query;
    }

    //Get PMF List
    public function getPMFList()
    {
        $query = PmfModel::orderBy('hierarchy_targeted', 'asc')->get();
        return $query;
    }

    //Get ICT project details
    public function getInfoProj($id)
    {
        $get_proj = ICTProjectsModel::where('prj_id', $id)->get();

        return response()->json($get_proj);
    }

    //Delete ICT project Record
    public function deleteICTProject($id, $type){
        try{
            if($type == 'ict_proj'){
                ICTProjectsModel::where('prj_id', $id)->delete();
            }else{
                // DatabaseRequiredModel::where('db_id', $id)->delete();
            }

            return response()->json(['success' => true]);
        }catch (Exception $e) {
            // Rollback database changes
            DB::rollBack();

            return response()->json(['status' => 'failed', 'error' =>  "An error occured. ".$e->getMessage()]);
        }
    }

    //Resource Requirements Functions...
    //Save Resource Requirements
    public function storeResourceReq(Request $request, UserLogsController $log){
        $messages = [
            'required' => 'This field is required.',
            'units.*.rr_prop_unit.gt' => 'Number of units must be greater than 0.',
            // 'units.*.rr_prop_cost.gt' => 'Cost must be greater than 0.',
        ];

        $validator = Validator::make($request->all(), [
            'rr_ict_item' => 'required',
            'rr_allot_class' => 'required',
            'rr_office' => 'required',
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
        $check_if_existing = ICTEquipmentServices::where('ict_prj_id', $request->rr_proj_id)
            ->where('ict_itm_id',$request->rr_ict_item)
            ->where('ict_aclass',$request->rr_allot_class)
            ->where('ict_category',$request->rr_proj_cat)
            ->where('ict_ofc_id',$request->rr_office)
            ->where('ict_agn_id',$agencyID);

        if($request->rr_id > 0){
            $check_if_existing =  $check_if_existing->where('ict_id', '!=', $request->rr_id);
        }

        $check_if_existing =  $check_if_existing->exists();

        if($check_if_existing){
            $validator->errors()->add("ict_exist", "ICT Item already exists in the office allotment class.");
            return response()->json(['status' => 'validation', 'errors' => $validator->errors()]);
        }

        if ($validator->fails()) {
            return response()->json(['status' => 'validation', 'errors' => $validator->errors()]);
        }
        $units = $request->units;
        $proj_category = $request->rr_proj_cat == 1 ? 'Internal' :
                    ($request->rr_proj_cat == 2 ? 'GIA' :
                    ($request->rr_proj_cat == 3 ? 'Cross-Agency' : 'GAA'));
        //Check if the record is existing
        if($request->rr_proj_id > 0){
            $getProjectRec = ICTProjectsModel::find($request->rr_proj_id);
            $proj_name = $getProjectRec ? $getProjectRec->prj_name : '';
            $checkIfExist = HumanResourceModel::where('ssp_agn_id',  $agencyID)->whereBetween('ssp_date', [$getProjectRec->prj_yr_start.'-01-01', $getProjectRec->prj_yr_end.'-12-31'])->orderBy('ssp_date', 'DESC')->first();
            if($checkIfExist){
                $check_status = new AgencyProfileController();
                $getLastStatus = $check_status->cnt_status($checkIfExist->ssp_id);
                $sts_stat = $getLastStatus;
                $getAlteredData = AuditTrailLogsModel::where('log_ssp_id', $checkIfExist->ssp_id)->orderBy('log_ssp_revision', 'DESC')->first();

                $old_ssp_revision = $getAlteredData->log_ssp_revision;

                // if(strpos($checkIfExist->ssp_revision, '-curr')){
                //     $old_ssp_revision = substr($checkIfExist->ssp_revision, 0, -5);
                // }else{
                //     $old_ssp_revision =  $getAlteredData && $getAlteredData->log_ssp_revision > 0 ? $getAlteredData->log_ssp_revision + 1 : 1;
                // }

                $newValues = [];
                $alteredData = [];
                $previousRecord = [];
                if($getLastStatus === 3){
                    //Save new values of Resource requirements
                    $newValues += [
                        'ict_itm_id' => $request->rr_ict_item,
                        'ict_aclass' => $request->rr_allot_class,
                        'ict_ofc_id' => $request->rr_office,
                        'ict_category' => $request->rr_proj_cat,
                    ];
                    // Array to hold altered data
                    $existingRecord = ICTEquipmentServices::where('ict_id',$request->rr_id)->first();
                    $previousRecord = $existingRecord ? $existingRecord->toArray() : [];

                    if($previousRecord){
                        foreach ($newValues as $column => $newValue) {
                            $newValueInt = is_numeric($newValue) ? intval($newValue) : $newValue;
                            $oldValue = is_numeric($previousRecord[$column]) ? intval($previousRecord[$column]) : $previousRecord[$column];
                            if (isset($previousRecord[$column]) && $previousRecord[$column] != null && $oldValue !== $newValueInt) {
                                // Store the previous
                                $alteredData[] = [
                                    'ssp_id' => $checkIfExist->ssp_id,
                                    'action' => 'Updated ' . $proj_category . ' Resources',
                                    // 'module' => $proj_category . ' Resources',
                                    'module' => 'Strategic Plan / ICT Projects / ' . $proj_category . ' Resources / Resource Requirements',
                                    'mod_field' => $column,
                                    'mod_id' => $request->rr_id,
                                    'old_value' => $oldValue,
                                    'new_value' => $newValueInt,
                                    'ssp_revision' => $old_ssp_revision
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

                            // Find the corresponding record in the existing data based on dst_year and dst_ict_id
                            $matchingOldDst = null;
                            $existingDistributions = EquipmentDistributionModel::where('dst_ict_id', $request->rr_id)->get();
                            foreach ($existingDistributions as $oldDst) {
                                if (isset($oldDst['dst_year']) && isset($oldDst['dst_ict_id'])
                                    && $oldDst['dst_year'] == $year
                                    && $oldDst['dst_ict_id'] == $request->rr_id) {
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
                                        'ssp_id' => $checkIfExist->ssp_id,
                                        'action' => 'Updated ' . $proj_category . ' Resources',
                                        // 'module' => $proj_category . ' Resources',
                                        'module' => 'Strategic Plan / ICT Projects',
                                        'mod_field' => 'dst_qty',
                                        'mod_id' => $request->rr_id,
                                        'old_value' => $oldQty,
                                        'new_value' => $newQty,
                                        'ssp_revision' => $old_ssp_revision,
                                    ];
                                }
                            } else {
                                // If no matching old record for this year and res_id, it's a new entry
                                $alteredData[] = [
                                    'ssp_id' => $checkIfExist->ssp_id,
                                    // 'action' => 'Added New ICT item under Project:<b>' . $proj_name . '</b> for year: <b>'. $year . '</b> with quantity: <b>'. $newQty .'</b> and cost: <b>₱'. number_format($cost, 2, '.', ',').'</b>',
                                    'action' => 'Added New ICT item under Project:<b>' . $proj_name . '</b> for year: <b>'. $year . '</b> with quantity: <b>'. $newQty .'</b> and cost: <b>₱'. $cost.'</b>',
                                    'module' => $proj_category . ' Resources',
                                    'mod_field' => 'dst_qty',
                                    'mod_id' => $request->rr_id,
                                    'ssp_revision' => $old_ssp_revision,
                                ];
                            }
                        } else {
                            // Handle case where dst_year or dst_qty is missing in the new data
                        Log::error("Missing dst_year or dst_qty in new data", ['data' => $newDst]);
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
                                    'log_ssp_revision' => $change['ssp_revision'],
                                ]
                            );
                        }
                    }
                }
            }
        }
        //Save or update Resource requirement data
        $post = ICTEquipmentServices::updateOrCreate(
            ['ict_id' => $request->rr_id],
            [
                'ict_prj_id' => $request->rr_proj_id,
                'ict_itm_id' => $request->rr_ict_item,
                'ict_aclass' => $request->rr_allot_class,
                'ict_ofc_id' => $request->rr_office,
                'ict_category' => $request->rr_proj_cat,
                'ict_agn_id' => $agencyID,
                'ict_name' => $request->rr_item_name,
            ]
        );
        $lastInsertedId = $post->ict_id;
        // Find the record by its ID
        if($request->rr_id > 0){
            $unit = EquipmentDistributionModel::where('dst_ict_id',$request->rr_id);
            $unit->delete();
        }else{
            // //Save New Added Logs
            $itm_class = ($request->rr_allot_class == 1) ? 'A. Capital Outlay' : 'B. Maintenance and Other Operating Expenses';
            AuditTrailLogsModel::create(
                [
                    'log_usr_id' => auth()->user()->usr_id,
                    'log_ssp_id' => $checkIfExist ? $checkIfExist->ssp_id : 0,
                    'log_action' => 'Added ICT equipment service under Item class:<b>' . $itm_class . '</b> for ' .$proj_category.' ICT Project: <b>' . $proj_name . '</b> with ICT Name: <b>' . $post->ict_name . '</b',
                    // 'log_module' => $proj_category . ' Resources',
                    'log_module' => 'Strategic Plan / ICT Projects / ' . $proj_category . ' Resources / Resource Requirements',
                    'log_mod_id' => $lastInsertedId,
                    'log_ssp_revision' => $old_ssp_revision ?? 0
                ]
            );
        }
        foreach($units as $row){
            $unit = new EquipmentDistributionModel();
            $unit->dst_ict_id = $lastInsertedId;
            $unit->dst_year = $row['rr_prop_year'];
            $unit->dst_qty = $row['rr_prop_unit'];
            $unit->dst_cost = preg_replace('/[^\d.]/', '', $row['rr_prop_cost']);
            $unit->save();
        }

        //Save or update status of submission
        ISPStatusModel::create(
            [
                'sts_agn_id' => $agencyID,
                'sts_ssp_id' => $checkIfExist->ssp_id ?? 0,
                'sts_time' => date('Y-m-d H:i:s'),
                'sts_stage' =>  $sts_stat ?? 1,
                'sts_remarks' => '',
                'sts_usr_id' => auth()->user()->usr_id,
            ]
        );
    }

    // Function to get duplicate indices
    private function getDuplicateIndices(array $values)
    {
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

    //Get ICT Items
    public function getGroupedIctItems(){
        //ICT items only
        $ictItems = LibraryICTItemsModel::orderBy('itm_name', 'asc')->get();
        return response()->json($ictItems);
    }

    //Get project duration for add resource requirements
    public function getProjectDuration(int $id){
        $result = ICTProjectsModel::where('prj_id',$id)->get();

        return response()->json($result);
    }

    //Get project resources
    public function getProjectResources(int $id, string $search = null, int $classID, int $catID, $revision_no = null, int $ictCategoryID){
        $proj_category = $ictCategoryID == 1 ? 'Internal' :
                    ($ictCategoryID == 2 ? 'GIA' :
                    ($ictCategoryID == 3 ? 'Cross-Agency' : 'GAA'));
        $section = 'Strategic Plan / ICT Projects / ' . $proj_category . ' Resources / Resource Requirements';

        //Get details based on project id
        $proj_data = ICTProjectsModel::where('prj_id',$id)->first();

        //Get SSP ID
        $ssp_rec = DB::table('tblissps')->select('ssp_id','ssp_revision')->where('ssp_agn_id', $proj_data->prj_agn_id)->whereBetween('ssp_date', [$proj_data->prj_yr_start . '-01-01', $proj_data->prj_yr_end . '-12-31'])->orderBy('ssp_date', 'DESC')->first();

        //Get current ISSP version if any
        $currentVersion = isset($ssp_rec->ssp_revision) ? intval(substr($ssp_rec->ssp_revision, 0, -5)) : null;
        //original data
        if(($revision_no === '') || ($revision_no >= 0 && $currentVersion == $revision_no)){
            $resources = ICTEquipmentServices::select('ict_id as res_id','prj_yr_start as start','prj_yr_end as end','ict_aclass as allot','itm_name as ict_item','cat_name as ict_group','ofc_code as office')
            ->join('tblict_projects', 'ict_prj_id', '=', 'prj_id')
            ->join('tblobject_items', 'ict_itm_id', '=', 'itm_id')
            ->join('tbl_library_item_category', 'itm_cat_id', '=', 'cat_id')
            ->join('tbldost_agency_offices', 'ict_ofc_id', '=', 'ofc_id');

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
                          ->orWhere('cat_name', 'LIKE', '%' . $search . '%')
                          ->orWhere('ict_aclass', 'LIKE', $allot)
                          ->orWhere('ict_name', 'LIKE', '%' . $search . '%');
                });
            }
            //filter by allotment class
            if($classID > 0){
                $resources = $resources->where('ict_aclass', $classID);
            }

            //filter by item category
            if($catID > 0){
                $resources = $resources->where('itm_cat_id', $catID);
            }

            $resources = $resources->where('ict_prj_id', $id)
            ->orderBy('ict_aclass', 'asc')
            ->orderBy('cat_name', 'asc')
            ->orderBy('ict_name', 'asc')
            ->orderBy('ofc_code', 'asc')
            ->get();
        }else{
            // Step 1: Get ict_ids that were changed in this revision
            $changedIctIds = AuditTrailLogsModel::where('log_ssp_id', $ssp_rec->ssp_id)
            ->where('log_ssp_revision', $revision_no)
            ->where('log_module', $section)
            ->whereIn('log_mod_field', [
                'ict_aclass',
                'ict_name',
                'ict_itm_id',
                'ict_ofc_id',
                'ict_prj_id',
                'ict_yr_start',
                'ict_yr_end'
            ])
            ->pluck('log_mod_id') // returns ict_ids
            ->unique()
            ->toArray();

            // Step 2: Load all ICT resources under this project ID (not only changed ones)
            $resources = ICTEquipmentServices::select(
                'ict_id as res_id',
                'ict_itm_id',
                'prj_yr_start as start',
                'prj_yr_end as end',
                'ict_aclass as allot',
                'ict_name as ict_item',
                'cat_name as ict_group',
                'ofc_code as office'
            )
            ->join('tblict_projects', 'ict_prj_id', '=', 'prj_id')
            ->join('tblobject_items', 'ict_itm_id', '=', 'itm_id')
            ->join('tbl_library_item_category', 'itm_cat_id', '=', 'cat_id')
            ->join('tbldost_agency_offices', 'ict_ofc_id', '=', 'ofc_id')
            ->where('ict_prj_id', $id); // <- fetch ALL ICTs under this project

            // Optional filters
            if ($classID > 0) {
                $resources->where('ict_aclass', $classID);
            }
            if ($catID > 0) {
                $resources->where('itm_cat_id', $catID);
            }

            // Execute query
            $resources = $resources
                ->orderBy('ict_aclass', 'asc')
                ->orderBy('cat_name', 'asc')
                ->orderBy('ict_name', 'asc')
                ->orderBy('ofc_code', 'asc')
                ->get();

            // Step 3: Get logs and group by ict_id (log_mod_id)
            $logs = AuditTrailLogsModel::where('log_ssp_id', $ssp_rec->ssp_id)
                ->where('log_module', $section)
                ->where('log_ssp_revision', $revision_no)
                ->whereIn('log_mod_field', [
                    'ict_aclass',
                    'ict_name',
                    'ict_itm_id',
                    'ict_ofc_id',
                    'ict_yr_start',
                    'ict_yr_end'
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
                            case 'ict_itm_id':
                                $item = DB::table('tblobject_items')->where('itm_id', $value)->first();
                                $project->ict_item = $item ? $item->itm_name : $project->ict_item; // fallback to original
                                break;
                            case 'ict_ofc_id':
                                $office = DB::table('tbldost_agency_offices')->where('ofc_id', $value)->first();
                                if ($office) $project->office = $office->ofc_code;
                                break;
                            case 'ict_aclass':
                                $project->allot = $value;
                                break;
                            case 'ict_name':
                                $project->ict_item = $value;
                                break;
                            case 'ict_yr_start':
                                $project->start = $value;
                                break;
                            case 'ict_yr_end':
                                $project->end = $value;
                                break;
                        }
                    }
                }
                return $project;
            });

            // ✅ Search filter
            $search = ($search === 'null' || $search === null || $search === '') ? null : $search;
            // ✅ Apply search after override
            if (!is_null($search)) {
                $allotClassArray = ['A. Capital Outlay', 'B. Maintenance and Other Operating Expenses'];
                $allotIndex = collect($allotClassArray)->search(fn($item) => stripos($item, $search) !== false);
                $allotMatch = $allotIndex !== false ? $allotIndex + 1 : null;

                $resources = $resources->filter(function ($project) use ($search, $allotMatch) {
                    return str_contains(strtolower($project->office), strtolower($search)) ||
                        str_contains(strtolower($project->ict_group), strtolower($search)) ||
                        ($allotMatch && $project->allot == $allotMatch) ||
                        str_contains(strtolower($project->ict_item), strtolower($search));
                })->values(); // reset keys
            }
        }

        //Displaying the data to the table
        $nestedArray = [];

        foreach ($resources as $row) {
            $category = ($row['allot'] == 1) ? 'A. Capital Outlay' : 'B. Maintenance and Other Operating Expenses';
            $subCategory = $row['ict_group'];
            $item = $row['ict_item'];
            $office = [
                'item' => $row['ict_item'],
                'office' => $row['office'],
                'res_id' => $row['res_id'],
                'start' => $row['start'],
                'end' => $row['end'],
                'units' => EquipmentDistributionModel::where('dst_ict_id', $row['res_id'])->orderBy('dst_year', 'asc')->get(),
                'years' => $this->getYears($id, $row['res_id']),
            ];

            // Ensure the main category exists
            if (!isset($nestedArray[$category])) {
                $nestedArray[$category] = [];
            }

            // Ensure the sub-category exists
            if (!isset($nestedArray[$category][$subCategory])) {
                // $nestedArray[$category][$subCategory] = $item;
                $nestedArray[$category][$subCategory] = [];
            }

            // Ensure the item exists and initialize as array if not exists
            if (!isset($nestedArray[$category][$subCategory][$item])) {
                $nestedArray[$category][$subCategory][$item] = [];
            }

            // // Add the department to the item
            $nestedArray[$category][$subCategory][$item][] = $office;
        }

        return response()->json($nestedArray);
    }

    public function getYears(int $projID, int $resourceID){
        //get project duration
        $duration = ICTProjectsModel::where('prj_id',$projID)->first();
        $startYear = $duration->prj_yr_start;
        $endYear = $duration->prj_yr_end;

        // Fetch data from database for the specified range of years
        $data = EquipmentDistributionModel::where('dst_ict_id', $resourceID)->whereBetween('dst_year', [$startYear, $endYear])
        ->orderBy('dst_year')
        ->get();

        $yearsWithValues = $data->keyBy('dst_year')->map(function ($item) {
            return [
                'year' => $item->dst_year,   // Assuming dst_qty represents the value
                'value' => $item->dst_qty,   // Assuming dst_qty represents the value
                'cost' => $item->dst_cost    // Assuming dst_cost represents the cost
            ];
        })->toArray();
        // Create an array containing all years within the range
        $allYears = range($startYear, $endYear);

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
    public function getICTtotal(int $id, string $search = null){
        //get project duration
        $data = ICTProjectsModel::where('prj_id', $id)->first();
        $startYear = $data->prj_yr_start;
        $endYear = $data->prj_yr_end;

        $years = range($startYear, $endYear);

        $coTotal = EquipmentDistributionModel::selectRaw('dst_year, SUM(dst_cost) as total')
        ->join('tblict_equipment_services', 'dst_ict_id','=','ict_id')
        ->join('tblobject_items', 'ict_itm_id', '=', 'itm_id')
        ->join('tbl_library_item_category', 'itm_cat_id', '=', 'cat_id')
        ->join('tbldost_agency_offices', 'ict_ofc_id', '=', 'ofc_id')
        ->where('ict_prj_id', $id)
        ->where('ict_aclass', 1)
        ->whereBetween('dst_year', [$startYear, $endYear]);
        //search resource requirements
        $search = ($search === 'null' || $search === null || $search === '') ? null : $search;
        if(!is_null($search)){
            $coTotal = $coTotal->where(function ($query) use ($search) {
                $query->where('ofc_code', 'LIKE', '%' . $search . '%')
                    ->orWhere('ict_name', 'LIKE', '%' . $search . '%')
                    ->orWhere('cat_name', 'LIKE', '%' . $search . '%');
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
        ->join('tblict_equipment_services', 'dst_ict_id','=','ict_id')
        ->join('tblobject_items', 'ict_itm_id', '=', 'itm_id')
        ->join('tbl_library_item_category', 'itm_cat_id', '=', 'cat_id')
        ->join('tbldost_agency_offices', 'ict_ofc_id', '=', 'ofc_id')
        ->where('ict_prj_id', $id)
        ->where('ict_aclass', 2)
        ->whereBetween('dst_year', [$startYear, $endYear]);

         //search resource requirements
         $search = ($search === 'null' || $search === null || $search === '') ? null : $search;
         if(!is_null($search)){
             $mooeTotal = $mooeTotal->where(function ($query) use ($search) {
                 $query->where('ofc_code', 'LIKE', '%' . $search . '%')
                     ->orWhere('ict_name', 'LIKE', '%' . $search . '%')
                     ->orWhere('cat_name', 'LIKE', '%' . $search . '%');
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
        ->leftJoin('tblict_equipment_services', 'dst_ict_id','=','ict_id')
        ->join('tblobject_items', 'ict_itm_id', '=', 'itm_id')
        ->join('tbl_library_item_category', 'itm_cat_id', '=', 'cat_id')
        ->join('tbldost_agency_offices', 'ict_ofc_id', '=', 'ofc_id')
        ->where('ict_prj_id', $id)
        ->whereBetween('dst_year', [$startYear, $endYear]);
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
                    ->orWhere('ict_name', 'LIKE', '%' . $search . '%')
                    ->orWhere('cat_name', 'LIKE', '%' . $search . '%')
                    ->orWhere('ict_aclass', 'LIKE', $allot);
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

    //Get project proposed units deployed per year
    public function getProjectResourcesUnits(int $id){
        $units = EquipmentDistributionModel::where('dst_ict_id', $id)->orderBy('dst_year', 'asc')->get();
        return response()->json($units);
    }

    //Get item cost
    public function getItemCost(int $id){
        $costData = LibraryICTItemsModel::where('itm_id', $id)->first(['itm_cost', 'itm_class']);
        return response()->json($costData);
    }

    //Get Item Categories
    public function getItemCategories(){
        $query = LibraryICTCategory::orderBy('cat_name', 'asc')->get();
        return $query;
    }

    //Get item info
    public function getItemInfo(int $id, $revision_no = null){
        // Step 1: Get original item details
        $item = ICTEquipmentServices::selectRaw('tblict_equipment_services.*, itm_cost')
        ->join('tblobject_items', 'ict_itm_id', '=', 'itm_id')
        ->where('ict_id', $id)
        ->first(); // only one row expected

        $proj_category = $item->ict_category == 1 ? 'Internal' :
            ($item->ict_category == 2 ? 'GIA' :
            ($item->ict_category == 3 ? 'Cross-Agency' : 'GAA'));
        $section = 'Strategic Plan / ICT Projects / ' . $proj_category . ' Resources';

        // Step 2: Apply changes from audit trail if applicable
        $logs = AuditTrailLogsModel::where('log_ssp_revision', $revision_no)
        ->where('log_mod_id', $id)
        ->where('log_module', 'LIKE', '%'.$section.'%')
        ->whereIn('log_mod_field', [
            'ict_aclass',
            'ict_name',
            'ict_itm_id',
            'ict_ofc_id',
            'ict_prj_id',
            'ict_agn_id',
        ])
        ->get();

        if ($item && $logs->isNotEmpty()) {
            foreach ($logs as $log) {
                $field = $log->log_mod_field;
                $value = is_numeric($log->log_new_value) ? (int) $log->log_new_value : $log->log_new_value;

                switch ($field) {
                    case 'ict_itm_id':
                        $newItem = DB::table('tblobject_items')->where('itm_id', $value)->first();
                        if ($newItem) {
                            $item->ict_itm_id = $value;
                            $item->itm_cost = $newItem->itm_cost;
                            $item->ict_name = $newItem->itm_name;
                        }
                        break;

                    case 'ict_name':
                        $item->ict_name = $value;
                        break;

                    case 'ict_aclass':
                        $item->ict_aclass = $value;
                        break;

                    case 'ict_yr_start':
                        $item->ict_yr_start = $value;
                        break;

                    case 'ict_yr_end':
                        $item->ict_yr_end = $value;
                        break;

                    case 'ict_ofc_id':
                        $item->ict_ofc_id = $value;
                        break;

                    case 'ict_prj_id':
                        $item->ict_prj_id = $value;
                        break;
                }
            }
        }

        // Step 3: Get unit distribution
        $unitLogs = AuditTrailLogsModel::where('log_ssp_revision', $revision_no)
            ->where('log_mod_id', $id)
            ->where('log_module', 'LIKE', '%'.$section.'%')
            ->whereIn('log_mod_field', ['dst_year', 'dst_qty', 'dst_cost'])
            ->get()
            ->groupBy('log_mod_id'); // Group by dst_ict_id

        // Step 3: Get unit distribution
        $units = EquipmentDistributionModel::where('dst_ict_id', $id)->get();

        // Step 4: Apply field overrides if present
        $units->transform(function ($unit) use ($unitLogs) {
            if (isset($unitLogs[$unit->dst_ict_id])) {
                foreach ($unitLogs[$unit->dst_ict_id] as $log) {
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

            $resource = ICTEquipmentServices::where('ict_id', $id);
            $resource->delete();

            $units = EquipmentDistributionModel::where('dst_ict_id', $id);
            $units->delete();

            $log->save_logs('Deleted an ICT Project Resource Requirements entry');

            return response()->json(['success' => true, 'message' => 'Item deleted successfully.']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Item deletion failed.'], 500);
        }
    }

    //Performance Measurement Functions...

    //Save PMF
    public function storePMF(Request $request, UserLogsController $log)
    {
        $messages = [
            'required' => 'This field is required.',
        ];

        $validator = Validator::make($request->all(), [
            'pmf_type' => 'required',
            'pmf_target' => 'required',
            'pmf_methods' => 'required',
            'pmf_resp_coll_data' => 'required',
            'ovis.*.pmf_indicator' => 'required',
            'ovis.*.pmf_base_data' => 'required',
            'ovis.*.pmf_targets' => 'required',
        ], $messages);

        if ($validator->fails()) {
            return response()->json(['status' => 'validation', 'errors' => $validator->errors()]);
        }
        $agencyID =  $request->agencyID > 0 ? $request->agencyID : auth()->user()->usr_agn_id;
        $ovis = $request->ovis;
        $getProjectRec = ICTProjectsModel::find($request->pmf_prj_id);
        $proj_name = $getProjectRec ? $getProjectRec->prj_name : '';
        $checkIfExist = HumanResourceModel::where('ssp_agn_id',  $agencyID)->whereBetween('ssp_date', [$getProjectRec->prj_yr_start.'-01-01', $getProjectRec->prj_yr_end.'-12-31'])->orderBy('ssp_date', 'DESC')->first();
        $proj_category = $request->pmf_proj_cat == 1 ? 'Internal' :
            ($request->pmf_proj_cat == 2 ? 'GIA' :
            ($request->pmf_proj_cat == 3 ? 'Cross-Agency' : 'GAA'));
        if($checkIfExist){
            $check_status = new AgencyProfileController();
            $getLastStatus = $check_status->cnt_status($checkIfExist->ssp_id);
            $sts_stat = $getLastStatus;
            $getAlteredData = AuditTrailLogsModel::where('log_ssp_id', $checkIfExist->ssp_id)->orderBy('log_ssp_revision', 'DESC')->first();

            $old_ssp_revision =  $getAlteredData->log_ssp_revision;
            // if(strpos($checkIfExist->ssp_revision, '-curr')){
            //     $old_ssp_revision = substr($checkIfExist->ssp_revision, 0, -5);
            // }else{
            //     $old_ssp_revision =  $getAlteredData && $getAlteredData->log_ssp_revision > 0 ? $getAlteredData->log_ssp_revision + 1 : 1;
            // }
            $newValues = [];
            $alteredData = [];
            $previousRecord = [];
            if($getLastStatus === 3){
                //Save new values of Resource requirements
                $newValues += [
                    'msm_hierarchy' => $request->pmf_type,
                    'msm_outcome' => $request->pmf_target,
                    'msm_method' => $request->pmf_methods,
                    'msm_rspnsble' => $request->pmf_resp_coll_data,
                ];
                // Array to hold altered data
                $existingRecord = PMFModel::where('msm_id',$request->pmf_id)->first();
                $previousRecord = $existingRecord ? $existingRecord->toArray() : [];

                if($previousRecord){
                    //Compare existing values with new values
                    foreach ($newValues as $column => $newValue) {
                        $newValueInt = is_numeric($newValue) ? intval($newValue) : $newValue;
                        $oldValue = isset($previousRecord[$column]) && is_numeric($previousRecord[$column])
                                ? intval($previousRecord[$column])
                                : (isset($previousRecord[$column]) ? $previousRecord[$column] : null);
                        if ($previousRecord[$column] != null && $oldValue !== $newValueInt) {
                            // Store the previous
                            $alteredData[] = [
                                'ssp_id' => $checkIfExist->ssp_id,
                                'action' => 'Updated ' . $proj_category . ' PMF',
                                // 'module' => $proj_category . ' PMF',
                                'module' => 'Strategic Plan / ICT Projects / ' . $proj_category . ' Resources / PMF',
                                'mod_field' => $column,
                                'mod_id' => $request->pmf_id,
                                'old_value' => $oldValue,
                                'new_value' => $newValueInt,
                                'ssp_revision' => $old_ssp_revision
                            ];
                        }
                    }
                }
                //Save new values of Resource requirements
                foreach($ovis as $row){
                    $existingRecordOVIs = ProjectOvisModel::where('ovi_msm_id', $request->pmf_id)->get();
                    if (isset($row['pmf_indicator']) && isset($row['pmf_base_data']) && isset($row['pmf_targets'])) {
                        $new_indicator = $row['pmf_indicator'];
                        $new_base_data = $row['pmf_base_data'];
                        $new_target = $row['pmf_targets'];
                        $ovi_id = $row['pmf_ovi_id'];
                        // Find the corresponding record in the existing data based on dst_year and dst_ict_id
                        $matchingOldOVI = null;
                        //$existingDistributions = EquipmentDistributionModel::where('dst_ict_id', $request->rr_id)->get();
                        foreach ($existingRecordOVIs as $oldData) {
                            // $existingEntry = ProjectOvisModel::where('ovi_msm_id', $request->pmf_id)->where('ovi_indicator', $new_indicator)->where('ovi_baseline', $new_base_data)
                            //     ->where('ovi_target', $new_target)->first();
                            if (isset($oldData->ovi_indicator) && isset($oldData->ovi_baseline) && isset($oldData->ovi_target)
                                && $oldData->ovi_id == $ovi_id) {
                                $matchingOldOVI = $oldData;
                                break;
                            }
                        }
                        //dd($matchingOldOVI);
                        // If a matching old ict budget exists, compare the fund source and amount
                        if ($matchingOldOVI) {
                            $oldIndicator = $matchingOldOVI->ovi_indicator; // old fund source from existing distribution
                            $oldbaseline = $matchingOldOVI->ovi_baseline; // old amount from existing distribution
                            $oldTarget = $matchingOldOVI->ovi_target; // old amount from existing distribution
                            // If data are different, log the change
                            if ($oldIndicator != $new_indicator) {
                                $alteredData[] = [
                                    'ssp_id' => $checkIfExist->ssp_id,
                                    'action' => 'Updated ' . $proj_category . ' PMF',
                                    // 'module' => $proj_category . ' PMF',
                                    'module' => 'Strategic Plan / ICT Projects / ' . $proj_category . ' Resources / PMF',
                                    'mod_field' => 'OVI Indicator',
                                    'mod_id' => $ovi_id,
                                    'old_value' => $oldIndicator,
                                    'new_value' => $new_indicator,
                                    'ssp_revision' => $old_ssp_revision,
                                ];
                            }
                            // If data are different, log the change
                            if ($oldbaseline != $new_base_data) {
                                $alteredData[] = [
                                    'ssp_id' => $checkIfExist->ssp_id,
                                    'action' => 'Updated ' . $proj_category . ' PMF',
                                    'module' => 'Strategic Plan / ICT Projects / ' . $proj_category . ' Resources / PMF',
                                    'mod_field' => 'OVI Baseline',
                                    'mod_id' => $ovi_id,
                                    'old_value' => $oldbaseline,
                                    'new_value' => $new_base_data,
                                    'ssp_revision' => $old_ssp_revision,
                                ];
                            }
                            // If data are different, log the change
                            if ($oldTarget != $new_target) {
                                $alteredData[] = [
                                    'ssp_id' => $checkIfExist->ssp_id,
                                    'action' => 'Updated ' . $proj_category . ' PMF',
                                    // 'module' => $proj_category . ' PMF',
                                    'module' => 'Strategic Plan / ICT Projects / ' . $proj_category . ' Resources / PMF',
                                    'mod_field' => 'OVI Target',
                                    'mod_id' => $ovi_id,
                                    'old_value' => $oldTarget,
                                    'new_value' => $new_target,
                                    'ssp_revision' => $old_ssp_revision,
                                ];
                            }
                        }
                    }else {
                        // Handle case where dst_year or dst_qty is missing in the new data
                        Log::error("Missing dst_year or dst_qty in new data", ['data' => $row]);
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
                                'log_mod_id' => $change['mod_id'],
                                'log_new_value' => $change['new_value'] ?? '',
                                'log_old_value' => $change['old_value'] ?? '',
                                'log_ssp_revision' => $change['ssp_revision'],
                            ]
                        );
                    }
                }
            }
        }else{
            $sts_stat = 1;
        }
        $post = PMFModel::updateOrCreate(
            ['msm_id' => $request->pmf_id],
            [
                'msm_prj_id' => $request->pmf_prj_id,
                'msm_hierarchy' => $request->pmf_type,
                'msm_outcome' => $request->pmf_target,
                'msm_method' => $request->pmf_methods,
                'msm_rspnsble' => $request->pmf_resp_coll_data,
            ]
        );
        $lastInsertedId = $post->msm_id;
        // Find the record by its ID
        if($request->pmf_id > 0){
            $ovi = ProjectOvisModel::where('ovi_msm_id', $request->pmf_id);
            $ovi->delete();
        }else{
            $hierarchy = ($request->pmf_type == 1) ? 'Intermediate Outcome'
            : (($request->pmf_type == 2) ? 'Immediate Outcome' : 'Output');
            AuditTrailLogsModel::create(
                [
                    'log_usr_id' => auth()->user()->usr_id,
                    'log_ssp_id' =>  $checkIfExist ? $checkIfExist->ssp_id : 0,
                    'log_action' => 'Added New PMF entry under ' .$proj_category.' ICT Project: <b>' . $proj_name . '</b> with Hierarchy type: <b>' . $hierarchy. '</b>',
                    // 'log_module' => $proj_category . ' PMF',
                    'log_module' => 'Strategic Plan / ICT Projects / ' . $proj_category . ' Resources / PMF',
                    'log_mod_id' => $lastInsertedId,
                    'log_ssp_revision' => $old_ssp_revision ?? 0
                ]
            );
        }
        foreach($ovis as $row){
            $ovis = new ProjectOvisModel();
            $ovis->ovi_msm_id = $lastInsertedId;
            $ovis->ovi_indicator = $row['pmf_indicator'];
            $ovis->ovi_baseline = $row['pmf_base_data'];
            $ovis->ovi_target = $row['pmf_targets'];
            $ovis->save();
        }

        //Save or update status of submission
        ISPStatusModel::create(
            [
                'sts_agn_id' => $agencyID,
                'sts_ssp_id' => 0,
                'sts_time' => date('Y-m-d H:i:s'),
                'sts_stage' =>  $sts_stat ?? 1,
                'sts_remarks' => '',
                'sts_usr_id' => auth()->user()->usr_id,
            ]
        );
        return response()->json(['success' => true]);
    }

    //Get project PMF
    public function getPMF(int $id, string $search = null, $revision_no = null, int $category){
        // Step 1: Fetch base PMF data
        $proj_category = $category == 1 ? 'Internal' :
                ($category == 2 ? 'GIA' :
                ($category == 3 ? 'Cross-Agency' : 'GAA'));

        $section = 'Strategic Plan / ICT Projects / ' . $proj_category . ' Resources / PMF';

        // Step 1: Build base PMF query
        $pmf = PMFModel::select(
            'msm_id',
            'msm_hierarchy as hierarchy',
            'msm_outcome as outcome',
            'msm_method as methods',
            'msm_rspnsble as rspnsble'
        )
        ->join('tblict_project_ovis', 'ovi_msm_id', '=', 'msm_id')
        ->where('msm_prj_id', $id);

        // Step 3: Fetch audit logs
        $pmfLogs = AuditTrailLogsModel::where('log_ssp_revision', $revision_no)
            ->where('log_module', $section)
            ->whereIn('log_mod_field', [
                'msm_hierarchy', 'msm_outcome', 'msm_method', 'msm_rspnsble'
            ])
            ->get()
            ->groupBy('log_mod_id');

        $oviLogs = AuditTrailLogsModel::where('log_ssp_revision', $revision_no)
            ->where('log_module', $section)
            ->whereIn('log_mod_field', [
                'ovi_indicator', 'ovi_baseline', 'ovi_target'
            ])
            ->get()
            ->groupBy('log_mod_id');

        // Step 4: Process and transform results
        $pmf = $pmf->groupBy('msm_id', 'msm_hierarchy', 'msm_outcome', 'msm_method', 'msm_rspnsble')
            ->orderBy('msm_hierarchy', 'asc')
            ->get();

        $pmfArray = [];

        foreach ($pmf as $row) {
            $id = $row['msm_id'];

            // Override PMF fields
            if (isset($pmfLogs[$id])) {
                foreach ($pmfLogs[$id] as $log) {
                    switch ($log->log_mod_field) {
                        case 'msm_hierarchy':
                            $row['hierarchy'] = $log->log_new_value;
                            break;
                        case 'msm_outcome':
                            $row['outcome'] = $log->log_new_value;
                            break;
                        case 'msm_method':
                            $row['methods'] = $log->log_new_value;
                            break;
                        case 'msm_rspnsble':
                            $row['rspnsble'] = $log->log_new_value;
                            break;
                    }
                }
            }

            // Base OVI values
            $oviData = ProjectOvisModel::where('ovi_msm_id', $id)->get();
            $oviRows = [];

            foreach ($oviData as $ovi) {
                $ovi_id = $ovi->ovi_id;

                // Override OVI fields if logs exist
                if (isset($oviLogs[$ovi_id])) {
                    foreach ($oviLogs[$ovi_id] as $log) {
                        switch ($log->log_mod_field) {
                            case 'ovi_indicator':
                                $ovi->ovi_indicator = $log->log_new_value;
                                break;
                            case 'ovi_baseline':
                                $ovi->ovi_baseline = $log->log_new_value;
                                break;
                            case 'ovi_target':
                                $ovi->ovi_target = $log->log_new_value;
                                break;
                        }
                    }
                }

                $oviRows[] = [
                    'ovi_id' => $ovi->ovi_id,
                    'indicator' => $ovi->ovi_indicator,
                    'baseline' => $ovi->ovi_baseline,
                    'target'   => $ovi->ovi_target,
                ];
            }

            // Label translation for hierarchy
            $hierarchy = ($row['hierarchy'] == 1) ? 'Intermediate Outcome'
                : (($row['hierarchy'] == 2) ? 'Immediate Outcome' : 'Output');

            $pmfArray[] = [
                'id' => $id,
                'hierarchy' => $hierarchy,
                'outcome' => $row['outcome'],
                'methods' => $row['methods'],
                'responsible' => $row['rspnsble'],
                'ovis' => $oviRows
            ];

            if ($search && $search !== 'null') {
                $search = strtolower($search);

                $pmfArray = array_filter($pmfArray, function ($row) use ($search) {
                    // Check main PMF fields
                    if (
                        str_contains(strtolower($row['hierarchy']), $search) ||
                        str_contains(strtolower($row['outcome']), $search) ||
                        str_contains(strtolower($row['methods']), $search) ||
                        str_contains(strtolower($row['responsible']), $search)
                    ) {
                        return true;
                    }

                    // Check OVI fields
                    foreach ($row['ovis'] as $ovi) {
                        if (
                            str_contains(strtolower($ovi['indicator']), $search) ||
                            str_contains(strtolower($ovi['baseline']), $search) ||
                            str_contains(strtolower($ovi['target']), $search)
                        ) {
                            return true;
                        }
                    }

                    return false;
                });

                // Re-index array
                $pmfArray = array_values($pmfArray);
            }
        }
        // Final response
        return response()->json($pmfArray);
    }

    //Get pmf info
    public function getPMFInfo(int $id, $revision_no = null){
        // Step 1: Get original item details
        $pmf = PMFModel::where('msm_id', $id)->first();

        // Step 2: Apply changes from audit trail if applicable
        $pmfLogs = AuditTrailLogsModel::where('log_ssp_revision', $revision_no)
            ->where('log_mod_id', $id)
            ->whereIn('log_mod_field', [
                'msm_hierarchy',
                'msm_outcome',
                'msm_method',
                'msm_rspnsble'
            ])->get();

        if ($pmf && $pmfLogs->isNotEmpty()) {
            foreach ($pmfLogs as $log) {
                $field = $log->log_mod_field;
                $value = is_numeric($log->log_new_value) ? (int) $log->log_new_value : $log->log_new_value;

                switch ($field) {
                    case 'msm_hierarchy':
                        $pmf->msm_hierarchy = $value;
                        break;
                    case 'msm_outcome':
                        $pmf->msm_outcome = $value;
                        break;
                    case 'msm_method':
                        $pmf->msm_method = $value;
                        break;
                    case 'msm_rspnsble':
                        $pmf->msm_rspnsble = $value;
                        break;
                }
            }
        }

        // Step 5: Apply OVI field changes
        $oviLogs = AuditTrailLogsModel::where('log_ssp_revision', $revision_no)
            ->whereIn('log_mod_field', [
                'ovi_indicator',
                'ovi_baseline',
                'ovi_target'
            ])
            ->get()
            ->groupBy('log_mod_id'); // Group by dst_ict_id
        $ovis = ProjectOvisModel::where('ovi_msm_id', $id)->get();
        $ovis->transform(function ($ovi) use ($oviLogs) {
            $ovi_id = $ovi->ovi_id;

            // Apply OVI field changes
            if (isset($oviLogs[$ovi_id])) {
                foreach ($oviLogs[$ovi_id] as $log) {
                    $field = $log->log_mod_field;
                    $value = $log->log_new_value;

                    switch ($field) {
                        case 'ovi_indicator':
                            $ovi->ovi_indicator = $value;
                            break;
                        case 'ovi_baseline':
                            $ovi->ovi_baseline = $value;
                            break;
                        case 'ovi_target':
                            $ovi->ovi_target = $value;
                            break;
                    }
                }
            }

            return $ovi;
        });

        // Step 6: Return the updated PMF and OVI data as JSON
        return response()->json(['pmf' => $pmf, 'ovis' => $ovis]);

    }

    //Delete pmf
    public function destroyPMF(int $id, UserLogsController $log){
        try {
            $pmf = PMFModel::where('msm_id', $id);
            $pmf->delete();

            $ovis = ProjectOvisModel::where('ovi_msm_id', $id);
            $ovis->delete();

            $log->save_logs('Deleted a Performance Measurement Framework entry');

            return response()->json(['success' => true, 'message' => 'Item deleted successfully.']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Item deletion failed.'], 500);
        }
    }

    //Get List to display table of ICT Projects
    public function getICTProjectsWithPagination(Request $request, $start, $end, $agencyID)
    {
        try {
            $page = $request->input('page', 1);
            $perPage = $request->input('per_page', 100);
            $orderByColumn = $request->input('column', 'prj_category'); // Adjusted to 'prj_category' as default
            $orderDirection = $request->input('direction', 'ASC');
            $searchString = $request->input('search', '');

            $category = $request->input('category', 1);
            $revision_no = $request->input('revision_no', '');

            //dd($revision_no);
            $agencyID =  $agencyID > 0 ? $agencyID : auth()->user()->usr_agn_id;

            //Get SSP ID
            $ssp_rec = DB::table('tblissps')->select('ssp_id','ssp_revision')->where('ssp_agn_id', $agencyID)->whereBetween('ssp_date', [$start . '-01-01', $end . '-12-31'])->orderBy('ssp_date', 'DESC')->first();

            //Get current ISSP version if any
            $currentVersion = isset($ssp_rec->ssp_revision) ? intval(substr($ssp_rec->ssp_revision, 0, -5)) : null;

            //Get all data based on revision number
            if(($revision_no === '') || ($revision_no >= 0 && $currentVersion == $revision_no)){
                // Fetch current data from ICTProjectsModel
                $query = ICTProjectsModel::query()
                ->where('prj_category', $category)
                ->where('prj_agn_id', $agencyID);

                // Apply search filter
                if (!empty($searchString)) {
                    $query->where(function($q) use ($searchString) {
                        $q->where('prj_name', 'LIKE', "%{$searchString}%")
                        ->orWhere('prj_yr_start', 'LIKE', "%{$searchString}%")
                        ->orWhere('prj_yr_end', 'LIKE', "%{$searchString}%");
                    });
                }

                // Apply year filter
                if ($start > 0 && $end > 0) {
                    $query->where('prj_yr_start', '<=', $end)
                        ->where('prj_yr_end', '>=', $start);
                }

                // Order results
                $query->orderBy($orderByColumn, $orderDirection)
                    ->orderBy('prj_rank', 'ASC');

                $results = $query->paginate($perPage, ['*'], 'page', $page);
            }else{
                // Step 1: Fetch matching ICT Projects based on audit logs
                $projects = ICTProjectsModel::whereIn('prj_id', function ($subquery) use ($revision_no, $ssp_rec, $category) {
                    $subquery->select('log_mod_id')
                        ->from('tblaudit_trail_logs')
                        ->join('tblrevision_history', 'log_ssp_revision', '=', 'rev_no')
                        ->where('rev_no', $revision_no)
                        ->where('log_ssp_id', $ssp_rec->ssp_id)
                        ->where('rev_ssp_id', $ssp_rec->ssp_id)
                        ->where('log_module', 'Strategic Plan / ICT Projects');
                })
                ->where('prj_category', $category)
                ->orderBy('prj_rank', 'ASC')
                ->get(); // Important: get() to transform into Collection

                // Step 2: Get audit log changes grouped by project ID
                $logs = AuditTrailLogsModel::where('log_ssp_id', $ssp_rec->ssp_id)
                    ->where('log_ssp_revision', $revision_no)
                    ->whereIn('log_mod_field', [
                        'prj_name',
                        'prj_objectives',
                        'prj_yr_start',
                        'prj_yr_end',
                        'prj_deliverables',
                        'prj_lead_agn_id',
                        'prj_implmnt_agncy',
                    ])
                    ->get()
                    ->groupBy('log_mod_id');

                // Step 3: Override fields in result collection
                $projects->transform(function ($project) use ($logs) {
                    if (isset($logs[$project->prj_id])) {
                        foreach ($logs[$project->prj_id] as $log) {
                            $field = $log->log_mod_field;
                            $value = is_numeric($log->log_new_value) ? (int) $log->log_new_value : $log->log_new_value;
                            $project->$field = $value;
                        }
                    }
                    return $project;
                });

                // Step 4: Apply search filtering manually (since it's no longer a query builder)
                if (!empty($searchString)) {
                    $projects = $projects->filter(function ($item) use ($searchString) {
                        return stripos($item->prj_name, $searchString) !== false ||
                            stripos($item->prj_yr_start, $searchString) !== false ||
                            stripos($item->prj_yr_end, $searchString) !== false;
                    })->values(); // Reset keys
                }

                // Step 5: Optional — Paginate manually if needed
                $results = new \Illuminate\Pagination\LengthAwarePaginator(
                    $projects->forPage($page, $perPage),
                    $projects->count(),
                    $perPage,
                    $page,
                    ['path' => request()->url(), 'query' => request()->query()]
                );
            }
            //dd($results);
            //Check Status
            $check_status = new AgencyProfileController();

            return (!$ssp_rec && auth()->user()->usr_level != 3) || ($ssp_rec && $check_status->check_access($check_status->cnt_status($ssp_rec->ssp_id))) ? [] : $results;
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Failed to retrieve ICT Projects. Error: ' . $e->getMessage()], 500);
        }
    }
}
