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
use App\Models\RevisionHistoryModel;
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

    //Get all revision data
    public function getAllRevisions($mainSection, $agencyID, $start, $end, $section, $sspID){

        $agencyID = $agencyID > 0 ? $agencyID : auth()->user()->usr_agn_id;
        if($sspID > 0){
            $sspID = $sspID;
        }else{
            $get_issp = HumanResourceModel::orderBy('ssp_date', 'DESC')->where('ssp_agn_id', $agencyID)->whereBetween('ssp_date', [$start.'-01-01', $end.'-12-31'])->select('ssp_id','ssp_revision')->first();
            $sspID = $get_issp->ssp_id ?? null;
        }
        $check_status = new AgencyProfileController();
        $getLastStatus = $check_status->cnt_status($sspID);
        $get_revision_history = RevisionHistoryModel::where('rev_ssp_id', $sspID);
        
        if($getLastStatus > 3 || $get_revision_history->get()){

            $getRevisions = AuditTrailLogsModel::where('log_ssp_id', $sspID)
            ->where('log_module', 'LIKE', '%' . $mainSection . '%')
            ->select('*')
            ->get();
        }else{
            $getRevisions = [];
        }

        return response()->json($getRevisions);
    }

    //Get ISSP Revisions based on selected cycle years per tab
    public function getRevisions($mainSection, $agencyID, $start, $end, $section, $sspID, $revNo = null){
        // $sections = [];
        $agencyID = $agencyID > 0 ? $agencyID : auth()->user()->usr_agn_id;
        if($sspID > 0){
            $sspID = $sspID;
        }else{
            $get_issp = HumanResourceModel::orderBy('ssp_date', 'DESC')->where('ssp_agn_id', $agencyID)->whereBetween('ssp_date', [$start.'-01-01', $end.'-12-31'])->select('ssp_id','ssp_revision')->first();
            $sspID = $get_issp->ssp_id ?? null;
        }
        $check_status = new AgencyProfileController();
        $getLastStatus = $check_status->cnt_status($sspID);
        $get_revision_history = RevisionHistoryModel::where('rev_ssp_id', $sspID);

        if($getLastStatus > 3 || $get_revision_history->get()){
            // if($section == 'Organizational Structure'){
            //     $sections = ['Human resources', 'ICT Budget', 'Present ICT Situation', 'Strategic Concerns for ICT Use'];
            // }else if($section == 'IS Strategy'){
            //     $sections = ['IS Interface', 'Proposed IS', 'Database Required', 'Network Layout'];
            // }else if($section == 'ICT Projects'){
            //     $sections = ['Internal ICT Project', 'GIA ICT Project', 'Cross-Agency ICT Project', 'Internal Resources', 'GIA Resources', 'Cross-Agency Resources', 'Internal PMF', 'GIA PMF', 'Cross-Agency PMF'];
            // }else if($section == 'Resource Requirements'){
            //     $sections = ['Office Productivity Resource Requirements', 'Continuing Costs Resource Requirements', 'ICT Organizational Structure', 'Proposed ICT Org. Structure', 'Replacement ICT Org. Structure',
            //         'Existing Permanent Position', 'Existing Contractual Position', 'Proposed Permanent Position', 'Proposed Contractual Position'];
            // }else{
            //     $sections = ['Human resources', 'ICT Budget', 'Present ICT Situation', 'Strategic Concerns for ICT Use', 'IS Interface', 'Proposed IS', 'Database Required', 'Network Layout',
            //     'Internal ICT Project', 'GIA ICT Project', 'Cross-Agency ICT Project', 'Internal Resources', 'GIA Resources', 'Cross-Agency Resources', 'Internal PMF', 'GIA PMF', 'Cross-Agency PMF',
            //     'Office Productivity Resource Requirements', 'Continuing Costs Resource Requirements', 'ICT Organizational Structure', 'Proposed ICT Org. Structure', 'Replacement ICT Org. Structure',
            //         'Existing Permanent Position', 'Existing Contractual Position', 'Proposed Permanent Position', 'Proposed Contractual Position'];
            // }

            // if($revNo >= 0 & $revNo != null){
            //     $revNo = $revNo <= 1 ? 1: $revNo;
            if($revNo >= 0 & $revNo != null){
                // $revNo = $revNo <= 1 ? 1: $revNo;
                $getRevisions = AuditTrailLogsModel::orderByRaw('DATE_FORMAT(log_date, "%Y-%m-%d") DESC')->orderBy('log_module', "ASC")->join('tblusers', 'tblusers.usr_id', '=', 'tblaudit_trail_logs.log_usr_id')
                    ->join('tblrevision_history', 'log_ssp_revision', '=', 'rev_no')
                    ->where('rev_no', $revNo)
                    ->where('log_ssp_id', $sspID)
                    ->where('rev_ssp_id', $sspID)
                    ->where('log_module', 'LIKE', '%' . $mainSection . '%')
                    ->select('tblaudit_trail_logs.*', 'tblusers.usr_fname',  'tblusers.usr_lname', 'tblusers.usr_photo', 'rev_no')
                    ->get();
            }else{
                $latestRevision = AuditTrailLogsModel::join('tblusers', 'tblusers.usr_id', '=', 'tblaudit_trail_logs.log_usr_id')
                ->join('tblrevision_history', 'log_ssp_revision', '=', 'rev_no')
                ->where('log_ssp_id', $sspID)
                ->where('rev_ssp_id', $sspID)
                ->where('log_module', 'LIKE', '%' . $mainSection . '%')
                ->select('tblaudit_trail_logs.*', 'tblusers.usr_fname', 'tblusers.usr_lname', 'tblusers.usr_photo', 'rev_no')
                ->orderBy('rev_no', 'DESC') // Ensure the latest revision comes first
                ->orderByRaw('DATE_FORMAT(log_date, "%Y-%m-%d") DESC') // Ensure the latest log date within the revision
                ->first(); // Get only the latest entry
    
    
                $getRevisions = AuditTrailLogsModel::orderByRaw('DATE_FORMAT(log_date, "%Y-%m-%d") DESC')->orderBy('log_module', "ASC")->join('tblusers', 'tblusers.usr_id', '=', 'tblaudit_trail_logs.log_usr_id')
                    ->join('tblrevision_history', 'log_ssp_revision', '=', 'rev_no');

                    if($latestRevision){
                        $getRevisions = $getRevisions->where('rev_no', $latestRevision->rev_no);
                    }
                 
                    $getRevisions = $getRevisions->where('log_ssp_id', $sspID)
                    ->where('rev_ssp_id', $sspID)
                    ->where('log_module', 'LIKE', '%' . $mainSection . '%')
                    ->select('tblaudit_trail_logs.*', 'tblusers.usr_fname','tblusers.usr_lname', 'tblusers.usr_photo', 'rev_no')
                    ->get();
            }
                // ->where('log_ssp_id', $sspID)->where('rev_ssp_id', $sspID)->whereIn('log_module', $sections)->select('tblaudit_trail_logs.*', 'tblusers.usr_fname', 'tblusers.usr_photo', 'rev_no')->get();
        }else{
            $getRevisions = [];
        }
        return response()->json($getRevisions ? $getRevisions->groupBy('rev_no') : []);
        // return response()->json($getRevisions ?? []);
        //dd($getRevisions);
        // return response()->json($getRevisions ?
        //     $getRevisions->groupBy(function ($log) {
        //         // Group by date (Y-m-d)
        //         return \Carbon\Carbon::parse($log->log_date)->toDateString();
        //     })->map(function ($dateGroup) {
        //         // For each date, group by module
        //         return $dateGroup->groupBy('log_module')->map(function ($moduleGroup) {
        //             // For each module, group by user
        //             return $moduleGroup->groupBy('log_usr_id')->map(function ($userGroup, $userId) {
        //                 // Assuming we can fetch user details from the log (using the first log entry for this user)
        //                 $user = $userGroup->first();
        //                 return [
        //                     'rev_no' => $user->rev_no,
        //                     'usr_id' => $user->log_usr_id,
        //                     'usr_fname' => $user->usr_fname,
        //                     'usr_photo' => $user->usr_photo,
        //                     'logs' => $userGroup // Grouped logs for the user
        //                 ];
        //             });
        //         });
        //     }) : []
        // );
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
