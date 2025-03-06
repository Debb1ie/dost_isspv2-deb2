<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\HumanResourceModel;
use App\Models\ResourceOrganizationalStructure;
use App\Models\DatabaseRequiredModel;
use App\Models\ProposedISModel;
use App\Models\AgencyProfileModel;
use App\Models\ISPStatusModel;
use App\Models\AuditTrailLogsModel;
use App\Models\RevisionHistoryModel;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\UserLogsController;
use App\Http\Controllers\AgencyProfileController;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Exception;

class IsStrategyController extends Controller
{
    //Get list of Databases Required
    public function getDBReqs($agencyID)
    {
        $agencyID =  $agencyID > 0 ? $agencyID : auth()->user()->usr_agn_id;
        $db_reqs = DatabaseRequiredModel::where('db_agn_id', $agencyID)
            ->orderBy('db_name', 'ASC')
            ->get();

        return response()->json($db_reqs);
    }

    //Get list of proposed IS
    public function getPropIS($agencyID)
    {
        $agencyID =  $agencyID > 0 ? $agencyID : auth()->user()->usr_agn_id;
        $is_list = ProposedISModel::where('sys_agn_id', $agencyID)
            ->orderBy('sys_name', 'ASC')
            ->get();

        return response()->json($is_list);
    }


    //Get Information System details
    public function getInfoSys($id)
    {
        $get_is = ProposedISModel::where('sys_id', $id)->get();
        if ($get_is->isNotEmpty()) { // Check if the collection is not empty
            $get_is->each(function ($item) {
                $ids = $item->sys_dbid;
                $db_ids = explode('|', $ids);
                $existingDB = [];
                foreach ($db_ids as $db_id) {
                    $db_req = DatabaseRequiredModel::where('db_id', $db_id)->first();

                    if ($db_req) {
                        // If the item exists, push it to the existingItems array
                        $existingDB[] = $db_req->db_name;
                    }
                }
                if ($existingDB) {
                    $db_names = implode('|', $existingDB);
                    // Update the sys_dbid property of the current item
                    $item->sys_dbname = $db_names;
                } else {
                    $item->sys_dbname = null;
                }
            });
        }
        return response()->json($get_is);
    }

    //Get Database Required details
    public function getDBReq($id)
    {
        $get_db = DatabaseRequiredModel::where('db_id', $id)->get();

        $get_is_served = ProposedISModel::select('sys_name')->whereRaw("CONCAT('|', sys_dbid, '|') LIKE '%|" . $id . "|%'")->get();

        return response()->json([
            'database_required' => $get_db,
            'proposed_is_served' => $get_is_served,
        ]);
    }

