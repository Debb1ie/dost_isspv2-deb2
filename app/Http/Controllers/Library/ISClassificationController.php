<?php

namespace App\Http\Controllers\Library;

use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Http\Controllers\Controller;
use App\Models\LibraryISClassifications;
use App\Http\Controllers\UserLogsController;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class ISClassificationController extends Controller
{
    //Get List of Item Categories
    public function getISClassifications(Request $request)
    {
        try{
            $page = $request->input('page', 1); 
            $perPage = $request->input('per_page', 100); 
            $orderByColumn = $request->input('column', 'cls_desc'); 
            $orderDirection = $request->input('direction', 'ASC'); 
            $searchString = $request->input('search', ''); 
            
            $query = LibraryISClassifications::query();
            if (!empty($searchString)) {
                $query->where('cls_desc', 'LIKE', "%{$searchString}%");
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
    public function saveClassification(Request $request, UserLogsController $log) {
        try{
            $messages = [
                'required' => 'This field is required.',
                'cls_desc.unique' => 'IS Classification already exists.',
            ];
            $rules = [
                'cls_desc' => 'required',
            ];
            
            // Conditionally add the unique rule only if id is 0
            if ($request->cls_id == 0) {
                $rules['cls_desc'] .= '|unique:tbl_library_is_classifications';
            }else{
                $rules['cls_desc'] .= '|unique:tbl_library_is_classifications,cls_desc,' . $request->cls_id . ',cls_id';
            }
            
            $validator = Validator::make($request->all(), $rules, $messages);      
    
            if ($validator->fails()) {
                return response()->json(['status' => 'validation', 'errors' => $validator->errors()]);
            }
            // Access request data
            $data = $request->all();
            if (auth()->user()->usr_id) {
                $action = ($data['cls_id'] > 0) ? 'Updated Existing IS Classification Entry: ' : 'Added New IS Classification Entry: ';
                //Save or update IS Classification record
                LibraryISClassifications::updateOrCreate(
                    ['cls_id' => $data['cls_id']],
                    [
                        'cls_desc' => $data['cls_desc'],
                    ]
                );

                //Save Logs
                $log->save_logs($action . $data['cls_desc']);

                return response()->json(['status' => 'success', 'data' => null]);
            }
        }catch (Exception $e) {
            // Rollback database changes
            DB::rollBack();
            
            return response()->json(['status' => 'failed', 'error' =>  "An error occured. ".$e->getMessage()]);
        }      
    }

    //Delete Item category record
    public function deleteClassification($id){
        try{
            LibraryISClassifications::where('cls_id', $id)->delete();
    
            return response()->json(['status' => 'success', 'data' => null]);
        }catch (Exception $e) {
            // Rollback database changes
            DB::rollBack();
            
            return response()->json(['status' => 'failed', 'error' =>  "An error occured. ".$e->getMessage()]);
        }
    }
    //Get list of IS Classifications
    public function getISClass(){
        $class_list = LibraryISClassifications::orderBy('cls_desc', 'ASC')->get();

        return response()->json($class_list);
    }
}