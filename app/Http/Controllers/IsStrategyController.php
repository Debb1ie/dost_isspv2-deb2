<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\conceptualFrameworkModel;
use App\Models\conceptualNetworkModel;
use App\Models\databaseModel;
use App\Models\informationSystemModel;
use Illuminate\Support\Facades\Validator;

class IsStrategyController extends Controller
{
    public function index()
    {
        return Inertia::render('PartTwo');
    }

    public function store(Request $request)
    {
        $messages = [
            'required' => 'This field is required.',
        ];
        Validator::make($request->all(), [
            'conceptual_diagram' => 'required|image|mimes:jpg,png,jpeg,gif,svg|max:4096',
            'conceptDesc' => 'required'
        ], $messages)->validate();

        if (auth()->id()) {
            $user = new conceptualFrameworkModel();
            $user->conceptual_diagram = $request->file('conceptual_diagram')->getClientOriginalName();
            $user->conceptual_descript = $request->conceptDesc;
            $user->save();
            return redirect('/part-two')->with('message', 'Successfully added.');
        }
    }

    public function storeNetwork(Request $request)
    {
        $messages = [
            'required' => 'This field is required.',
        ];
        Validator::make($request->all(), [
            'network_layout' => 'required|image|mimes:jpg,png,jpeg,gif,svg|max:4096',
            'networkDesc' => 'required'
        ], $messages)->validate();

        if (auth()->id()) {
            $user = new conceptualNetworkModel();
            $user->network_layout = $request->file('network_layout')->getClientOriginalName();
            $user->network_descript = $request->networkDesc;
            $user->save();
            return redirect('/part-two')->with('message', 'Successfully added.');
        }
    }

    public function storeInfoSystem(Request $request)
    {
        $messages = [
            'required' => 'This field is required.',
        ];
        Validator::make($request->all(), [
            'name_info_system' => ['required'],
            'name_sub_system' => ['required'],
            'description' => ['required'],
            'status' => ['required'],
            'dev_strategy' => ['required'],
            'com_scheme' => ['required'],
            'internal_user' => ['required'],
            'external_user' => ['required'],
            'owners' => ['required'],

        ], $messages)->validate();

        if (auth()->id()) {
            $user = informationSystemModel::firstOrNew(['information_system_id' => $request->information_system_id]);
            $user->name_info_system = $request->name_info_system;
            $user->name_sub_system = $request->name_sub_system;
            $user->description = $request->description;
            $user->status = $request->status;
            $user->dev_strategy = $request->dev_strategy;
            $user->com_scheme = $request->com_scheme;
            $user->internal_user = $request->internal_user;
            $user->external_user = $request->external_user;
            $user->owners = $request->owners;
            $user->save();
            if ($request->has('delete')) {
                $user->delete();
                return redirect('/part-two')->with('message', 'Successfully deleted.');
            }
            return redirect('/part-two')->with('message', 'Successfully added.');
        }
        
    }

    public function storeDatabase(Request $request)
    {
        $messages = [
            'required' => 'This field is required.',
        ];
        Validator::make($request->all(), [
            'dbname' => ['required'],
            'description' => ['required'],
            'data_archiving' => ['required'],
            'information_id' => ['required'],
        ], $messages)->validate();

        if (auth()->id()) {
            $user = new databaseModel();
            $user = databaseModel::firstOrNew(['databaseID' => $request->databaseID]);
            $user->dbname = $request->dbname;
            $user->description = $request->description;
            $user->data_archiving = $request->data_archiving;
            $user->information_id = $request->information_id;
            $user->save();
            if ($request->has('delete')) {
                $user->delete();
                return redirect('/part-two')->with('message', 'Successfully deleted.');
            }
            return redirect('/part-two')->with('message', 'Successfully added.');    
        }
    }
    public function getInfoSystem(){
        $query = informationSystemModel::get();
        return $query;
    }

    public function getDatabase()
        {
            try {
                $query = databaseModel::join('information_system', 'is_strategy_database.information_id', '=', 'information_system.information_system_id')
                    ->get();

                return $query;
            } catch (\Exception $e) {
                // Display the error message
                return $e->getMessage();
            }
        }

}
