<?php

namespace App\Http\Controllers;

use App\Models\ResourceOrganizationalStructure;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\Validator;

class ResourceRequirementsController extends Controller
{
    public function index()
    {
        return Inertia::render('PartTwo');
    }

    public function storeResourceICTStruct(Request $request)
    {
        $messages = [
            'required' => 'This field is required.',
        ];
        Validator::make($request->all(), [
            'ssp_ntwrklayout' => 'required|image|mimes:jpg,png,jpeg,gif,svg|max:4096',
            'ssp_ict_orgchart' => 'required|image|mimes:jpg,png,jpeg,gif,svg|max:4096',
            'ssp_ict_orgplcmnt' => 'required|image|mimes:jpg,png,jpeg,gif,svg|max:4096',
            'ssp_isdiagram' => 'required|image|mimes:jpg,png,jpeg,gif,svg|max:4096',
            'ssp_mssn_critical' => 'required',
            'ssp_ofc_automation' => 'required',
            'ssp_web_presence' => 'required',
        ], $messages)->validate();

        if (auth()->id()) {
            $user = new ResourceOrganizationalStructure();
            $user->ssp_agn_id = auth()->user()->usr_agn_id;
            $user->ssp_ntwrklayout = $request->ssp_ntwrklayout;
            $user->ssp_ict_orgchart = $request->ssp_ict_orgchart;
            $user->ssp_ict_orgplcmnt = $request->ssp_ict_orgplcmnt;
            $user->ssp_isdiagram = $request->ssp_isdiagram;
            $user->ssp_mssn_critical = $request->ssp_mssn_critical;
            $user->ssp_ofc_automation = $request->ssp_ofc_automation;
            $user->ssp_web_presence = $request->ssp_web_presence;            
            $user->save();
            return redirect('/part-two')->with('message', 'Successfully added.');
        }
    }

    public function getResourceICTStruct()
    {
        $query = ResourceOrganizationalStructure::get();
        return $query;
    }
}
