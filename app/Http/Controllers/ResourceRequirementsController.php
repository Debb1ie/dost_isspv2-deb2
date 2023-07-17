<?php

namespace App\Http\Controllers;

use App\Models\ResourceOrganizationalStructure;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\Validator;

class ResourceRequirementsController extends Controller
{
    public function partFourPage()
    {
        return Inertia::render('PartFour');
    }

    public function storeResourceICTStruct(Request $request)
    {
        $messages = [
            'required' => 'This field is required.',
        ];
        Validator::make($request->all(), [
            'exist_ict_diagram' => 'required|image|mimes:jpg,png,jpeg,gif,svg|max:4096',
            'proposed_ict_diagram' => 'required|image|mimes:jpg,png,jpeg,gif,svg|max:4096',
            'placement_ict_diagram' => 'required|image|mimes:jpg,png,jpeg,gif,svg|max:4096',
            'ict_struct_desc' => 'required',
            'proposed_ict_desc' => 'required',
            'placement_ict_desc' => 'required',
        ], $messages)->validate();

        if (auth()->id()) {
            $user = new ResourceOrganizationalStructure();
            $user->exist_ict_diagram = $request->file('exist_ict_diagram')->getClientOriginalName();
            $user->proposed_ict_diagram = $request->file('proposed_ict_diagram')->getClientOriginalName();
            $user->placement_ict_diagram = $request->file('placement_ict_diagram')->getClientOriginalName();
            $user->ict_struct_desc = $request->ict_struct_desc;
            $user->proposed_ict_desc = $request->proposed_ict_desc;
            $user->placement_ict_desc = $request->placement_ict_desc;
            $user->save();
            return redirect('/part-four')->with('message', 'Successfully added.');
        }
    }

    public function getResourceICTStruct()
    {
        $query = ResourceOrganizationalStructure::get();
        return $query;
    }
}
