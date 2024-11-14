<?php

namespace App\Http\Controllers\Library;

use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Http\Controllers\Controller;
use App\Models\LibraryObjectItems;
use App\Models\LibraryICTCategory;
use App\Http\Controllers\UserLogsController;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class ICTItemController extends Controller
{
    //Get List of ICT Object Items
    
    public function getItems(Request $request)
    {
        try{
            $page = $request->input('page', 1); 
            $perPage = $request->input('per_page', 100); 
            $orderByColumn = $request->input('column', 'itm_name'); 
            $orderDirection = $request->input('direction', 'ASC'); 
            $searchString = $request->input('search', ''); 

            $query = LibraryObjectItems::query();
            if (!empty($searchString)) {
                $query->where(function($q) use ($searchString) {
                    $q->where('itm_name', 'LIKE', "%{$searchString}%")
                    ->orWhere('itm_desc', 'LIKE', "%{$searchString}%")
                    ->orWhere('itm_unit', 'LIKE', "%{$searchString}%")
                    ->orWhere('itm_cost', 'LIKE', "%{$searchString}%");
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


    //Save ICT Item record
    public function saveItem(Request $request, UserLogsController $log) {
        try{
            $messages = [
                'required' => 'This field is required.',
                'itm_name.unique' => 'Item Name under the same Item Class already exists.',
            ];
            $rules = [
                'itm_category' => 'required',
                'itm_name' => 'required',
                'itm_cost' => 'required',
                'itm_unit' => 'required',
                'itm_class' => 'required',
            ];
            
            // Conditionally add the unique rule for itm_name and itm_class
            if ($request->itm_id == 0) {
                // If itm_id is 0, we are creating a new record
                $rules['itm_name'] = ['required', Rule::unique('tblobject_items')->where(function ($query) use ($request) {
                    return $query->where('itm_class', $request->itm_class); // Ensures unique name/class combination
                })];
            } else {
                // If itm_id is not 0, we are updating an existing record
                $rules['itm_name'] = ['required', Rule::unique('tblobject_items')->where(function ($query) use ($request) {
                    return $query->where('itm_class', $request->itm_class); // Ensures unique name/class combination
                })->ignore($request->itm_id, 'itm_id')];
            }

            $validator = Validator::make($request->all(), $rules, $messages);

            if ($validator->fails()) {
                return response()->json(['status' => 'validation', 'errors' => $validator->errors()]);
            }
            // Access request data
            $data = $request->all();
            if (auth()->user()->usr_id) {
                $action = ($data['itm_id'] > 0) ? 'Updated Existing ICT Item Entry: ' : 'Added New ICT Item Entry: ';
                //Save or update agency record
                LibraryObjectItems::updateOrCreate(
                    ['itm_id' => $data['itm_id']],
                    [
                        'itm_name' => $data['itm_name'],
                        'itm_desc' => $data['itm_desc'],
                        'itm_cost' =>  str_replace(',', '', $data['itm_cost']),
                        'itm_cost_date' => date('Y-m-d'),
                        'itm_unit' => strtolower($data['itm_unit']),
                        'itm_cat_id' => $data['itm_category'],
                        'itm_itm_id' => $data['itm_parent'],
                        'itm_class' => $data['itm_class'],
                    ]
                );

                //Save Logs
                $log->save_logs($action . $data['itm_name']);

                return response()->json(['status' => 'success', 'data' => null]);
            }
        }catch (Exception $e) {
            // Rollback database changes
            DB::rollBack();
            
            return response()->json(['status' => 'failed', 'error' =>  "An error occured. ".$e->getMessage()]);
        }      
    }

    public function getItemCategories(){
        //Get list of Item Categories
        $cat_list = LibraryICTCategory::orderBy('cat_name', 'ASC')->get();

        return response()->json($cat_list);
    }

    //Get List of ICT Items to be displayed as options
    public function getItemList()
    {
        $item_list = LibraryObjectItems::orderBy('itm_name', 'ASC')->get();

        return response()->json($item_list);
    }

    //Delete Records
    public function deleteItem($id){
        try{
            LibraryObjectItems::where('itm_id', $id)->delete();
    
            return response()->json(['status' => 'success', 'data' => null]);
        }catch (Exception $e) {
            // Rollback database changes
            DB::rollBack();
            
            return response()->json(['status' => 'failed', 'error' =>  "An error occured. ".$e->getMessage()]);
        }
    }
}