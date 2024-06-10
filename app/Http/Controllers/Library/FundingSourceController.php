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

    //Save Funding SOurce record
    public function saveFunding(Request $request, UserLogsController $log) {
        try{
            $messages = [
                'required' => 'This field is required.',
            ];
            $validator = Validator::make($request->all(), [
                'fnd_code' => 'required',
                'fnd_name' => 'required',
            ], $messages);
    
    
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