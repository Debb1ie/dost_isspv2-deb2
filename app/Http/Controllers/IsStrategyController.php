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
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\UserLogsController;
use Illuminate\Support\Facades\DB;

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
    public function getInfoSys($id){
        $get_is = ProposedISModel::where('sys_id', $id)->get();
        if($get_is->isNotEmpty()){ // Check if the collection is not empty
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
                if($existingDB){
                    $db_names = implode('|', $existingDB);
                    // Update the sys_dbid property of the current item
                    $item->sys_dbname = $db_names;
                }else{
                    $item->sys_dbname = null;
                }
            });
        }  
        return response()->json($get_is);
    }

    //Get Database Required details
    public function getDBReq($id){
        $get_db = DatabaseRequiredModel::where('db_id', $id)->get();

        $get_is_served = ProposedISModel::select('sys_name')->whereRaw("CONCAT('|', sys_dbid, '|') LIKE '%|". $id ."|%'")->get();

        return response()->json([
            'database_required' => $get_db,
            'proposed_is_served' => $get_is_served,
        ]);
        //return response()->json($get_db);
    }

    // # Save Proposed IS Details
    public function saveProposedIS(Request $request, UserLogsController $log)
    {
        try{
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
                if(AgencyProfileModel::where('agn_id', $agencyID)->count() > 0){
                    //Update Agency Profile additional information
                    $action = ($id > 0) ? 'Updated Existing Proposed IS Entry: ' : 'Addew New Proposed Proposed IS Entry: ';
                    $prop_is = ProposedISModel::updateOrCreate(
                        ['sys_id' => $id],
                        [
                            'sys_agn_id' => $agencyID,
                            'sys_name' => $request->is_name,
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
                        //Set status ID
            	        $sts_stat = 1;
                    }else{
                        //Set status ID
                        $lastStatus = ISPStatusModel::orderBy('sts_time', 'DESC')->where('sts_agn_id', $agencyID)->first();
                        $sts_stat = $lastStatus && $lastStatus->sts_stage != null ? $lastStatus->sts_stage : 1;
                    }
                    //Save or update status of submission
                    ISPStatusModel::create(
                        [
                            'sts_agn_id' => $agencyID,
                            'sts_time' => date('Y-m-d H:i:s'),
                            'sts_stage' =>  $sts_stat,
                            'sts_remarks' => '',
                            'sts_usr_id' => auth()->user()->usr_id,
                        ]
                    );
                    //Save Logs
                    $log->save_logs($action. $request->db_name);

                    return response()->json(['status' => 'success', 'data' => null]);
                }else{
                    return response()->json(['status' => 'invalid', 'error' => "Please contact System Administrator or update your affiliated Agency instead."]);
                }
            }
        }catch (Exception $e) {
            // Rollback database changes
            DB::rollBack();
            
            return response()->json(['status' => 'failed', 'error' =>  "An error occured. ".$e->getMessage()]);
        }
    }

    // # Save Required Database
    public function saveDBRequired(Request $request, UserLogsController $log)
    {
        try{
            Validator::extend('withinRange', function ($attribute, $value, $parameters, $validator) use ($request) {
                $sys_serve = $request->input('is_db_served');
                if(!empty($sys_serve)) {
                    $sys_serve_array = explode(',', $sys_serve);
                    // Optional: Trim spaces around each value
                    $sys_serve_array = array_map('trim', $sys_serve_array);
                }else {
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
            $sys_serve = $request->input('is_db_served');
            if(!empty($sys_serve)) {
                $sys_serve_array = explode(',', $sys_serve);
                // Optional: Trim spaces around each value
                $sys_serve_array = array_map('trim', $sys_serve_array);
            }else {
                $sys_serve_array = [];
            }   
            $infosys_val = implode(',', $sys_serve_array);
            //$infosys_val = !empty($infosys) ? explode(',', $infosys) : null;
            if (auth()->user()->usr_id) {
                $agencyID =  $request->agencyID > 0 ? $request->agencyID : auth()->user()->usr_agn_id;
                //Check if affiliated agency of the user is existing or not
                if(AgencyProfileModel::where('agn_id', $agencyID)->count() > 0){
                    //Update Agency Profile additional information
                    $action = ($id > 0) ? 'Updated Existing Database Required Entry: ' : 'Addew New Proposed Database Required Entry: ';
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
                    if($id == 0){
                        //Set status ID
                        $sts_stat = 1;
                    }else{
                        //Set status ID
                        $lastStatus = ISPStatusModel::orderBy('sts_time', 'DESC')->where('sts_agn_id', $agencyID)->first();
                        $sts_stat = $lastStatus && $lastStatus->sts_stage != null ? $lastStatus->sts_stage : 1;
                    }
                    //Save or update status of submission
                    ISPStatusModel::create(
                        [
                            'sts_agn_id' => $agencyID,
                            'sts_time' => date('Y-m-d H:i:s'),
                            'sts_stage' =>  $sts_stat,
                            'sts_remarks' => '',
                            'sts_usr_id' => auth()->user()->usr_id,
                        ]
                    );
                    //Save Logs
                    $log->save_logs($action. $request->db_name);

                    return response()->json(['status' => 'success', 'data' => null]);
                }else{
                    return response()->json(['status' => 'invalid', 'error' => "Please contact System Administrator or update your affiliated Agency instead."]);
                }
            }
        }catch (Exception $e) {
            // Rollback database changes
            DB::rollBack();
            
            return response()->json(['status' => 'failed', 'error' =>  "An error occured. ".$e->getMessage()]);
        }
    }

    //getValidDate('some is name', false) -> returns all possible end dates in an array
    private static function getValidISDate($names, $isStart){
        try {
            // Use whereIn to match any names in the $names array
            $query = ProposedISModel::whereIn('sys_name', $names);
    
            if($isStart){
                $results = $query->orderBy('sys_yr_start', 'ASC')->pluck('sys_yr_start')->toArray();
            }else{
                $results = $query->orderBy('sys_yr_end', 'ASC')->pluck('sys_yr_end')->toArray();
            }
            return $results;
        } catch (\Exception $e) {
            // Display the error message
            return $e->getMessage();
        }
    }

    //Save IS Strategy w/ diagrams
    public function saveISStrategy(Request $request, UserLogsController $log) {
        try {   
            $messages = [
                'required' => 'This field is required.',
            ];
            $validator = Validator::make($request->all(), [
                'file_is_interface_chart' => 'required',
                'proposed_ntwrk_layout_chart' => 'required',
            ], $messages);
    
    
            if ($validator->fails()) {
                return response()->json(['status' => 'validation', 'errors' => $validator->errors()]);
            }
            // Access request data
            $data = $request->all();
            if (auth()->user()->usr_id) {
                //Update IS Strat additional information
                $sspID = $data['ssp_id'] != 'undefined' ? $data['ssp_id'] : 0;
                if($sspID > 0){
                    $sspYear = $data['ssp_endYear'];
                    $agencyID = $data['ssp_agency'];
                }else{
                    $sspYear = $data['ssp_startYear'];
                    $agencyID = auth()->user()->usr_agn_id;
                }
                //Check if affiliated agency of the user is existing or not
                if(AgencyProfileModel::where('agn_id', $agencyID)->count() > 0){
                    //IS Interface chart
                    if ($request->hasFile('file_is_interface_chart')) {
                        $originalFile1 = $request->file('file_is_interface_chart');
                        //$modifiedFilename1 = $originalFile2->getClientOriginalName();
                        $modifiedFilename1 = $originalFile1->getClientOriginalName();
                        $originalFile1->storeAs('public/file_uploads/', $modifiedFilename1); 
                        $data['file_is_interface_chart'] = $modifiedFilename1;
                    } else {
                        if($data['file_is_interface_chart'] != ''){
                            $data['file_is_interface_chart'] = $data['file_is_interface_chart'];
                        }else{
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
                        if($data['proposed_ntwrk_layout_chart'] != ''){
                            $data['proposed_ntwrk_layout_chart'] = $data['proposed_ntwrk_layout_chart'];
                        }else{
                            $data['proposed_ntwrk_layout_chart'] = "";
                        }
                    }
                    if($sspID > 0){
                        ResourceOrganizationalStructure::where('ssp_id', $sspID)
                            ->update([
                                'ssp_isdiagram' => $data['file_is_interface_chart'],
                                'ssp_ntwrklayout' => $data['proposed_ntwrk_layout_chart'],
                            ]);
                        //Set status ID
            	        $sts_stat = 1;
                    }else{
                        //Save initial value to ISSP table
                        $ssp = HumanResourceModel::create([
                            'ssp_agn_id' => $agencyID,
                            'ssp_date' => DB::raw('YEAR(ssp_date)') ==  $sspYear ? date('Y-m-d') : $sspYear.'-01-01',
                            'ssp_prmnt_male' => 0,
                            'ssp_prmnt_female' => 0,
                            'ssp_cos_male' => 0,
                            'ssp_cos_female' => 0,
                            'ssp_nprmnt_male' => 0,
                            'ssp_nprmnt_female' => 0,
                        ]);
                        $newlySavedId = $ssp->ssp_id;
                        //dd($newlySavedId);
                        //Save SSP Diagrams
                        ResourceOrganizationalStructure::create([
                            'ssp_id' => $newlySavedId,
                            'ssp_ict_situation' => '',
                            'ssp_isdiagram' => $data['file_is_interface_chart'],
                            'ssp_ntwrklayout' => $data['proposed_ntwrk_layout_chart'],
                            'ssp_ict_orgchart' => '',
                            'ssp_ict_orgplcmnt' => '',
                        ]);

                        //Set status ID
                        $lastStatus = ISPStatusModel::orderBy('sts_time', 'DESC')->where('sts_agn_id', $agencyID)->first();
                        $sts_stat = $lastStatus && $lastStatus->sts_stage != null ? $lastStatus->sts_stage : 1;
                    }
                    //Save or update status of submission
                    ISPStatusModel::create(
                        [
                            'sts_agn_id' => $agencyID,
                            'sts_time' => date('Y-m-d H:i:s'),
                            'sts_stage' =>  $sts_stat,
                            'sts_remarks' => '',
                            'sts_usr_id' => auth()->user()->usr_id,
                        ]
                    );
                    //Save Logs
                    $log->save_logs('Updated IS Strategy Record of Agency number:'.$agencyID);
                    return response()->json(['status' => 'success', 'data' => null]);
                }else{
                    return response()->json(['status' => 'invalid', 'error' => "Please contact System Administrator or update your affiliated Agency instead."]);
                }
            }
        }catch (Exception $e) {
            // Rollback database changes
            DB::rollBack();
            
            return response()->json(['status' => 'failed', 'error' =>  "An error occured. ".$e->getMessage()]);
        }
    }
    //Get Proposed IS records to be displayed in table
    public function getPropISList(Request $request, $start, $end, $agencyID){
        try{
            $page = $request->input('page', 1); 
            $perPage = $request->input('per_page', 100); 
            $orderByColumn = $request->input('column', 'sys_name'); 
            $orderDirection = $request->input('direction', 'ASC'); 
            $searchString = $request->input('search', ''); 
        
            $query = ProposedISModel::query();
            if (!empty($searchString)) {
                $query->where(function($q) use ($searchString) {
                    $q->where('sys_name', 'LIKE', "%{$searchString}%")
                      ->orWhere('sys_status', 'LIKE', "%{$searchString}%")
                      ->orWhere('sys_strategy', 'LIKE', "%{$searchString}%")
                      ->orWhere('sys_owner', 'LIKE', "%{$searchString}%");
                });
            }

            $query = $query->where('sys_yr_start', '<=', $end)->where('sys_yr_end', '>=', $start);

            if($agencyID > 0){
                $query = $query->where('sys_agn_id', $agencyID);
            }else{
                $query = $query->where('sys_agn_id', auth()->user()->usr_agn_id);
            }
            $query =  $query->orderByRaw(
                'CASE 
                    WHEN sys_rank IS NOT NULL AND sys_rank != 0 THEN 0 
                    ELSE 1 
                END'
            )
            ->orderBy('sys_rank', 'ASC');
            $query->orderBy($orderByColumn, $orderDirection);
            return $query->paginate($perPage, ['*'], 'page', $page);
        }
        catch (Exception $e) {
            return response()->json(['status' => 'failed', 'error' =>  "An error occured. ".$e->getMessage()]);
        }
    }
    //Get Database Required records to be displayed in table
    public function getDBReqList(Request $request, $start, $end, $agencyID)
    {
        try{
            $page = $request->input('page', 1);
            $perPage = $request->input('per_page', 100);
            $orderByColumn = $request->input('column', 'db_name'); // Default order by 'db_name'
            $orderDirection = $request->input('direction', 'ASC');
            $searchString = $request->input('search', '');
    
            $updateInfosysQuery  = DatabaseRequiredModel::query();
            $updateInfosysQuery->where('db_yr_start', '<=', $end)->where('db_yr_end', '>=', $start);
            
            if($agencyID > 0){
                $updateInfosysQuery->where('db_agn_id', $agencyID);
            }else{
                $updateInfosysQuery->where('db_agn_id', auth()->user()->usr_agn_id);
            }

            $itemsToUpdate = $updateInfosysQuery->get();

            foreach ($itemsToUpdate as $item) {
                $isServed = ProposedISModel::select('sys_name')
                    ->whereRaw("CONCAT('|', sys_dbid, '|') LIKE '%|{$item->db_id}|%'")
                    ->pluck('sys_name')
                    ->unique() 
                    ->toArray();
                
                // Combine sys_name values with db_infosys
                $isServedNames = !empty($isServed) ? implode(',', $isServed) : '';
                
                // Ensure unique and concatenated values
                $existingInfosys = !empty($item->db_infosys) ? explode(',', $item->db_infosys) : [];
                $combinedInfosys = array_unique(array_merge($existingInfosys, $isServed));
                $item->db_infosys = implode(',', $combinedInfosys);
                
                $item->save();
            }

            //Apply search filters
            $query = DatabaseRequiredModel::query();
            $query->where('db_yr_start', '<=', $end)
                ->where('db_yr_end', '>=', $start);

            if ($agencyID > 0) {
                $query->where('db_agn_id', $agencyID);
            } else {
                $query->where('db_agn_id', auth()->user()->usr_agn_id);
            }

            if (!empty($searchString)) {
                $query->where(function ($q) use ($searchString) {
                    $q->where('db_name', 'LIKE', "%{$searchString}%")
                    ->orWhere('db_status', 'LIKE', "%{$searchString}%")
                    ->orWhere('db_owner', 'LIKE', "%{$searchString}%")
                    ->orWhere('db_infosys', 'LIKE', "%{$searchString}%");
                });
            }

            $query->orderBy($orderByColumn, $orderDirection);
            return $query->paginate($perPage, ['*'], 'page', $page);
        }
        catch (Exception $e) {
            return response()->json(['status' => 'failed', 'error' =>  "An error occured. ".$e->getMessage()]);
        }
    }

    //Get proposed IS per database required entry
    public function getISRecords($sysID){
        $get_is_served = ProposedISModel::select('sys_name')->whereRaw("CONCAT('|', sys_dbid, '|') LIKE '%|". $sysID ."|%'")->get();
        // $get_is = ProposedISModel::whereRaw('FIND_IN_SET(?, sys_db_id)', [$sysID])->get();
        // $get_is_list = !empty($get_is) ? implode('|', $get_is) : '';
        return response()->json(['get_is_served' => $get_is_served]);
    }

    //Delete Records
    public function deleteISStrat($id, $type){
        try{
            if($type == 'is'){
                //Delete Proposed IS
                ProposedISModel::where('sys_id', $id)->delete();
            }else{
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
        }catch (Exception $e) {
            // Rollback database changes
            DB::rollBack();
            
            return response()->json(['status' => 'failed', 'error' =>  "An error occured. ".$e->getMessage()]);
        }
    }
}
