<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use App\Models\CurrentAnnualIctBudgetModel;
use App\Models\AgencyProfileModel;
use App\Models\ICTProjectsModel;
use App\Models\ProposedISModel;

class StrategicPlanController extends Controller
{
    public function index()
    {
        $get_strat = DB::table('tblissps AS isp')
            ->join('tblissp_diagrams AS diagram', 'isp.ssp_id', '=', 'diagram.ssp_id')
            ->where('isp.ssp_agn_id', auth()->user()->usr_agn_id)
            ->select('isp.ssp_id AS strategy_ssp_id', 'isp.*', 'diagram.*')
            ->first();

        if (!$get_strat) {
            $get_strat = null;
        }
        $get_agn_name = AgencyProfileModel::where('agn_id', auth()->user()->usr_agn_id)->first();
        return Inertia::render('StrategicPlan', ['get_strat' => $get_strat, 'agency_profile' => $get_agn_name]);
    }

    public function getStrategicConcerns($id)
    {
       $get_ict_use = DB::table('tblagency_mfos AS mfo')
            ->join('tblagency_mfo_operations AS ops', 'ops.ops_mfo_id', '=', 'mfo.mfo_id')
            ->join('tblagency_mfo_concerns AS con', 'con.con_ops_id', '=', 'ops.ops_id')
            ->join('tblagency_mfo_ict_uses AS use', 'use.use_con_id', '=', 'con.con_id')
            ->select(
                'mfo.*',
                'ops.*',
                'con.*',
                'use.*'
            )
            ->where('mfo.mfo_ssp_id', $id)
            ->orderBy('mfo.mfo_desc', 'ASC')
            ->get();
            $arrayResult = json_decode(json_encode($get_ict_use), true);

        // Grouping the array by mfo_desc and ops_desc
        $groupedArray = collect($arrayResult)->groupBy([
            'mfo_desc',
            'ops_desc',
        ])->toArray();

        // Combining con_desc and use_desc based on the unique combinations of mfo_desc and ops_desc
        $tableData = [];
        foreach ($groupedArray as $mfoDesc => $mfoItems) {
            foreach ($mfoItems as $opsDesc => $opsItems) {
                $conDescs = [];
                $useDescs = [];
                foreach ($opsItems as $item) {
                    $conDescs[] = $item['con_desc'];
                    $useDescs[] = $item['use_desc'];
                }
                $combinedConDesc = implode('|', array_unique($conDescs));
                $combinedUseDesc = implode('|', array_unique($useDescs));

                $tableData[] = [
                    'mfo_desc' => $mfoDesc,
                    'ops_desc' => $opsDesc,
                    'con_desc' => $combinedConDesc,
                    'use_desc' => $combinedUseDesc,
                ];
            }
        }
        return $tableData;
    }

    //Update Ranking from table data
    public function updateRanking(Request $request){
        try {
            if($request->type == 'ict_project'){
                //Update Proposed ICT ProjectRanking
                $tableDataProjJSON = $request->input('tableDataProj');

                // Decode the JSON string to an array
                $tableDataProj = json_decode($tableDataProjJSON, true);
            
                // Loop through the array and process each item
                foreach ($tableDataProj as $item) {
                    // Access each item's properties
                    $ranking = $item['ranking'];
                    $prj_id = $item['prj_id'];
                    
                    //update each item according to rank
                    ICTProjectsModel::where('prj_id', $prj_id)
                    ->update([
                        'prj_rank' => $ranking,
                    ]);
                }   
            }else{
                 //Update Proposed IS Ranking
                 $tableDataISJSON = $request->input('tableDataIS');

                 // Decode the JSON string to an array
                 $tableDataIS = json_decode($tableDataISJSON, true);
             
                 // Loop through the array and process each item
                 foreach ($tableDataIS as $item) {
                     // Access each item's properties
                     $ranking = $item['ranking'];
                     $sys_id = $item['sys_id'];
                     
                     //update each item according to rank
                     ProposedISModel::where('sys_id', $sys_id)
                     ->update([
                         'sys_rank' => $ranking,
                     ]);
                 } 
            }
            
            return response()->json(['status' => 'success']);
        } catch (Throwable $th) {
            throw $th;
        }
    }
}
