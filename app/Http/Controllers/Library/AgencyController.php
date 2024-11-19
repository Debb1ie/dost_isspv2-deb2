<?php

namespace App\Http\Controllers\Library;

use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Http\Controllers\Controller;
use App\Models\AgencyProfileModel;
use App\Models\User;
use App\Models\HumanResourceModel;
use App\Models\ISPStatusModel;
use App\Http\Controllers\UserLogsController;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class AgencyController extends Controller
{
    //Get List of Agencies / Institutions
    public function getAgency()
    {
        $query = AgencyProfileModel::orderBy('agn_code', 'ASC')->get();
        return $query;
    }

    public function getAgenciesWithPagination(Request $request)
    {
        try {
            $page = $request->input('page', 1); 
            $perPage = $request->input('per_page', 100); 
            $orderByColumn = $request->input('column', 'agn_code'); 
            $orderDirection = $request->input('direction', 'ASC'); 
            $searchString = $request->input('search', ''); 
        
            $query = AgencyProfileModel::query();
            if (!empty($searchString)) {
                $query->where(function($q) use ($searchString) {
                    $q->where('agn_code', 'LIKE', "%{$searchString}%")
                    ->orWhere('agn_name', 'LIKE', "%{$searchString}%")
                    ->orWhere('agn_head_fname', 'LIKE', "%{$searchString}%")
                    ->orWhere('agn_head_lname', 'LIKE', "%{$searchString}%")
                    ->orWhere('agn_head_mi', 'LIKE', "%{$searchString}%")
                    ->orWhere('agn_head_sfx', 'LIKE', "%{$searchString}%")
                    ->orWhere('agn_website', 'LIKE', "%{$searchString}%");
                });
            }
            //$query->where('agn_code', '!=', 'DOST-CO');
            $query->where('agn_isActive', 1);
            $query->orderBy($orderByColumn, $orderDirection);
            $query->distinct();
        
            // Use paginate method for infinite scrolling
            return $query->paginate($perPage, ['*'], 'page', $page);
        } catch (Exception $e) {
            return response()->json(['status' => 'failed', 'error' =>  "An error occured. ".$e->getMessage()]);
        }
    }


    //Save Agency / Institution record
    public function saveAgency(Request $request, UserLogsController $log) {
        try{
            $messages = [
                'required' => 'This field is required.',
                'agn_website.url' => 'Please enter a valid website URL.',
                'agn_code.unique' => 'Agency Code / Alias already exists.',
                'agn_name.unique' => 'Name of Agency already exists.',
                'agn_website.unique' => 'Agency Official Website Link already exists.',
                'agn_head_mi.max' => 'Middle Initial should not exceed 5 character.',
                'agn_code.max' => 'Agency Code / Alias should not exceed 8 characters.',
                'agn_head_sfx.max' => 'Suffix should not exceed 10 characters.',
            ];
            $rules = [
                'agn_code' => 'required|max:8',
                'agn_name' => 'required',
                'agn_group' => 'required',
                'agn_website' => 'required|url',
                'agn_head_fname' => 'required',
                'agn_head_lname' => 'required',
                'agn_head_mi' => 'max:5',
                'agn_head_sfx' => 'max:10',
            ];
            
            // Conditionally add the unique rule only if agn_id is 0
            if ($request->agn_id == 0) {
                $rules['agn_name'] .= '|unique:tbldost_agencies';
                $rules['agn_website'] .= '|unique:tbldost_agencies';
            }else{
                $rules['agn_name'] .= '|unique:tbldost_agencies,agn_name,' . $request->agn_id . ',agn_id';
                $rules['agn_website'] .= '|unique:tbldost_agencies,agn_website,' . $request->agn_id . ',agn_id';
            }
            
            $validator = Validator::make($request->all(), $rules, $messages);
            
            if ($validator->fails()) {
                return response()->json(['status' => 'validation', 'errors' => $validator->errors()]);
            }
            // Access request data
            $data = $request->all();
            if (auth()->user()->usr_id) {
                $middle_initial = empty($data['agn_head_mi']) ? '' : (Str::endsWith($data['agn_head_mi'], '.') ? $data['agn_head_mi'] : $data['agn_head_mi'].'.');
                //Save or update agency record
                if($data['agn_id'] > 0){
                    //Check for agency logo data
                    if ($request->hasFile('agn_logo')) {
                        $originalFile = $request->file('agn_logo');
                        $modifiedFilename = $originalFile->getClientOriginalName();
                        $originalFile->storeAs('public/file_uploads/', $modifiedFilename); 
                        $data['agn_logo'] = $modifiedFilename;
                    } else {
                        if($data['agn_logo'] != ''){
                            $data['agn_logo'] = $data['agn_logo'];
                        }else{
                            $data['agn_logo'] = "";
                        }
                    }
                    $action = "Updated Existing Agency/Institution Entry: " . $data['agn_name'];
                    $agency_rec = AgencyProfileModel::where('agn_id', $data['agn_id'])
                    ->update([
                        'agn_code' => strtoupper($data['agn_code']),
                        'agn_name' => $data['agn_name'],
                        'agn_group' => $data['agn_group'],
                        'agn_website' => $data['agn_website'],
                        'agn_head_fname' => $data['agn_head_fname'],
                        'agn_head_mi' => $middle_initial,
                        'agn_head_lname' => $data['agn_head_lname'],
                        'agn_head_sfx' => $data['agn_head_sfx'],
                        'agn_logo' => $data['agn_logo'],
                        'agn_dt_added' => date('Y-m-d'),
                    ]);
                }else{
                    $action = "Added New Agency/Institution Entry: " . $data['agn_name'];
                    $agency_rec = AgencyProfileModel::create([
                        'agn_code' => strtoupper($data['agn_code']),
                        'agn_name' => $data['agn_name'],
                        'agn_head_fname' => $data['agn_head_fname'],
                        'agn_head_mi' => $middle_initial,
                        'agn_head_lname' => $data['agn_head_lname'],
                        'agn_head_sfx' => $data['agn_head_sfx'],
                        'agn_cntct_fname' => '',
                        'agn_cntct_mi' => '',
                        'agn_cntct_lname' => '',
                        'agn_cntct_sfx' => '',
                        'agn_cntct_num' => '',
                        'agn_cntct_email' =>'',
                        'agn_group' => $data['agn_group'],
                        'agn_website' => $data['agn_website'],
                        'agn_isp_fname' => '',
                        'agn_isp_mi' => '',
                        'agn_isp_lname' => '',
                        'agn_isp_sfx' => '',
                        'agn_isp_position' => '',
                        'agn_isp_office' => '',
                        'agn_isp_email' => '',
                        'agn_isp_contact' => '',
                        'agn_plantilla' => 0,
                        'agn_regional' => 0,
                        'agn_provincial' => 0,
                        'agn_other_offices' => 0,
                        'agn_logo' => $data['agn_logo'],
                        'agn_dt_added' => date('Y-m-d'),
                    ]);
                }

                //Save Logs
                $log->save_logs($action);
                $agencyId = $data['agn_id'] > 0 ? $data['agn_id'] : $agency_rec->agn_id;
                return response()->json(['status' => 'success', 'agencyID' => $agencyId, 'agencyName' => $data['agn_name']]);
            }
        }catch (Exception $e) {
            // Rollback database changes
            DB::rollBack();
            
            return response()->json(['status' => 'failed', 'error' =>  "An error occured. ".$e->getMessage()]);
        }      
    }

    //Check existing record prior deletion
    public function checkExistingRecord($id){
        try{
            // Define a list of tables and their foreign key columns that reference agn_id
            $relatedTables = [
                'tbldost_agency_profiles' => 'agn_id',
                'tblissps' => 'ssp_agn_id',
                'tblict_projects' => 'prj_agn_id',
                'tblinfo_systems' => 'sys_agn_id',
                'tblinfo_system_databases' => 'db_agn_id',
                'tblict_equipment_services' => 'ict_agn_id',
                'tblresource_requirements' => 'res_agn_id',  
            ];

            foreach ($relatedTables as $table => $foreignKeyColumn) {
                // Check if there are any records in the related tables
                $exists = DB::table($table)
                            ->where($foreignKeyColumn, $id)
                            ->exists();

                if ($exists) {
                    // If any related records exist, return an error or a message
                    return response()->json(['status' => 'hasExistingRecord', 'data' => null]);
                    //return response()->json(['error' => 'Cannot delete agency profile. Related records exist.'], 400);
                }
            }

            // If no related records exist, proceed with deleting the agency profile and user accounts
            User::where('usr_agn_id', $id)->delete();
            //Delete Agency record
            AgencyProfileModel::where('agn_id', $id)->delete();
    
            return response()->json(['status' => 'success', 'data' => null]);
        }catch (Exception $e) {
            // Rollback database changes
            DB::rollBack();
            
            return response()->json(['status' => 'failed', 'error' =>  "An error occured. ".$e->getMessage()]);
        }
    }

    //Delete or deactivate agency record
    public function deleteAgency($id){
        try{
            //Update user's assigned agency ID
            User::where('usr_agn_id', $id)->update(['usr_agn_id' => 0, 'usr_ofc_id' => 0, 'usr_active' => 0]);

            //Delete related SSP ID record
            //HumanResourceModel::where('ssp_agn_id', $id)->delete();

            //Delete ISSP status related records
            //ISPStatusModel::where('sts_agn_id', $id)->delete();

            //Delete Agency record
            AgencyProfileModel::where('agn_id', $id)->update(['agn_isActive' => 0]);
    
            return response()->json(['status' => 'success', 'data' => null]);
        }catch (Exception $e) {
            // Rollback database changes
            DB::rollBack();
            
            return response()->json(['status' => 'failed', 'error' =>  "An error occured. ".$e->getMessage()]);
        }
    }
}