    // # Save Proposed IS Details
    public function saveProposedIS(Request $request, UserLogsController $log)
    {
        try {
            $id = $request->sys_id;
            $messages = [
                'required' => 'This field is required.',
                'is_name.unique' => 'Name of Information System / Sub-System already exists.',
                'is_sched_from.before_or_equal' => 'Start Year should be earlier than or equal to End Year.',
                'is_sched_to.after_or_equal' => 'End Year should be later than or equal to Start Year.',
            ];
            //Check additional validation for Start year and End year
            $rules = [
                'is_sched_from' => 'required|before_or_equal:is_sched_to',
                'is_sched_to' => 'required|after_or_equal:is_sched_from',
                'is_name' => 'required',
                'is_class' => 'required',
                'is_db_required' => 'required',
                'is_description' => 'required',
                'is_status' => 'required',
                'is_dev_strat' => 'required',
                'is_comp_scheme' => 'required',
                'is_sys_owner' => 'required',
            ];
            //Check validation for Existing record
            if ($id == 0) {
                $rules['is_name'] .= '|unique:tblinfo_systems,sys_name';
            }

            $validator = Validator::make($request->all(), $rules, $messages);

            if ($validator->fails()) {
                return response()->json(['status' => 'validation', 'errors' => $validator->errors()]);
            }

            //Check Database required
            $existingDB = [];
            $nonExistingDB = [];
            $db_req = $request->input('is_db_required');
            $db_list = !empty($db_req) ? explode(',', $db_req) : null;
            foreach ($db_list as $item) {
                // Check if $item is a string or an array/object with 'db_name' property
                if (is_string($item)) {
                    // If $item is a string, directly use it as the name
                    $itemName = $item;
                } elseif (is_array($item) && isset($item['db_name'])) {
                    // If $item is an array with 'db_name' property, use it as the name
                    $itemName = $item['db_name'];
                } else {
                    // Skip invalid item
                    continue;
                }
                // Check if the item exists in the database
                $existingItem = DatabaseRequiredModel::where('db_name', $item)->first();

                if ($existingItem) {
                    // If the item exists, push it to the existingItems array
                    $existingDB[] = $existingItem->db_id;
                } else {
                    // If the item doesn't exist, push it to the nonExistingItems array
                    $nonExistingDB[] = $itemName;
                }
            }
            // Convert arrays to strings with "|" delimiter
            $db_id = !empty($existingDB) ? implode('|', $existingDB) : '';
            $db_name = !empty($nonExistingDB) ? implode('|', $nonExistingDB) : '';
            // Convert the array to a string with "|" delimiter
            if (auth()->user()->usr_id) {
                $agencyID =  $request->agencyID > 0 ? $request->agencyID : auth()->user()->usr_agn_id;
                //Check if affiliated agency of the user is existing or not
                if (AgencyProfileModel::where('agn_id', $agencyID)->count() > 0) {
                    //Update Agency Profile additional information
                    //$action = ($id > 0) ? 'Updated Existing Proposed IS Entry: ' : 'Addew New Proposed Proposed IS Entry: ';
                    //Check is ISSP record is existing or not
                    if ($request->ssp_id > 0) {
                        $sspID = $request->ssp_id;
                    } else {
                        $humanResource = HumanResourceModel::create([
                            'ssp_agn_id' => $agencyID,
                            'ssp_date' => $request->is_sched_from == date('Y') ? date('Y-m-d') : $request->is_sched_from . '-01-01',
                            'ssp_prmnt_male' => 0,
                            'ssp_prmnt_female' => 0,
                            'ssp_cos_male' => 0,
                            'ssp_cos_female' => 0,
                            'ssp_nprmnt_male' => 0,
                            'ssp_nprmnt_female' => 0,
                        ]);
                        $sspID = $humanResource->ssp_id;
                    }
                    //Check latest status if ISSP
                    $check_status = new AgencyProfileController();
                    $getLastStatus = $check_status->cnt_status($sspID);
                    //Update or create the record if not for revision or existing for revision
                    $getAlteredData = AuditTrailLogsModel::where('log_ssp_id', $sspID)->orderBy('log_ssp_revision', 'DESC')->first();
                    $issp_record = HumanResourceModel::find($sspID);
                    if (strpos($issp_record->ssp_revision, '-curr')) {
                        $old_ssp_revision = substr($issp_record->ssp_revision, 0, -5);
                    } else {
                        $old_ssp_revision =  $getAlteredData && $getAlteredData->log_ssp_revision > 0 ? $getAlteredData->log_ssp_revision + 1 : 1;
                    }
                    //Modify the verison of the ISSP
                    if ($getLastStatus === 3) {
                        $getPropIS = ProposedISModel::where('sys_id', $id)->first();
                        $newValues = [
                            'sys_name' => $request->is_name,
                            'sys_class' => $request->is_class,
                            'sys_desc' => $request->is_description,
                            'sys_yr_start' => $request->is_sched_from,
                            'sys_yr_end' => $request->is_sched_to,
                            'sys_status' => $request->is_status,
                            'sys_strategy' => $request->is_dev_strat,
                            'sys_scheme' => $request->is_comp_scheme,
                            'sys_int_user' => $request->is_int_users,
                            'sys_ext_user' => $request->is_ext_users,
                            'sys_owner' => $request->is_sys_owner,
                            'sys_dbname' => $db_name,
                            'sys_dbid' => $db_id,
                            'sys_parent' => $request->is_parent_name,
                        ];
                        // Array to hold altered data
                        $previousRecord = $getPropIS ? $getPropIS->toArray() : [];
                        // Array to hold altered data
                        $alteredData = [];

                        if($previousRecord){
                            // Compare existing values with new values
                            foreach ($newValues as $column => $newValue) {
                                $newValueInt = is_numeric($newValue) ? intval($newValue) : $newValue;
                                $oldValue = is_numeric($previousRecord[$column]) ? intval($previousRecord[$column]) : $previousRecord[$column];
                                if ($previousRecord[$column] != null && $oldValue !== $newValueInt) {
                                    // Store the previous
                                    $alteredData[] = [
                                        'ssp_id' => $sspID,
                                        'action' => 'Update',
                                        'module' => 'Proposed IS',
                                        'mod_field' => $column,
                                        'mod_id' => $id,
                                        'old_value' => $oldValue,
                                        'new_value' => $newValueInt,
                                        'ssp_revision' => $old_ssp_revision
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
                                        'log_ssp_revision' => $change['ssp_revision']
                                    ]
                                );
                            }
                        }
                    }
                    //save or update proposed IS
                    $prop_is = ProposedISModel::updateOrCreate(
                        ['sys_id' => $id],
                        [
                            'sys_agn_id' => $agencyID,
                            'sys_name' => $request->is_name,
                            'sys_class' => $request->is_class,
                            'sys_desc' => $request->is_description,
                            'sys_yr_start' => $request->is_sched_from,
                            'sys_yr_end' => $request->is_sched_to,
                            'sys_status' => $request->is_status,
                            'sys_strategy' => $request->is_dev_strat,
                            'sys_scheme' => $request->is_comp_scheme,
                            'sys_int_user' => $request->is_int_users,
                            'sys_ext_user' => $request->is_ext_users,
                            'sys_owner' => $request->is_sys_owner,
                            'sys_dbname' => $db_name,
                            'sys_dbid' => $db_id,
                            'sys_parent' => $request->is_parent_name,
                        ]
                    );
                    if ($id == 0) {
                        // Only set sys_rank when $id is 0
                        $prop_is->sys_rank = 0;
                        $prop_is->save();

                        //Save New Added Logs
                        AuditTrailLogsModel::create(
                            [
                                'log_usr_id' => auth()->user()->usr_id,
                                'log_ssp_id' => $sspID,
                                'log_action' => 'Added Proposed IS entry with IS name:<b>' . $prop_is->sys_name . '</b>, Status:<b>' . $prop_is->sys_status . 
                                    '</b>, Dev. Strategy:<b>' . $prop_is->sys_strategy. '</b> and System Owner:<b>' . $prop_is->sys_owner . '</b>',
                                'log_module' => 'Strategic Plan / IS Strategy',  
                                'log_mod_id' => $prop_is->id,
                                'log_ssp_revision' => $old_ssp_revision ?? 0
                            ]
                        );
                    }

                    return response()->json(['status' => 'success', 'data' => null]);
                } else {
                    return response()->json(['status' => 'invalid', 'error' => "Please contact System Administrator or update your affiliated Agency instead."]);
                }
            }
        } catch (Exception $e) {
            // Rollback database changes
            DB::rollBack();

            return response()->json(['status' => 'failed', 'error' =>  "An error occured. " . $e->getMessage()]);
        }
    }

