<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use App\Models\AgencyProfileModel;
use App\Models\CurrentAnnualIctBudgetModel;
use App\Models\HumanResourceModel;
use App\Models\ResourceOrganizationalStructure;
use App\Models\StratConcernModel;
use Carbon\Carbon;

class OrgStructureController extends Controller
{
    public function index()
    {
        $get_strat = DB::table('tblissps AS isp')
            ->join('tblissp_diagrams AS diagram', 'isp.ssp_id', '=', 'diagram.ssp_id')
            ->where('isp.ssp_agn_id', auth()->user()->usr_agn_id)
            ->select('isp.ssp_id AS strategy_ssp_id', 'isp.*', 'diagram.*') // Set alias for ssp_id
            ->first();

            // Check if $get_strat is not null before accessing its properties
        if ($get_strat !== null) {
            // Access the 'strategy_ssp_id' property of $get_strat and use it in the query
            $get_funds = CurrentAnnualIctBudgetModel::where('fnd_ssp_id', $get_strat->strategy_ssp_id)->get();
        } else {
            // Handle the case where $get_strat is null, for example, set $get_funds to an empty array
            $get_funds = [];
        }

        return Inertia::render('StrategicPlan', ['get_strat' => $get_strat, 'get_funds' => $get_funds]);
    }

    public function getStrategicConcerns($id)
    {
       $get_ict_use = DB::table('tblissps AS isp')->join('tblagency_mfos AS mfo','isp.ssp_id', '=', 'mfo.mfo_ssp_id')
        ->join('tblagency_mfo_operations AS ops','ops.ops_mfo_id', '=', 'mfo.mfo_id')
        ->join('tblagency_mfo_concerns AS con','con.con_ops_id', '=', 'ops.ops_id')
        ->join('tblagency_mfo_ict_uses AS use','use.use_con_id', '=', 'con.con_id')
        ->where('isp.ssp_id', $id)
        ->orderBy('mfo.mfo_desc', 'ASC')->get();
        return $get_ict_use;
    }

    // Saving organizational structure
    public function saveOrgStructure(Request $request)
    {
        try {   
            $messages = [
                'required' => 'This field is required.',
            ];
             // Validate the request data
            $validator = Validator::make($request->all(), [
                'male_filled_up' => 'required',
                'female_filled_up' => 'required',
                'male_contractual' => 'required',
                'female_contractual' => 'required',
                'male_non_permanent' => 'required',
                'female_non_permanent' => 'required',
                'present_ict_situation' => 'required', 
                'budget.*.budget_src_fund' => 'required',
                'budget.*.budget_amount' => 'required',
            ], $messages);

            // Check if validation fails
            if ($validator->fails()) {
                return response()->json(['status' => 'validation', 'errors' => $validator->errors()]);
            }
            // Proceed if the user is authenticated
            if (auth()->user()->usr_id) {
                // Access request data
                $data = $request->all();
                // Save/Update human resource data
                $humanResource = HumanResourceModel::updateOrCreate(
                    ['ssp_id' => $data['ssp_id'], 'ssp_agn_id' => auth()->user()->usr_agn_id],
                    [
                        'ssp_agn_id' => auth()->user()->usr_agn_id,
                        'ssp_date' => date('Y-m-d'),
                        'ssp_prmnt_male' => $data['male_filled_up'],
                        'ssp_prmnt_female' => $data['female_filled_up'],
                        'ssp_cos_male' => $data['male_contractual'],
                        'ssp_cos_female' => $data['female_contractual'],
                        'ssp_nprmnt_male' => $data['male_non_permanent'],
                        'ssp_nprmnt_female' => $data['female_non_permanent'],
                        'ssp_ict_situation' => $data['present_ict_situation'],
                    ]
                );
                $ssp_id = $humanResource->ssp_id; 
                //Save/update ISSP present ICT situation
                if($this->cnt_record('tblissp_diagrams', 'ssp_id', $ssp_id) > 0){
                    ResourceOrganizationalStructure::where('ssp_id', $ssp_id)
                    ->update([
                        'ssp_ict_situation' => $data['present_ict_situation'],
                    ]);
                }else{
                    ResourceOrganizationalStructure::create([
                        'ssp_id' => $ssp_id,
                        'ssp_ict_situation' => $data['present_ict_situation'],
                        'ssp_isdiagram' => '',
                        'ssp_ntwrklayout' => '',
                        'ssp_ict_orgchart' => '',
                        'ssp_ict_orgplcmnt' => '',
                    ]);
                }

                // Save/update budget data
                foreach ($request->budget as $ict_budget) {
                    CurrentAnnualIctBudgetModel::updateOrCreate(
                        [
                            'fnd_ssp_id' => $ssp_id,
                            //'fnd_time' => $ssp_id,
                            // Add other conditions if needed to uniquely identify the record
                        ],
                        [
                            'fnd_ssp_id' => $ssp_id,
                            'fnd_time' => date('Y-m-d H:i:s'),
                            'fnd_source' => $ict_budget['budget_src_fund'],
                            'fnd_amount' => $ict_budget['budget_amount'],
                        ]
                    );
                }
            }
            return response()->json(['status' => 'success', 'data' => null]);
        }catch (Exception $e) {
            // Rollback database changes
            DB::rollBack();
            
            return response()->json(['status' => 'failed', 'error' =>  "An error occured. ".$e->getMessage()]);
        }
    }

