<?php

namespace App\Http\Controllers;

use App\Models\ResourceOrganizationalStructure;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\Validator;

use App\Models\LibraryICTItemGroupsModel;
use App\Models\LibraryICTItemsModel;
use App\Models\ResourceRequirementsModel;
use App\Models\EquipmentDistributionModel;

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

    //Save Resource Requirements, Office Productivity/Continuing Costs
    public function storeResourceReq(Request $request){
        $messages = [
            'required' => 'This field is required.',
            'units.*.rr_prop_unit.gt' => 'Number of units must be greater than 0.',
            // 'units.*.rr_prop_cost.gt' => 'Cost must be greater than 0.',
        ];
        
        $validator = Validator::make($request->all(), [
            'rr_ict_item' => 'required',
            'rr_allot_class' => 'required',
            'rr_office' => 'required',
            'units.*.rr_prop_unit' => 'required|gt:0',
            'units.*.rr_prop_cost' => 'required',
            'units.*.rr_prop_year' => 'required',
        ], $messages);

        $validator->after(function ($validator) use ($request) {
            $years = array_column($request->input('units', []), 'rr_prop_year');
            $duplicateIndexes = $this->getDuplicateIndices($years);

            if (!empty($duplicateIndexes)) {
                foreach ($duplicateIndexes as $index) {
                    $validator->errors()->add("units.$index.rr_prop_year", "Selected year already exists.");
                }
            }
        });

        if ($validator->fails()) {
            return response()->json(['status' => 'validation', 'errors' => $validator->errors()]);
        }

        $post = ResourceRequirementsModel::updateOrCreate(
            ['res_id' => $request->rr_id],
            [
                'res_itm_id' => $request->rr_ict_item,
                'res_aclass' => $request->rr_allot_class,
                'res_ofc_id' => $request->rr_office,
                'res_category' => $request->rr_proj_cat,
                'res_agn_id' => auth()->user()->usr_agn_id,
                'res_name' => $request->rr_item_name,
            ]
        );
        // Find the record by its ID
        if($request->rr_id > 0){
            $unit = EquipmentDistributionModel::find($request->rr_id);
            $unit->delete();
        }
        $lastInsertedId = $post->res_id;
        $units = $request->units;
        foreach($units as $row){
            $unit = new EquipmentDistributionModel();
            $unit->dst_ict_id = $lastInsertedId;
            $unit->dst_year = $row['rr_prop_year'];
            $unit->dst_qty = $row['rr_prop_unit'];
            $unit->dst_cost = preg_replace('/[^\d.]/', '', $row['rr_prop_cost']);
            $unit->save();
        }

    }
    
    // Function to get duplicate indices
    private function getDuplicateIndices(array $values)
    {
        $valueCount = array_count_values($values);
        $duplicates = array_filter($valueCount, function($count) {
            return $count > 1;
        });

        $duplicateIndices = [];
        foreach ($duplicates as $value => $count) {
            $indices = array_keys($values, $value);
            if (count($indices) > 1) {
                $duplicateIndices = array_merge($duplicateIndices, $indices);
            }
        }

        return $duplicateIndices;
    }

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
