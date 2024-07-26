<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\UserProfileModel;
use App\Models\VisionMissionStatement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Barryvdh\DomPDF\Facade\Pdf;
use Webklex\PDFMerger\Facades\PDFMergerFacade as PDFMerger;

class ReportController extends Controller
{
    public function reportPage()
    {
        //return Inertia::render('Report', ['userData' => $userData]); 
        return Inertia::render('Report');
    }

    public function storePDFData(Request $request){
        // Validate the incoming request data
        $validated = $request->validate([
            'rpt_type' => 'required|string|max:255',
            'rpt_cy_start' => 'required|integer',
            'rpt_cy_end' => 'required|integer',
            'selectedAgency' => 'required|integer',
            
            // 'selectedSection' => 'required|integer',
            // 'pdfNumber' => 'required|integer',
        ]);
        // Retrieve the validated input data
        $pdfData = [
            'rptType' => $validated['rpt_type'],
            'cyStart' => $validated['rpt_cy_start'],
            'cyEnd' => $validated['rpt_cy_end'],
            'selectedAgency' => $validated['selectedAgency'],
            // 'selectedSection' => $validated['selectedSection'],
            // 'pdfNumber' => $validated['pdfNumber'],
            // 'agency_id' => Auth::user()->usr_agn_id,
            // 'user_level' => Auth::user()->usr_level
        ];
        Session::put('pdfData', $pdfData);
    }

