<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\FunctionalInterfaceModel;
use App\Models\OrganizationProfileModel;
use App\Models\PresentIctSolutionModel;
use App\Models\frontlineServicesModel;
use App\Models\OrganizationStructureModel;
use App\Models\ISPlannerModel;
use App\Models\StratConcernModel;
use App\Models\MajorInputModel;
use App\Models\VisionMissionStatement;
use Illuminate\Support\Facades\Validator;

class OrganizationProfileController extends Controller
{
    public function index()
    {
        return Inertia::render('PartOne');
    }

    # A.1, A.2, A.3 Mandate, Vision, Mission
    public function store(Request $request)
    {
        $messages = [
            'required' => 'This field is required.',
        ];
        Validator::make($request->all(), [
            'legal_basis' => ['required'],
            'functions' => ['required'],
            'mission' => ['required'],
            'vision' => ['required'],
        ], $messages)->validate();

        if (auth()->id()) {
            $user = new VisionMissionStatement();
            $user->legal_basis = $request->legal_basis;
            $user->functions = $request->functions;
            $user->mission = $request->mission;
            $user->vision = $request->vision;
            $user->save();
            return redirect('/part-one')->with('message', 'Successfully added.');
        }
    }

    public function getVisMission()
    {
        $query = VisionMissionStatement::get();
        return $query;
    }

    # A.4 Major Final Input
    public function storeMajor(Request $request)
    {
        $messages = [
            'required' => 'This field is required.',
        ];

        foreach ($request->setup as $key => $major) {
            $validator = Validator::make($major, [
                'majorDescription' => ['required'],
            ], $messages);

            if ($validator->fails()) {
                // Handle the validation errors here, such as returning an error response or redirecting back with errors.
                return back()->withErrors($validator)->withInput();
            }

            $user = new MajorInputModel();
            $user->majorDescription = $major['majorDescription'];
            $user->save();
        }
        if ($request->has('delete')) {
            $user->delete();
            return redirect('/part-one')->with('delete', 'Data deleted successfully.');
        }
        return redirect('/part-one')->with('message', 'Successfully added.');
    }

    public function getMajorInput()
    {
        $query = MajorInputModel::get();
        return $query;
    }

    # B.1 IS Planner
    public function storeISPlanner(Request $request)
    {
        $messages = [
            'required' => 'This field is required.',
        ];
        Validator::make($request->all(), [
            'nameIsPlanner' => ['required'],
            'emailAdd' => ['required'],
            'plantillaPosition' => ['required'],
            'contactNum' => ['required'],
        ], $messages)->validate();

        if (auth()->id()) {
            $user = new ISPlannerModel();
            $user->nameIsPlanner = $request->nameIsPlanner;
            $user->emailAdd = $request->emailAdd;
            $user->plantillaPosition = $request->plantillaPosition;
            $user->contactNum = $request->contactNum;
            $user->save();
            return redirect('/part-one')->with('message', 'Successfully added.');
        }
    }

    # B.2 Annual ICT Project
    public function storePresentICT(Request $request)
    {
        $messages = [
            'required' => 'This field is required.',
        ];
        Validator::make($request->all(), [
            'current_annual_budget' => ['required', 'numeric'],
            'other_source_fund' => ['required'],
        ], $messages)->validate();

        if (auth()->id()) {
            $user = new PresentIctSolutionModel();
            $user->current_annual_budget = $request->current_annual_budget;
            $user->other_source_fund = $request->other_source_fund;
            $user->save();
            return redirect('/part-one')->with('message', 'Successfully added.');
        }
    }

    # B.3 Org Structure
    public function storeOrgStruct(Request $request)
    {
        $messages = [
            'required' => 'This field is required.',
        ];
        Validator::make($request->all(), [
            'numEmployees' => ['required'],
            'orgChart' => ['required', 'image', 'mimes:jpeg,png,jpg,gif,svg', 'max:4096'],
        ], $messages)->validate();

        if (auth()->id()) {
            $user = new OrganizationStructureModel();
            $user->numEmployees = $request->numEmployees;
            $user->orgChart = $request->file('orgChart')->getClientOriginalName();
            $user->save();
            return redirect('/part-one')->with('message', 'Successfully added.');
        }
    }

