<?php
namespace App\Http\Controllers;

use App\Models\PMFModel;
use App\Models\ICTProjectsModel;
use App\Models\ICTEquipmentServices;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\Validator;
use App\Models\LibraryICTItemGroupsModel;
use App\Models\LibraryICTItemsModel;
use App\Models\ResourceRequirementsModel;
use App\Models\DeployUnitsModel;
use App\Http\Controllers\UserLogsController;

class IctProjectController extends Controller
{ 
    # Save ICT Project Entries
    public function saveICTProject(Request $request, UserLogsController $log)
    {
        $messages = [
            'required' => 'This field is required.',
        ];

        // Define common validation rules
        $commonRules = [
            'ict_proj_name' => 'required',
            'ict_yr_from' => 'required',
            'ict_yr_to' => 'required',
            'ict_objectives' => 'required',
            'ict_deliverables' => [
                'required',
                function ($attribute, $value, $fail) {
                    if (preg_match('/^\s*•\s*$/', $value)) {
                        $fail('This field is required.');
                    }
                }
            ],
        ];

        // Additional rules for ict_project == 2
        $additionalRules = $request->ict_project == 2 ? [
            'ict_lead_agency' => 'required',
            'ict_imp_agencies' => 'required',
        ] : [];

        // Merge common rules and additional rules
        $rules = array_merge($commonRules, $additionalRules);
        // Create validator instance
        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->fails()) {
            return response()->json(['status' => 'validation', 'errors' => $validator->errors()]);
        }
        // Access request data
        $data = $request->all();
        $deliverable = isset($data['ict_deliverables']) && !preg_match('/^\s*•\s*$/', $data['ict_deliverables']) ? $data['ict_deliverables'] : '';
        
