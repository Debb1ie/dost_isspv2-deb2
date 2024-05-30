<?php
namespace App\Http\Controllers;

use App\Models\PMFModel;
use App\Models\ICTProjectsModel;
use App\Models\ICTEquipmentServices;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\Validator;
class IctProjectController extends Controller
{ 
    # Save ICT Project Entries
    public function saveICTProject(Request $request)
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
            $ict_project = ICTProjectsModel::updateOrCreate(
                ['prj_id' => $data['ict_proj_id']],
                [
                    'prj_agn_id' => auth()->user()->usr_agn_id,
                    'prj_name' => $data['ict_proj_name'],
                    //'prj_rank' => 0,
                    'prj_objectives' => $data['ict_objectives'],
                    'prj_yr_start' => $data['ict_yr_from'],
                    'prj_yr_end' => $data['ict_yr_to'],
                    'prj_deliverables' => $deliverable,
                    'prj_category' => $data['ict_project'],
                    'prj_lead_agn_id' => 0,
                    'prj_implmnt_agncy' => '',
                ]
            );
            if(!$data['ict_proj_id']){
                $ict_project->prj_rank = 0;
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
        }
    }

    #Save Resource Requirements
    public function saveResourceReq(Request $request)
    {
        $messages = [
            'required' => 'This field is required.',
        ];
        
        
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
    
            return response()->json(['status' => 'success', 'data' => null]);
        }catch (Exception $e) {
            // Rollback database changes
            DB::rollBack();
            
            return response()->json(['status' => 'failed', 'error' =>  "An error occured. ".$e->getMessage()]);
        }
    }
}
