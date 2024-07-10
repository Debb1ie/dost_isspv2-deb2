<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\UserProfileModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Inertia\Inertia;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;
use App\Models\VisionMissionStatement;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function reportPage()
    {
        //return Inertia::render('Report', ['userData' => $userData]); 
        return Inertia::render('Report');
    }

    public function generatePDF(Request $request) {
         // Validate the incoming request data
         $validated = $request->validate([
            'rpt_type' => 'required|string|max:255',
            'rpt_cy_start' => 'required|integer',
            'rpt_cy_end' => 'required|integer',
            'selectedSection' => 'required|integer',
            'pdfNumber' => 'required|integer',
        ]);
        // Retrieve the validated input data
        $rptType = $validated['rpt_type'];
        $cyStart = $validated['rpt_cy_start'];
        $cyEnd = $validated['rpt_cy_end'];
        $selectedSection = $validated['selectedSection'];
        $pdfNumber = $validated['pdfNumber'];
        // Auth User agency id
        $agency_id = Auth::user()->usr_agn_id;
        $user_level = Auth::user()->usr_level;
        // Selects which pdf to preview
        switch($selectedSection) {
            case 1:
                $agn_profile = VisionMissionStatement::where('agn_id', $agency_id)->first();
                $data = [
                    'title' => 'Part I. A. Department/Agency Vision/Mission Statement',
                    'cy' => $cyStart . '-' . $cyEnd,
                    'legal_basis' => $agn_profile->agn_mndt_legal,
                    'functions' => $agn_profile->agn_mndt_func,
                    'vision' => $agn_profile->agn_vision,
                    'mission' => $agn_profile->agn_mission,
                ];
                $mfo =  DB::select("
                    SELECT c.mfo_desc AS 'mfo'
                    FROM tbldost_agencies a
                    INNER JOIN tblissps b ON a.agn_id = b.ssp_agn_id
                    INNER JOIN tblagency_mfos c ON b.ssp_id = c.mfo_ssp_id
                    WHERE a.agn_id = " . $agency_id
                );
                $pdf = Pdf::loadView('pdf.part1-a', compact('data', 'mfo'))->setPaper('a4', 'landscape');
                return $pdf->stream();
                break;

            case 2:
                $data = DB::select("
                    SELECT 
                        a.agn_isp_fname AS 'fname', 
                        a.agn_isp_mi AS 'mi', 
                        a.agn_isp_lname AS 'lname', 
                        a.agn_isp_sfx AS 'sfx', 
                        a.agn_isp_position AS 'position', 
                        a.agn_isp_office AS 'office', 
                        a.agn_isp_email AS 'email', 
                        a.agn_isp_contact AS 'contact',
                        f.total_fund AS 'fund',
                        e.total_employee AS 'total_employee',
                        a.agn_regional AS 'regional', 
                        a.agn_provincial AS 'provincial', 
                        a.agn_other_offices AS 'other_offices'
                    FROM tbldost_agencies a
                    LEFT JOIN (
                        SELECT 
                            SUM(fnd.fnd_amount) AS total_fund, 
                            i.ssp_agn_id
                        FROM tblagency_fund_sources fnd
                        INNER JOIN tblissps i ON fnd.fnd_ssp_id = i.ssp_id
                        GROUP BY i.ssp_agn_id
                    ) f ON a.agn_id = f.ssp_agn_id
                    LEFT JOIN (
                        SELECT 
                            (i.ssp_prmnt_male + i.ssp_prmnt_female + i.ssp_cos_male + i.ssp_cos_female + i.ssp_nprmnt_male + i.ssp_nprmnt_female) AS total_employee,
                            i.ssp_agn_id
                        FROM tblissps i
                    ) e ON a.agn_id = e.ssp_agn_id
                    WHERE a.agn_id = ?", [$agency_id]);
                // Header data
                $headerData = [
                    'title' => 'Part I. B. Department/Agency Profile',
                    'cy' => $cyStart . '-' . $cyEnd,
                ];
                $isDeptWide = ($user_level == 1); //if user level 1 all // if user level 3 page 2 ang igenerate
                $view = 'part1-b-1';
                if(!$isDeptWide) {
                    $data = $data[0];
                    $view = 'part1-b';
                }
                $pdf = Pdf::loadView('pdf.' . $view, compact('data', 'headerData'))->setPaper('a4', 'landscape');
                return $pdf->stream();
                break;

            default:
                $data = [
                    'title' => 'Part I. A. Department/Agency Vision/Mission Statement',
                    'cy' => '2024-2026',
                ];
                $dict = [
                    'part1-a',
                    'part1-b',
                    'part1-c',
                    'part1-d',
                    'part1-e',
                    'part2-a',
                    'part2-b',
                    'part2-c',
                    'part2-d',
                    'part3-a',
                    'part3-b',
                    'part3-c',
                    'part4-a',
                    'part4-b',
                    'part5-ab',
                    'part5-c',
                    'part5-d-1',
                    'part5-d-2',
                    'part5-d-3',
                ];
                if ($selectedSection > 19) {
                    return abort(404, 'Template not found');
                }
                $pdf = Pdf::loadView('pdf.' . $dict[$selectedSection], compact('data'))->setPaper('a4', 'landscape');
                return $pdf->stream();   
                break;  
        }
        
    }
    
}
