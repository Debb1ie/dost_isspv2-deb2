<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\OrganizationProfileModel;
use App\Models\PresentIctSolutionModel;
use App\Models\frontlineServicesModel;
use App\Models\OrganizationStructureModel;
use App\Models\ISPlannerModel;
use App\Models\StratConcernModel;
use App\Models\MajorInputModel;
use Illuminate\Support\Facades\Validator;

class OrganizationProfileController extends Controller
{
    public function index()
    {
        return Inertia::render('PartOne');
    }

    public function store(Request $request)
    {
        $messages = [
            'required' => 'This field is required.',
        ];
        Validator::make($request->all(), [
            'legal_basis' => ['required'],
            'function_prof' => ['required'],
            'functional_interaface' => 'required|image|mimes:jpg,png,jpeg,gif,svg|max:4096',
            'mission' => ['required'],
            'vision' => ['required'],
        ], $messages)->validate();

        if (auth()->id()) {
            $user = new OrganizationProfileModel();
            $user->legal_basis = $request->legal_basis;
            $user->function_prof = $request->function_prof;
            $user->functional_interaface = $request->file('functional_interaface')->getClientOriginalName();
            $user->mission = $request->mission;
            $user->vision = $request->vision;
            $user->save();
            return redirect('/part-one')->with('message', 'Successfully added.');
        }
    }

    public function storePresentICT(Request $request)
    {
        $messages = [
            'required' => 'This field is required.',
        ];
        Validator::make($request->all(), [
            'current_annual_budget' => ['required','numeric'],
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

    public function getStrategicConcerns(){
        $query = StratConcernModel::orderBy('strat_concern_id', 'desc')->get();
        return $query;
        
    }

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

    // public function storeMajor(Request $request)
    // {
    //     $messages = [
    //         'required' => 'This field is required.',
    //     ];
    //     Validator::make($request->all(), [
    //         'majorDescription' => ['required'],
    //     ], $messages)->validate();

    //     if (auth()->id()) {
    //         foreach ($request->setup as $major) {
    //             $user = new MajorInputModel();
    //             $user->majorDescription = $major['majorDescription'];
    //             $user->save();
    //         }
    //         return redirect('/part-one')->with('message', 'Successfully added.');
    //     }
    // }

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

            return redirect('/part-one')->with('message', 'Successfully added.');
        }


    public function storeStratConcern(Request $request)
    {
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
            foreach ($request['critical'] as $critical) {
                $user = new StratConcernModel();
                $user->major_final_input = $request['major'];
                $user->description = $critical['critical'];
                $user->strat_concern_type = 'critical';
                $user->save();
            }
            foreach ($request['problem'] as $critical) {
                $user = new StratConcernModel();
                $user->major_final_input = $request['major'];
                $user->description = $critical['problem'];
                $user->strat_concern_type = 'problem';
                $user->save();
            }
            foreach ($request['intended'] as $critical) {
                $user = new StratConcernModel();
                $user->major_final_input = $request['major'];
                $user->description = $critical['intended'];
                $user->strat_concern_type = 'intended';
                $user->save();
            }
            return redirect('/part-one')->with('message', 'Successfully added.');
        }
    }

    public function getMajorInput(){
        $query = MajorInputModel::get();
        return $query;
    }
}