    // # Save Required Database
    public function saveDBRequired(Request $request, UserLogsController $log)
    {
        try {
            Validator::extend('withinRange', function ($attribute, $value, $parameters, $validator) use ($request) {
                $sys_serve = $request->input('is_db_served');
                if (!empty($sys_serve)) {
                    $sys_serve_array = explode(',', $sys_serve);
                    // Optional: Trim spaces around each value
                    $sys_serve_array = array_map('trim', $sys_serve_array);
                } else {
                    $sys_serve_array = [];
                }
                $starts = IsStrategyController::getValidISDate($sys_serve_array, true);
                $ends = IsStrategyController::getValidISDate($sys_serve_array, false);

                $value = strtotime($value);

                $isWithinAllRanges = true; // Initialize flag as true

                foreach ($starts as $index => $start) {
                    $start = strtotime($start);
                    $end = strtotime($ends[$index]);
                    // Check if $value falls within the current range
                    if (!($value >= $start && $value <= $end)) {
                        $isWithinAllRanges = false; // $value is not within at least one range
                        break; // No need to check further
                    }
                }
                $validator->addReplacer('withinRange', function ($message, $attribute, $rule, $parameters) {
                    if ($attribute === 'db_sched_from') {
                        return 'Start Year should be within the valid date range of the IS system/s.';
                    } elseif ($attribute === 'db_sched_to') {
                        return 'End Year should be within the valid date range of the IS system/s.';
                    }
                    return $message; // Default message if attribute is not matched
                });
                return $isWithinAllRanges;
            }, ":attribute");
            $id = $request->db_id;
            $messages = [
                'required' => 'This field is required.',
                'is_db_name.unique' => 'Name of Database already exists.',
                'db_sched_from.before_or_equal' => 'Start Year should be earlier than or equal to End Year.',
                'db_sched_to.after_or_equal' => 'End Year should be later than or equal to Start Year.',
                'db_sched_from.withinRange' => 'Start Year should be within the valid date range of the IS system/s.',
                'db_sched_to.withinRange' => 'End Year should be within the valid date range of the IS system/s.',
            ];
            //Check additional validation for Start year and End year
            $rules = [
                'db_sched_from' => 'required|before_or_equal:db_sched_to|withinRange',
                'db_sched_to' => 'required|after_or_equal:db_sched_from|withinRange',
                'is_db_name' => 'required',
                'is_db_status' => 'required',
                'is_db_description' => 'required',
                'is_db_data_archiving' => 'required',
                'is_db_owner' => 'required',
            ];
            //Check validation for Existing record
            if ($id == 0) {
                $rules['is_db_name'] .= '|unique:tblinfo_system_databases,db_name';
            }

            $validator = Validator::make($request->all(), $rules, $messages);

            if ($validator->fails()) {
                return response()->json(['status' => 'validation', 'errors' => $validator->errors()]);
            }
            //Save Database required
            //$infosys = $request->input('is_db_served');
            // Convert the array to a string with "|" delimiter
            $sys_serve2 = $request->input('is_db_served');
            if (!empty($sys_serve2)) {
                $sys_serve_array2 = explode(',', $sys_serve2);
                // Optional: Trim spaces around each value
                $sys_serve_array2 = array_map('trim', $sys_serve_array2);
            } else {
                $sys_serve_array2 = [];
            }
            $infosys_val = implode(',', $sys_serve_array2);
            //$infosys_val = !empty($infosys) ? explode(',', $infosys) : null;
            if (auth()->user()->usr_id) {
                $agencyID =  $request->agencyID > 0 ? $request->agencyID : auth()->user()->usr_agn_id;
                //Check if affiliated agency of the user is existing or not
                if (AgencyProfileModel::where('agn_id', $agencyID)->count() > 0) {
                    //Update Agency Profile additional information
                    //$action = ($id > 0) ? 'Updated Existing Database Required Entry: ' : 'Addew New Proposed Database Required Entry: ';
                    if ($request->ssp_id > 0) {
                        $sspID = $request->ssp_id;
                    } else {
                        $humanResource = HumanResourceModel::create([
                            'ssp_agn_id' => $agencyID,
                            'ssp_date' => $request->db_sched_from == date('Y') ? date('Y-m-d') : $request->db_sched_from . '-01-01',
                            'ssp_prmnt_male' => 0,
                            'ssp_prmnt_female' => 0,
                            'ssp_cos_male' => 0,
                            'ssp_cos_female' => 0,
                            'ssp_nprmnt_male' => 0,
                            'ssp_nprmnt_female' => 0,
                        ]);
                        $sspID = $humanResource->ssp_id;
                    }
                    //Check latest status if ISSP
                    $check_status = new AgencyProfileController();
                    $getLastStatus = $check_status->cnt_status($sspID);
                    //Update or create the record if not for revision or existing for revision
                    $getAlteredData = AuditTrailLogsModel::where('log_ssp_id', $sspID)->orderBy('log_ssp_revision', 'DESC')->first();
                    $issp_record = HumanResourceModel::find($sspID);
                    if (strpos($issp_record->ssp_revision, '-curr')) {
                        $old_ssp_revision = substr($issp_record->ssp_revision, 0, -5);
                    } else {
                        $old_ssp_revision =  $getAlteredData && $getAlteredData->log_ssp_revision > 0 ? $getAlteredData->log_ssp_revision + 1 : 1;
                    }
                    //Modify the verison of the ISSP
                    if ($getLastStatus === 3) {
                        $getDBReq = DatabaseRequiredModel::where('db_id', $id)->first();
                        $newValues = [
                            'db_name' => $request->is_db_name,
                            'db_desc' => $request->is_db_description,
                            'db_status' => $request->is_db_status,
                            'db_storage' => $request->is_db_data_archiving,
                            'db_int_user' => $request->is_db_int_users,
                            'db_ext_user' => $request->is_db_ext_users,
                            'db_owner' => $request->is_db_owner,
                            'db_infosys' => $infosys_val,
                            'db_yr_start' => $request->db_sched_from,
                            'db_yr_end' => $request->db_sched_to,
                        ];

                        // Array to hold altered data
                        $previousRecord = $getDBReq ? $getDBReq->toArray() : [];
                        // Array to hold altered data
                        $alteredData = [];
                        // Compare existing values with new values
                        foreach ($newValues as $column => $newValue) {
                            $newValueInt = is_numeric($newValue) ? intval($newValue) : $newValue;
                            if (isset($previousRecord[$column])) {
                                $oldValue = is_numeric($previousRecord[$column]) ? intval($previousRecord[$column]) : $previousRecord[$column];
                            } else {
                                $oldValue = '';
                            }

                            if (isset($previousRecord[$column]) && $previousRecord[$column] != null && $oldValue !== $newValueInt) {
                                // Store the previous
                                $alteredData[] = [
                                    'ssp_id' => $sspID,
                                    'action' => 'Update',
                                    'module' => 'Database Required',
                                    'mod_field' => $column,
                                    'mod_id' => $id,
                                    'old_value' => $oldValue,
                                    'new_value' => $newValueInt,
                                    'ssp_revision' => $old_ssp_revision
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
                                        'log_mod_id' => $change['mod_id'],
                                        'log_new_value' => $change['new_value'],
                                        'log_old_value' => $change['old_value'],
                                        'log_ssp_revision' => $change['ssp_revision']
                                    ]
                                );
                            }
                        }
                    }
                    //Save or update databse required information
                    $db_is = DatabaseRequiredModel::updateOrCreate(
                        ['db_id' => $id],
                        [
                            'db_agn_id' => $agencyID,
                            'db_name' => $request->is_db_name,
                            'db_desc' => $request->is_db_description,
                            'db_status' => $request->is_db_status,
                            'db_storage' => $request->is_db_data_archiving,
                            'db_int_user' => $request->is_db_int_users,
                            'db_ext_user' => $request->is_db_ext_users,
                            'db_owner' => $request->is_db_owner,
                            'db_infosys' => $infosys_val,
                            'db_yr_start' => $request->db_sched_from,
                            'db_yr_end' => $request->db_sched_to,
                        ]
                    );

                    //Save New Added Logs
                    if ($id == 0) {
                        AuditTrailLogsModel::create(
                            [
                                'log_usr_id' => auth()->user()->usr_id,
                                'log_ssp_id' =>  $sspID,
                                'log_action' => 'Added Database Required entry with DB name:<b>' . $db_is->db_name . '</b>, IS Served:<b>' . $db_is->db_infosys . 
                                    '</b>, Status:<b>' . $db_is->db_status. '</b> and Database Owner:<b>' . $db_is->db_owner . '</b>',
                                'log_module' => 'Strategic Plan / IS Strategy', 
                                'log_mod_id' => $db_is->db_id,
                                'log_ssp_revision' => $old_ssp_revision ?? 0
                            ]
                        );
                    }
                    return response()->json(['status' => 'success', 'data' => null]);
                } else {
                    return response()->json(['status' => 'invalid', 'error' => "Please contact System Administrator or update your affiliated Agency instead."]);
                }
            }
        } catch (Exception $e) {
            // Rollback database changes
            DB::rollBack();

            return response()->json(['status' => 'failed', 'error' =>  "An error occured. " . $e->getMessage()]);
        }
    }

    //getValidDate('some is name', false) -> returns all possible end dates in an array
    private static function getValidISDate($names, $isStart)
    {
        try {
            // Use whereIn to match any names in the $names array
            $query = ProposedISModel::whereIn('sys_name', $names);

            if ($isStart) {
                $results = $query->orderBy('sys_yr_start', 'ASC')->pluck('sys_yr_start')->toArray();
            } else {
                $results = $query->orderBy('sys_yr_end', 'ASC')->pluck('sys_yr_end')->toArray();
            }
            return $results;
        } catch (\Exception $e) {
            // Display the error message
            return $e->getMessage();
        }
    }

    //Save IS Strategy w/ diagrams
    public function saveISStrategy(Request $request, UserLogsController $log)
    {
        try {
            $messages = [
                'required' => 'This field is required.',
            ];
            $validator = Validator::make($request->all(), [
                'file_is_interface_chart' => 'required',
                'proposed_ntwrk_layout_chart' => 'required',
                'existing_ntwrk_layout_chart' => 'required',
            ], $messages);


            if ($validator->fails()) {
                return response()->json(['status' => 'validation', 'errors' => $validator->errors()]);
            }
            // Access request data
            $data = $request->all();
            if (auth()->user()->usr_id) {
                //Update IS Strat additional information
                $sspID = $data['ssp_id'] != 'undefined' ? $data['ssp_id'] : 0;
                $agencyID = $data['ssp_agency'] > 0 ? $data['ssp_agency'] : auth()->user()->usr_agn_id;
                $sspStartYear = $data['ssp_startYear'];
                $sspEndYear = $data['ssp_startYear'];
                //Check if affiliated agency of the user is existing or not
                if (AgencyProfileModel::where('agn_id', $agencyID)->count() > 0) {
                    //IS Interface chart
                    if ($request->hasFile('file_is_interface_chart')) {
                        $originalFile1 = $request->file('file_is_interface_chart');
                        //$modifiedFilename1 = $originalFile2->getClientOriginalName();
                        $modifiedFilename1 = $originalFile1->getClientOriginalName();
                        $originalFile1->storeAs('public/file_uploads/', $modifiedFilename1);
                        $data['file_is_interface_chart'] = $modifiedFilename1;
                    } else {
                        if ($data['file_is_interface_chart'] != '') {
                            $data['file_is_interface_chart'] = $data['file_is_interface_chart'];
                        } else {
                            $data['file_is_interface_chart'] = "";
                        }
                    }
                    //Network layout chart
                    if ($request->hasFile('proposed_ntwrk_layout_chart')) {
                        $originalFile2 = $request->file('proposed_ntwrk_layout_chart');
                        //$modifiedFilename1 = $originalFile2->getClientOriginalName();
                        $modifiedFilename2 = $originalFile2->getClientOriginalName();
                        $originalFile2->storeAs('public/file_uploads/', $modifiedFilename2);
                        $data['proposed_ntwrk_layout_chart'] = $modifiedFilename2;
                    } else {
                        if ($data['proposed_ntwrk_layout_chart'] != '') {
                            $data['proposed_ntwrk_layout_chart'] = $data['proposed_ntwrk_layout_chart'];
                        } else {
                            $data['proposed_ntwrk_layout_chart'] = "";
                        }
                    }

                    //Existing Network layout chart
                    if ($request->hasFile('existing_ntwrk_layout_chart')) {
                        $originalFile3 = $request->file('existing_ntwrk_layout_chart');
                        //$modifiedFilename1 = $originalFile2->getClientOriginalName();
                        $modifiedFilename3 = $originalFile3->getClientOriginalName();
                        $originalFile3->storeAs('public/file_uploads/', $modifiedFilename3);
                        $data['existing_ntwrk_layout_chart'] = $modifiedFilename3;
                    } else {
                        if ($data['existing_ntwrk_layout_chart'] != '') {
                            $data['existing_ntwrk_layout_chart'] = $data['existing_ntwrk_layout_chart'];
                        } else {
                            $data['existing_ntwrk_layout_chart'] = "";
                        }
                    }

                    if ($sspID > 0) {
                        //Check previous version/s
                        $check_status = new AgencyProfileController();
                        $getLastStatus = $check_status->cnt_status($sspID);
                        $getAlteredData = AuditTrailLogsModel::where('log_ssp_id', $sspID)->orderBy('log_ssp_revision', 'DESC')->first();
                        $existingRecord = HumanResourceModel::find($sspID);
                        $sts_stat = $getLastStatus;
                        //update versions
                        if (strpos($existingRecord->ssp_version, '-curr')) {
                            $old_ssp_version = $getAlteredData && $getAlteredData->log_ssp_revision > 0 ? $getAlteredData->log_ssp_revision : 1;
                            $new_ssp_version = $existingRecord->ssp_version;
                        } else {
                            $old_ssp_version =  $getAlteredData && $getAlteredData->log_ssp_revision > 0 ? $getAlteredData->log_ssp_revision + 1 : 1;
                            $new_ssp_version =  $old_ssp_version + 1 . '-curr';
                        }
                        //Modify the verison of the ISSP
                        if ($getLastStatus === 3) {
                            $newValues = [
                                'ssp_isdiagram' => $data['file_is_interface_chart'],
                                'ssp_ntwrklayout' => $data['proposed_ntwrk_layout_chart'],
                                'ssp_existing_ntwrklayout' => $data['existing_ntwrk_layout_chart'],
                            ];
                            // Array to hold altered data
                            $alteredData = [];
                            $ssp_diagrams = ResourceOrganizationalStructure::find($sspID);
                            // Compare existing values with new values
                            foreach ($newValues as $column => $newValue) {
                                $oldValue = $ssp_diagrams->$column;
                                if ($ssp_diagrams->$column != null && $oldValue !== $newValue) {
                                    // Store the previous
                                    $alteredData[] = [
                                        'ssp_id' => $sspID,
                                        'action' => 'Update',
                                        'module' => match ($column) {
                                            'ssp_isdiagram' => 'IS Interface',
                                            'ssp_ntwrklayout' => 'Network Layout',
                                            'ssp_existing_ntwrklayout' => 'Existing Network Layout',
                                            default => 'Unknown'
                                        },
                                        'mod_field' => $column,
                                        'old_value' => $oldValue,
                                        'new_value' => $newValue,
                                        'ssp_version' => $old_ssp_version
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
                                            'log_ssp_revision' => $change['ssp_version'],
                                        ]
                                    );
                                }
                            }

                            //update the revision status
                            $existingRecord->ssp_revision = $new_ssp_version ? $new_ssp_version : null;
                            $existingRecord->save();
                        }
                        //Update record
                        ResourceOrganizationalStructure::where('ssp_id', $sspID)
                            ->update([
                                'ssp_isdiagram' => $data['file_is_interface_chart'],
                                'ssp_ntwrklayout' => $data['proposed_ntwrk_layout_chart'],
                                'ssp_existing_ntwrklayout' => $data['existing_ntwrk_layout_chart'],
                            ]);
                    } else {
                        $sts_stat = 1;
                        //Save initial value to ISSP table
                        $sspRecord = HumanResourceModel::create([
                            'ssp_agn_id' => $agencyID,
                            'ssp_date' => $sspStartYear == date('Y') ? date('Y-m-d') : $sspStartYear . '-01-01',
                            'ssp_prmnt_male' => 0,
                            'ssp_prmnt_female' => 0,
                            'ssp_cos_male' => 0,
                            'ssp_cos_female' => 0,
                            'ssp_nprmnt_male' => 0,
                            'ssp_nprmnt_female' => 0,
                        ]);
                        $sspID = $sspRecord->ssp_id;
                        //dd($newlySavedId);
                        //Save SSP Diagrams
                        ResourceOrganizationalStructure::create([
                            'ssp_id' => $sspID,
                            'ssp_ict_situation' => '',
                            'ssp_isdiagram' => $data['file_is_interface_chart'],
                            'ssp_ntwrklayout' => $data['proposed_ntwrk_layout_chart'],
                            'ssp_existing_ntwrklayout' => $data['existing_ntwrk_layout_chart'],
                            'ssp_ict_orgchart' => '',
                            'ssp_ict_orgplcmnt' => '',
                        ]);
                        //Save New Added Logs
                        AuditTrailLogsModel::create(
                            [
                                'log_usr_id' => auth()->user()->usr_id,
                                'log_ssp_id' =>  $sspID,
                                'log_action' => 'Added IS Interface Diagram:  ' . $data['file_is_interface_chart'] . ' and Proposed Network Layout Diagram: ' . $data['proposed_ntwrk_layout_chart'],
                                'log_module' => 'Strategic Plan / IS Strategy', 
                            ]
                        );
                    }

                    return response()->json(['status' => 'success', 'data' => null]);
                } else {
                    return response()->json(['status' => 'invalid', 'error' => "Please contact System Administrator or update your affiliated Agency instead."]);
                }
            }
        } catch (Exception $e) {
            // Rollback database changes
            DB::rollBack();

            return response()->json(['status' => 'failed', 'error' =>  "An error occured. " . $e->getMessage()]);
        }
    }
    //Get Proposed IS records to be displayed in table
    public function getPropISList(Request $request, $start, $end, $agencyID)
    {
        try {
            $page = $request->input('page', 1);
            $perPage = $request->input('per_page', 100);
            $orderByColumn = $request->input('column', 'sys_name');
            $orderDirection = $request->input('direction', 'ASC');
            $searchString = $request->input('search', '');
            $agencyID = $agencyID > 0 ? $agencyID : auth()->user()->usr_agn_id;
            $query = ProposedISModel::query();
            if (!empty($searchString)) {
                $query->where(function ($q) use ($searchString) {
                    $q->where('sys_name', 'LIKE', "%{$searchString}%")
                        ->orWhere('sys_status', 'LIKE', "%{$searchString}%")
                        ->orWhere('sys_strategy', 'LIKE', "%{$searchString}%")
                        ->orWhere('sys_owner', 'LIKE', "%{$searchString}%");
                });
            }

            $query = $query->where('sys_yr_start', '<=', $end)->where('sys_yr_end', '>=', $start);
            $query = $query->where('sys_agn_id', $agencyID);

            $query =  $query->orderByRaw(
                'CASE 
                    WHEN sys_rank IS NOT NULL AND sys_rank != 0 THEN 0 
                    ELSE 1 
                END'
            )
                ->orderBy('sys_rank', 'ASC');
            $query->orderBy($orderByColumn, $orderDirection);
            $check_status = new AgencyProfileController();
            $ssp_rec = DB::table('tblissps')->select('ssp_id')->where('ssp_agn_id', $agencyID)->whereBetween('ssp_date', [$start . '-01-01', $end . '-12-31'])->orderBy('ssp_date', 'DESC')->first();
            return (!$ssp_rec && auth()->user()->usr_level != 3) || ($ssp_rec && $check_status->check_access($check_status->cnt_status($ssp_rec->ssp_id))) ? [] : $query->paginate($perPage, ['*'], 'page', $page);;
        } catch (Exception $e) {
            return response()->json(['status' => 'failed', 'error' =>  "An error occured. " . $e->getMessage()]);
        }
    }
    //Get Database Required records to be displayed in table
    public function getDBReqList(Request $request, $start, $end, $agencyID)
    {
        try {
            $page = $request->input('page', 1);
            $perPage = $request->input('per_page', 100);
            $orderByColumn = $request->input('column', 'db_name'); // Default order by 'db_name'
            $orderDirection = $request->input('direction', 'ASC');
            $searchString = $request->input('search', '');

            $query  = DatabaseRequiredModel::query();
            $query->where('db_yr_start', '<=', $end)->where('db_yr_end', '>=', $start);
            $agencyID = $agencyID > 0 ? $agencyID : auth()->user()->usr_agn_id;
            $query->where('db_agn_id', $agencyID);

            if (!empty($searchString)) {
                $query->where(function ($q) use ($searchString) {
                    $q->where('db_name', 'LIKE', "%{$searchString}%")
                        ->orWhere('db_status', 'LIKE', "%{$searchString}%")
                        ->orWhere('db_owner', 'LIKE', "%{$searchString}%")
                        ->orWhere('db_infosys', 'LIKE', "%{$searchString}%");
                });
            }
            $query->orderBy($orderByColumn, $orderDirection);
            $paginatedResults = $query->paginate($perPage, ['*'], 'page', $page);

            //Update db_infosys Field in Memory
            if (method_exists($paginatedResults, 'getCollection')) {
                $paginatedResults->getCollection()->transform(function ($item) {
                    // Fetch all related sys_name values
                    $isServed = ProposedISModel::select('sys_name')
                        ->whereRaw("CONCAT('|', sys_dbid, '|') LIKE '%|{$item->db_id}|%'")
                        ->pluck('sys_name')
                        ->unique() // Remove duplicates
                        ->toArray();

                    // Combine sys_name values with existing db_infosys
                    $isServedNames = !empty($isServed) ? implode(',', $isServed) : '';

                    // Concatenate with the existing db_infosys field
                    $item->db_infosys = $item->db_infosys ? $item->db_infosys . ',' . $isServedNames : $isServedNames;

                    return $item;
                });
            }
            $check_status = new AgencyProfileController();
            $ssp_rec = DB::table('tblissps')->select('ssp_id')->where('ssp_agn_id', $agencyID)->whereBetween('ssp_date', [$start . '-01-01', $end . '-12-31'])->orderBy('ssp_date', 'DESC')->first();
            $paginatedResults = (!$ssp_rec && auth()->user()->usr_level != 3) || ($ssp_rec && $check_status->check_access($check_status->cnt_status($ssp_rec->ssp_id))) ? [] : $paginatedResults;
            return $paginatedResults;
        } catch (Exception $e) {
            return response()->json(['status' => 'failed', 'error' =>  "An error occured. " . $e->getMessage()]);
        }
    }

    //Delete Records
    public function deleteISStrat($id, $type)
    {
        try {
            if ($type == 'is') {
                //Delete Proposed IS
                ProposedISModel::where('sys_id', $id)->delete();
            } else {
                //Delete any related database entry at Proposed IS
                $targetValue = $id; // The value to remove
                $delimiter = '|';  // The delimiter used in sys_dbid

                // Retrieve all records where sys_dbid contains the target value
                $is_records = ProposedISModel::where('sys_dbid', 'LIKE', "%$targetValue%")->get();

                foreach ($is_records as $record) {
                    // Split the sys_dbid value into an array
                    $sysDbIds = explode($delimiter, $record->sys_dbid);

                    // Remove the target value from the array
                    $filteredIds = array_filter($sysDbIds, function ($dbid) use ($targetValue) {
                        return $dbid !== $targetValue;
                    });

                    // Rejoin the array back into a string
                    $updatedSysDbIds = implode($delimiter, $filteredIds);

                    // Update the record with the new sys_dbid value
                    $record->sys_dbid = $updatedSysDbIds;
                    $record->save();
                }
                //Delete Database required
                DatabaseRequiredModel::where('db_id', $id)->delete();
            }

            return response()->json(['status' => 'success', 'data' => null]);
        } catch (Exception $e) {
            // Rollback database changes
            DB::rollBack();

            return response()->json(['status' => 'failed', 'error' =>  "An error occured. " . $e->getMessage()]);
        }
    }

    //Auto save as draft per field
    public function saveAsDraftISStrategy(Request $request)
    {
        $agencyID = $request->agencyID > 0 ? $request->agencyID : auth()->user()->usr_agn_id;
        $field = $request->field;
        $startYear = $request->startYear;
        $endYear = $request->endYear;
        $sspID = $request->sspID;

        // get issp
        $get_issp = HumanResourceModel::orderBy('ssp_date', 'DESC')
        ->where('ssp_agn_id', $agencyID)
        ->whereBetween('ssp_date', [$startYear.'-01-01', $endYear.'-12-31'])
        ->select('ssp_id', 'ssp_revision')->first();

        // $sspID = $get_issp->ssp_id;
        $revNo = $get_issp->ssp_revision;

        // check if revision no. exist then remove -curr or -done to be stored in audito trail logs
        if($revNo){
            $revNo = substr($revNo, 0, -5);
        }

        // get current status for revision
        $get_status = ISPStatusModel::orderBy('sts_time', 'DESC')
        ->where('sts_agn_id', $agencyID)
        ->where('sts_ssp_id', $sspID)
        ->whereBetween('sts_time', [$startYear.'-01-01', $endYear.'-12-31'])
        ->select('sts_stage', 'sts_agn_id', 'sts_ssp_id', 'sts_usr_id', 'sts_time')->first();

        $sts_stat = $get_status->sts_stage;
        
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
        if ($sspID > 0) {
            $sspID = $sspID;
            $getAlteredData = AuditTrailLogsModel::where('log_ssp_id', $sspID)->orderBy('log_ssp_revision', 'DESC')->first();
            $existingISSPRecord = HumanResourceModel::find($sspID);
            //update versions
            if (strpos($existingISSPRecord->ssp_revision, '-curr')) {
                $old_ssp_revision = substr($existingISSPRecord->ssp_revision, 0, -5);
                $new_ssp_revision = $existingISSPRecord->ssp_revision;
            } else {
                $old_ssp_revision =  $getAlteredData && $getAlteredData->log_ssp_revision > 0 ? $getAlteredData->log_ssp_revision + 1 : 1;
                $new_ssp_revision =  '1-curr';
            }
        } else {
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
                'ssp_existing_ntwrklayout' => '',
                'ssp_ict_orgchart' => '',
                'ssp_ict_orgplcmnt' => '',
            ]);
        }

        $fieldMappingsForAudit = [
            'file_is_interface_chart' => 'IS Interface',
            'proposed_ntwrk_layout_chart' => 'Existing Network Layout',
            'existing_ntwrk_layout_chart' => 'Proposed Network Layout',
        ];

        $mod_field = $fieldMappingsForAudit[$field] ?? $field;

        //Update the record from the database based on teh field given
        $fieldMappings = [
            "file_is_interface_chart" => "ssp_isdiagram",
            "proposed_ntwrk_layout_chart" => "ssp_ntwrklayout",
            "existing_ntwrk_layout_chart" => "ssp_existing_ntwrklayout",
        ];

        $table_field = $fieldMappings[$field] ?? $field;

        // Perform the update if a valid field is found
        if ($field == 'file_is_interface_chart') {
            if ($request->hasFile('file_is_interface_chart')) {
            $originalFile = $request->file('file_is_interface_chart');
            $modifiedFilename = $originalFile->getClientOriginalName();
            $originalFile->storeAs('public/file_uploads/', $modifiedFilename);
            $updatedValue = $modifiedFilename;
            } else {
            $updatedValue = $request->file_is_interface_chart;
            }

            $oldValue = ResourceOrganizationalStructure::where('ssp_id', $agencyID)->first()->$table_field;

        } else if ($field == 'proposed_ntwrk_layout_chart') {
            if ($request->hasFile('proposed_ntwrk_layout_chart')) {
            $originalFile = $request->file('proposed_ntwrk_layout_chart');
            $modifiedFilename = $originalFile->getClientOriginalName();
            $originalFile->storeAs('public/file_uploads/', $modifiedFilename);
            $updatedValue = $modifiedFilename;
            } else {
            $updatedValue = $request->proposed_ntwrk_layout_chart;
            }

            $oldValue = ResourceOrganizationalStructure::where('ssp_id', $agencyID)->first()->$table_field;
        } else {
            if ($request->hasFile('existing_ntwrk_layout_chart')) {
            $originalFile = $request->file('existing_ntwrk_layout_chart');
            $modifiedFilename = $originalFile->getClientOriginalName();
            $originalFile->storeAs('public/file_uploads/', $modifiedFilename);
            $updatedValue = $modifiedFilename;
            } else {
            $updatedValue = $request->existing_ntwrk_layout_chart;
            }

            $oldValue = ResourceOrganizationalStructure::where('ssp_id', $agencyID)->first()->$table_field;
        }


        //Modify the verison of the ISSP
        // if ($getLastStatus === 3) {
        //     //update the revision status of ISSP
        //     $existingISSPRecord->ssp_revision = $new_ssp_revision ? $new_ssp_revision : null;
        //     $existingISSPRecord->save();
        //     //store new values
        //     $newValues = [
        //         $table_field => $updatedValue
        //     ];
        //     // Array to hold altered data
        //     $alteredData = [];
            // $ssp_diagrams = ResourceOrganizationalStructure::find($sspID);
        //     // Compare existing values with new values
        //     foreach ($newValues as $column => $newValue) {
        //         $oldValue = $ssp_diagrams->$column;
        //         if ($ssp_diagrams->$column != null && $oldValue !== $newValue) {
        //             // Store the previous
        //             $action = $column === 'ssp_isdiagram' ? 'IS Interface' : 'Network Layout';
        //             AuditTrailLogsModel::create(
        //                 [
        //                     'log_usr_id' => auth()->user()->usr_id,
        //                     'log_ssp_id' => $sspID,
        //                     'log_action' => 'Update',
        //                     'log_module' => match ($column) {
        //                         'ssp_isdiagram' => 'IS Interface',
        //                         'ssp_ntwrklayout' => 'Network Layout',
        //                         'ssp_existing_ntwrklayout' => 'Existing Network Layout',
        //                         default => 'Unknown'
        //                     },
        //                     'log_action' => 'Updated ' . $action,
        //                     'log_module' => 'Strategic Plan / IS Strategy',
        //                     'log_mod_field' => $column,
        //                     'log_new_value' => $newValue,
        //                     'log_old_value' => $oldValue,
        //                     'log_ssp_revision' => $old_ssp_revision,
        //                 ]
        //             );
        //         }
        //     }
        // }

        ResourceOrganizationalStructure::where('ssp_id', $sspID)
            ->update([
                $table_field => $updatedValue
            ]);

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
                        'log_module' => 'Strategic Plan / IS Strategy',
                        'log_mod_field' => $table_field,
                        'log_new_value' => $updatedValue,
                        'log_ssp_revision' => $revNo ?? '',
                    ]
                );
    
            }
        }


        $updatedField = [
            $field => "Successfully saved as draft as of: " . Carbon::now()->format('M d, Y | h:i A'),
        ];

        // get issp
        $get_issp = HumanResourceModel::orderBy('ssp_date', 'DESC')
        ->where('ssp_agn_id', $agencyID)
        ->whereBetween('ssp_date', [$startYear.'-01-01', $endYear.'-12-31'])
        ->select('ssp_id', 'ssp_revision')->first();

        $sspID = $get_issp->ssp_id;

        // get current status for revision
        $get_status = ISPStatusModel::orderBy('sts_time', 'DESC')
        ->where('sts_agn_id', $agencyID)
        ->where('sts_ssp_id', $sspID)
        ->whereBetween('sts_time', [$startYear.'-01-01', $endYear.'-12-31'])
        ->select('sts_stage', 'sts_agn_id', 'sts_ssp_id', 'sts_usr_id', 'sts_time')->first();

        $sts_stat = $get_status->sts_stage;
        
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

        return response()->json(['updatedField' => $updatedField, 'sspID' => $sspID]);
    }
}
