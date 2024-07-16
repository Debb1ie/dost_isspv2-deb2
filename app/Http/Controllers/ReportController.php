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
            // 'selectedSection' => 'required|integer',
            // 'pdfNumber' => 'required|integer',
        ]);
        // Retrieve the validated input data
        $pdfData = [
            'rptType' => $validated['rpt_type'],
            'cyStart' => $validated['rpt_cy_start'],
            'cyEnd' => $validated['rpt_cy_end'],
            // 'selectedSection' => $validated['selectedSection'],
            // 'pdfNumber' => $validated['pdfNumber'],
            // 'agency_id' => Auth::user()->usr_agn_id,
            // 'user_level' => Auth::user()->usr_level
        ];
        Session::put('pdfData', $pdfData);
    }

    public function generatePDF($id) {
            if(!Session::has('pdfData')) {
                return redirect('report');
            }
            $rptType = Session::get('pdfData')['rptType'];
            $cyStart = Session::get('pdfData')['cyStart'];
            $cyEnd = Session::get('pdfData')['cyEnd'];
            // $selectedSection = Session::get('pdfData')['selectedSection'];
            // $pdfNumber = Session::get('pdfData')['pdfNumber'];
            $agency_id = Auth::user()->usr_agn_id;
            $user_level = Auth::user()->usr_level;
        switch($id) {
            // Part 1-A
            case 1:
                $header = [
                    'title' => 'Part I. A. Department/Agency Vision/Mission Statement',
                    'cy' => $cyStart . '-' . $cyEnd,
                ];
                $part1a = $this->pdfPart1A($agency_id, $cyStart, $cyEnd, $user_level);
                $pdf = Pdf::loadView('pdf.part1-a', compact('header','part1a'))->setPaper('a4', 'landscape');
                return $pdf->stream($rptType . '.pdf');
                break;
            
            // Part 1-B
            case 2:
                $header = [
                    'title' => 'Part I. B. Department/Agency Profile',
                    'cy' => $cyStart . '-' . $cyEnd,
                ];
                $view = 'part1-b-1';
                if(!($user_level == 1)){
                    $view = 'part1-b';
                }
                $data = $this->pdfPart1B($agency_id, $cyStart, $cyEnd, $user_level);
                $pdf = Pdf::loadView('pdf.' . $view, compact('header', 'data'))->setPaper('a4', 'landscape');
                return $pdf->stream($rptType . '.pdf');
                break;
                
            // Part 1-C
            case 3:
                $header = [
                    'title' => 'Part I. C. The Department/Agency and Its Environment (Functional Interface Chart)',
                    'cy' => $cyStart . '-' . $cyEnd,
                ];
                $data = $this->pdfPart1C($agency_id);
                $pdf = Pdf::loadView('pdf.part1-c', compact('header','data'))->setPaper('a4', 'landscape');
                return $pdf->stream($rptType . '.pdf');
                break;

            // Part 1-D
            case 4:
                $header = [
                    'title' => 'Part I. D. Present ICT Situation (Strategic Challenges)',
                    'cy' => $cyStart . '-' . $cyEnd,
                ];
                $data = $this->pdfPart1D($agency_id, $cyStart, $cyEnd);
                $pdf = Pdf::loadView('pdf.part1-d', compact('header','data'))->setPaper('a4', 'landscape');
                return $pdf->stream($rptType . '.pdf');
                break;

            // Part 1-E
            case 5:
                $header = [
                    'title' => 'Part I. E. Strategic Concerns for ICT Use',
                    'cy' => $cyStart . '-' . $cyEnd,
                ];
                $data = $this->pdfPart1E($agency_id, $cyStart, $cyEnd);
                $pdf = Pdf::loadView('pdf.part1-e', compact('header','data'))->setPaper('a4', 'landscape');
                return $pdf->stream($rptType . '.pdf');
                break;

            // Part 2-A
            case 6:
                $header = [
                    'title' => 'Part II. A. Conceptual Framework for Information Systems (Diagram of IS Interface)',
                    'cy' => $cyStart . '-' . $cyEnd,
                ];
                $data = $this->pdfPart2A($agency_id);
                $pdf = Pdf::loadView('pdf.part2-a', compact('header','data'))->setPaper('a4', 'landscape');
                return $pdf->stream($rptType . '.pdf');
                break;
            
            // Part 2-B
            case 7:
                $header = [
                    'title' => 'Part II. B. Detailed Description of Proposed Information Systems',
                    'cy' => $cyStart . '-' . $cyEnd,
                ];
                $data = $this->pdfPart2B($agency_id, $cyStart, $cyEnd);                
                if ($data->count() == 0) {
                    return response()->json(['message' => 'PDF not found'], 404);
                }
                $pages = count($data);
                $pdf = Pdf::loadView('pdf.part2-b', compact('header','data', 'pages'))->setPaper('a4', 'landscape');
                return $pdf->stream($rptType . '.pdf');
                break;

            // Part 2-C
            case 8:
                $header = [
                    'title' => 'Part II. C. Databases Required',
                    'cy' => $cyStart . '-' . $cyEnd,
                ];
                $data = $this->pdfPart2C($agency_id, $cyStart, $cyEnd);
                if (count($data) == 0) {
                    return response()->json(['message' => 'PDF not found'], 404);
                }
                $pages = count($data);
                $pdf = Pdf::loadView('pdf.part2-c', compact('header','data', 'pages'))->setPaper('a4', 'landscape');
                return $pdf->stream($rptType . '.pdf');
                break;

            // Part 2-D
            case 9:
                $header = [
                    'title' => 'Part II. D. Network Layout',
                    'cy' => $cyStart . '-' . $cyEnd,
                ];
                $data = $this->pdfPart2D($agency_id);
                $pdf = Pdf::loadView('pdf.part2-d', compact('header','data'))->setPaper('a4', 'landscape');
                return $pdf->stream($rptType . '.pdf');
                break;

            case 10: // Part 3-A
                $header = [
                    'title' => 'Part III. A. Internal ICT Projects',
                    'cy' => $cyStart . '-' . $cyEnd,
                ];
                $projects = DB::table('tblict_projects')
                    ->where('prj_category', 1)
                    ->where('prj_agn_id', $agency_id)
                    ->orderBy('prj_rank', 'asc')
                    ->get();


                $pdf = Pdf::loadView('pdf.part3-a', compact('header', 'projects'))->setPaper('a4', 'landscape');
                return $pdf->stream();
                break;

            case 11: // Part 3-B
                $header = [
                    'title' => 'Part III. B. Cross-Agency ICT Projects',
                    'cy' => $cyStart . '-' . $cyEnd,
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

                $data = DB::table('tblict_project_ovis AS ovi')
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

                $pdf = Pdf::loadView('pdf.part4-a', compact('header', 'equipmentServices', 'resourceRequirements', 'ictClass1', 'ictClass2', 'year1', 'year2','year3'))->setPaper('a4', 'landscape');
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
                    ->where(DB::raw('YEAR(ssp_date)'), '>=', $cyStart)
                    ->where(DB::raw('YEAR(ssp_date)'), '<=', $cyEnd)
                    ->select('diagrams.ssp_ict_orgchart', 'diagrams.ssp_ict_orgplcmnt')
                    ->first();

                $data = [
                    'agency_profile' => $agency_profile,
                    'diagrams' => $diagrams
                ];
                
                $pdf = Pdf::loadView('pdf.part4-b', compact('header', 'data'))->setPaper('a4', 'portrait');
                return $pdf->stream('part4-b.pdf');
                break;

            case 10: // Part 3-A
                $header = [
                    'title' => 'Part III. A. Internal ICT Projects',
                    'cy' => $cyStart . '-' . $cyEnd,
                ];
                $projects = DB::table('tblict_projects')
                    ->where('prj_category', 1)
                    ->where('prj_agn_id', $agency_id)
                    ->orderBy('prj_rank', 'asc')
                    ->get();


                $pdf = Pdf::loadView('pdf.part3-a', compact('header', 'projects'))->setPaper('a4', 'landscape');
                return $pdf->stream();
                break;

            case 11: // Part 3-B
                $header = [
                    'title' => 'Part III. B. Cross-Agency ICT Projects',
                    'cy' => $cyStart . '-' . $cyEnd,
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

                $data = DB::table('tblict_project_ovis AS ovi')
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

                $pdf = Pdf::loadView('pdf.part4-a', compact('header', 'equipmentServices', 'resourceRequirements', 'ictClass1', 'ictClass2', 'year1', 'year2','year3'))->setPaper('a4', 'landscape');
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
                    ->where(DB::raw('YEAR(ssp_date)'), '>=', $cyStart)
                    ->where(DB::raw('YEAR(ssp_date)'), '<=', $cyEnd)
                    ->select('diagrams.ssp_ict_orgchart', 'diagrams.ssp_ict_orgplcmnt')
                    ->first();

                $data = [
                    'agency_profile' => $agency_profile,
                    'diagrams' => $diagrams
                ];
                
                $pdf = Pdf::loadView('pdf.part4-b', compact('header', 'data'))->setPaper('a4', 'portrait');
                return $pdf->stream('part4-b.pdf');
                break;



            // Part 5-A
            case 15:
                $header = [
                    'title' => 'Part V. A. ICT Projects Implementation Schedule',
                    'cy' => $cyStart . '-' . $cyEnd,
                    'yearStart' => $cyStart,
                    'years' => $cyEnd - $cyStart
                ];
                $projects = $this->pdfPart5A($agency_id);
                $pdf = Pdf::loadView('pdf.part5-a', compact('header','projects'))->setPaper('a4', 'landscape');
                return $pdf->stream($rptType . '.pdf');
                break;

            // Part 5-B
            case 16:
                $header = [
                    'title' => 'Part V. B. Information Systems (IS) Implementation Schedule',
                    'cy' => $cyStart . '-' . $cyEnd,
                    'yearStart' => $cyStart,
                    'years' => $cyEnd - $cyStart
                ];
                $systems = $this->pdfPart5B($agency_id);
                $pdf = Pdf::loadView('pdf.part5-b', compact('header','systems'))->setPaper('a4', 'landscape');
                return $pdf->stream($rptType . '.pdf');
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
                return $pdf->stream($rptType . '.pdf');
                break;

            case 'null':
                /* PART 1-A */
                $content_pages = [];
                $header = [
                    'title' => $rptType,
                    'cy' => $cyStart . '-' . $cyEnd,
                    'yearStart' => $cyStart,
                    'years' => $cyEnd - $cyStart
                ];
                $part1a = $this->pdfPart1A($agency_id, $cyStart, $cyEnd);
                $pages = 1;
                $content_pages += ['part1a' => $pages];


                /* Part 2-B */
                $part1b = $this->pdfPart1B($agency_id, $cyStart, $cyEnd, $user_level);
                $content_pages += ['part1b' => ++$pages];


                /* PART 1-C */
                $part1c = $this->pdfPart1C($agency_id);
                $content_pages += ['part1c' => ++$pages];


                /* PART 1-D */
                $part1d = $this->pdfPart1D($agency_id, $cyStart, $cyEnd);
                $content_pages += ['part1d' => ++$pages];
                
                /* PART 1-E */
                $part1e = $this->pdfPart1E($agency_id, $cyStart, $cyEnd);
                $content_pages += ['part1e' => ++$pages];


                /* PART 2-A */
                $part2a =$this->pdfPart2A($agency_id);
                $content_pages += ['part2a' => ++$pages];


                /* PART 2-B */
                $part2b = $this->pdfPart2B($agency_id, $cyStart, $cyEnd);
                $content_pages += ['part2b-start' => $pages + 1];
                $pages += (count($part2b) == 0 )? 1 : count($part2b);
                $content_pages += ['part2b-end' => $pages];


                /* PART 2-C */
                $part2c = $this->pdfPart2C($agency_id, $cyStart, $cyEnd);
                $content_pages += ['part2c-start' => $pages + 1];
                $pages += (count($part2c) == 0 )? 1 : count($part2c);
                $content_pages += ['part2c-end' => $pages];


                /* PART 2-D */
                $part2d = $this->pdfPart2D($agency_id);
                $content_pages += ['part2d' => ++$pages];


                /* PART 5-A */
                $part5a = $this->pdfPart5A($agency_id);
                $content_pages += ['part5a' => ++$pages];

                
                /* Part 5-B */
                $part5b = $this->pdfPart5B($agency_id);
                $content_pages += ['part5b' => ++$pages];

                $pdf = Pdf::loadView('pdf.all', compact(
                    'header',
                    'pages',
                    'part1a',
                    'part1b',
                    'part1c',
                    'part1d',
                    'part1e',
                    'part2a',
                    'part2b',
                    'part2c',
                    'part2d',
                    'part5a',
                    'part5b',
                    'content_pages'
                    ))
                    ->setPaper('a4', 'landscape');
                return $pdf->stream($rptType . '.pdf');
                break;
                
            // default:
            //     $pdf = Pdf::loadView('pdf.cover')->setPaper('a4', 'landscape');
            //     return $pdf->stream();
            //     break;
        }
        
    }

    public function pdfPart1A ($agency_id, $cyStart, $cyEnd)
    {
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
            ->where('ssp_agn_id', '=', $agency_id)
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

        $part1a = [
            'agency_profile' => $agency_profile,
            'mfo' => $mfo
        ];
        return $part1a;
    }

    public function pdfPart1B ($agency_id, $cyStart, $cyEnd, $user_level)
    {
        $isDeptWide = ($user_level == 1); //if user level 1 all // if user level 3 page 2 ang igenerate
        if(!$isDeptWide) {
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
        } else {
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
        return $part1b;
    }

    public function pdfPart1C ($agency_id)
    {
        $part1c = DB::table('tbldost_agency_profiles AS agn_prf')
            ->select('agn_func_chart AS func_chart')
            ->where('agn_prf.agn_id', '=', $agency_id)
            ->first();
        return $part1c;
    }

    public function pdfPart1D ($agency_id, $cyStart, $cyEnd)
    {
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
        return $part1d;
    }

    public function pdfPart1E ($agency_id, $cyStart, $cyEnd)
    {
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
        return $part1e;
    }

    public function pdfPart2A ($agency_id)
    {
        $part2a = DB::table('tblissps AS isp')
            ->leftJoin('tblissp_diagrams AS diagrams', 'isp.ssp_id', '=', 'diagrams.ssp_id')
            ->select(
                'diagrams.ssp_isdiagram AS isdiagram'
            )
            ->where('isp.ssp_agn_id', '=', $agency_id)
            ->first();
        return $part2a;
    }
    
    public function pdfPart2B ($agency_id, $cyStart, $cyEnd)
    {
        $part2b = DB::table('tblinfo_systems')
            ->where('sys_agn_id', '=', $agency_id)
            ->whereNot('sys_yr_start', '>', $cyEnd)
            ->whereNot('sys_yr_end', '<', $cyStart)
            ->orderBy('sys_rank', 'asc')
            ->get();
        return $part2b;
    }

    public function pdfPart2C ($agency_id, $cyStart, $cyEnd)
    {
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
        return $part2c;
    }

    public function pdfPart2D ($agency_id)
    {
        $part2d = DB::table('tblissps AS isp')
            ->leftJoin('tblissp_diagrams AS diagrams', 'isp.ssp_id', '=', 'diagrams.ssp_id')
            ->select(
                'diagrams.ssp_ntwrklayout AS ntwrklayout'
            )
            ->where('isp.ssp_agn_id', '=', $agency_id)
            ->first();
        return $part2d;
    }

    public function pdfPart5A ($agency_id)
    {
        $part5a = DB::table('tblict_projects')
                    ->where('prj_agn_id', '=', $agency_id)
                    ->get();
        return $part5a;
    }

    public function pdfPart5B ($agency_id)
    {
        $part5b = DB::table('tblinfo_systems')
            ->where('sys_agn_id', '=', $agency_id)
            ->get();
        return $part5b;
    }
    
}