    public function cnt_record($tbl, $field, $id){
        $cnt_rec = DB::table($tbl)->where($field, $id)->count();

        return $cnt_rec;
    }

    //Save Strategic concerns
    public function saveStratConcern(Request $request)
    {
        try{
            $messages = [
                'required' => 'This field is required.',
            ];
             // Validate the request data
            $validator = Validator::make($request->all(), [
                'major_final_input' => 'required',
                'critical_mngt' => 'required',
                'ict_use.*.problem' => 'required',
                'ict_use.*.intended' => 'required',
            ], $messages);
    
            // Check if validation fails
            if ($validator->fails()) {
                return response()->json(['status' => 'validation', 'errors' => $validator->errors()]);
            }
            // Proceed if the user is authenticated
            if (auth()->user()->usr_id) {
                //Access request data
                $data = $request->all();
                
                if($data['ssp_id']){
                    $ssp_id = $data['ssp_id']; 
                }else{
                    $humanResource = HumanResourceModel::create([
                        'ssp_agn_id' => auth()->user()->usr_agn_id,
                        'ssp_date' => date('Y-m-d'),
                        'ssp_prmnt_male' => 0,
                        'ssp_prmnt_female' => 0,
                        'ssp_cos_male' => 0,
                        'ssp_cos_female' => 0,
                        'ssp_nprmnt_male' => 0,
                        'ssp_nprmnt_female' => 0,
                    ]);
                    $ssp_id = $humanResource->ssp_id; 
                }
                //Save / update MFO
                $mfo_id = 1;//must be actual ID
                $mfo = DB::table('tblagency_mfos')->updateOrInsert(
                    ['mfo_id' => $mfo_id],
                    [
                        'mfo_ssp_id' => $ssp_id,
                        'mfo_desc' => $data['major_final_input']
                    ]);

                //Save/ Update MFO Operations
                $mfo_ops_id = 1;//must be actual ID
                $mfo_ops = DB::table('tblagency_mfo_operations')->updateOrInsert(
                    ['ops_id' => $mfo_ops_id],
                    [
                        'ops_mfo_id' => $mfo->mfo_id,
                        'ops_desc' => $data['critical_mngt']
                    ]);

                //Save MFO concerns (problem and intended ict use)
                foreach ($request->ict_use as $ict_item) {
                    //Save/ Update MFO Concerns
                    $mfo_con_id = 1;//must be actual ID
                    $mfo_con = DB::table('tblagency_mfo_concerns')->updateOrInsert(
                        ['con_id' => $mfo_con_id],
                        [
                            'con_ops_id' => $mfo_ops->ops_id,
                            'con_desc' => $ict_item['problem']
                        ]);

                    //Save / update MFO intended use of ICT
                    $mfo_use = DB::table('tblagency_mfo_ict_uses')->updateOrInsert(
                        ['use_con_id' => $mfo_con->con_id],
                        [
                            'use_con_id' => $mfo_con->con_id,
                            'use_time' => date('Y-m-d H:i:s'),
                            'use_desc' => $ict_item['intended']
                        ]); 
                }
            }
            //Save Logs here

            return response()->json(['status' => 'success', 'data' => null]);
        }catch (Exception $e) {
            // Rollback database changes
            DB::rollBack();
            
            return response()->json(['status' => 'failed', 'error' =>  "An error occured. ".$e->getMessage()]);
        }
    }

    //Get list of MFOs
    public function getMFOs()
    {
        $mfos = DB::table('tblagency_mfos AS mfo')->join('tblissps AS isp','isp.ssp_id', '=', 'mfo.mfo_ssp_id')->join('tbldost_agencies AS agn','agn.agn_id', '=', 'isp.ssp_agn_id')
                ->where('isp.ssp_agn_id', auth()->user()->usr_agn_id)
                ->orderBy('mfo.mfo_desc', 'ASC')
                ->get();

        return response()->json($mfos);
    }
}
