<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\conceptualFrameworkModel;
use App\Models\conceptualNetworkModel;
use App\Models\databaseModel;
use App\Models\informationSystemModel;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class IsStrategyController extends Controller
{
    public function index()
    {
        return Inertia::render('PartTwo');
    }

    //Get list of Databases Required
    public function getDBReqs()
    {
        $db_reqs = DB::table('tblinfo_system_databases')
                ->where('db_agn_id', auth()->user()->usr_agn_id)
                ->orderBy('db_name', 'ASC')
                ->get();

        return response()->json($db_reqs);
    }

    //Get list of proposed IS
    public function getISList()
    {
        $is_list = DB::table('tblinfo_systems')
                ->where('sys_agn_id', auth()->user()->usr_agn_id)
                ->orderBy('sys_name', 'ASC')
                ->get();

        return response()->json($is_list);
    }

    // # A. Conceptual Framework
    // public function store(Request $request)
    // {
    //     $messages = [
    //         'required' => 'This field is required.',
    //     ];
    //     Validator::make($request->all(), [
    //         'conceptual_diagram' => 'required|image|mimes:jpg,png,jpeg,gif,svg|max:4096',
    //         'conceptDesc' => 'required'
    //     ], $messages)->validate();

    //     if (auth()->id()) {
    //         $user = new conceptualFrameworkModel();
    //         $user->conceptual_diagram = $request->file('conceptual_diagram')->getClientOriginalName();
    //         $user->conceptual_descript = $request->conceptDesc;
    //         $user->save();
    //         return redirect('/part-two')->with('message', 'Successfully added.');
    //     }
    // }

    // # D. Network Layout
    // public function storeNetwork(Request $request)
    // {
    //     $messages = [
    //         'required' => 'This field is required.',
    //     ];
    //     Validator::make($request->all(), [
    //         'network_layout' => 'required|image|mimes:jpg,png,jpeg,gif,svg|max:4096',
    //         'networkDesc' => 'required'
    //     ], $messages)->validate();

    //     if (auth()->id()) {
    //         $user = new conceptualNetworkModel();
    //         $user->network_layout = $request->file('network_layout')->getClientOriginalName();
    //         $user->network_descript = $request->networkDesc;
    //         $user->save();
    //         return redirect('/part-two')->with('message', 'Successfully added.');
    //     }
    // }

    // # B. Detailed Information System
    // public function storeInfoSystem(Request $request)
    // {
    //     $messages = [
    //         'required' => 'This field is required.',
    //     ];
    //     Validator::make($request->all(), [
    //         'name_info_system' => ['required'],
    //         'description' => ['required'],
    //         'status' => ['required'],
    //         'dev_strategy' => ['required'],
    //         'internal_user' => ['required'],
    //         'external_user' => ['required'],
    //         'owners' => ['required'],

    //     ], $messages)->validate();

    //     if (auth()->id()) {
    //         $user = informationSystemModel::firstOrNew(['information_system_id' => $request->information_system_id]);
    //         $user->name_info_system = $request->name_info_system;
    //         $user->name_sub_system = $request->name_sub_system;
    //         if($request['name_sub_system'] == ''){
    //             $user->name_sub_system = '';
    //         }else{
    //             $user->name_sub_system = $request->name_sub_system;
    //         }
    //         $user->description = $request->description;
    //         $user->status = $request->status;
    //         $user->dev_strategy = $request->dev_strategy;
    //         if($request['com_scheme'] == ''){
    //             $user->com_scheme = '';
    //         }else{
    //             $user->com_scheme = $request->com_scheme;
    //         }
    //         $user->internal_user = $request->internal_user;
    //         $user->external_user = $request->external_user;
    //         $user->owners = $request->owners;
    //         $user->save();
    //         if ($request->has('delete')) {
    //             $user->delete();
    //             return redirect('/part-two')->with('delete', 'Data deleted successfully.');
    //         }
    //         $showMessage = $request->has('updates') ? 'Successfully updated.' : 'Successfully added.';
    //         return redirect('/part-two')->with('message', $showMessage);
    //     }
    // }

    // # C. Databases
    // public function storeDatabase(Request $request)
    // {
    //     $messages = [
    //         'required' => 'This field is required.',
    //     ];
    //     Validator::make($request->all(), [
    //         'dbname' => ['required'],
    //         'info_system_serve' => ['required'],
    //         'data_archiving' => ['required'],
    //         'information_id' => ['required'],
    //     ], $messages)->validate();

    //     if (auth()->id()) {        
    //         // Find the record based on information_id
    //         $informationSystem = InformationSystemModel::where('information_system_id', $request->information_id)->first();

    //         if ($informationSystem) {
    //             $database = DatabaseModel::firstOrNew(['databaseID' => $request->databaseID]);
                
    //             // Populate fields from the request
    //             $database->information_id = $request->information_id;
    //             $database->dbname = $request->dbname;
    //             $database->info_system_serve = $request->info_system_serve;
    //             $database->data_archiving = $request->data_archiving;
                
    //             // Check if the informationSystem has the 'status' attribute
    //             if ($informationSystem->status) {
    //                 $database->status = $informationSystem->status;
    //             }
                
    //             // Check if the informationSystem has the 'internal_user' and 'external_user' attributes
    //             if ($informationSystem->internal_user && $informationSystem->external_user) {
    //                 $database->users = $informationSystem->internal_user . ' | ' . $informationSystem->external_user;
    //             }

    //             // Check if the informationSystem has the 'owners' attribute
    //             if ($informationSystem->owners) {
    //                 $database->owner = $informationSystem->owners;
    //             }

    //             $database->save();

    //             // Check if 'delete' parameter is present in the request
    //             if ($request->has('delete')) {
    //                 $database->delete();
    //                 return redirect('/part-two')->with('delete', 'Data deleted successfully.');
    //             }

    //             $showMessage = $request->has('updates') ? 'Successfully updated.' : 'Successfully added.';

    //             return redirect('/part-two')->with('message', $showMessage);
    //         }

    //         // Handle the case when the query result is empty
    //         return redirect('/part-two')->with('error', 'No records found.');
    //     }
    // }

    // public function getInfoSystem(){
    //     $query = informationSystemModel::get();
    //     return $query;
    // }

    // public function getDatabase()
    //     {
    //         try {
    //             $query = databaseModel::join('information_system', 'is_strategy_database.information_id', '=', 'information_system.information_system_id')
    //                 ->get();

    //             return $query;
    //         } catch (\Exception $e) {
    //             // Display the error message
    //             return $e->getMessage();
    //         }
    //     }
}
