<?php

namespace App\Http\Controllers\Library;

use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Http\Controllers\Controller;
use App\Models\LibraryFundingSource;
use App\Http\Controllers\UserLogsController;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class FundingSourceController extends Controller
{
    //Get List of Funding SOurces

    public function getFundingList()
    {
        $query = LibraryFundingSource::orderBy('fnd_id', 'ASC')->get();
        return $query;
    }

    public function getFundingListWithPagination(Request $request)
    {
        try{
            $page = $request->input('page', 1); 
            $perPage = $request->input('per_page', 100); 
            $orderByColumn = $request->input('column', 'fnd_code'); 
            $orderDirection = $request->input('direction', 'ASC'); 
            $searchString = $request->input('search', ''); 
    
            $query = LibraryFundingSource::query();
            if (!empty($searchString)) {
                $query->where(function($q) use ($searchString) {
                    $q->where('fnd_code', 'LIKE', "%{$searchString}%")
                    ->orWhere('fnd_name', 'LIKE', "%{$searchString}%");
                });
            }
            $query->orderBy($orderByColumn, $orderDirection);
            $query->distinct();
    
            // Use paginate method for infinite scrolling
            return $query->paginate($perPage, ['*'], 'page', $page);
        }
        catch (Exception $e) {
            return response()->json(['status' => 'failed', 'error' =>  "An error occured. ".$e->getMessage()]);
        }  
    }


    //Save Funding SOurce record
    public function saveFunding(Request $request, UserLogsController $log) {
        try{
            $messages = [
                'required' => 'This field is required.',
                'fnd_code.unique' => 'Funding Source Code already exists.',
                'fnd_name.unique' => 'Funding Source Name already exists.',
            ];
            $rules = [
                'fnd_code' => 'required',
                'fnd_name' => 'required',
            ];
            
            // Conditionally add the unique rule only if id is 0
            if ($request->fnd_id == 0) {
                $rules['fnd_code'] .= '|unique:tbl_library_funding_source';
                $rules['fnd_name'] .= '|unique:tbl_library_funding_source';
            }else{
                $rules['fnd_code'] .= '|unique:tbl_library_funding_source,fnd_code,' . $request->fnd_id . ',fnd_id';
                $rules['fnd_name'] .= '|unique:tbl_library_funding_source,fnd_name,' . $request->fnd_id . ',fnd_id';
            }
            
            $validator = Validator::make($request->all(), $rules, $messages);    
    
            if ($validator->fails()) {
                return response()->json(['status' => 'validation', 'errors' => $validator->errors()]);
            }
            // Access request data
            $data = $request->all();
            if (auth()->user()->usr_id) {
                $action = ($data['fnd_id'] > 0) ? 'Updated Existing Funding Source Entry: ' : 'Added New Funding Source Entry: ';
                //Save or update funding source record
                LibraryFundingSource::updateOrCreate(
                    ['fnd_id' => $data['fnd_id']],
                    [
                        'fnd_code' => strtoupper($data['fnd_code']),
                        'fnd_name' => $data['fnd_name'],
                    ]
                );

                //Save Logs
                $log->save_logs($action . $data['fnd_name']);

                return response()->json(['status' => 'success', 'data' => null]);
            }
        }catch (Exception $e) {
            // Rollback database changes
            DB::rollBack();
            
            return response()->json(['status' => 'failed', 'error' =>  "An error occured. ".$e->getMessage()]);
        }      
    }

    //Delete Funding source record
    public function deleteFunding($id){
        try{
            LibraryFundingSource::where('fnd_id', $id)->delete();
    
            return response()->json(['status' => 'success', 'data' => null]);
        }catch (Exception $e) {
            // Rollback database changes
            DB::rollBack();
            
            return response()->json(['status' => 'failed', 'error' =>  "An error occured. ".$e->getMessage()]);
        }
    }
}