    public function generatePDF($id) {
            $rptType = Session::get('pdfData')['rptType'];
            $cyStart = Session::get('pdfData')['cyStart'];
            $cyEnd = Session::get('pdfData')['cyEnd'];
            // $selectedSection = Session::get('pdfData')['selectedSection'];
            // $pdfNumber = Session::get('pdfData')['pdfNumber'];
            $agency_id = Auth::user()->usr_agn_id;
            $selectedAgency = Session::get('pdfData')['selectedAgency'];
            $user_level = Auth::user()->usr_level;
        switch($id) {
            // Part 1-A
            case 1:
                $agn_profile = VisionMissionStatement::where('agn_id', $agency_id)->first();
                $header = [
                    'title' => 'Part I. A. Department/Agency Vision/Mission Statement',
                    'cy' => $cyStart . '-' . $cyEnd,
                ];
                // Get the agency profile
                $agency_profile = DB::table('tbldost_agencies AS agn')
                    ->leftJoin('tbldost_agency_profiles AS agn_prf', 'agn.agn_id', '=','agn_prf.agn_id')
                    ->select(
                        'agn_prf.agn_mndt_legal AS legal',
                        'agn_prf.agn_mndt_func AS function',
                        'agn_prf.agn_vision AS vision',
                        'agn_prf.agn_mission AS mission'
                    )
                    ->where('agn.agn_id', '=', $agency_id)
                    ->get();
                // Get the ssp_id(s)
                $ssp_id = DB::table('tblissps')
                    ->where(DB::raw('YEAR(ssp_date)'), '>=', $cyStart)
                    ->where(DB::raw('YEAR(ssp_date)'), '<=', $cyEnd)
                    ->pluck('ssp_id');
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
                $filename = str_replace(' ', '_', $header['title']) . '.pdf';
                return $pdf->stream($filename, array('Attachment' => false));
                break;
            
            // Part 1-B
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
                        ->leftJoin('tblissps AS isp', function($join) use ($cyEnd, $cyStart){
                            $join->on('agn.agn_id', '=', 'isp.ssp_agn_id')
                                ->where(DB::raw('YEAR(ssp_date)'), '>=', $cyStart)
                                ->where(DB::raw('YEAR(ssp_date)'), '<=', $cyEnd)
                                ->orderBy('ssp_date', 'desc')
                                ->limit(1);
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
                    ->leftJoin('tblissps AS isp', function($join) use ($cyEnd, $cyStart){
                        $join->on('agn.agn_id', '=', 'isp.ssp_agn_id')
                            ->where(DB::raw('YEAR(ssp_date)'), '>=', $cyStart)
                            ->where(DB::raw('YEAR(ssp_date)'), '<=', $cyEnd)
                            ->orderBy('ssp_date', 'desc')
                            ->limit(1);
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
                $filename = str_replace(' ', '_', $header['title']) . '.pdf';
                return $pdf->stream($filename, array('Attachment' => false));
                break;
                
            // Part 1-C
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
                $filename = str_replace(' ', '_', $header['title']) . '.pdf';
                return $pdf->stream($filename, array('Attachment' => false));
                break;

            // Part 1-D
            case 4:
                $header = [
                    'title' => 'Part I. D. Present ICT Situation (Strategic Challenges)',
                    'cy' => $cyStart . '-' . $cyEnd,
                ];
                $data = DB::table('tblissps AS isp')
                    ->leftJoin('tblissp_diagrams AS diagrams', 'isp.ssp_id', '=', 'diagrams.ssp_id')
                    ->select(
                        'diagrams.ssp_ict_situation AS ict_situation'
                    )
                    ->where('isp.ssp_agn_id', '=', $agency_id)
                    ->where(DB::raw('YEAR(ssp_date)'), '>=', $cyStart)
                    ->where(DB::raw('YEAR(ssp_date)'), '<=', $cyEnd)
                    ->orderBy('ssp_date', 'desc')
                    ->first();
                $pdf = Pdf::loadView('pdf.part1-d', compact('header','data'))->setPaper('a4', 'landscape');
                $filename = str_replace(' ', '_', $header['title']) . '.pdf';
                return $pdf->stream($filename, array('Attachment' => false));
                break;

            // Part 1-E
            case 5:
                $header = [
                    'title' => 'Part I. E. Strategic Concerns for ICT Use',
                    'cy' => $cyStart . '-' . $cyEnd,
                ];
                $ssp_id = DB::table('tblissps')
                    ->where(DB::raw('YEAR(ssp_date)'), '>=', $cyStart)
                    ->where(DB::raw('YEAR(ssp_date)'), '<=', $cyEnd)
                    ->where('ssp_agn_id', '=', $agency_id)
                    ->pluck('ssp_id');
                $mfo = DB::table('tblagency_mfos AS mfo')
                    ->leftJoin('tblagency_mfo_operations AS operations', 'mfo.mfo_id', '=', 'operations.ops_mfo_id')
                    ->select(
                        'mfo.mfo_desc AS mfo',
                        'operations.ops_desc AS operation',
                        'operations.ops_id AS ops_id'
                    )
                    ->whereIn('mfo.mfo_ssp_id', $ssp_id)
                    ->get();
                $ops_id = $mfo->pluck('ops_id');
                $conAndIct = DB::table('tblagency_mfo_concerns AS con')
                        ->leftJoin('tblagency_mfo_ict_uses AS ict', 'con.con_id', '=', 'ict.use_con_id')
                        ->select(
                            'con.con_ops_id AS ops_id',
                            'con.con_desc AS concerns',
                            'ict.use_desc AS ict_use'
                        )
                        ->whereIn('con.con_ops_id', $ops_id)
                        ->get();
                $data = [];
                foreach ($mfo as $item) {
                    $data[] = [
                        'mfo' => $item->mfo,
                        'operation' => $item->operation,
                        'concerns' => $conAndIct->where('ops_id', '=', $item->ops_id)->pluck('concerns'),
                        'ict_use' => $conAndIct->where('ops_id', '=', $item->ops_id)->pluck('ict_use'),
                    ];
                }
                $pdf = Pdf::loadView('pdf.part1-e', compact('header','data'))->setPaper('a4', 'landscape');
                $filename = str_replace(' ', '_', $header['title']) . '.pdf';
                return $pdf->stream($filename, array('Attachment' => false));
                break;

            // Part 2-A
            case 6:
                $header = [
                    'title' => 'Part II. A. Conceptual Framework for Information Systems (Diagram of IS Interface)',
                    'cy' => $cyStart . '-' . $cyEnd,
                ];
                $data = DB::table('tblissps AS isp')
                    ->leftJoin('tblissp_diagrams AS diagrams', 'isp.ssp_id', '=', 'diagrams.ssp_id')
                    ->select(
                        'diagrams.ssp_isdiagram AS isdiagram'
                    )
                    ->where('isp.ssp_agn_id', '=', $agency_id)
                    ->where(DB::raw('YEAR(ssp_date)'), '>=', $cyStart)
                    ->where(DB::raw('YEAR(ssp_date)'), '<=', $cyEnd)
                    ->orderBy('ssp_date', 'desc')
                    ->first();
                $pdf = Pdf::loadView('pdf.part2-a', compact('header','data'))->setPaper('a4', 'landscape');
                $filename = str_replace(' ', '_', $header['title']) . '.pdf';
                return $pdf->stream($filename, array('Attachment' => false));
                break;
            
            // Part 2-B
            case 7:
                $header = [
                    'title' => 'Part II. B. Detailed Description of Proposed Information Systems',
                    'cy' => $cyStart . '-' . $cyEnd,
                ];
                $data = DB::table('tblinfo_systems')
                    ->where('sys_agn_id', '=', $agency_id)
                    ->whereNot('sys_yr_start', '>', $cyEnd)
                    ->whereNot('sys_yr_end', '<', $cyStart)
                    ->orderBy('sys_rank', 'asc')
                    ->get();
                if ($data->count() == 0) {
                    return response()->json(['message' => 'PDF not found'], 404);
                }
                $pages = count($data);
                $pdf = Pdf::loadView('pdf.part2-b', compact('header','data', 'pages'))->setPaper('a4', 'landscape');
                $filename = str_replace(' ', '_', $header['title']) . '.pdf';
                return $pdf->stream($filename, array('Attachment' => false));
                break;

            // Part 2-C
            case 8:
                $header = [
                    'title' => 'Part II. C. Databases Required',
                    'cy' => $cyStart . '-' . $cyEnd,
                ];
                $system = DB::table('tblinfo_systems')
                    ->where('sys_agn_id', '=', $agency_id)
                    ->whereNot('sys_yr_start', '>', $cyEnd)
                    ->whereNot('sys_yr_end', '<', $cyStart)
                    ->orderBy('sys_rank', 'asc')
                    ->get();
                $database = DB::table('tblinfo_system_databases')
                    ->where('db_agn_id', '=', $agency_id)
                    ->whereNot('db_yr_start', '<', $cyStart)
                    ->whereNot('db_yr_end', '>', $cyEnd)
                    ->get();
                $data = [];
                foreach ($database as $item) {
                    $is = $system->where('sys_dbid', '=', $item->db_id)->pluck('sys_name')->toArray();
                    array_unshift($is, $item->db_infosys);
                    $data[] = [
                        'name' => $item->db_name,
                        'description' => $item->db_desc,
                        'status' => $item->db_status,
                        'is_served' => $is,
                        'storage' => $item->db_storage,
                        'int_user' => $item->db_int_user,
                        'ext_user' => $item->db_ext_user,
                        'owner' => $item->db_owner
                    ];
                }
                if (count($data) == 0) {
                    return response()->json(['message' => 'PDF not found'], 404);
                }
                $pages = count($data);
                $pdf = Pdf::loadView('pdf.part2-c', compact('header','data', 'pages'))->setPaper('a4', 'landscape');
                $filename = str_replace(' ', '_', $header['title']) . '.pdf';
                return $pdf->stream($filename, array('Attachment' => false));
                break;

            // Part 2-D
            case 9:
                $header = [
                    'title' => 'Part II. D. Network Layout',
                    'cy' => $cyStart . '-' . $cyEnd,
                ];
                $data = DB::table('tblissps AS isp')
                    ->leftJoin('tblissp_diagrams AS diagrams', 'isp.ssp_id', '=', 'diagrams.ssp_id')
                    ->select(
                        'diagrams.ssp_ntwrklayout AS ntwrklayout'
                    )
                    ->where('isp.ssp_agn_id', '=', $agency_id)
                    ->where(DB::raw('YEAR(ssp_date)'), '>=', $cyStart)
                    ->where(DB::raw('YEAR(ssp_date)'), '<=', $cyEnd)
                    ->orderBy('ssp_date', 'desc')
                    ->first();
                $pdf = Pdf::loadView('pdf.part2-d', compact('header','data'))->setPaper('a4', 'landscape');
                $filename = str_replace(' ', '_', $header['title']) . '.pdf';
                return $pdf->stream($filename, array('Attachment' => false));
                break;
            
             // Part 3-A 
            case 10:
                $header = [
                    'title' => 'Part III. A. Internal ICT Projects',
                    'cy' => $cyStart . '-' . $cyEnd,
                ];

                $projectsQuery = DB::table('tblict_projects')
                    ->where('prj_category', 1)
                    ->orderBy('prj_rank', 'asc');

                if ($user_level == 1) {
                    $projects = $projectsQuery->get();
                } else {
                    $projects = $projectsQuery->where('prj_agn_id', $agency_id)->get();
                }


                $pdf = Pdf::loadView('pdf.part3-a', compact('header', 'projects'))->setPaper('a4', 'landscape');
                $filename = str_replace(' ', '_', $header['title']) . '.pdf';
                return $pdf->stream($filename, array('Attachment' => false));
                break;
            
            // Part 3-B
            case 11: 
                $header = [
                    'title' => 'Part III. B. Cross-Agency ICT Projects',
                    'cy' => $cyStart . '-' . $cyEnd,
                ];

                $projectsQuery = DB::table('tblict_projects')
                    ->where('prj_category', 3);

                if ($user_level == 1) {
                    $projects = $projectsQuery->get();
                } else {
                    $projects = $projectsQuery->where('prj_agn_id', $agency_id)->get();
                }

                $pdf = Pdf::loadView('pdf.part3-b', compact('header', 'projects'))->setPaper('a4', 'landscape');
                $filename = str_replace(' ', '_', $header['title']) . '.pdf';
                return $pdf->stream($filename, array('Attachment' => false));
                break;

            // Part 3-C
            case 12: 
                $header = [
                    'title' => 'Part III. C. Performance Measurement Framework',
                    'cy' => $cyStart . '-' . $cyEnd,
                ];

                $dataQuery = DB::table('tblict_project_ovis AS ovi')
                    ->join('tblict_project_measurements AS msm', 'ovi.ovi_msm_id', '=', 'msm.msm_id')
                    ->join('tblict_projects AS prj', 'msm.msm_prj_id', '=', 'prj.prj_id')
                    ->select(
                        'msm.msm_outcome AS outcome',
                        'msm.msm_hierarchy AS hierarchy',
                        'ovi.ovi_indicator AS indicator',
                        'ovi.ovi_baseline AS baseline',
                        'ovi.ovi_target AS target',
                        'msm.msm_method AS method',
                        'msm.msm_rspnsble AS responsibility'
                    );

                if ($user_level == 1) {
                    if ($selectedAgency != null) {
                        $data = $dataQuery->where('prj.prj_agn_id', $selectedAgency)->get();
                        $data = $dataQuery->where('prj.prj_agn_id', $agency_id)->get();
                    }
                } else {
                    $data = $dataQuery->where('prj.prj_agn_id', $agency_id)->get();
                }

                $pdf = Pdf::loadView('pdf.part3-c', compact('header', 'data'))->setPaper('a4', 'landscape');
                $filename = str_replace(' ', '_', $header['title']) . '.pdf';
                return $pdf->stream($filename, array('Attachment' => false));
                break;
            
            // Part 4-A
            case 13: 
                $header = [
                    'title' => 'Part IV. A. Deployment of ICT Equipment and Services',
                    'cy' => $cyStart . '-' . $cyEnd,
                ];

                $equipmentServicesQuery = DB::table('tblict_equipment_services as es')
                ->join('tblict_equipment_distributions as ed', 'es.ict_id', '=', 'ed.dst_ict_id')
                ->select(
                    'es.ict_id', 'es.ict_agn_id', 'es.ict_ofc_id', 'es.ict_category', 'es.ict_prj_id',
                    'es.ict_aclass', 'es.ict_itm_id', 'es.ict_name', 'ed.dst_year', 'ed.dst_qty', 'ed.dst_cost', 'ed.dst_res_id'
                );

                $resourceRequirementsQuery = DB::table('tblresource_requirements as rr')
                    ->join('tblict_equipment_distributions as ed', 'rr.res_id', '=', 'ed.dst_res_id')
                    ->select(
                        'rr.res_id', 'rr.res_agn_id', 'rr.res_ofc_id', 'rr.res_category', 'rr.res_classif',
                        'rr.res_classif_related', 'rr.res_aclass', 'rr.res_itm_id', 'rr.res_name', 
                        'rr.res_classif_rel_name', 'ed.dst_year', 'ed.dst_qty', 'ed.dst_cost', 'ed.dst_ict_id'
                    )
                    ->whereIn('ed.dst_year', [$cyStart, $cyStart + 1, $cyEnd]);

                if ($user_level == 1) {
                    $equipmentServices = $equipmentServicesQuery->get();
                    $resourceRequirements = $resourceRequirementsQuery->get();
                } else {
                    $equipmentServices = $equipmentServicesQuery->where('es.ict_agn_id', $agency_id)->get();
                    $resourceRequirements = $resourceRequirementsQuery->where('rr.res_agn_id', $agency_id)->get();
                }

                $ictClass1 = $equipmentServices->where('ict_aclass', 1);
                $ictClass2 = $equipmentServices->where('ict_aclass', 2);

                $year1 = $cyStart;
                $year2 = $cyStart + 1;
                $year3 = $cyEnd;

                $pdf = Pdf::loadView('pdf.part4-a', compact('header', 'equipmentServices', 'resourceRequirements', 'ictClass1', 'ictClass2', 'year1', 'year2', 'year3'))->setPaper('a4', 'landscape');
                $filename = str_replace(' ', '_', $header['title']) . '.pdf';
                return $pdf->stream($filename, array('Attachment' => false));
                break;
            
            // Part 4-B
            case 14: 

                $header = [
                    'title' => 'Part IV. B. ICT Organizational Structure',
                    'cy' => $cyStart . '-' . $cyEnd,
                ];

                // Fetch existing ICT organizational structure from tbldost_agency_profiles
                $agencyProfileQuery = DB::table('tbldost_agency_profiles')
                    ->select('agn_ict_orgchart');

                // Fetch proposed ICT organizational structure and placement from tblissp_diagrams
                $diagramsQuery = DB::table('tblissp_diagrams AS diagrams')
                    ->leftJoin('tblissps AS isps', 'diagrams.ssp_id', '=', 'isps.ssp_id')
                    ->where(DB::raw('YEAR(ssp_date)'), '>=', $cyStart)
                    ->where(DB::raw('YEAR(ssp_date)'), '<=', $cyEnd)
                    ->select('diagrams.ssp_ict_orgchart', 'diagrams.ssp_ict_orgplcmnt');

                if ($user_level == 1) {
                    if ($selectedAgency != null) {
                        $agency_profile = $agencyProfileQuery->where('agn_id', $selectedAgency)->first();
                        $diagrams = $diagramsQuery->where('isps.ssp_agn_id', $selectedAgency)->first();
                    } else {
                        $agency_profile = $agencyProfileQuery->where('agn_id', $agency_id)->first();
                        $diagrams = $diagramsQuery->where('isps.ssp_agn_id', $agency_id)->first();
                    }
                } else {
                    $agency_profile = $agencyProfileQuery->where('agn_id', $agency_id)->first();
                    $diagrams = $diagramsQuery->where('isps.ssp_agn_id', $agency_id)->first();
                }

                

                $data = [
                    'agency_profile' => $agency_profile,
                    'diagrams' => $diagrams
                ];

                $pdf = Pdf::loadView('pdf.part4-b', compact('header', 'data'))->setPaper('a4', 'landscape');
                $filename = str_replace(' ', '_', $header['title']) . '.pdf';
                return $pdf->stream($filename, array('Attachment' => false));
                break;


                // Part 5-A
                case 15:
                    $header = [
                        'title' => 'Part V. A. ICT Projects Implementation Schedule',
                        'cy' => $cyStart . '-' . $cyEnd,
                        'yearStart' => $cyStart,
                        'years' => $cyEnd - $cyStart
                    ];
                    $projects = DB::table('tblict_projects')
                        ->where('prj_agn_id', '=', $agency_id)
                        ->get();
                    $pdf = Pdf::loadView('pdf.part5-a', compact('header','projects'))->setPaper('a4', 'landscape');
                    $filename = str_replace(' ', '_', $header['title']) . '.pdf';
                    return $pdf->stream($filename, array('Attachment' => false));
                    break;

                // Part 5-B
                case 16:
                    $header = [
                        'title' => 'Part V. B. Information Systems (IS) Implementation Schedule',
                        'cy' => $cyStart . '-' . $cyEnd,
                        'yearStart' => $cyStart,
                        'years' => $cyEnd - $cyStart
                    ];
                    $systems = DB::table('tblinfo_systems')
                        ->where('sys_agn_id', '=', $agency_id)
                        ->get();
                    $pdf = Pdf::loadView('pdf.part5-b', compact('header','systems'))->setPaper('a4', 'landscape');
                    $filename = str_replace(' ', '_', $header['title']) . '.pdf';
                    return $pdf->stream($filename, array('Attachment' => false));
                    break;

                // Part 5-C
                case 17:
                    $header = [
                        'title' => 'Part V. B. Information Systems (IS) Implementation Schedule',
                        'cy' => $cyStart . '-' . $cyEnd,
                        'yearStart' => $cyStart,
                        'years' => $cyEnd - $cyStart
                    ];
                    $systems = DB::table('tblinfo_systems')
                        ->where('sys_agn_id', '=', $agency_id)
                        ->get();
                    $pdf = Pdf::loadView('pdf.part5-c', compact('header','systems'))->setPaper('a4', 'landscape');
                    $filename = str_replace(' ', '_', $header['title']) . '.pdf';
                    return $pdf->stream($filename, array('Attachment' => false));
                    break;

            default:
                /* PART 1-A */
                $agn_profile = VisionMissionStatement::where('agn_id', $agency_id)->first();
                $header = [
                    'title' => $rptType,
                    'cy' => $cyStart . '-' . $cyEnd,
                    'yearStart' => $cyStart,
                    'years' => $cyEnd - $cyStart
                ];
                $agency_profile = DB::table('tbldost_agencies AS agn')
                    ->leftJoin('tbldost_agency_profiles AS agn_prf', 'agn.agn_id', '=','agn_prf.agn_id')
                    ->select(
                        'agn_prf.agn_mndt_legal AS legal',
                        'agn_prf.agn_mndt_func AS function',
                        'agn_prf.agn_vision AS vision',
                        'agn_prf.agn_mission AS mission'
                    )
                    ->where('agn.agn_id', '=', $agency_id)
                    ->get();
                $ssp_id = DB::table('tblissps')
                    ->where(DB::raw('YEAR(ssp_date)'), '>=', $cyStart)
                    ->where(DB::raw('YEAR(ssp_date)'), '<=', $cyEnd)
                    ->pluck('ssp_id');
                $mfo = DB::table('tblissps AS isp')
                    ->leftJoin('tblagency_mfos AS mfo', 'isp.ssp_id', '=', 'mfo.mfo_ssp_id')
                    ->select(
                        'mfo.mfo_desc AS mfo',
                    )
                    ->whereIn('isp.ssp_id', $ssp_id)
                    ->get();
                $agency_profile = $agency_profile[0];
                $pages = 1;


                /* Part 2-B */
                $isDeptWide = ($user_level == 1); //if user level 1 all // if user level 3 page 2 ang igenerate
                $part1b = DB::table('tbldost_agencies AS agn')
                    // ->leftJoin('tblissps AS isp', 'agn.agn_id', '=', 'isp.ssp_agn_id')
                    ->leftJoin('tblissps AS isp', function($join) use ($cyEnd, $cyStart){
                        $join->on('agn.agn_id', '=', 'isp.ssp_agn_id')
                            ->where(DB::raw('YEAR(ssp_date)'), '>=', $cyStart)
                            ->where(DB::raw('YEAR(ssp_date)'), '<=', $cyEnd)
                            ->orderBy('ssp_date', 'desc')
                            ->limit(1);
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
                $pages++;


                /* PART 1-C */
                $part1c = DB::table('tbldost_agency_profiles AS agn_prf')
                    ->select('agn_func_chart AS func_chart')
                    ->where('agn_prf.agn_id', '=', $agency_id)
                    ->first();
                $pages++;


                /* PART 1-D */
                $part1d = DB::table('tblissps AS isp')
                    ->leftJoin('tblissp_diagrams AS diagrams', 'isp.ssp_id', '=', 'diagrams.ssp_id')
                    ->select(
                        'diagrams.ssp_ict_situation AS ict_situation'
                    )
                    ->where('isp.ssp_agn_id', '=', $agency_id)
                    ->where(DB::raw('YEAR(ssp_date)'), '>=', $cyStart)
                    ->where(DB::raw('YEAR(ssp_date)'), '<=', $cyEnd)
                    ->orderBy('ssp_date', 'desc')
                    ->first();
                $pages++;
                
                /* PART 1-E */
                $ssp_id = DB::table('tblissps')
                    ->where(DB::raw('YEAR(ssp_date)'), '>=', $cyStart)
                    ->where(DB::raw('YEAR(ssp_date)'), '<=', $cyEnd)
                    ->where('ssp_agn_id', '=', $agency_id)
                    ->pluck('ssp_id');
                $mfo = DB::table('tblagency_mfos AS mfo')
                    ->leftJoin('tblagency_mfo_operations AS operations', 'mfo.mfo_id', '=', 'operations.ops_mfo_id')
                    ->select(
                        'mfo.mfo_desc AS mfo',
                        'operations.ops_desc AS operation',
                        'operations.ops_id AS ops_id'
                    )
                    ->whereIn('mfo.mfo_ssp_id', $ssp_id)
                    ->get();
                $ops_id = $mfo->pluck('ops_id');
                $conAndIct = DB::table('tblagency_mfo_concerns AS con')
                        ->leftJoin('tblagency_mfo_ict_uses AS ict', 'con.con_id', '=', 'ict.use_con_id')
                        ->select(
                            'con.con_ops_id AS ops_id',
                            'con.con_desc AS concerns',
                            'ict.use_desc AS ict_use'
                        )
                        ->whereIn('con.con_ops_id', $ops_id)
                        ->get();
                $part1e = [];
                foreach ($mfo as $item) {
                    $part1e[] = [
                        'mfo' => $item->mfo,
                        'operation' => $item->operation,
                        'concerns' => $conAndIct->where('ops_id', '=', $item->ops_id)->pluck('concerns'),
                        'ict_use' => $conAndIct->where('ops_id', '=', $item->ops_id)->pluck('ict_use'),
                    ];
                }
                $pages++;


                /* PART 2-A */
                $part2a = DB::table('tblissps AS isp')
                    ->leftJoin('tblissp_diagrams AS diagrams', 'isp.ssp_id', '=', 'diagrams.ssp_id')
                    ->select(
                        'diagrams.ssp_isdiagram AS isdiagram'
                    )
                    ->where('isp.ssp_agn_id', '=', $agency_id)
                    ->where(DB::raw('YEAR(ssp_date)'), '>=', $cyStart)
                    ->where(DB::raw('YEAR(ssp_date)'), '<=', $cyEnd)
                    ->orderBy('ssp_date', 'desc')
                    ->first();
                $pages++;


                /* PART 2-B */
                $part2b = DB::table('tblinfo_systems')
                    ->where('sys_agn_id', '=', $agency_id)
                    ->whereNot('sys_yr_start', '>', $cyEnd)
                    ->whereNot('sys_yr_end', '<', $cyStart)
                    ->orderBy('sys_rank', 'asc')
                    ->get();
                $pages += (count($part2b) == 0 )? 1 : count($part2b);


                /* PART 2-C */
                $system = DB::table('tblinfo_systems')
                    ->where('sys_agn_id', '=', $agency_id)
                    ->whereNot('sys_yr_start', '>', $cyEnd)
                    ->whereNot('sys_yr_end', '<', $cyStart)
                    ->orderBy('sys_rank', 'asc')
                    ->get();
                $database = DB::table('tblinfo_system_databases')
                    ->where('db_agn_id', '=', $agency_id)
                    ->whereNot('db_yr_start', '<', $cyStart)
                    ->whereNot('db_yr_end', '>', $cyEnd)
                    ->get();
                $part2c = [];
                foreach ($database as $item) {
                    $is = $system->where('sys_dbid', '=', $item->db_id)->pluck('sys_name')->toArray();
                    array_unshift($is, $item->db_infosys);
                    $part2c[] = [
                        'name' => $item->db_name,
                        'description' => $item->db_desc,
                        'status' => $item->db_status,
                        'is_served' => $is,
                        'storage' => $item->db_storage,
                        'int_user' => $item->db_int_user,
                        'ext_user' => $item->db_ext_user,
                        'owner' => $item->db_owner
                    ];
                }
                $pages += (count($part2c) == 0 )? 1 : count($part2c);


                /* PART 2-D */
                $part2d = DB::table('tblissps AS isp')
                    ->leftJoin('tblissp_diagrams AS diagrams', 'isp.ssp_id', '=', 'diagrams.ssp_id')
                    ->select(
                        'diagrams.ssp_ntwrklayout AS ntwrklayout'
                    )
                    ->where('isp.ssp_agn_id', '=', $agency_id)
                    ->where(DB::raw('YEAR(ssp_date)'), '>=', $cyStart)
                    ->where(DB::raw('YEAR(ssp_date)'), '<=', $cyEnd)
                    ->orderBy('ssp_date', 'desc')
                    ->first();
                $pages++;

                /* PART 3-A */
                $part3a= DB::table('tblict_projects')
                    ->where('prj_category', 1)
                    ->where('prj_agn_id', $agency_id)
                    ->orderBy('prj_rank', 'asc')
                    ->get();
                $pages++;

                /* PART 3-B */
                $part3b = DB::table('tblict_projects')
                    ->where('prj_category', 3)
                    ->where('prj_agn_id', $agency_id)
                    ->get();
                $pages++;

                /* PART 3-C */
                $part3c = DB::table('tblict_project_ovis AS ovi')
                    ->join('tblict_project_measurements AS msm', 'ovi.ovi_msm_id', '=', 'msm.msm_id')
                    ->join('tblict_projects AS prj', 'msm.msm_prj_id', '=', 'prj.prj_id')
                    ->select(
                        'msm.msm_outcome AS outcome',
                        'msm.msm_hierarchy AS hierarchy',
                        'ovi.ovi_indicator AS indicator',
                        'ovi.ovi_baseline AS baseline',
                        'ovi.ovi_target AS target',
                        'msm.msm_method AS method',
                        'msm.msm_rspnsble AS responsibility'
                    )
                    ->where('prj.prj_agn_id', '=', $agency_id)
                    ->get();
                $pages++;

                /* PART 4-A */

                $equipmentServices = DB::table('tblict_equipment_services as es')
                ->join('tblict_equipment_distributions as ed', 'es.ict_id', '=', 'ed.dst_ict_id')
                ->select(
                    'es.ict_id', 'es.ict_agn_id', 'es.ict_ofc_id', 'es.ict_category', 'es.ict_prj_id',
                    'es.ict_aclass', 'es.ict_itm_id', 'es.ict_name', 'ed.dst_year', 'ed.dst_qty', 'ed.dst_cost', 'ed.dst_res_id'
                )
                ->where('es.ict_agn_id', $agency_id)
                ->get();
            
                $ictClass1 = $equipmentServices->where('ict_aclass', 1);
                $ictClass2 = $equipmentServices->where('ict_aclass', 2);

                $year1 = $cyStart;
                $year2 = $cyStart + 1;
                $year3 = $cyEnd;
            
                // Fetch data from tblresource_requirements
                $resourceRequirements = DB::table('tblresource_requirements as rr')
                    ->join('tblict_equipment_distributions as ed', 'rr.res_id', '=', 'ed.dst_res_id')
                    ->select(
                        'rr.res_id', 'rr.res_agn_id', 'rr.res_ofc_id', 'rr.res_category', 'rr.res_classif',
                        'rr.res_classif_related', 'rr.res_aclass', 'rr.res_itm_id', 'rr.res_name', 
                        'rr.res_classif_rel_name', 'ed.dst_year', 'ed.dst_qty', 'ed.dst_cost', 'ed.dst_ict_id'
                    )
                    ->where('rr.res_agn_id', $agency_id)
                    ->whereIn('ed.dst_year', [$year1, $year2, $year3])
                    ->get();
                
                $part4a = [
                    'equipmentServices' => $equipmentServices,
                    'resourceRequirements' => $resourceRequirements
                ];
                $pages++;

                /* PART 4-B */
                $agency_profile = DB::table('tbldost_agency_profiles')
                    ->where('agn_id', $agency_id)
                    ->select('agn_ict_orgchart')
                    ->first();
                    
                $diagrams = DB::table('tblissp_diagrams AS diagrams')
                    ->leftJoin('tblissps AS isps', 'diagrams.ssp_id', '=', 'isps.ssp_id')
                    ->where('isps.ssp_agn_id', $agency_id)
                    ->where(DB::raw('YEAR(ssp_date)'), '>=', $cyStart)
                    ->where(DB::raw('YEAR(ssp_date)'), '<=', $cyEnd)
                    ->select('diagrams.ssp_ict_orgchart', 'diagrams.ssp_ict_orgplcmnt')
                    ->first();

                $part4b = [
                    'agency_profile' => $agency_profile,
                    'diagrams' => $diagrams
                ];

                /* PART 5-A */
                $part5a = DB::table('tblict_projects')
                    ->where('prj_agn_id', '=', $agency_id)
                    ->get();
                $pages++;

                
                /* Part 5-B */
                $part5b = DB::table('tblinfo_systems')
                    ->where('sys_agn_id', '=', $agency_id)
                    ->get();
                $pages++;


                $pdf = Pdf::loadView('pdf.all', compact(
                    'header',
                    'pages',
                    'agency_profile', 
                    'mfo',
                    'part1b',
                    'part1c',
                    'part1d',
                    'part1e',
                    'part2a',
                    'part2b',
                    'part2c',
                    'part2d',
                    'part3a',
                    'part3b',
                    'part3c',
                    'part4a',
                    'part4b',
                    'part5a',
                    'part5b'
                    ))
                    ->setPaper('a4', 'landscape');
                return $pdf->stream($rptType . '.pdf');
                break;  
        }
        
    }

}