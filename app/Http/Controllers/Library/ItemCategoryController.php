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
    public function getCategoryList(Request $request)
    {
        try{

            $page = $request->input('page', 1); 
            $perPage = $request->input('per_page', 100); 
            $orderByColumn = $request->input('column', 'cat_name'); 
            $orderDirection = $request->input('direction', 'ASC'); 
            $searchString = $request->input('search', ''); 
            
            $query = LibraryICTCategory::query();
            if (!empty($searchString)) {
                $query->where('cat_name', 'LIKE', "%{$searchString}%");
            }
            $query->orderBy($orderByColumn, $orderDirection);
            $query->distinct();
            
            // Use paginate method for infinite scrolling
            return $query->paginate($perPage, ['*'], 'page', $page);
        } catch (Exception $e) {
            return response()->json(['status' => 'failed', 'error' =>  "An error occured. ".$e->getMessage()]);
        }
    }



    //Save ICT Item category record
    public function saveCategory(Request $request, UserLogsController $log) {
        try{
            $messages = [
                'required' => 'This field is required.',
                'cat_name.unique' => 'ICT Item Category already exists.',
            ];
            $rules = [
                'cat_name' => 'required',
            ];
            
            // Conditionally add the unique rule only if id is 0
            if ($request->cat_id == 0) {
                $rules['cat_name'] .= '|unique:tbl_library_item_category';
            }else{
                $rules['cat_name'] .= '|unique:tbl_library_item_category,cat_name,' . $request->cat_id . ',cat_id';
            }
            
            $validator = Validator::make($request->all(), $rules, $messages);      
    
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