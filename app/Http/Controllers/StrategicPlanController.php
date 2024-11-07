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
use App\Models\AuditTrailLogsModel;
use App\Models\HumanResourceModel;
use App\Http\Controllers\AgencyProfileController;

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
    //Get ISSP versions if any
    public function getVersions($agencyID, $start, $end){
        $agencyID = $agencyID > 0 ? $agencyID : auth()->user()->usr_agn_id;
        $get_issp = HumanResourceModel::orderBy('ssp_date', 'DESC')->where('ssp_agn_id', $agencyID)->whereBetween('ssp_date', [$start.'-01-01', $end.'-12-31'])->select('ssp_id','ssp_revision')->first();
        $get_all_versions = [];
        if($get_issp && $get_issp->ssp_revision != null){
            //get last status, make sure it's not in preparation or for revision
            $check_status = new AgencyProfileController();
            $getLastStatus = $check_status->cnt_status($get_issp->ssp_id);
            if($getLastStatus == 2 || $getLastStatus >= 4){
                $get_all_versions[] = ['ssp_revision' => intval(substr($get_issp->ssp_revision, 0, -5))];
                //Get other previous versions
                $get_other_versions = AuditTrailLogsModel::select('log_ssp_revision')->where('log_ssp_id', $get_issp->ssp_id)->groupBy('log_ssp_revision')->orderBy('log_ssp_revision', 'DESC')->get()->toArray();
                //$get_all_versions = $get_other_versions->toArray();
                foreach ($get_other_versions as $version) {
                    $get_all_versions[] = ['ssp_revision' => $version['log_ssp_revision']]; // Add previous versions
                }
            }
            //Check if Admin
            if(auth()->user()->usr_level == 1 && $getLastStatus <= 3){
                $get_all_versions = [];
            }else{
                $get_all_versions = $get_all_versions;
            }
        }else{
            $get_all_versions = [];
        }
        //dd($get_all_versions);
        return response()->json($get_all_versions);
    }

    //Get ISSP Revisions
    public function getRevisions($agencyID, $start, $end, $section){
        $sections = [];
        $agencyID = $agencyID > 0 ? $agencyID : auth()->user()->usr_agn_id;
        $get_issp = HumanResourceModel::orderBy('ssp_date', 'DESC')->where('ssp_agn_id', $agencyID)->whereBetween('ssp_date', [$start.'-01-01', $end.'-12-31'])->select('ssp_id','ssp_revision')->first();
        if($get_issp){
            if($section == 'Organizational Structure'){
                $sections = ['Human resources', 'ICT Budget', 'Present ICT Situation', 'Strategic Concerns for ICT Use','Strategic Concerns for ICT Use-problem','Strategic Concerns for ICT Use-intended'];
            }else if($section == 'IS Strategy'){
                $sections = ['IS Interface', 'Proposed IS', 'Database Required', 'Network Layout'];
            }else if($section == 'ICT Projects'){
                $sections = ['Internal ICT Project', 'GIA ICT Project', 'Cross-Agency ICT Project', 'Internal Resources', 'GIA Resources', 'Cross-Agency Resources',
                'Internal PMF', 'GIA PMF', 'Cross-Agency PMF', 'Internal Resources-unit', 'GIA Resources-unit', 'Cross-Agency Resources-unit',
                'Internal PMF-indicator', 'Internal PMF-baseline', 'Internal PMF-target', 'GIA PMF-indicator', 'GIA PMF-baseline', 'GIA PMF-target', 'Cross-Agency PMF-indicator', 'Cross-Agency PMF-baseline', 'Cross-Agency PMF-target'];
            }else{
                $sections = ['Office Productivity Resource Requirements', 'Continuing Costs Resource Requirements', 'ICT Organizational Structure', 'Proposed ICT Org. Structure', 'Replacement ICT Org. Structure'];
            }
            $getRevisions = AuditTrailLogsModel::orderBy('log_date', 'DESC')->orderBy('log_module')->join('tblusers', 'tblusers.usr_id', '=', 'tblaudit_trail_logs.log_usr_id')
            ->where('log_ssp_id', $get_issp->ssp_id)->whereIn('log_module', $sections)->select('tblaudit_trail_logs.*', 'tblusers.usr_fname', 'tblusers.usr_photo')->get();
        }else{
            $getRevisions = [];
        }
        //dd($getRevisions);
        return response()->json($getRevisions->groupBy('log_module'));
    }
    //Get version number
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
