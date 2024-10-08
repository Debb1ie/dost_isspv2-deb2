<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use App\Models\CurrentAnnualIctBudgetModel;
use App\Models\AgencyProfileModel;
use App\Models\ICTProjectsModel;
use App\Models\ProposedISModel;
use App\Models\VisionMissionStatement;

class StrategicPlanController extends Controller
{
    //Get ORganizational Structure data of agency based on selected year/s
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

        //Get agency name
        $get_agn_name = AgencyProfileModel::select('agn_name')->where('agn_id', auth()->user()->usr_agn_id)->first();
        return Inertia::render('StrategicPlan', ['get_strat' => $get_strat, 'agn_name' => $get_agn_name]);
    }

    public function getVersions(){

    }

    public function getVersionNo(){
        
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
