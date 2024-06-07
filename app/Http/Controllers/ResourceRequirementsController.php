<?php

namespace App\Http\Controllers;

use App\Models\ResourceOrganizationalStructure;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\Validator;

use App\Models\LibraryICTItemGroupsModel;
use App\Models\LibraryICTItemsModel;
use App\Models\ResourceRequirementsModel;
use App\Models\DeployUnitsModel;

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

    // public function storeResourceReq(Request $request){
    //     $messages = [
    //         'required' => 'This field is required.',
    //     ];
        
    //     $validator = Validator::make($request->all(), [
    //         'rr_ict_item' => 'required',
    //         'rr_allot_class' => 'required',
    //         'rr_office' => 'required',
    //         'units.*.rr_prop_unit' => 'required',
    //     ], $messages);

    //     if ($validator->fails()) {
    //         return response()->json(['status' => 'validation', 'errors' => $validator->errors()]);
    //     }

    //     $post = new ResourceRequirementsModel();
    //     $post->rr_ict_item_id = $request->rr_ict_item;
    //     $post->rr_allot_class = $request->rr_allot_class;
    //     $post->rr_office_id = $request->rr_office;
    //     $post->rr_agn_id = auth()->user()->usr_agn_id;
    //     $post->created_at = now();
    //     $post->save();

    //     $lastInsertedId = $post->rr_id;

    //     $units = $request->units;
    //     foreach($units as $row){
    //         $unit = new DeployUnitsModel();
    //         $unit->unit_rr_id = $lastInsertedId;
    //         $unit->unit_year = $row['rr_prop_year'];
    //         $unit->unit_qty = $row['rr_prop_unit'];
    //         $unit->save();
    //     }

    // }

    // public function getGroupedIctItems(){

    //     $arrGroup = [];
    //     $ictGroup = LibraryICTItemGroupsModel::all();

    //     foreach($ictGroup as $row){
    //         $arrGroup[$row->ict_group_name] =  LibraryICTItemsModel::where('ict_item_group', $row->ict_group_id)->get();
    //     }
       
    //     $ictItems = LibraryICTItemsModel::orderBy('ict_item_name', 'asc')->get();
    //     return response()->json($ictItems);
    // }
}
