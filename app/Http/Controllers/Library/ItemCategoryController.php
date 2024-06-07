<?php

namespace App\Http\Controllers\Library;

use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Http\Controllers\Controller;
use App\Models\LibraryICTCategory;
use App\Http\Controllers\UserLogsController;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class ItemCategoryController extends Controller
{
    //Get List of Item Categories
    public function getCategoryList()
    {
        $query = LibraryICTCategory::orderBy('cat_id', 'ASC')->get();
        return $query;
    }

    //Save ICT Item category record
    public function saveCategory(Request $request, UserLogsController $log) {
        try{
            $messages = [
                'required' => 'This field is required.',
            ];
            $validator = Validator::make($request->all(), [
                'cat_name' => 'required',
            ], $messages);
    
    
            if ($validator->fails()) {
                return response()->json(['status' => 'validation', 'errors' => $validator->errors()]);
            }
            // Access request data
            $data = $request->all();
            if (auth()->user()->usr_id) {
                $action = ($data['cat_id'] > 0) ? 'Updated Existing Item Category Entry: ' : 'Added New Item Category Entry: ';
                //Save or update funding source record
                LibraryICTCategory::updateOrCreate(
                    ['cat_id' => $data['cat_id']],
                    [
                        'cat_name' => $data['cat_name'],
                    ]
                );

                //Save Logs
                $log->save_logs($action . $data['cat_name']);

                return response()->json(['status' => 'success', 'data' => null]);
            }
        }catch (Exception $e) {
            // Rollback database changes
            DB::rollBack();
            
            return response()->json(['status' => 'failed', 'error' =>  "An error occured. ".$e->getMessage()]);
        }      
    }

    //Delete Item category record
    public function deleteCategory($id){
        try{
            LibraryICTCategory::where('cat_id', $id)->delete();
    
            return response()->json(['status' => 'success', 'data' => null]);
        }catch (Exception $e) {
            // Rollback database changes
            DB::rollBack();
            
            return response()->json(['status' => 'failed', 'error' =>  "An error occured. ".$e->getMessage()]);
        }
    }
}