        if (auth()->user()->usr_id) {
            $action = ($data['ict_proj_id'] > 0) ? 'Updated Existing ICT Project Entry: ' : 'Addew New Proposed ICT Project Entry: ';
            $ict_project = ICTProjectsModel::updateOrCreate(
                ['prj_id' => $data['ict_proj_id']],
                [
                    'prj_agn_id' => auth()->user()->usr_agn_id,
                    'prj_name' => $data['ict_proj_name'],
                    'prj_objectives' => $data['ict_objectives'],
                    'prj_yr_start' => $data['ict_yr_from'],
                    'prj_yr_end' => $data['ict_yr_to'],
                    'prj_deliverables' => $deliverable,
                    'prj_category' => $data['ict_project'],
                    'prj_lead_agn_id' => 0,
                    'prj_implmnt_agncy' => '',
                ]
            );
            if($data['ict_proj_id'] == 0){
                $poict_projectst->prj_rank = 0;
                $ict_project->save;
            }
            //Update Lead agencies for Cross agenc ICT Project
            if($data['ict_project'] == 2){
                ICTProjectsModel::where('prj_id', '=', $ict_project->prj_id)
                ->update(
                    [
                        'prj_lead_agn_id' => $data['ict_lead_agency'],
                        'prj_implmnt_agncy' => $data['ict_imp_agencies'],
                    ]
                );
            }

            //Save Logs
            $log->save_logs($action. $data['ict_proj_name']);
        }
    }

    //Get List of ICT Projects
    public function getICTProjects()
    {
        try {
            $query = ICTProjectsModel::orderBy('prj_category', 'ASC')->orderBy('prj_rank', 'ASC')->get();
            return $query;
        } catch (\Exception $e) {
            // Display the error message
            return $e->getMessage();
        }
    }
    //Get List of Resource Requirements
    public function getResourceReqsList()
    {
        $query = PmfModel::orderBy('hierarchy_targeted', 'asc')->get();
        return $query;
    }

    //Get PMF List
    public function getPMFList()
    {
        $query = PmfModel::orderBy('hierarchy_targeted', 'asc')->get();
        return $query;
    }

    //Get ICT project details
    public function getInfoProj($id){
        $get_proj = ICTProjectsModel::where('prj_id', $id)->get();

        return response()->json($get_proj);
    }

    //Delete Records
    public function deleteICTProject($id, $type){
        try{
            if($type == 'ict_proj'){
                ICTProjectsModel::where('prj_id', $id)->delete();
            }else{
                // DatabaseRequiredModel::where('db_id', $id)->delete();
            }
    
            return response()->json(['success' => true]);
        }catch (Exception $e) {
            // Rollback database changes
            DB::rollBack();
            
            return response()->json(['status' => 'failed', 'error' =>  "An error occured. ".$e->getMessage()]);
        }
    }

    //Save Resource Requirements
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
            'units.*.rr_prop_unit' => 'required',
            'units.*.rr_prop_cost' => 'required',
        ], $messages);

        if ($validator->fails()) {
            return response()->json(['status' => 'validation', 'errors' => $validator->errors()]);
        }

        $post = new ResourceRequirementsModel();
        $post->rr_proj_id = $request->rr_proj_id;
        $post->rr_ict_item_id = $request->rr_ict_item;
        $post->rr_allot_class = $request->rr_allot_class;
        $post->rr_office_id = $request->rr_office;
        $post->rr_agn_id = auth()->user()->usr_agn_id;
        $post->created_at = now();
        $post->save();

        $lastInsertedId = $post->rr_id;

        $units = $request->units;
        foreach($units as $row){
            $unit = new DeployUnitsModel();
            $unit->unit_rr_id = $lastInsertedId;
            $unit->unit_year = $row['rr_prop_year'];
            $unit->unit_qty = $row['rr_prop_unit'];
            $unit->save();
        }

    }

    //Get ICT Items
    public function getGroupedIctItems(){

        $arrGroup = [];
        $ictGroup = LibraryICTItemGroupsModel::all();

        foreach($ictGroup as $row){
            $arrGroup[$row->ict_group_name] =  LibraryICTItemsModel::where('ict_item_group', $row->ict_group_id)->get();
        }
       
        $ictItems = LibraryICTItemsModel::orderBy('ict_item_name', 'asc')->get();
        return response()->json($ictItems);
    }

    //Get project duration for add resource requirements
    public function getProjectDuration(int $id){
        $result = ICTProjectsModel::where('prj_id',$id)->get();

        return response()->json($result);
    }

    //Get project resources
    public function getProjectResources(int $id){
        $resources = ResourceRequirementsModel::select('rr_id as res_id','prj_yr_start as start','prj_yr_end as end','rr_allot_class as allot','ict_item_name as ict_item','ict_group_name as ict_group','offc_name as office')
        ->join('tblict_projects', 'rr_proj_id', '=', 'prj_id')
        ->join('tbl_library_ict_items', 'rr_ict_item_id', '=', 'ict_id')
        ->join('tbl_library_ict_item_group', 'ict_item_group', '=', 'ict_group_id')
        ->join('tbl_library_offices', 'rr_office_id', '=', 'off_id')
        ->where('rr_proj_id', $id)->orderBy('rr_allot_class', 'asc')->get();

        $nestedArray = [];

        foreach ($resources as $row) {
            $category = ($row['allot'] == 0) ? 'A. Capital Outlay' : 'B. Maintenance and Other Operating Expenses';
            $subCategory = $row['ict_group'];
            $item = $row['ict_item'];
            $office = [
                'item' => $row['ict_item'], 
                'office' => $row['office'], 
                'res_id' => $row['res_id'],
                'start' => $row['start'],
                'end' => $row['end'],
                'units' => DeployUnitsModel::where('unit_rr_id', $row['res_id'])->orderBy('unit_year', 'asc')->get()
            ];

    
            // Ensure the main category exists
            if (!isset($nestedArray[$category])) {
                $nestedArray[$category] = [];
            }
    
            // Ensure the sub-category exists
            if (!isset($nestedArray[$category][$subCategory])) {
                // $nestedArray[$category][$subCategory] = $item;
                $nestedArray[$category][$subCategory] = [];
            }
    
            // Ensure the item exists and initialize as array if not exists
            if (!isset($nestedArray[$category][$subCategory][$item])) {
                $nestedArray[$category][$subCategory][$item] = [];
            }
    
            // // Add the department to the item
            $nestedArray[$category][$subCategory][$item][] = $office;
        }
        
        return response()->json($nestedArray);
    }

    //Get project proposed units deployed per year
    public function getProjectResourcesUnits(int $id){
        $units = DeployUnitsModel::where('unit_rr_id', $id)->orderBy('unit_year', 'asc')->get();
        return response()->json($units);
    }
}
