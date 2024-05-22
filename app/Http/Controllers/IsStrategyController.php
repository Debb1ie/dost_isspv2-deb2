<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\HumanResourceModel;
use App\Models\ResourceOrganizationalStructure;
use App\Models\DatabaseRequiredModel;
use App\Models\ProposedISModel;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\UserLogsController;
use Illuminate\Support\Facades\DB;

class IsStrategyController extends Controller
{
    //Get list of Databases Required
    public function getDBReqs()
    {
        $db_reqs = DatabaseRequiredModel::where('db_agn_id', auth()->user()->usr_agn_id)
                ->orderBy('db_name', 'ASC')
                ->get();

        return response()->json($db_reqs);
    }

    //Get list of proposed IS
    public function getPropIS()
    {
        $is_list = ProposedISModel::where('sys_agn_id', auth()->user()->usr_agn_id)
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
                $db_names = implode('|', $existingDB);
                // Update the sys_dbid property of the current item
                $combined_sys_dbname = $item->sys_dbname ? $item->sys_dbname . '|' . $db_names : $db_names;
                $item->sys_dbname = $combined_sys_dbname;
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
            //Check Database required
            $existingDB = [];
            $nonExistingDB = [];
            $db_req = $request->input('is_db_required');
            foreach ($db_req as $item) {
                // Check if the item exists in the database
                $existingItem = DatabaseRequiredModel::where('db_name', $item)->first();
        
                if ($existingItem) {
                    // If the item exists, push it to the existingItems array
                    $existingDB[] = $existingItem->db_id;
                } else {
                    // If the item doesn't exist, push it to the nonExistingItems array
                    $nonExistingDB[] = $item;
                }
            }
            // Convert arrays to strings with "|" delimiter
            $db_id = implode('|', $existingDB);
            $db_name = implode('|', $nonExistingDB);
            // Convert the array to a string with "|" delimiter
            if (auth()->user()->usr_id) {
                //Update Agency Profile additional information
                if($id){
                    $action = "Updated Existing Proposed IS Entry: " . $request->is_name;
                    $prop_is = ProposedISModel::where('sys_id', $id)
                    ->update([
                        'sys_agn_id' => auth()->user()->usr_agn_id,
                        'sys_name' => $request->is_name,
                        'sys_rank' => 0,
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
                    ]);
                }else{
                    $action = "Addew New Proposed IS Entry: " . $request->is_name;
                    $prop_is = ProposedISModel::create([
                        'sys_agn_id' => auth()->user()->usr_agn_id,
                        'sys_name' => $request->is_name,
                        'sys_rank' => 0,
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
                    ]);
                }
                //Save Logs
                $log->save_logs($action);

                return response()->json(['status' => 'success', 'data' => null]);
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
            $id = $request->db_id;
            $infosys = $request->input('is_db_served');
            // Convert the array to a string with "|" delimiter
            $infosys_val = implode('|', $infosys);
            if (auth()->user()->usr_id) {
                //Update Agency Profile additional information
                if($id){
                    $action = "Updated Existing Database Required Entry: " . $request->db_name;
                    $db_is = DatabaseRequiredModel::where('db_id', $id)
                    ->update([
                        'db_agn_id' => auth()->user()->usr_agn_id,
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
                    ]);
                }else{
                    $action = "Addew New Proposed Database Required Entry: " . $request->db_name;
                    $db_is = DatabaseRequiredModel::create([
                        'db_agn_id' => auth()->user()->usr_agn_id,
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
                    ]);
                }
                //Save Logs
                $log->save_logs($action);

                return response()->json(['status' => 'success', 'data' => null]);
            }
        }catch (Exception $e) {
            // Rollback database changes
            DB::rollBack();
            
            return response()->json(['status' => 'failed', 'error' =>  "An error occured. ".$e->getMessage()]);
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
                //IS Interface chart
                if ($request->hasFile('file_is_interface_chart')) {
                    $originalFile1 = $request->file('file_is_interface_chart');
                    //$modifiedFilename1 = $originalFile2->getClientOriginalName();
                    $modifiedFilename1 = time(). 'ISI-'. $originalFile1->getClientOriginalName();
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
                    $modifiedFilename2 = time(). 'NLC-'. $originalFile2->getClientOriginalName();
                    $originalFile2->storeAs('public/file_uploads/', $modifiedFilename2); 
                    $data['proposed_ntwrk_layout_chart'] = $modifiedFilename2;
                } else {
                    if($data['proposed_ntwrk_layout_chart'] != ''){
                        $data['proposed_ntwrk_layout_chart'] = $data['proposed_ntwrk_layout_chart'];
                    }else{
                        $data['proposed_ntwrk_layout_chart'] = "";
                    }
                }
                //Update IS Strat additional information
                //$cnt_rec = HumanResourceModel::where('ssp_agn_id', auth()->user()->usr_agn_id)->count();
                $ssp_id = $data['ssp_id'];
                if($ssp_id){
                   ResourceOrganizationalStructure::where('ssp_id', $ssp_id)
                    ->update([
                        'ssp_isdiagram' => $data['file_is_interface_chart'],
                        'ssp_ntwrklayout' => $data['proposed_ntwrk_layout_chart'],
                    ]);
                }else{
                    //Save initial value to ISSP table
                    $ssp = HumanResourceModel::create([
                        'ssp_agn_id' => auth()->user()->usr_agn_id,
                        'ssp_date' => date('Y-m-d'),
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
                        'ssp_mssn_critical' => '',
                        'ssp_ofc_automation' => '',
                        'ssp_web_presence' => '',
                        'ssp_isdiagram' => $data['file_is_interface_chart'],
                        'ssp_ntwrklayout' => $data['proposed_ntwrk_layout_chart'],
                        'ssp_ict_orgchart' => '',
                        'ssp_ict_orgplcmnt' => '',
                    ]);
                }

                //Update Proposed IS Ranking
                $tableDataISJSON = $request->input('tableDataIS');

                // Decode the JSON string to an array
                $tableDataIS = json_decode($tableDataISJSON, true);
            
                // Loop through the array and process each item
                foreach ($tableDataIS as $item) {
                    // Access each item's properties
                    $ranking = $item['ranking'];
                    $sys_id = $item['sys_id'];
                    
                    //update each item according to rank
                    ProposedISModel::where('sys_id', $sys_id)
                    ->update([
                        'sys_rank' => $ranking,
                    ]);
                }            

                //Save Logs
                $log->save_logs('Updated IS Strategy Record with ID number:');
            }
            return response()->json(['status' => 'success', 'data' => null]);
        }catch (Exception $e) {
            // Rollback database changes
            DB::rollBack();
            
            return response()->json(['status' => 'failed', 'error' =>  "An error occured. ".$e->getMessage()]);
        }
    }
    //Get Proposed IS records to be displayed in table
    public function getPropISList(){
        try {
            $query = ProposedISModel::orderBy('sys_rank', 'ASC')->get();
            return $query;
        } catch (\Exception $e) {
            // Display the error message
            return $e->getMessage();
        }
    }
    //Get Database Required records to be displayed in table
    public function getDBReqList()
    {
        try {
            $query = DatabaseRequiredModel::orderBy('db_name', 'ASC')->get();
            return $query;
        } catch (\Exception $e) {
            // Display the error message
            return $e->getMessage();
        }
    }

    //Delete Records
    public function deleteISStrat($id, $type){
        try{
            if($type == 'is'){
                ProposedISModel::where('sys_id', $id)->delete();
            }else{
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
