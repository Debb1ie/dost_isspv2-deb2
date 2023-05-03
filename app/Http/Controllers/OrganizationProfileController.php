<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\OrganizationProfileModel;
use App\Models\PresentIctSolutionModel;
use Illuminate\Support\Facades\Validator;

class OrganizationProfileController extends Controller
{
    public function index()
    {
        return Inertia::render('PartOne');
    }

    public function store(Request $request){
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
            $user->functional_interaface = $request->functional_interaface;
            $user->mission = $request->mission;
            $user->vision = $request->vision;
            $user->save();
            // return redirect()->route('part-one')->with("message", "Successfully Added ");
            return redirect()->back()
                ->with('message', 'Successfully added.');
        }
    }

    public function storePresentICT(Request $request){
        $messages = [
            'required' => 'This field is required.',
        ];
        Validator::make($request->all(), [
            'current_annual_budget' => ['required'],
            'other_source_fund' => ['required'],
        ], $messages)->validate();

        if (auth()->id()) {
            $user = new PresentIctSolutionModel();
            $user->current_annual_budget = $request->current_annual_budget;
            $user->other_source_fund = $request->other_source_fund;
            $user->save();
            // return redirect()->route('part-one')->with("message", "Successfully Added ");
            return redirect()->back()
                ->with('message', 'Successfully added.');
        }
    }
}
