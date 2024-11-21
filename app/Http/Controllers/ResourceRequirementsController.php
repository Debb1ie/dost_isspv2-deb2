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
use App\Models\AlteredDataForVersioningModel;
use App\Models\ICTOrgStructureDiagram;

use Carbon\Carbon;
class ResourceRequirementsController extends Controller
{
    public function index()
    {
        return Inertia::render('PartTwo');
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
            'exist_permanent_pos.*.prmnt_pos_desc' => 'required',
            'exist_permanent_pos.*.prmnt_pos_sg' => 'required',
            'exist_permanent_pos.*.prmnt_pos_personnel' => 'required',
            //validate existing contractual positions
            'exist_contractual_pos.*.cos_pos_desc' => 'required',
            'exist_contractual_pos.*.cos_pos_sg' => 'required',
            'exist_contractual_pos.*.cos_pos_personnel' => 'required',
            //validate proposed permanent positions
            'prop_permanent_pos.*.prmnt_pos_desc2' => 'required',
            'prop_permanent_pos.*.prmnt_pos_sg2' => 'required',
            'prop_permanent_pos.*.prmnt_pos_personnel2' => 'required',
            //validate proposed contractual positions
            'prop_contractual_pos.*.cos_pos_desc2' => 'required',
            'prop_contractual_pos.*.cos_pos_sg2' => 'required',
            'prop_contractual_pos.*.cos_pos_personnel2' => 'required',
        ], $messages);

        if ($validator->fails()) {
            return response()->json(['status' => 'validation', 'errors' => $validator->errors()]);
        }

        $data = $request->all();
        $agencyID = $request->agencyID > 0 ? $request->agencyID : auth()->user()->usr_agn_id;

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
            //update versions
            if(strpos($existingRecord->ssp_revision, '-curr')){
                $old_ssp_revision = $getAlteredData && $getAlteredData->log_ssp_revision > 0 ? $getAlteredData->log_ssp_revision : 1;
                $new_ssp_revision = $existingRecord->ssp_revision;
            }else{
                $old_ssp_revision =  $getAlteredData && $getAlteredData->log_ssp_revision > 0 ? $getAlteredData->log_ssp_revision + 1 : 1;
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
                            'module' => $column == 'agn_ict_orgchart' ? 'ICT Organizational Structure' : ($column == 'ssp_ict_orgchart' ? 'Proposed ICT Org. Structure' : 'Replacement ICT Org. Structure'),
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
        }else{
            $sts_stat = 1;
            $year = ($request->start_year > 0) ? Carbon::createFromDate($request->start_year, 1, 1)->toDateString() : now();
            $ssp_id = optional(HumanResourceModel::where('ssp_agn_id', $agencyID)
                ->where(DB::raw('YEAR(ssp_date)'), 'LIKE', '%'. $request->start_year . '%')->first())->ssp_id;

            if(!$ssp_id || $ssp_id == 0){
                //update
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
            }else{
                $sspID = $ssp_id;
            }

            ResourceOrganizationalStructure::create([
                'ssp_id' => $sspID,
                'ssp_ict_situation' => '',
                'ssp_isdiagram' => '',
                'ssp_ntwrklayout' => '',
                'ssp_ict_orgchart' => $data['proposed_ict_org_struct_upload'],
                'ssp_ict_orgplcmnt' => $data['placement_ict_org_struct_upload'],
            ]);

            //Save New Added Logs
            AuditTrailLogsModel::create(
                [
                    'log_usr_id' => auth()->user()->usr_id,
                    'log_ssp_id' =>  $sspID,
                    'log_action' => 'Added New ISSP Record for Agency:  ' . $agencyID . ' as of: ' . $year . ' and Proposed ICT Ogr. Chart and ICT Replacement.',
                    'log_module' => 'Resource Requirements Diagrams', 
                ]
            );
        }
        // Save/update Existing Permanent Positions
        foreach ($request->exist_permanent_pos as $exist_prmnt) {
            $cnt_fnd = ICTOrgStructureDiagram::where('org_ssp_id', $sspID)->where('org_id', $exist_prmnt['prmnt_pos_id'])->first();
            if($cnt_fnd){
                // Ensure 'dst_year' and 'dst_qty' are set in the new data
                // if (isset($exist_prmnt['prmnt_pos_desc']) && isset($exist_prmnt['prmnt_pos_sg']) && isset($exist_prmnt['prmnt_pos_personnel'])) {
                //     $prmnt_pos_id = $exist_prmnt['prmnt_pos_id'];
                //     $new_prmnt_desc = $exist_prmnt['prmnt_pos_desc'];
                //     $new_prmnt_sg = $exist_prmnt['prmnt_pos_sg'];
                //     $new_prmnt_personnel = $exist_prmnt['prmnt_pos_personnel'];
            
                //     // Find the corresponding record in the existing data based on dst_year and dst_ict_id
                //     $matchingOldFnd = null;
                //     $cnt_records = ICTOrgStructureDiagram::where('org_ssp_id', $sspID)->get();
                //     //$existingDistributions = EquipmentDistributionModel::where('dst_ict_id', $request->rr_id)->get();
                //     foreach ($cnt_records as $oldData) {
                //         if (isset($oldData->org_id) && isset($oldData->org_position) && isset($oldData->org_sg) && isset($oldData->org_no_personnel)
                //             && $oldData->org_id == $prmnt_pos_id) {
                //             $matchingOldPos = $oldData;
                //             break;
                //         }
                //     }
                //     // If a matching old ict budget exists, compare the fund source and amount
                //     if ($matchingOldPos) {
                //         $oldPos_desc = $matchingOldPos->org_position; // old fund source from existing distribution
                //         $oldPos_sg = $matchingOldPos->org_sg; // old amount from existing distribution
                //         $oldPos_personnel = $matchingOldPos->org_no_personnel; // old amount from existing distribution
                //         $oldPos_id = $matchingOldPos->org_id; // old amount from existing distribution
                //         // If data are different, log the change
                //         if ($oldPos_desc != $new_prmnt_desc) {
                //             $alteredData[] = [
                //                 'ssp_id' => $sspID,  
                //                 'action' => 'Update',
                //                 'module' => 'Existing Permanent Position',
                //                 'mod_field' => 'Position',
                //                 'mod_id' => $oldPos_id,
                //                 'old_value' => $oldPos_desc,
                //                 'new_value' => $new_prmnt_desc,
                //                 'ssp_revision' => $old_ssp_revision,
                //             ];
                //         }
                //         // If data are different, log the change
                //         if ($oldPos_sg != $new_prmnt_sg) {
                //             $alteredData[] = [
                //                 'ssp_id' => $sspID,  
                //                 'action' => 'Update',
                //                 'module' => 'Existing Permanent Position',
                //                 'mod_field' => 'Salary Grade',
                //                 'mod_id' => $oldPos_id,
                //                 'old_value' => $oldPos_sg,
                //                 'new_value' => $new_prmnt_sg,
                //                 'ssp_revision' => $old_ssp_revision,
                //             ];
                //         }
                //     }
                // }else {
                //     // Handle case where dst_year or dst_qty is missing in the new data
                //     \Log::error("Missing dst_year or dst_qty in new data", ['data' => $ict_budget]);
                // }
                //Update data
                ICTOrgStructureDiagram::where('org_ssp_id', $sspID)->where('org_id', $exist_prmnt['prmnt_pos_id'])
                    ->update([
                        'org_position' => $exist_prmnt['prmnt_pos_desc'],
                        'org_sg' =>  $exist_prmnt['prmnt_pos_sg'],
                        'org_no_personnel' => $exist_prmnt['prmnt_pos_personnel'],
                ]);
            }else{
                $position = ICTOrgStructureDiagram::create([
                    'org_ssp_id' => $sspID,
                    'org_pos_type' => 'permanent',
                    'org_position' => $exist_prmnt['prmnt_pos_desc'],
                    'org_sg' => $exist_prmnt['prmnt_pos_sg'],
                    'org_no_personnel' =>  $exist_prmnt['prmnt_pos_personnel'],
                    'org_chart_type' =>  'existing',
                ]);
                //Save New Added Logs
                AuditTrailLogsModel::create(
                    [
                        'log_usr_id' => auth()->user()->usr_id,
                        'log_ssp_id' =>  $sspID,
                        'log_action' => 'Added New Existing Permanent Position:<b>' . $position->org_position . '</b>, with salary grade: <b>' . $position->org_sg.'</b> and No. of Personnel: <b>' . $position->org_no_personnel . '</b>',
                        'log_module' => 'Existing Permanent Position', 
                        'log_mod_id' => $position->org_id, 
                        'log_ssp_revision' => $old_ssp_revision
                    ]
                );
            }
        }
        // If there are changes, save them to another table
        // if(!empty($alteredData) && $getLastStatus == 3) {
        //     foreach ($alteredData as $change) {
        //         AuditTrailLogsModel::create(
        //             [
        //                 'log_usr_id' => auth()->user()->usr_id,
        //                 'log_ssp_id' => $change['ssp_id'],
        //                 'log_action' => $change['action'],
        //                 'log_module' => $change['module'],
        //                 'log_mod_field' => $change['mod_field'],
        //                 'log_mod_id' => $change['mod_id'],
        //                 'log_new_value' => $change['new_value'],
        //                 'log_old_value' => $change['old_value'],
        //                 'log_ssp_revision' => $change['ssp_revision'],
        //             ]
        //         );
        //     }
        // }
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
        
        $check_if_existing =  $check_if_existing->exists();
        
        if($check_if_existing){
            $validator->errors()->add("ict_exist", "ICT Item already exsists in the office allotment class.");
            return response()->json(['status' => 'validation', 'errors' => $validator->errors()]);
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
            if(strpos($issp_record->ssp_revision, '-curr')){
                $old_ssp_revision = $getAlteredData && $getAlteredData->log_ssp_revision > 0 ? $getAlteredData->log_ssp_revision : 1;
            }else{
                $old_ssp_revision =  $getAlteredData && $getAlteredData->log_ssp_revision > 0 ? $getAlteredData->log_ssp_revision + 1 : 1;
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
                foreach ($newValues as $column => $newValue) {
                    $newValueInt = is_numeric($newValue) ? intval($newValue) : $newValue;
                    $oldValue = is_numeric($previousRecord[$column]) ? intval($previousRecord[$column]) : $previousRecord[$column];
                    if (isset($previousRecord[$column]) && $previousRecord[$column] != null && $oldValue !== $newValueInt) {
                        // Store the previous
                        $alteredData[] = [
                            'ssp_id' => $sspID,
                            'action' => 'Update',
                            'module' => $proj_category . ' Resource Requirements',
                            'mod_field' => $column,
                            'mod_id' => $request->rr_id,
                            'old_value' => $oldValue,
                            'new_value' => $newValueInt,
                            'log_ssp_revision' => $old_ssp_revision
                        ]; 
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
                                    'action' => 'Update',
                                    'module' => $proj_category . ' Resource Requirements',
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
                                'action' => 'Added New ICT item under <b>' . $proj_category . ' Resource Requirements</b> for year: <b>'. $year . '</b> with quantity: <b>'. $newQty .'</b> and cost: <b>₱'. $cost.'</b>',
                                'module' => $proj_category . ' Resource Requirements',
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
                                'log_new_value' => $change['new_value'],
                                'log_old_value' => $change['old_value'],
                                'log_ssp_revision' => $change['ssp_revision'],
                            ]
                        );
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
            $itm_class = ($request->rr_allot_class == 1) ? 'A. Capital Outlay' : 'B. Maintenance and Other Operating Expenses';
            // //Save New Added Logs
            AuditTrailLogsModel::create(
                [
                    'log_usr_id' => auth()->user()->usr_id,
                    'log_ssp_id' => $sspID,
                    'log_action' => 'Added New Resource Requirement under Item class:<b>' . $itm_class . '</b> for <b>' .$proj_category.' Resource Requirements</b> with ICT Name: <b>' . $post->rr_item_name . '</b',
                    'log_module' => $proj_category . ' Resource Requirements',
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

    //Get resourcer requirements OP/CC
    public function getResourceRequirements(int $id, $startCY, $endCY, string $search = null, int $agencyID){

        $duration = EquipmentDistributionModel::selectRaw('MIN(dst_year) as start, MAX(dst_year) as end')
        ->join('tblresource_requirements', 'dst_res_id', '=', 'res_id')
        ->where('res_category', $id)
        ->first();

        $start = $duration->start;
        $end = $duration->end;

        $nestedArray = [];
        
        $resources = ResourceRequirementsModel::select('res_id', 'res_ict_ongoing', 'res_aclass as allot', 'itm_name as ict_item', 'cat_name as ict_group', 'ofc_code as office')
        ->join('tblobject_items', 'res_itm_id', '=', 'itm_id')
        ->join('tbl_library_item_category', 'itm_cat_id', '=', 'cat_id')
        ->join('tbldost_agency_offices', 'res_ofc_id', '=', 'ofc_id');

        $agencyID = $agencyID > 0 ? $agencyID : auth()->user()->usr_agn_id;
        $resources = $resources->where('res_agn_id', $agencyID);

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

        $resources = $resources->where('res_category', $id)
        ->orderBy('res_ict_ongoing', 'asc')
        ->orderBy('res_aclass', 'asc')
        ->orderBy('cat_name', 'asc')
        ->orderBy('itm_name', 'asc')
        ->orderBy('ofc_code', 'asc')
        //->groupBy('res_id')
        ->get();


        //office productivity
        if($id == 1){
            foreach ($resources as $row) {
                $category = ($row['allot'] == 1) ? 'A. Capital Outlay' : 'B. Maintenance and Other Operating Expenses';
                $subCategory = $row['ict_group'];
                $item = $row['ict_item'];
                $resId = $row['res_id'];
                // Create a unique identifier for the office entry
                $officeId = md5($resId . $row['office'] . $row['ict_item']); // Unique ID based on res_id, office, and item
                
                $office = [
                    'item' => $row['ict_item'], 
                    'office' => $row['office'], 
                    'res_id' => $resId,
                    'start' => $startCY,
                    'end' => $endCY,
                    'years' => $this->getYears($id, $resId, $startCY, $endCY),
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
                //$nestedArray[$category][$subCategory][$item][] = $office;
                // Add the department to the item only if it doesn't already exist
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
                // Create a unique identifier for the office entry
                $officeId = md5($resId . $row['office'] . $row['ict_item']); // Unique ID based on res_id, office, and item
                
                $office = [
                    'item' => $row['ict_item'], 
                    'office' => $row['office'], 
                    'res_id' => $resId,
                    'start' => $startCY,
                    'end' => $endCY,
                    'years' => $this->getYears($id, $resId, $startCY, $endCY),
                ];
    
                // Ensure the main category exists
                if (!isset($nestedArray[$main])) {
                    $nestedArray[$main] = [];
                }

                // Ensure the category exists
                if (!isset($nestedArray[$main][$category])) {
                    $nestedArray[$main][$category] = [];
                }
    
                // Ensure the sub-category exists
                if (!isset($nestedArray[$main][$category][$subCategory])) {
                    // $nestedArray[$category][$subCategory] = $item;
                    $nestedArray[$main][$category][$subCategory] = [];
                }
    
                // Ensure the item exists and initialize as array if not exists
                if (!isset($nestedArray[$main][$category][$subCategory][$item])) {
                    $nestedArray[$main][$category][$subCategory][$item] = [];
                }
    
                // Add the department to the item only if it doesn't already exist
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
        //Get diagrams
        $currentVersion = 0;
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
                ->where('isp.ssp_date', '<', $startCY . '-01-01') // Ensure date is before the start
                ->orderBy('isp.ssp_date', 'DESC')
                ->first();
        }else{
            $get_strat = $get_strat_original;
        }
        $latest_entry = null;
        if($get_strat && (is_null($get_strat->ssp_ict_orgchart) || $get_strat->ssp_ict_orgchart == "") && (is_null($get_strat->ssp_ict_orgplcmnt) || $get_strat->ssp_ict_orgplcmnt == "")) {
            $get_strat_diagrams = DB::table('tblissps AS isp')
                ->select('diagram.ssp_ict_orgchart', 'diagram.ssp_ict_orgplcmnt', 'isp.ssp_id as sspID')
                ->join('tblissp_diagrams AS diagram', 'isp.ssp_id', '=', 'diagram.ssp_id')
                ->where('isp.ssp_agn_id', $agencyID)
                ->where('isp.ssp_date', '<', $get_strat->ssp_date) // Ensure date is before the start
                ->orderBy('isp.ssp_date', 'DESC')
                ->get();
            // Loop through all records to find the latest entry with both fields not null
            foreach ($get_strat_diagrams as $record) {
                if ($record->ssp_ict_orgchart && $record->ssp_ict_orgplcmnt) {
                    $latest_entry = $record;
                    break; // Exit loop once the latest entry is found
                }
            }
        }
        if ($latest_entry) {
            // Replace values in the latest record with those from the replacement record
            $get_strat->ssp_ict_orgchart = $latest_entry->ssp_ict_orgchart;
            $get_strat->ssp_ict_orgplcmnt = $latest_entry->ssp_ict_orgplcmnt;
        }
        //Get diagram from agency profile
        $get_existng_org_chart = DB::table('tbldost_agency_profiles')->select('agn_ict_orgchart')->where('agn_id', $agencyID)->first();
        //Merged agency org chart
         $ssp_agn_orgchart = $get_existng_org_chart ? $get_existng_org_chart->agn_ict_orgchart : null;

         // Merge agency name with latest record data
         $latestRecordData = $get_strat ? (array) $get_strat : [];
         $latestRecordData['agn_ict_orgchart'] = $ssp_agn_orgchart;

        if(!$latestRecordData){
            $latestRecordData = null;
        }
        // //Get current ISSP version if any
        // $currentVersion = isset($latestRecordData['ssp_version']) ? intval(substr($latestRecordData['ssp_version'], 0, -5)) : null;
        // //Check previous record based on selected version
        // if($version > 0 && $currentVersion != $version){
        //     $prevVersionArray = [];
        //     $getPreviousVersion = AlteredDataForVersioningModel::where('alt_ssp_id', $latestRecordData['sspID'])
        //         ->whereIn('alt_field', ['ssp_ict_orgchart','ssp_ict_orgplcmnt','agn_ict_orgchart'])->where('alt_ssp_version', $version)->select('alt_field', 'alt_value')->get();
        //     //loop through the fields from selected version
        //     foreach ($getPreviousVersion as $field){
        //         $newValue = is_numeric($field['alt_value']) ? intval($field['alt_value']) : $field['alt_value'];
        //         $prevVersionArray += [
        //             $field['alt_field'] => $newValue,
        //         ];
        //     }
        //     if($prevVersionArray){
        //         // Loop through the keys and replace their values
        //         foreach ($prevVersionArray as $key => $newValue) {
        //             if (array_key_exists($key, $latestRecordData)) {
        //                 $latestRecordData[$key] = $newValue;
        //             }
        //         }
        //     }
        // }
        //Check status
        $check_status = new AgencyProfileController();
        $ssp_rec = DB::table('tblissps')->select('ssp_id')->where('ssp_agn_id', $agencyID)->whereBetween('ssp_date', [$startCY . '-01-01', $endCY . '-12-31'])->orderBy('ssp_date', 'DESC')->first();
        $nestedArray = (!$ssp_rec && auth()->user()->usr_level != 3) || ($ssp_rec && $check_status->check_access($check_status->cnt_status($ssp_rec->ssp_id))) ? [] : $nestedArray;
        $latestRecordData = (!$ssp_rec && auth()->user()->usr_level != 3) || ($ssp_rec && $check_status->check_access($check_status->cnt_status($ssp_rec->ssp_id))) ? [] : $latestRecordData;
        // Integrate existing org chart data into the result
        //Get org structure diagrams data
        //Permanent Positions -  existing
        $get_permanent_pos1 = ICTOrgStructureDiagram::where('org_ssp_id', $ssp_rec ? $ssp_rec->ssp_id : 0)->where('org_chart_type', 'existing')->where('org_pos_type', 'permanent')->orderBy('org_sg', 'DESC')->get();
        $get_cos_pos1 = ICTOrgStructureDiagram::where('org_ssp_id', $ssp_rec ? $ssp_rec->ssp_id : 0)->where('org_chart_type', 'existing')->where('org_pos_type', 'contractual')->orderBy('org_sg', 'DESC')->get();
        //Permanent Positions -  proposed
        $get_permanent_pos2 = ICTOrgStructureDiagram::where('org_ssp_id', $ssp_rec ? $ssp_rec->ssp_id : 0)->where('org_chart_type', 'proposed')->where('org_pos_type', 'permanent')->orderBy('org_sg', 'DESC')->get();
        $get_cos_pos2 = ICTOrgStructureDiagram::where('org_ssp_id', $ssp_rec ? $ssp_rec->ssp_id : 0)->where('org_chart_type', 'proposed')->where('org_pos_type', 'contractual')->orderBy('org_sg', 'DESC')->get();


        return response()->json(['resources' => $nestedArray, 'diagrams' => $latestRecordData, 'existing_permanent' => $get_permanent_pos1, 'existing_contractual' => $get_cos_pos1,
        'proposed_permanent' => $get_permanent_pos2, 'proposed_contractual' => $get_cos_pos2]);
    }

    public function getYears(int $catID, int $resourceID, $start, $end){
        // Fetch data from database for the specified range of years
        $data = EquipmentDistributionModel::where('dst_res_id', $resourceID)->whereBetween('dst_year', [$start, $end])
        ->orderBy('dst_year')
        ->get();

        // Extract years and values from the fetched data
        $yearsWithValues = $data->keyBy('dst_year')->map(function ($item) {
            return [
                'year' => $item->dst_year,   // Assuming dst_qty represents the value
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
     public function getResourceInfo(int $id){
        $item = ResourceRequirementsModel::selectRaw('tblresource_requirements.*, itm_cost')
        ->join('tblobject_items', 'res_itm_id', '=', 'itm_id')
        ->where('res_id',$id)
        ->get();
        
        $units = EquipmentDistributionModel::where('dst_res_id',$id)->get();
        return response()->json(['item'=>$item, 'units'=>$units]);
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

    //Auto save as draft per field
    public function saveAsDraftResReqs(Request $request){
        $agencyID = $request->agencyID > 0 ? $request->agencyID : auth()->user()->usr_agn_id;
        $field = $request->field;
        $module = $request->module;
        $startYear = $request->startYear;
        $sspID = $request->sspID;
        //check for existing SSP ID
        $query = HumanResourceModel::where('ssp_id', $sspID)
            ->where('ssp_agn_id', $agencyID)
            ->where('ssp_date', 'LIKE', "%{$startYear}%");

        // Find the record
        $existingRecord = $query->first();

        // Determine the date value
        $sspDate = $existingRecord &&  $startYear == date('Y')
            ? date('Y-m-d') : $startYear . '-01-01';

        if($existingRecord){
            $sspID = $sspID;
        }else{
            //save new ssp record
            $humanResource = HumanResourceModel::create([
                'ssp_agn_id' => $agencyID,
                'ssp_date' => $sspDate,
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
        if($module == 'ict_chart'){
            // Perform the update if a valid field is found
            if($field == 'existing_ict_org_struct_upload'){
                if($request->hasFile('existing_ict_org_struct_upload')) {
                    $originalFile = $request->file('existing_ict_org_struct_upload');
                    $modifiedFilename = $originalFile->getClientOriginalName();
                    $originalFile->storeAs('public/file_uploads/', $modifiedFilename); 
                    $updatedValue = $modifiedFilename;
                }else{
                    $updatedValue = $request->existing_ict_org_struct_upload;
                }

                VisionMissionStatement::where('agn_id', $agencyID)
                    ->update([
                        'agn_ict_orgchart' => $updatedValue
                    ]);
            }else if($field == 'proposed_ict_org_struct_upload'){
                if($request->hasFile('proposed_ict_org_struct_upload')) {
                    $originalFile = $request->file('proposed_ict_org_struct_upload');
                    $modifiedFilename = $originalFile->getClientOriginalName();
                    $originalFile->storeAs('public/file_uploads/', $modifiedFilename); 
                    $updatedValue = $modifiedFilename;
                }else{
                    $updatedValue = $request->proposed_ict_org_struct_upload;
                }
                ResourceOrganizationalStructure::where('ssp_id', $sspID)
                    ->update([
                        'ssp_ict_orgchart' => $updatedValue
                ]);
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

                ResourceOrganizationalStructure::where('ssp_id', $sspID)
                    ->update([
                        'ssp_ict_orgplcmnt' => $updatedValue
                ]);
            }
        }else{
            //Save to Draft per altered position

        }
                
        $updatedField = [
            $field => "Successfully saved as draft as of: " . Carbon::now()->format('M d, Y | h:i A'),
        ];
        return response()->json(['updatedField' => $updatedField, 'sspID' => $sspID]);
    }
}
