<?php

namespace App\Http\Controllers\Library;

use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Http\Controllers\Controller;
use App\Models\LibraryOffices;
use App\Models\AgencyProfileModel;
use App\Http\Controllers\UserLogsController;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class OfficeController extends Controller
{
    //Get List of Agencies / Institutions
    public function getOffice(Request $request)
    {
        try{
            $page = $request->input('page', 1); 
            $perPage = $request->input('per_page', 100); 
            $orderByColumn = $request->input('column', 'ofc_code'); 
            $orderDirection = $request->input('direction', 'ASC'); 
            $searchString = $request->input('search', ''); 


            $query = LibraryOffices::query();

            // Apply search filter if searchString is provided
            if (!empty($searchString)) {
                $query->where(function($q) use ($searchString) {
                    $q->where('ofc_code', 'LIKE', "%{$searchString}%")
                    ->orWhere('ofc_name', 'LIKE', "%{$searchString}%")
                    ->orWhere('ofc_head_fname', 'LIKE', "%{$searchString}%")
                    ->orWhere('ofc_head_lname', 'LIKE', "%{$searchString}%")
                    ->orWhere('ofc_head_mi', 'LIKE', "%{$searchString}%")
                    ->orWhere('ofc_head_sfx', 'LIKE', "%{$searchString}%");
                });
            }

            // Apply user level filter
            if(auth()->user()->usr_level == 3){
                $query->where('ofc_agn_id', auth()->user()->usr_agn_id);
            }

            // Apply ordering
            $query->orderBy($orderByColumn, $orderDirection);
            $query->distinct();

            // Return paginated result
            return $query->paginate($perPage, ['*'], 'page', $page);
        }catch (Exception $e) {
            return response()->json(['status' => 'failed', 'error' =>  "An error occured. ".$e->getMessage()]);
        }
        
    }

    //Get List of Offices to be displayed as options
    public function getOfficeList()
    {
        $office_list = LibraryOffices::orderBy('ofc_name', 'ASC');
        if(auth()->user()->usr_level == 3){
            $office_list->where('ofc_agn_id', auth()->user()->usr_agn_id);
        }
        return response()->json($office_list->get());
    }

    //Save Agency / Institution record
    public function saveOffice(Request $request, UserLogsController $log) {
        try{            
            $messages = [
                'required' => 'This field is required.',
                'ofc_name.unique' => 'Name of Office already exists.',
            ];
            $rules = [
                'ofc_name' => 'required',
                'ofc_code' => 'required',
                'ofc_head_fname' => 'required',
                'ofc_head_lname' => 'required',
                'ofc_function' => 'required',
            ];
            // Conditionally add the unique rule only if id is 0
            if ($request->ofc_id == 0) {
                $rules['ofc_name'] .= '|unique:tbldost_agency_offices';
            }else{
                $rules['ofc_name'] .= '|unique:tbldost_agency_offices,ofc_name,' . $request->ofc_id . ',ofc_id';
            }

            $validator = Validator::make($request->all(), $rules, $messages);   
    
            if ($validator->fails()) {
                return response()->json(['status' => 'validation', 'errors' => $validator->errors()]);
            }
            // Access request data
            $data = $request->all();
            if (auth()->user()->usr_id) {
                //Check if affiliated agency of the user is existing or not
                if(AgencyProfileModel::where('agn_id', auth()->user()->usr_agn_id)->count() > 0){
                    //Save or update agency record
                    $action = ($data['ofc_id'] > 0) ? 'Updated Existing Office Entry: ' : 'Added New Office Entry: ';
                    $middle_initial = empty($data['ofc_head_mi']) ? '' : (Str::endsWith($data['ofc_head_mi'], '.') ? $data['ofc_head_mi'] : $data['ofc_head_mi'].'.');
                    
                    $data['ofc_agency'] = auth()->user()->usr_agn_id;

                    //Save or update agency record
                    $office_rec = LibraryOffices::updateOrCreate(
                        ['ofc_id' => $data['ofc_id']],
                        [
                            'ofc_agn_id' => $data['ofc_agency'],
                            'ofc_code' => strtoupper($data['ofc_code']),
                            'ofc_name' =>  $data['ofc_name'],
                            'ofc_head_fname' => $data['ofc_head_fname'],
                            'ofc_head_mi' => $middle_initial,
                            'ofc_head_lname' => $data['ofc_head_lname'],
                            'ofc_head_sfx' => $data['ofc_head_sfx'],
                            'ofc_ofc_id' => $data['ofc_parent'],
                            'ofc_function' => $data['ofc_function'],
                        ]
                    );

                    //Save Logs
                    $log->save_logs($action . $data['ofc_name']);

                    return response()->json(['status' => 'success', 'data' => null, 'officeID' => $office_rec->ofc_id]);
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

    //Delete office record
    public function deleteOffice($id){
        try{
            LibraryOffices::where('ofc_id', $id)->delete();
    
            return response()->json(['status' => 'success', 'data' => null]);
        }catch (Exception $e) {
            // Rollback database changes
            DB::rollBack();
            
            return response()->json(['status' => 'failed', 'error' =>  "An error occured. ".$e->getMessage()]);
        }
    }
}