    # C.1 Functional Interface Chart
    public function storeFunctional(Request $request)
    {
        $messages = [
            'required' => 'This field is required.',
        ];
        Validator::make($request->all(), [
            'chart_name' => 'required|image|mimes:jpg,png,jpeg,gif,svg|max:4096',
            'chartDesc' => 'required'
        ], $messages)->validate();

        if (auth()->id()) {
            $user = new FunctionalInterfaceModel();
            $user->chart_name = $request->file('chart_name')->getClientOriginalName();
            $user->chart_description = $request['chartDesc'];
            $user->save();
            
            return redirect('/part-one')->with('message', 'Successfully added.');
        }
    }
    
    # D.1 Frontline Services
    public function storeFrontlineServices(Request $request)
    {
        $messages = [
            'required' => 'This field is required.',
        ];
        Validator::make($request->all(), [
            'frontlineServices' => ['required'],
            'description' => ['required'],
        ], $messages)->validate();
        if (auth()->id()) {
            foreach ($request->setup as $service) {
                $user = new frontlineServicesModel();
                $user->serviceTitle = $service['frontlineServices'];
                $user->serviceDescription = $service['description'];
                $user->save();
            }
            return redirect('/part-one')->with('message', 'Successfully added.');
        }
    }

    # E. Strategic Concern
    public function storeStratConcern(Request $request)
    {
        Log::info('Request Data: ' . json_encode($request->all()));

        if ($request->has('delete')) {
            // If 'delete' is present, perform delete operation
            $user = StratConcernModel::where(['major_final_input' => $request['major']]);
            $user->delete();
            return redirect('/part-one')->with('delete', 'Data deleted successfully.');
            
        } else {
            $messages = [
                'required' => 'This field is required.',
            ];
            
            Validator::make($request->all(), [
                'major' => ['required'],
                'critical' => ['required', "array", "min:1"],
                'problem' => ['required', "array", "min:1"],
                'intended' => ['required', "array", "min:1"],
            ], $messages)->validate();

            if (auth()->id()) {
                if($request->has('updates')){
                    $existingUser = StratConcernModel::where('major_final_input', $request['major'])->first();
                    if($existingUser){
                        foreach($existingUser as $existingUsers){
                            StratConcernModel::where('major_final_input', $request['major'])->delete();
                        }
                    }
                }
                // Loop through new data and create new records
                foreach ($request['critical'] as $critical) {
                    $user = StratConcernModel::firstOrNew(['strat_concern_id' => $request['strat_concern_id']]);
                    $user->major_final_input = $request['major'];
                    $user->description = $critical['critical'];
                    $user->strat_concern_type = 'critical';
                    $user->save();
                }
            
                foreach ($request['problem'] as $problem) {
                    $user = StratConcernModel::firstOrNew(['strat_concern_id' => $request['strat_concern_id']]);
                    $user->major_final_input = $request['major'];
                    $user->description = $problem['problem'];
                    $user->strat_concern_type = 'problem';
                    $user->save();
                }
            
                foreach ($request['intended'] as $intended) {
                    $user = StratConcernModel::firstOrNew(['strat_concern_id' => $request['strat_concern_id']]);
                    $user->major_final_input = $request['major'];
                    $user->description = $intended['intended'];
                    $user->strat_concern_type = 'intended';
                    $user->save();
                }

                $message = $request->has('updates') ? 'Successfully updated.' : 'Successfully added.';
            
                return redirect('/part-one')->with('message', $message);
            }
        }
    }

    public function getStrategicConcerns()
    {
        $query = StratConcernModel::orderBy('strat_concern_id', 'desc')->get();
        return $query;
    }
}
