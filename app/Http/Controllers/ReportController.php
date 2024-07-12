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
                $header = [
                    'title' => 'Part I. A. Department/Agency Vision/Mission Statement',
                    'cy' => $cyStart . '-' . $cyEnd,
                ];
                // Get the agency profile
                $agency_profile = DB::table('tbldost_agencies AS agn')
                    ->leftJoin('tbldost_agency_profiles AS agn_prf', 'agn.agn_id', '=','agn_prf.agn_id')
                    ->leftJoin('tblissps AS isp', 'agn_prf.agn_id', '=', 'isp.ssp_agn_id')
                    ->select(
                        'isp.ssp_id',
                        'agn_prf.agn_mndt_legal AS legal',
                        'agn_prf.agn_mndt_func AS function',
                        'agn_prf.agn_vision AS vision',
                        'agn_prf.agn_mission AS mission'
                    )
                    ->where('agn.agn_id', '=', $agency_id)
                    ->get();
                // Get the ssp_id(s)
                $ssp_id = [];
                foreach ($agency_profile as $item) {
                    $ssp_id[] = $item->ssp_id;
                }
                // Get all the MFO associated to the agency using ssp_id
                $mfo = DB::table('tblissps AS isp')
                    ->leftJoin('tblagency_mfos AS mfo', 'isp.ssp_id', '=', 'mfo.mfo_ssp_id')
                    ->select(
                        'mfo.mfo_desc AS mfo',
                    )
                    ->whereIn('isp.ssp_id', $ssp_id)
                    ->get();
                $agency_profile = $agency_profile[0];
                $pdf = Pdf::loadView('pdf.part1-a', compact('header','agency_profile', 'mfo'))->setPaper('a4', 'landscape');
                return $pdf->stream('test');
                break;

            case 2:
                $isDeptWide = ($user_level == 1); //if user level 1 all // if user level 3 page 2 ang igenerate
                $view = 'part1-b-1';
                // Header data
                $header = [
                    'title' => 'Part I. B. Department/Agency Profile',
                    'cy' => $cyStart . '-' . $cyEnd,
                ];
                if(!$isDeptWide) {
                    $view = 'part1-b';
                    $data = DB::table('tbldost_agencies AS agn')
                        // ->leftJoin('tblissps AS isp', 'agn.agn_id', '=', 'isp.ssp_agn_id')
                        ->leftJoin('tblissps AS isp', function($join) use ($cyEnd){
                            $join->on('agn.agn_id', '=', 'isp.ssp_agn_id')
                                ->where(DB::raw('YEAR(isp.ssp_date)'), '=', $cyEnd);
                        })
                        ->select(
                            'agn.agn_isp_fname AS isp_fname',
                            'agn.agn_isp_mi AS isp_mi',
                            'agn.agn_isp_lname AS isp_lname',
                            'agn.agn_isp_sfx AS isp_sfx',
                            'agn.agn_isp_position AS isp_position',
                            'agn.agn_isp_office AS isp_office',
                            'agn.agn_isp_email AS isp_email',
                            'agn.agn_isp_contact AS isp_contact',
                            'agn.agn_regional AS regional',
                            'agn.agn_provincial AS provincial',
                            'agn.agn_other_offices AS other_offices',
                            DB::raw('(isp.ssp_prmnt_male + isp.ssp_prmnt_female + isp.ssp_cos_male + isp.ssp_cos_female + isp.ssp_nprmnt_male + isp.ssp_nprmnt_female) AS total_employee')
                        )
                        ->where('agn.agn_id', '=', $agency_id)
                        ->first();
                } else {
                $data = DB::table('tbldost_agencies AS agn')
                    // ->leftJoin('tblissps AS isp', 'agn.agn_id', '=', 'isp.ssp_agn_id')
                    ->leftJoin('tblissps AS isp', function($join) use ($cyEnd){
                        $join->on('agn.agn_id', '=', 'isp.ssp_agn_id')
                            ->where(DB::raw('YEAR(isp.ssp_date)'), '=', $cyEnd);
                    })
                    ->select(
                        'agn.agn_name',
                        'agn.agn_head_fname AS head_fname',
                        'agn.agn_head_mi AS head_mi',
                        'agn.agn_head_lname AS head_lname',
                        'agn.agn_head_sfx AS head_sfx',
                        'agn.agn_isp_fname AS isp_fname',
                        'agn.agn_isp_mi AS isp_mi',
                        'agn.agn_isp_lname AS isp_lname',
                        'agn.agn_isp_sfx AS isp_sfx',
                        'agn.agn_isp_position AS isp_position',
                        'agn.agn_isp_office AS isp_office',
                        'agn.agn_isp_email AS isp_email',
                        'agn.agn_isp_contact AS isp_contact',
                        DB::raw('(isp.ssp_prmnt_male + isp.ssp_prmnt_female + isp.ssp_cos_male + isp.ssp_cos_female + isp.ssp_nprmnt_male + isp.ssp_nprmnt_female) AS total_employee')
                    )
                    ->get();
                }               
                $pdf = Pdf::loadView('pdf.' . $view, compact('header', 'data'))->setPaper('a4', 'landscape');
                return $pdf->stream();
                break;

            case 3:
                $header = [
                    'title' => 'Part I. C. The Department/Agency and Its Environment (Functional Interface Chart)',
                    'cy' => $cyStart . '-' . $cyEnd,
                ];
                $data = DB::table('tbldost_agency_profiles AS agn_prf')
                    ->select('agn_func_chart AS func_chart')
                    ->where('agn_prf.agn_id', '=', $agency_id)
                    ->first();
                $pdf = Pdf::loadView('pdf.part1-c', compact('header','data'))->setPaper('a4', 'landscape');
                return $pdf->stream();
                break;

            case 4:
                $header = [
                    'title' => 'Part I. C. The Department/Agency and Its Environment (Functional Interface Chart)',
                    'cy' => $cyStart . '-' . $cyEnd,
                ];
                $data = DB::table('tblissps AS isp')
                    ->leftJoin('tblissp_diagrams AS diagrams', 'isp.ssp_id', '=', 'diagrams.ssp_id')
                    ->select(
                        'diagrams.ssp_ict_situation AS ict_situation'
                    )
                    ->where('isp.ssp_agn_id', '=', $agency_id)
                    ->first();
                $pdf = Pdf::loadView('pdf.part1-d', compact('header','data'))->setPaper('a4', 'landscape');
                return $pdf->stream();
                break;

            case 5:
                
                break;
            
            case 6:
                
                break;

            case 7:
                
                break;

            case 8:
                
                break;
            
            case 9:
                
                break;
            
            case 10: // Part 3-A
                $header = [
                    'title' => 'Part III. A. Internal ICT Projects',
                    'cy' => $cyStart . '-' . $cyEnd,
                ];

                $projects = DB::table('tblict_projects')
                    ->where('prj_category', 1)
                    ->where('prj_agn_id', $agency_id)
                    ->orderBy('prj_rank', 'ASC')
                    ->get();

                $pdf = Pdf::loadView('pdf.part3-a', compact('header', 'projects'))->setPaper('a4', 'landscape');
                return $pdf->stream();
                break;

            case 11: // Part 3-B
                $header = [
                    'title' => 'Part III. B. Cross-Agency ICT Projects',
                    'cy' => $request->input('rpt_cy_start') . '-' . $request->input('rpt_cy_end'),
                ];

                $projects = DB::table('tblict_projects')
                    ->where('prj_category', 3)
                    ->where('prj_agn_id', $agency_id)
                    ->get();

                $pdf = Pdf::loadView('pdf.part3-b', compact('header', 'projects'))->setPaper('a4', 'landscape');
                return $pdf->stream();
                break;

            case 12: // Part 3-C
                $header = [
                    'title' => 'Part III. C. Performance Measurement Framework',
                    'cy' => $cyStart . '-' . $cyEnd,
                ];

                return DB::table('tblict_project_ovis AS ovi')
                    ->join('tblict_project_measurements AS msm', 'ovi.ovi_msm_id', '=', 'msm.msm_id')
                    ->join('tblict_projects AS prj', 'msm.msm_prj_id', '=', 'prj.prj_id')
                    ->select(
                        'msm.msm_hierarchy AS hierarchy',
                        'msm.msm_outcome as outcome',
                        'ovi.ovi_indicator AS indicator',
                        'ovi.ovi_baseline AS baseline',
                        'ovi.ovi_target AS target',
                        'msm.msm_method AS method',
                        'msm.msm_rspnsble AS responsibility'
                    )
                    ->where('prj.prj_agn_id', '=', $agency_id)
                    ->get();

                $pdf = Pdf::loadView('pdf.part3-c', compact('header', 'data'))->setPaper('a4', 'landscape');
                return $pdf->stream();
                break;

            case 13: // Part 4-A
                $header = [
                    'title' => 'Part IV. A. Deployment of ICT Equipment and Services',
                    'cy' => $cyStart . '-' . $cyEnd,
                ];

                 // Fetch data from tblict_equipment_services
                $equipmentServices = DB::table('tblict_equipment_services as es')
                ->join('tblict_equipment_distributions as ed', 'es.ict_id', '=', 'ed.dst_ict_id')
                ->select(
                    'es.ict_id', 'es.ict_agn_id', 'es.ict_ofc_id', 'es.ict_category', 'es.ict_prj_id',
                    'es.ict_aclass', 'es.ict_itm_id', 'es.ict_name', 'ed.dst_year', 'ed.dst_qty', 'ed.dst_cost', 'ed.dst_res_id'
                )
                ->where('es.ict_agn_id', $agency_id)
                ->get();

                // Fetch data from tblresource_requirements
                $resourceRequirements = DB::table('tblresource_requirements as rr')
                    ->join('tblict_equipment_distributions as ed', 'rr.res_id', '=', 'ed.dst_res_id')
                    ->select(
                        'rr.res_id', 'rr.res_agn_id', 'rr.res_ofc_id', 'rr.res_category', 'rr.res_classif',
                        'rr.res_classif_related', 'rr.res_aclass', 'rr.res_itm_id', 'rr.res_name', 
                        'rr.res_classif_rel_name', 'ed.dst_year', 'ed.dst_qty', 'ed.dst_cost', 'ed.dst_ict_id'
                    )
                    ->where('rr.res_agn_id', $agency_id)
                    ->get();

                    
                $pdf = Pdf::loadView('pdf.part4-a', compact('header', 'equipmentServices', 'resourceRequirements'))->setPaper('a4', 'landscape');
                return $pdf->stream();
                break;

            case 14: // Part 4-B

                $header = [
                    'title' => 'Part IV. A. Deployment of ICT Equipment and Services',
                    'cy' => $cyStart . '-' . $cyEnd,
                ];

                 // Fetch existing ICT organizational structure from tbldost_agency_profiles
                $agency_profile = DB::table('tbldost_agency_profiles')
                    ->where('agn_id', $agency_id)
                    ->select('agn_ict_orgchart')
                    ->first();

                // Fetch proposed ICT organizational structure and placement from tblissp_diagrams
                $diagrams = DB::table('tblissp_diagrams AS diagrams')
                    ->leftJoin('tblissps AS isps', 'diagrams.ssp_id', '=', 'isps.ssp_id')
                    ->where('isps.ssp_agn_id', $agency_id)
                    ->select('diagrams.ssp_ict_orgchart', 'diagrams.ssp_ict_orgplcmnt')
                    ->first();

                $data = [
                    'agency_profile' => $agency_profile,
                    'diagrams' => $diagrams
                ];

                $pdf = Pdf::loadView('pdf.part4-b', compact('header', 'data'))->setPaper('a4', 'portrait');
                return $pdf->stream('part4-b.pdf');
                break;


            default:
                $data = [
                    'title' => 'Part I. A. Department/Agency Vision/Mission Statement',
                    'cy' => '2024-2026',
                ];
                $dict = [
                    'part1-a',
                    'part1-b',
                    'part1-b-1',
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
                if ($selectedSection > 20) {
                    return abort(404, 'Template not found');
                }
                $pdf = Pdf::loadView('pdf.' . $dict[$selectedSection], compact('data'))->setPaper('a4', 'landscape');
                return $pdf->stream();   
                break;  
        }
        
    }
    
}