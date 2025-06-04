<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\UserProfileModel;
use App\Models\VisionMissionStatement;
use App\Models\AgencyProfileModel;
use App\Models\PMFModel;
use App\Models\ProjectOvisModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Barryvdh\DomPDF\Facade\Pdf;
use Webklex\PDFMerger\Facades\PDFMerger;
use public\storage\file_upload;

ini_set('max_execution_time', 1800); // 30 minutes
class ReportController extends Controller
{
    public function reportPage()
    {
        //return Inertia::render('Report', ['userData' => $userData]);
        return Inertia::render('Report');
    }

    public function storePDFData(Request $request)
    {
        // Validate the incoming request data
        $validated = $request->validate([
            'rpt_type' => 'required|string|max:255',
            'rpt_cy_start' => 'required|integer',
            'rpt_cy_end' => 'required|integer',
            'selectedAgency' => 'required|integer',
        ]);
        // Retrieve the validated input data
        $pdfData = [
            'rptType' => $validated['rpt_type'],
            'cyStart' => $validated['rpt_cy_start'],
            'cyEnd' => $validated['rpt_cy_end'],
            'selectedAgency' => $validated['selectedAgency'] > 0 ? $validated['selectedAgency'] : auth()->user()->usr_agn_id,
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
            $agency_id = Auth::user()->usr_agn_id;
            $selectedAgency = Session::get('pdfData')['selectedAgency'];
            $user_level = Auth::user()->usr_level;
            if($user_level <= 1){
                $agencyID = $selectedAgency;
            }else{
                $agencyID = $agency_id;
            }
            $logo = AgencyProfileModel::select('agn_logo')->where('agn_id', $agencyID)->first();

            $is_generate_all = false;
        switch($id) {
            // Part 1-A
            case 1:
                $header = [
                    'title' => 'Part I. A. Department/Agency Vision/Mission Statement',
                    'cy' => $cyStart . '-' . $cyEnd,
                    'id' => $id,
                    'logo' => $logo->agn_logo
                ];
                $part1a = $this->pdfPart1A($agencyID, $cyStart, $cyEnd, $user_level);
                /* Get the total page */
                $buffer = 0;
                foreach ($part1a['agency_profile'] as $key => $value) {
                    $charCount = Str::length($value);
                    $lineCount = $charCount == 0 ? 1 : ceil($charCount / 100);
                    $buffer += $lineCount;
                }
                foreach ($part1a['mfo'] as $item) {
                    $charCount = Str::length($item->mfo);
                    $lineCount = $charCount == 0 ? 1 : ceil($charCount / 75);
                    $buffer += $lineCount;
                }
                if ($buffer > 21) {
                    $buffer -= 21;
                    while ($buffer > 0) {
                        $buffer -= 26;
                    }
                }

                // Call getCurrentAgency() to fetch agency details
                $orgStructureController = new OrgStructureController();
                $currentAgencyResponse = json_decode($orgStructureController->getCurrentAgency($agencyID)->getContent(), true);
                $currentAgency = $currentAgencyResponse['success'] ? $currentAgencyResponse['data'] : null;

                // Get the office name based on $agencyID (whether admin or not)
                if ($agencyID) {
                $officeNameResponse = $orgStructureController->getOfficeName($selectedAgency);
                $officeNameData = json_decode($officeNameResponse->getContent(), true);
                $officeName = $officeNameData['success'] ? $officeNameData['data'] : 'No Office';
                } else {
                // Non-admin logic: get office name based on user's associated agency
                $officeName = !empty($agencyOffices) ? $agencyOffices[0]['ofc_name'] : 'No Office';
                }

                // Call getAgencyOutcomes() and decode JSON response
                $agencyOutcomeResponse = json_decode($orgStructureController->getAgencyOutcomes($agencyID)->getContent(), true);
                $agencyOutcomeData = $agencyOutcomeResponse['success'] ? $agencyOutcomeResponse['data'] : null;

                $pdf = Pdf::loadView('pdf.layout', compact(
                'header',
                'part1a',
                'is_generate_all',
                'officeName',
                'agencyOutcomeData'
                ))->setPaper('a4', 'landscape');
                $filename = str_replace(' ', '_', $header['title']) . '.pdf';
                return $pdf->stream($filename, array('Attachment' => false));
                break;

            // Part 1-B
            case 2:
                $header = [
                    'title' => 'Part I. B. Department/Agency Profile',
                    'cy' => $cyStart . '-' . $cyEnd,
                    'id' => $id,
                    'logo' => $logo->agn_logo
                ];
                $part1b = $this->pdfPart1B($agencyID, $cyStart, $cyEnd, $user_level);
                $pages = 1;
                if ($user_level == 1) {
                    $agencies = $part1b['agencies'];
                    $buffer = 0;
                    foreach ($agencies as $agency) {
                        $lineCount = 1;
                        $ignore = [
                            'head_mi',
                            'head_lname',
                            'head_sfx',
                            'isp_mi',
                            'isp_lname',
                            'isp_sfx',
                            'total_employee'
                        ];
                        $headName = $agency->head_fname . ' ' . $agency->head_mi . ' ' . $agency->head_lname . ($agency->head_sfx ? ' ' . $agency->head_sfx : '');
                        $ispName = $agency->isp_fname . ' ' . $agency->isp_mi . ' ' . $agency->isp_lname . ($agency->isp_sfx ? ' ' . $agency->isp_sfx : '');
                        foreach ($agency as $key => $value) {
                            if (in_array($key, $ignore)) {
                                continue;
                            }
                            if ($key == 'head_fname') {
                                $charCount = Str::length($headName);
                            } else if ($key == 'isp_fname') {
                                $charCount = Str::length($ispName);
                            } else {
                                $charCount = Str::length($value);
                            }

                            if ($key == 'agn_name') {
                                $lineCount = ceil($charCount / 21) > $lineCount ? ceil($charCount / 21) : $lineCount;
                            }
                            if ($key == 'head_fname') {
                                $lineCount = ceil($charCount / 24) > $lineCount ? ceil($charCount / 24) : $lineCount;
                            }
                            if ($key == 'isp_fname') {
                                $lineCount = ceil($charCount / 24) > $lineCount ? ceil($charCount / 24) : $lineCount;
                            }
                            if ($key == 'isp_position') {
                                $lineCount = ceil($charCount / 11) > $lineCount ? ceil($charCount / 11) : $lineCount;
                            }
                            if ($key == 'isp_email') {
                                $lineCount = ceil($charCount / 25) > $lineCount ? ceil($charCount / 25) : $lineCount;
                            }
                            if ($key == 'isp_contact') {
                                $lineCount = ceil($charCount / 12) > $lineCount ? ceil($charCount / 12) : $lineCount;
                            }
                        }
                        $buffer += $lineCount;
                    }
                    $pages += ceil($buffer / 24);
                }

                // Retrieve the logged-in user's agency ID
                $userAgencyID = auth()->user()->usr_agn_id ?? null;

                // Determine the agency ID based on user level (using $agencyID)
                if ($agencyID) {
                    // If $agencyID is set (i.e., the user is an admin)
                    $selectedAgency = $agencyID;  // Admin can have a different selected agency logic
                } else {
                    // For non-admin users, use their associated agency
                    $agencyID = $userAgencyID;  // This would typically be set based on the user's info
                }

                // Call getCurrentAgency() to fetch agency details
                $orgStructureController = new OrgStructureController();
                $currentAgencyResponse = json_decode($orgStructureController->getCurrentAgency($agencyID)->getContent(), true);
                $currentAgency = $currentAgencyResponse['success'] ? $currentAgencyResponse['data'] : null;

                // Retrieve the agency plantilla data
                $agencyPlantillaResponse = json_decode($orgStructureController->getAgencyPlantilla($agencyID)->getContent(), true);
                $agencyPlantilla = $agencyPlantillaResponse['success'] ? $agencyPlantillaResponse['data'] : null;

                // Retrieve Org Structure Data
                $org_structure = json_decode($orgStructureController->getOrgStructure($cyStart, $cyEnd, $agencyID)->getContent(), true);
                $human_resources = json_decode($orgStructureController->getHumanResources($cyStart, $cyEnd, $agencyID)->getContent(), true);

                // Retrieve the agency's org chart
                $agencyOrgChartResponse = json_decode($orgStructureController->getAgencyOrgChart($agencyID)->getContent(), true);
                $agencyOrgChart = $agencyOrgChartResponse['success'] ? $agencyOrgChartResponse['data'] : null;

                // Call getAgencyOffices() to fetch offices
                $agencyOfficesResponse = json_decode($orgStructureController->getAgencyOffices($agencyID)->getContent(), true);
                $agencyOffices = $agencyOfficesResponse['success'] ? $agencyOfficesResponse['data'] : null;

                // Get the office name based on $agencyID (whether admin or not)
                if ($agencyID) {
                    // Admin logic: use the selected agency to fetch office details
                    $officeNameResponse = $orgStructureController->getOfficeName($selectedAgency);
                    $officeNameData = json_decode($officeNameResponse->getContent(), true);
                    $officeName = $officeNameData['success'] ? $officeNameData['data'] : 'No Office';
                } else {
                    // Non-admin logic: get office name based on user's associated agency
                    $officeName = !empty($agencyOffices) ? $agencyOffices[0]['ofc_name'] : 'No Office';
                }

                // Retrieve agency funding sources
                $agencyFundingResponse = json_decode($orgStructureController->getFundingSources($agencyID)->getContent(), true);
                $agencyFunding = $agencyFundingResponse['success'] ? $agencyFundingResponse['data'] : null;

                $agencyOfficesDataResponse = json_decode($orgStructureController->getAgencyOfficeCounts($agencyID)->getContent(), true);
                $agencyOfficesData = $agencyOfficesDataResponse['success'] ? $agencyOfficesDataResponse['data'] : null;

                // Generate the PDF with the required data
                $pdf = Pdf::loadView('pdf.layout', compact(
                    'header',
                    'part1b',
                    'pages',
                    'is_generate_all',
                    'org_structure',
                    'human_resources',
                    'agencyOfficesData',
                    'currentAgency',
                    'agencyPlantilla',
                    'agencyOrgChart',
                    'agencyOffices',
                    'agencyFunding',
                    'officeName'  // This will pass the office name into the PDF view
                ))->setPaper('a4', 'landscape');

                // Prepare the filename and return the PDF as stream
                $filename = str_replace(' ', '_', $header['title']) . '.pdf';
                return $pdf->stream($filename, array('Attachment' => false));

                break;

            // Part 1-C
            case 3:
                $header = [
                    'title' => 'Part I. C. The Department/Agency and Its Environment (Functional Interface Chart)',
                    'cy' => $cyStart . '-' . $cyEnd,
                    'id' => $id,
                    'logo' => $logo->agn_logo
                ];
                $part1c = $this->pdfPart1C($agencyID);
                $pdf = Pdf::loadView('pdf.layout', compact('header', 'part1c', 'is_generate_all'))->setPaper('a4', 'landscape');
                $filename = str_replace(' ', '_', $header['title']) . '.pdf';
                return $pdf->stream($filename, array('Attachment' => false));
                break;

            // Part 1-D
            case 4:
                $header = [
                    'title' => 'Part I. D. Present ICT Situation (Strategic Challenges)',
                    'cy' => $cyStart . '-' . $cyEnd,
                    'id' => $id,
                    'logo' => $logo->agn_logo
                ];
                $part1d = $this->pdfPart1D($agencyID, $cyStart, $cyEnd, $user_level);
                $pages = 1;
                if ($user_level == 1) {
                    $pages = count($part1d);
                }
                $pdf = Pdf::loadView('pdf.layout', compact('header', 'part1d', 'pages', 'is_generate_all'))->setPaper('a4', 'landscape');
                $filename = str_replace(' ', '_', $header['title']) . '.pdf';
                return $pdf->stream($filename, array('Attachment' => false));
                break;

            // Part 1-E
            case 5:
                $header = [
                    'title' => 'Part I. E. Strategic Concerns for ICT Use',
                    'cy' => $cyStart . '-' . $cyEnd,
                    'id' => $id,
                    'logo' => $logo->agn_logo
                ];
                $part1e = $this->pdfPart1E($agencyID, $cyStart, $cyEnd);
                $MARGIN = 10;
                $NEW_ITEM = 6;
                $EXTRA_LINE = 13;
                $buffer = 0;
                foreach ($part1e as $index => $mfo) {
                    $usedSpaceTemp = 0;
                    $usedSpace = 23;
                    foreach ($mfo as $key => $value) {
                        if (is_countable($value)) {
                            foreach ($value as $index => $concern) {
                                $charCount = Str::length($concern);
                                $lineCount = $charCount < 27 ? 1 : ceil($charCount / 27);
                                $usedSpaceTemp += ($lineCount * $EXTRA_LINE);

                                if ($index != 0) {
                                    $usedSpaceTemp += $NEW_ITEM;
                                }
                            }
                            $usedSpace = $usedSpace > $usedSpaceTemp ? $usedSpace : $usedSpaceTemp;
                            $usedSpaceTemp = 0;
                        }
                        $charCount = Str::length($value);
                        $lineCount = $charCount < 27 ? 1 : ceil($charCount / 27);
                        $usedSpace = $usedSpace > ($lineCount * $EXTRA_LINE) ? $usedSpace : ($lineCount * $EXTRA_LINE);
                        $usedSpace = $usedSpace == 23 ? $usedSpace : $usedSpace + $MARGIN;
                    }
                    $buffer += $usedSpace;
                }
                $pages = ceil($buffer / 391);
                $pdf = Pdf::loadView('pdf.layout', compact('header', 'part1e', 'pages', 'is_generate_all'))->setPaper('a4', 'landscape');
                $filename = str_replace(' ', '_', $header['title']) . '.pdf';
                return $pdf->stream($filename, array('Attachment' => false));
                break;


            // Part 2-A
            case 6:
                $header = [
                    'title' => 'Part II. A. Conceptual Framework for Information Systems (Diagram of IS Interface)',
                    'cy' => $cyStart . '-' . $cyEnd,
                    'id' => $id,
                    'logo' => $logo->agn_logo
                ];
                $part2a = $this->pdfPart2A($agencyID, $cyStart, $cyEnd);
                $pdf = Pdf::loadView('pdf.layout', compact('header', 'part2a', 'is_generate_all'))->setPaper('a4', 'landscape');
                $filename = str_replace(' ', '_', $header['title']) . '.pdf';
                return $pdf->stream($filename, array('Attachment' => false));
                break;
            // Part 2-B
            case 7:
                $header = [
                    'title' => 'Part II. B. Detailed Description of Proposed Information Systems',
                    'cy' => $cyStart . '-' . $cyEnd,
                    'id' => $id,
                    'logo' => $logo->agn_logo
                ];
                $part2b = $this->pdfPart2B($agencyID, $cyStart, $cyEnd, $user_level);
                $agencyNames = null;
                if ($user_level == 1) {
                    $agencyNames = DB::table('tbldost_agencies')->pluck('agn_name', 'agn_id');
                }
                $pages = count($part2b);
                $pdf = Pdf::loadView('pdf.layout', compact('header', 'part2b', 'pages', 'agencyNames', 'is_generate_all'))->setPaper('a4', 'landscape');
                $filename = str_replace(' ', '_', $header['title']) . '.pdf';
                return $pdf->stream($filename, array('Attachment' => false));
                break;
            // Part 2-C
            case 8:
                $header = [
                    'title' => 'Part II. C. Databases Required',
                    'cy' => $cyStart . '-' . $cyEnd,
                    'id' => $id,
                    'logo' => $logo->agn_logo
                ];
                $part2c = $this->pdfPart2C($agencyID, $cyStart, $cyEnd, $user_level);
                $agencyNames = null;
                if ($user_level == 1) {
                    $agencyNames = DB::table('tbldost_agencies')->pluck('agn_name', 'agn_id');
                }
                $pages = count($part2c);
                $pdf = Pdf::loadView('pdf.layout', compact('header', 'part2c', 'pages', 'agencyNames', 'is_generate_all'))->setPaper('a4', 'landscape');
                $filename = str_replace(' ', '_', $header['title']) . '.pdf';
                return $pdf->stream($filename, array('Attachment' => false));
                break;

            // Part 2-D
            case 9:
                $header = [
                    'title' => 'Part II. D. Network Layout',
                    'cy' => $cyStart . '-' . $cyEnd,
                    'id' => $id,
                    'logo' => $logo->agn_logo
                ];
                $part2d = $this->pdfPart2D($agencyID, $cyStart, $cyEnd);
                $pdf = Pdf::loadView('pdf.layout', compact('header', 'part2d', 'is_generate_all'))->setPaper('a4', 'landscape');
                $filename = str_replace(' ', '_', $header['title']) . '.pdf';
                return $pdf->stream($filename, array('Attachment' => false));
                break;

            // Part 3-A
            case 10:
                $header = [
                    'title' => 'Part III. A. Internal ICT Projects',
                    'cy' => $cyStart . '-' . $cyEnd,
                    'id' => $id,
                    'logo' => $logo->agn_logo
                ];
                $part3a = $this->pdfPart3A($agencyID, $user_level, $cyStart, $cyEnd);

                $agencyNames = null;
                if ($user_level == 1) {
                    $agencyNames = DB::table('tbldost_agencies')->pluck('agn_name', 'agn_id');
                }

                $pdf = Pdf::loadView('pdf.layout', compact('header', 'part3a', 'agencyNames', 'is_generate_all'))->setPaper('a4', 'landscape');
                $filename = str_replace(' ', '_', $header['title']) . '.pdf';
                return $pdf->stream($filename, array('Attachment' => false));
                break;

            // Part 3-B
            case 11:
                $header = [
                    'title' => 'Part III. B. Cross-Agency ICT Projects',
                    'cy' => $cyStart . '-' . $cyEnd,
                    'id' => $id,
                    'logo' => $logo->agn_logo
                ];

                $part3b = $this->pdfPart3B($agencyID, $user_level, $cyStart, $cyEnd);

                $agencyNames = null;
                if ($user_level == 1) {
                    $agencyNames = DB::table('tbldost_agencies')->pluck('agn_name', 'agn_id');
                }

                $pdf = Pdf::loadView('pdf.layout', compact('header', 'part3b', 'agencyNames', 'is_generate_all'))->setPaper('a4', 'landscape');
                $filename = str_replace(' ', '_', $header['title']) . '.pdf';
                return $pdf->stream($filename, array('Attachment' => false));
                break;

            // Part 3-C
            case 12:
                $header = [
                    'title' => 'Part III. C. Performance Measurement Framework',
                    'cy' => $cyStart . '-' . $cyEnd,
                    'id' => $id,
                    'logo' => $logo->agn_logo
                ];
                $part3c = $this->pdfPart3C($agencyID, $cyStart, $cyEnd);

                $pdf = Pdf::loadView('pdf.layout', compact('header', 'part3c', 'is_generate_all'))->setPaper('a4', 'landscape');
                $filename = str_replace(' ', '_', $header['title']) . '.pdf';
                return $pdf->stream($filename, array('Attachment' => false));
                break;

            // Part 4-A
            case 13:
                $header = [
                    'title' => 'Part IV. A. Deployment of ICT Equipment and Services',
                    'cy' => $cyStart . '-' . $cyEnd,
                    'id' => $id,
                    'yearStart' => $cyStart,
                    'years' => $cyEnd - $cyStart,
                    'logo' => $logo->agn_logo
                ];

                // Fetch data from pdfPart4A
                $part4a = $this->pdfPart4A($agencyID, $cyStart, $cyEnd, $user_level, $selectedAgency);

                $pdf = Pdf::loadView('pdf.layout', array_merge(compact('header'), compact('part4a', 'user_level', 'selectedAgency', 'is_generate_all')))->setPaper('a4', 'landscape');
                $filename = str_replace(' ', '_', $header['title']) . '.pdf';
                return $pdf->stream($filename, array('Attachment' => false));
                break;


            // Part 4-B
            case 14:
                $header = [
                    'title' => 'Part IV. B. ICT Organizational Structure',
                    'cy' => $cyStart . '-' . $cyEnd,
                    'id' => $id,
                    'yearStart' => $cyStart,
                    'years' => $cyEnd - $cyStart,
                    'logo' => $logo->agn_logo
                ];
                $part4b = $this->pdfPart4B($agencyID, $cyStart, $cyEnd, $user_level, $selectedAgency);
                $pdf = Pdf::loadView('pdf.layout', compact('header', 'part4b', 'is_generate_all'))->setPaper('a4', 'landscape');
                $filename = str_replace(' ', '_', $header['title']) . '.pdf';
                return $pdf->stream($filename, array('Attachment' => false));
                break;


            // Part 5-A
            case 15:
                $header = [
                    'title' => 'Part V. A. ICT Projects Implementation Schedule',
                    'cy' => $cyStart . '-' . $cyEnd,
                    'id' => $id,
                    'yearStart' => $cyStart,
                    'years' => $cyEnd - $cyStart,
                    'logo' => $logo->agn_logo
                ];
                $part5a = $this->pdfPart5A($agencyID, $cyStart, $cyEnd, $user_level);
                $agencyNames = null;
                if ($user_level == 1) {
                    $agencyNames = DB::table('tbldost_agencies')->pluck('agn_name', 'agn_id');
                }
                $MARGIN = 32;
                $CELL = 17;
                $agencies = $part5a->pluck('prj_agn_id')->unique()->values();
                $buffer = 0;
                foreach ($agencies as $agency) {
                    $projectCount = $part5a->where('prj_agn_id', $agency)->count();
                    $buffer += ($projectCount * $CELL) + $MARGIN + $CELL;
                }
                $pages = $buffer == 0 ? 1 : ceil($buffer / 390);
                $pdf = Pdf::loadView('pdf.layout', compact('header', 'part5a', 'agencyNames', 'pages', 'is_generate_all'))->setPaper('a4', 'landscape');
                $filename = str_replace(' ', '_', $header['title']) . '.pdf';
                return $pdf->stream($filename, array('Attachment' => false));
                break;

            // Part 5-B
            case 16:
                $header = [
                    'title' => 'Part V. B. Information Systems (IS) Implementation Schedule',
                    'cy' => $cyStart . '-' . $cyEnd,
                    'id' => $id,
                    'yearStart' => $cyStart,
                    'years' => $cyEnd - $cyStart,
                    'logo' => $logo->agn_logo
                ];
                $part5b = $this->pdfPart5B($agencyID, $cyStart, $cyEnd, $user_level);
                $agencyNames = null;
                if ($user_level == 1) {
                    $agencyNames = DB::table('tbldost_agencies')->pluck('agn_name', 'agn_id');
                }
                $MARGIN = 32;
                $CELL = 17;
                $agencies = $part5b->pluck('sys_agn_id')->unique()->values();
                $buffer = 0;
                foreach ($agencies as $agency) {
                    $sysCount = $part5b->where('sys_agn_id', $agency)->count();
                    $buffer += ($sysCount * $CELL) + $MARGIN + $CELL;
                }
                $pages = $buffer == 0 ? 1 : ceil($buffer / 390);
                $pdf = Pdf::loadView('pdf.layout', compact('header', 'part5b', 'agencyNames', 'pages', 'is_generate_all'))->setPaper('a4', 'landscape');
                $filename = str_replace(' ', '_', $header['title']) . '.pdf';
                return $pdf->stream($filename, array('Attachment' => false));
                break;

            // Part 5-C
            case 17:
                $header = [
                    'title' => 'Part V. C. Summary Of Investments',
                    'cy' => $cyStart . '-' . $cyEnd,
                    'id' => $id,
                    'yearStart' => $cyStart,
                    'years' => $cyEnd - $cyStart,
                    'logo' => $logo->agn_logo
                ];

                // Fetch data from pdfPart5C
                $part5c = $this->pdfPart5C($agencyID, $cyStart, $cyEnd, $user_level, $selectedAgency);
                // return dd($part5c);

                $pdf = Pdf::loadView('pdf.layout', array_merge(compact('header'), compact('part5c', 'user_level', 'selectedAgency', 'is_generate_all')))->setPaper('a4', 'landscape');
                $filename = str_replace(' ', '_', $header['title']) . '.pdf';
                return $pdf->stream($filename, array('Attachment' => false));
                break;

            // Part 5-D
            case 18:
                $header = [
                    'title' => 'Part V. D. Cost Breakdown',
                    'cy' => $cyStart . '-' . $cyEnd,
                    'id' => $id,
                    'yearStart' => $cyStart,
                    'years' => $cyEnd - $cyStart,
                    'logo' => $logo->agn_logo
                ];

                // Fetch data from pdfPart5D
                $part5d = $this->pdfPart5D($agencyID, $cyStart, $cyEnd, $user_level, $selectedAgency);

                // return $part5d;

                $pdf = Pdf::loadView('pdf.layout', array_merge(compact('header'), compact('part5d', 'user_level', 'selectedAgency', 'is_generate_all')))->setPaper('a4', 'landscape');
                $filename = str_replace(' ', '_', $header['title']) . '.pdf';
                return $pdf->stream($filename, array('Attachment' => false));
                break;

            case 'null':
                /* PART 1-A */
                // if( $user_level != 1) {
                //     return response()->json([
                //         'message' => 'Consolidated Report is for Admin/Secretariat Only',
                //     ], 404);
                // }
                // if($user_level <= 1) {
                //     $agency_id = $selectedAgency;
                // }
                $content_pages = [];
                $header = [
                    'title' => $rptType,
                    'cy' => $cyStart . '-' . $cyEnd,
                    'id' => $id,
                    'yearStart' => $cyStart,
                    'yearEnd' => $cyEnd,
                    'years' => $cyEnd - $cyStart,
                    'logo' => $logo->agn_logo
                ];
                $agencyNames = DB::table('tbldost_agencies')->pluck('agn_name', 'agn_id');
                $part1a = $this->pdfPart1A($agencyID, $cyStart, $cyEnd, $user_level);
                /* Get the total page */
                $buffer = 0;
                foreach ($part1a['agency_profile'] as $key => $value) {
                    $charCount = Str::length($value);
                    $lineCount = $charCount == 0 ? 1 : ceil($charCount / 100);
                    $buffer += $lineCount;
                }
                foreach ($part1a['mfo'] as $item) {
                    $charCount = Str::length($item->mfo);
                    $lineCount = $charCount == 0 ? 1 : ceil($charCount / 75);
                    $buffer += $lineCount;
                }
                $pages = 1;
                $content_pages += ['part1a-start' => $pages];
                if ($buffer > 21) {
                    $buffer -= 21;
                    while ($buffer > 0) {
                        $pages++;
                        $buffer -= 26;
                    }
                }
                $content_pages += ['part1a-end' => $pages];

                /* COVER */
                $agency = DB::table('tbldost_agencies')
                    ->where('agn_id', '=', $agencyID)
                    ->first();
                $cover = [
                    'website' => $agency->agn_website,
                    'agency_name' => $agency->agn_name,
                    'name' => Auth::user()->usr_fname . ' ' . Auth::user()->usr_mname . ' ' . Auth::user()->usr_lname . (Auth::user()->usr_sfx ? Auth::user()->usr_sfx : ''),
                    'position' => Auth::user()->usr_position,
                    'telephone' => Auth::user()->usr_contact,
                    'fax' => '',
                    'email' => Auth::user()->email,
                    'agency_head' => $agency->agn_head_fname . ' ' . $agency->agn_head_mi . ' ' . $agency->agn_head_lname . ($agency->agn_head_sfx ? $agency->agn_head_sfx : '')
                ];

                /* Part 1-B */
                $part1b = $this->pdfPart1B($agencyID, $cyStart, $cyEnd, $user_level);
                $content_pages += ['part1b-start' => $pages + 1];
                if ($user_level == 1) {
                    $agencies = $part1b['agencies'];
                    $buffer = 0;
                    foreach ($agencies as $agency) {
                        $lineCount = 1;
                        $ignore = [
                            'head_mi',
                            'head_lname',
                            'head_sfx',
                            'isp_mi',
                            'isp_lname',
                            'isp_sfx',
                            'total_employee'
                        ];
                        $headName = $agency->head_fname . ' ' . $agency->head_mi . ' ' . $agency->head_lname . ($agency->head_sfx ? ' ' . $agency->head_sfx : '');
                        $ispName = $agency->isp_fname . ' ' . $agency->isp_mi . ' ' . $agency->isp_lname . ($agency->isp_sfx ? ' ' . $agency->isp_sfx : '');
                        foreach ($agency as $key => $value) {
                            if (in_array($key, $ignore)) {
                                continue;
                            }
                            if ($key == 'head_fname') {
                                $charCount = Str::length($headName);
                            } else if ($key == 'isp_fname') {
                                $charCount = Str::length($ispName);
                            } else {
                                $charCount = Str::length($value);
                            }

                            if ($key == 'agn_name') {
                                $lineCount = ceil($charCount / 21) > $lineCount ? ceil($charCount / 21) : $lineCount;
                            }
                            if ($key == 'head_fname') {
                                $lineCount = ceil($charCount / 24) > $lineCount ? ceil($charCount / 24) : $lineCount;
                            }
                            if ($key == 'isp_fname') {
                                $lineCount = ceil($charCount / 24) > $lineCount ? ceil($charCount / 24) : $lineCount;
                            }
                            if ($key == 'isp_position') {
                                $lineCount = ceil($charCount / 11) > $lineCount ? ceil($charCount / 11) : $lineCount;
                            }
                            if ($key == 'isp_email') {
                                $lineCount = ceil($charCount / 25) > $lineCount ? ceil($charCount / 25) : $lineCount;
                            }
                            if ($key == 'isp_contact') {
                                $lineCount = ceil($charCount / 12) > $lineCount ? ceil($charCount / 12) : $lineCount;
                            }
                        }
                        $buffer += $lineCount;
                    }
                    $pages += ceil($buffer / 24) + 1;
                }
                $content_pages += ['part1b-end' => $pages];

                // Retrieve the logged-in user's agency ID
                $userAgencyID = auth()->user()->usr_agn_id ?? null;

                // Call getCurrentAgency() to fetch agency details
                $orgStructureController = new OrgStructureController();
                $currentAgencyResponse = json_decode($orgStructureController->getCurrentAgency($userAgencyID)->getContent(), true);
                $currentAgency = $currentAgencyResponse['success'] ? $currentAgencyResponse['data'] : null;

                // Retrieve the agency plantilla data
                $agencyPlantillaResponse = json_decode($orgStructureController->getAgencyPlantilla($userAgencyID)->getContent(), true);
                $agencyPlantilla = $agencyPlantillaResponse['success'] ? $agencyPlantillaResponse['data'] : null;

                // Retrieve Org Structure Data
                $org_structure = json_decode($orgStructureController->getOrgStructure($cyStart, $cyEnd, $agencyID)->getContent(), true);
                $human_resources = json_decode($orgStructureController->getHumanResources($cyStart, $cyEnd, $agencyID)->getContent(), true);

                // Retrieve the agency's org chart
                $agencyOrgChartResponse = json_decode($orgStructureController->getAgencyOrgChart($userAgencyID)->getContent(), true);
                $agencyOrgChart = $agencyOrgChartResponse['success'] ? $agencyOrgChartResponse['data'] : null;

                // Call getAgencyOffices() to fetch offices
                $agencyOfficesResponse = json_decode($orgStructureController->getAgencyOffices($userAgencyID)->getContent(), true);
                $agencyOffices = $agencyOfficesResponse['success'] ? $agencyOfficesResponse['data'] : null;

                // Retrieve agency funding sources
                $agencyFundingResponse = json_decode($orgStructureController->getFundingSources($userAgencyID)->getContent(), true);
                $agencyFunding = $agencyFundingResponse['success'] ? $agencyFundingResponse['data'] : null;

                /* PART 1-C */
                $part1c = $this->pdfPart1C($agencyID);
                $content_pages += ['part1c' => ++$pages];

                // $content_pages += ['part1c-start' => $pages + 1];
                // $pages += (count($part1c) == 0 )? 1 : count($part1c);
                // $content_pages += ['part1c-end' => $pages];

                /* PART 1-D */
                $part1d = $this->pdfPart1D($agencyID, $cyStart, $cyEnd, $user_level);
                $content_pages += ['part1d-start' => $pages + 1];
                $pages += (count($part1d) == 0) ? 1 : count($part1d);
                $content_pages += ['part1d-end' => $pages];

                /* PART 1-E */
                $part1e = $this->pdfPart1E($agencyID, $cyStart, $cyEnd);
                $content_pages += ['part1e-start' => $pages + 1];
                $MARGIN = 10;
                $NEW_ITEM = 6;
                $EXTRA_LINE = 13;
                $buffer = 0;
                foreach ($part1e as $index => $mfo) {
                    $usedSpaceTemp = 0;
                    $usedSpace = 23;
                    foreach ($mfo as $key => $value) {
                        if (is_countable($value)) {
                            foreach ($value as $index => $concern) {
                                $charCount = Str::length($concern);
                                $lineCount = $charCount < 27 ? 1 : ceil($charCount / 27);
                                $usedSpaceTemp += ($lineCount * $EXTRA_LINE);

                                if ($index != 0) {
                                    $usedSpaceTemp += $NEW_ITEM;
                                }
                            }
                            $usedSpace = $usedSpace > $usedSpaceTemp ? $usedSpace : $usedSpaceTemp;
                            $usedSpaceTemp = 0;
                        }
                        $charCount = Str::length($value);
                        $lineCount = $charCount < 27 ? 1 : ceil($charCount / 27);
                        $usedSpace = $usedSpace > ($lineCount * $EXTRA_LINE) ? $usedSpace : ($lineCount * $EXTRA_LINE);
                        $usedSpace = $usedSpace == 23 ? $usedSpace : $usedSpace + $MARGIN;
                    }
                    $buffer += $usedSpace;
                }
                $pages += ceil($buffer / 391);
                $content_pages += ['part1e-end' => $pages];


                /* PART 2-A */
                $part2a = $this->pdfPart2A($agencyID, $cyStart, $cyEnd);
                $content_pages += ['part2a' => ++$pages];


                /* PART 2-B */
                $part2b = $this->pdfPart2B($agencyID, $cyStart, $cyEnd, $user_level);
                $content_pages += ['part2b-start' => $pages + 1];
                $pages += (count($part2b) == 0) ? 1 : count($part2b);
                $content_pages += ['part2b-end' => $pages];


                /* PART 2-C */
                $part2c = $this->pdfPart2C($agencyID, $cyStart, $cyEnd, $user_level);
                $content_pages += ['part2c-start' => $pages + 1];
                $pages += (count($part2c) == 0) ? 1 : count($part2c);
                $content_pages += ['part2c-end' => $pages];


                /* PART 2-D */
                $part2d = $this->pdfPart2D($agencyID, $cyStart, $cyEnd);
                $content_pages += ['part2d' => ++$pages];

                /* PART 3-A */
                $part3a = $this->pdfPart3A($agencyID, $user_level, $cyStart, $cyEnd);
                $content_pages += ['part3a' => ++$pages];

                /* PART 3-B */
                $part3b = $this->pdfPart3B($agencyID, $user_level, $cyStart, $cyEnd);
                $content_pages += ['part3b' => ++$pages];

                /* PART 3-C */
                $part3c = $this->pdfPart3C($agencyID, $cyStart, $cyEnd);
                $content_pages += ['part3c' => ++$pages];

                /* PART 4-A */
                $part4a = $this->pdfPart4A($agencyID, $cyStart, $cyEnd, $user_level, $selectedAgency);
                $content_pages += ['part4a' => ++$pages];

                /* PART 4-B */
                $part4b = $this->pdfPart4B($agencyID, $cyStart, $cyEnd, $user_level, $selectedAgency);
                $content_pages += ['part4b' => ++$pages];

                /* PART 5-A */
                $part5a = $this->pdfPart5A($agencyID, $cyStart, $cyEnd, $user_level);
                $content_pages += ['part5a-start' => $pages + 1];
                $MARGIN = 32;
                $CELL = 17;
                $agencies = $part5a->pluck('prj_agn_id')->unique()->values();
                $buffer = 0;
                foreach ($agencies as $agency) {
                    $projectCount = $part5a->where('prj_agn_id', $agency)->count();
                    $buffer += ($projectCount * $CELL) + $MARGIN + $CELL;
                }
                $pages += $buffer == 0 ? 1 : ceil($buffer / 390);
                $content_pages += ['part5a-end' => $pages];


                /* Part 5-B */
                $part5b = $this->pdfPart5B($agencyID, $cyStart, $cyEnd, $user_level);
                $content_pages += ['part5b-start' => $pages + 1];
                $MARGIN = 32;
                $CELL = 17;
                $agencies = $part5b->pluck('sys_agn_id')->unique()->values();
                $buffer = 0;
                foreach ($agencies as $agency) {
                    $sysCount = $part5b->where('sys_agn_id', $agency)->count();
                    $buffer += ($sysCount * $CELL) + $MARGIN + $CELL;
                }
                $pages += $buffer == 0 ? 1 : ceil($buffer / 390);
                $content_pages += ['part5b-end' => $pages];

                /* PART 5-C */
                $part5c = $this->pdfPart5C($agencyID, $cyStart, $cyEnd, $user_level, $selectedAgency);
                $content_pages += ['part5c' => ++$pages];

                $part5d = $this->pdfPart5D($agencyID, $cyStart, $cyEnd, $user_level, $selectedAgency);
                $content_pages += ['part5d' => ++$pages];
                $is_generate_all = true;
                $pdf = Pdf::loadView('pdf.all', compact(
                    'header',
                    'cover',
                    'pages',
                    'agencyNames',
                    'part1a',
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
                    'part5b',
                    'part5c',
                    'part5d',
                    'content_pages',
                    'is_generate_all',
                    'org_structure',
                    'human_resources',
                    'currentAgency',
                    'agencyPlantilla',
                    'agencyOrgChart',
                    'agencyOffices',
                    'agencyFunding'
                ))
                    ->setPaper('a4', 'landscape');
                $filename = str_replace(' ', '_', $header['title']) . '.pdf';
                return $pdf->stream($filename, array('Attachment' => false));
                break;
        }
    }
    //generate PDF Part I. A. Department/Agency Vision/Mission Statement
    public function pdfPart1A($agency_id, $cyStart, $cyEnd)
    {
        $agency_profile = DB::table('tbldost_agency_profiles AS agn_prf')
            ->select(
                'agn_prf.agn_mndt_legal AS legal',
                'agn_prf.agn_mndt_func AS function',
                'agn_prf.agn_vision AS vision',
                'agn_prf.agn_mission AS mission',
            )
            ->where('agn_prf.agn_id', '=', $agency_id)
            ->first();
        // Get the ssp_id(s)
        $ssp_id = DB::table('tblissps')
            ->where(DB::raw('YEAR(ssp_date)'), '>=', $cyStart)
            ->where(DB::raw('YEAR(ssp_date)'), '<=', $cyEnd)
            ->where('ssp_agn_id', '=', $agency_id)
            ->pluck('ssp_id');
        // Get all the MFO associated to the agency using ssp_id
        $mfo = DB::table('tblissps AS isp')
            ->join('tblagency_mfos AS mfo', 'isp.ssp_id', '=', 'mfo.mfo_ssp_id')
            ->select(
                'mfo.mfo_desc AS mfo',
            )
            ->whereIn('isp.ssp_id', $ssp_id)
            ->get();

        $part1a = [
            'agency_profile' => $agency_profile,
            'mfo' => $mfo
        ];
        return $part1a;
    }
    //generate PDF Part I. B. Department/Agency Profile
    public function pdfPart1B($agency_id, $cyStart, $cyEnd, $user_level)
    {
        $own_agency = DB::table('tbldost_agencies AS agn')
            // ->leftJoin('tblissps AS isp', 'agn.agn_id', '=', 'isp.ssp_agn_id')
            ->leftJoin('tblissps AS isp', function ($join) use ($cyEnd, $cyStart) {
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
        if ($user_level == 1) {
            // Subquery to get the latest entries
            $latestISP = DB::table('tblissps')
                ->select('ssp_agn_id', DB::raw('MAX(ssp_date) as max_ssp_date'))
                ->whereYear('ssp_date', '>=', $cyStart)
                ->whereYear('ssp_date', '<=', $cyEnd)
                ->groupBy('ssp_agn_id');

            // Main query with join on the subquery
            $agencies = DB::table('tbldost_agencies AS agn')
                ->leftJoinSub($latestISP, 'latest_entries', function ($join) {
                    $join->on('agn.agn_id', '=', 'latest_entries.ssp_agn_id');
                })
                ->leftJoin('tblissps AS isp', function ($join) {
                    $join->on('isp.ssp_agn_id', '=', 'latest_entries.ssp_agn_id')
                        ->on('isp.ssp_date', '=', 'latest_entries.max_ssp_date');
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
                    'agn.agn_regional AS regional',
                    'agn.agn_provincial AS provincial',
                    'agn.agn_other_offices AS other_offices',
                    'agn.agn_group',
                    DB::raw('(isp.ssp_prmnt_male + isp.ssp_prmnt_female + isp.ssp_cos_male + isp.ssp_cos_female + isp.ssp_nprmnt_male + isp.ssp_nprmnt_female) AS total_employee')
                )
                ->orderBy('agn.agn_group', 'asc')
                ->distinct()
                ->get();

            $org_structure = [
                'total_employee' => 0,
                'regional' => 0,
                'provincial' => 0,
                'other_offices' => 0
            ];
            foreach ($agencies as $agency) {
                $org_structure['total_employee'] += $agency->total_employee;
                $org_structure['regional'] += $agency->regional;
                $org_structure['provincial'] += $agency->provincial;
                $org_structure['other_offices'] += $agency->other_offices;
            }
        }
        return [
            'own_agency' => $own_agency,
            'agencies' => $agencies ?? '',
            'org_structure' => $org_structure ?? ''
        ];
    }
    //generate PDF Part I. C. The Department/Agency and Its Environment (Functional Interface Chart)
    public function pdfPart1C($agency_id)
    {
        $part1c = DB::table('tbldost_agency_profiles AS agn_prf')
            ->select('agn_func_chart AS func_chart')
            ->where('agn_prf.agn_id', '=', $agency_id)
            ->first();
        return $part1c;
    }
    //generate PDF Part I. D. Present ICT Situation (Strategic Challenges)
    public function pdfPart1D($agency_id, $cyStart, $cyEnd, $user_level)
    {
        $part1d = DB::table('tblissps AS isp')
            ->join('tblissp_diagrams AS diagrams', 'isp.ssp_id', '=', 'diagrams.ssp_id')
            ->join('tbldost_agencies AS agn', 'agn.agn_id', '=', 'isp.ssp_agn_id')
            ->select(
                'diagrams.ssp_ict_situation AS ict_situation',
                'agn.agn_name AS agency'
            )
            ->where(DB::raw('YEAR(ssp_date)'), '>=', $cyStart)
            ->where(DB::raw('YEAR(ssp_date)'), '<=', $cyEnd);

        if ($user_level == 1) {
            $part1d = $part1d
                ->orderBy('agn.agn_group', 'asc')
                ->get();
            $part1dArray = $part1d ? $part1d->toArray() : [];
        } else {
            $part1d = $part1d
                ->orderBy('ssp_date', 'desc')
                ->where('isp.ssp_agn_id', '=', $agency_id)
                ->first();
            $part1dArray = $part1d ? (array) $part1d : [];
        }
        return $part1dArray;
    }
    //generate PDF Part I. E. Strategic Concerns for ICT Use
    public function pdfPart1E($agency_id, $cyStart, $cyEnd)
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
        // return $part1e ? $part1e->toArray() : [];
        return $part1e;
    }
    //generate PDF Part II. A. Conceptual Framework for Information Systems (Diagram of IS Interface)
    public function pdfPart2A($agency_id, $cyStart, $cyEnd)
    {
        $part2a = DB::table('tblissps AS isp')
            ->join('tblissp_diagrams AS diagrams', 'isp.ssp_id', '=', 'diagrams.ssp_id')
            ->select(
                'diagrams.ssp_isdiagram AS isdiagram',
                'diagrams.ssp_ntwrklayout AS ntwrk_layout'
            )
            ->where('isp.ssp_agn_id', '=', $agency_id)
            ->where(DB::raw('YEAR(isp.ssp_date)'), '>=', $cyStart)
            ->where(DB::raw('YEAR(isp.ssp_date)'), '<=', $cyEnd)
            ->first();

        return $part2a;
    }

    //generate PDF Part II. B. Detailed Description of Proposed Information Systems
    public function pdfPart2B($agency_id, $cyStart, $cyEnd, $user_level)
    {
        $part2b = DB::table('tblinfo_systems AS sys')
            ->join('tbldost_agencies AS agn', 'sys.sys_agn_id', '=', 'agn.agn_id')
            ->whereNot('sys_yr_start', '>', $cyEnd)
            ->whereNot('sys_yr_end', '<', $cyStart)

            // add another orderBy for 'sys_rank' to sort the NAME OF INFORMATION
            // SYSTEM / SUB - SYSTEM base on the rank from lowest to highest / slider
            // ->orderBy('sys_rank', 'asc')
            ->select('sys.*');
        if ($user_level == 1) {
            $part2b = $part2b
                ->orderBy('agn.agn_group', 'asc')
                ->orderBy('sys_rank', 'asc')
                ->get();
        } else {
            $part2b = $part2b
                ->orderBy('sys_rank', 'asc')
                ->where('sys_agn_id', '=', $agency_id)
                ->get();
        }
        return $part2b ? $part2b->toArray() : [];
    }
    //generate PDF Part II. C. Databases Required
    public function pdfPart2C($agency_id, $cyStart, $cyEnd, $user_level)
    {
        $system = DB::table('tblinfo_systems')
            ->where('sys_yr_start', '<=', $cyEnd)
            ->where('sys_yr_end', '>=', $cyStart)
            ->orderBy('sys_rank', 'asc')
            ->get();  // Ensure we get the results

        $database = DB::table('tblinfo_system_databases AS db')
            ->join('tbldost_agencies AS agn', 'db.db_agn_id', '=', 'agn.agn_id')
            ->where('db_yr_start', '<=', $cyEnd)
            ->where('db_yr_end', '>=', $cyStart)
            ->select('db.*');

        if ($user_level == 1) {
            $database = $database->orderBy('agn.agn_group', 'asc')->get();
        } else {
            $database = $database->where('db_agn_id', '=', $agency_id)->get();
        }

        $part2c = [];
        foreach ($database as $item) {
            $is = $system->where('sys_dbid', '=', $item->db_id)->pluck('sys_name')->toArray();
            array_unshift($is, $item->db_infosys);

            $part2c[] = [
                'agency_id' => $item->db_agn_id,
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

        return count($part2c) > 0 ? $part2c : [];
    }

    //generate PDF Part II. D. Network Layout
    public function pdfPart2D($agency_id, $cyStart, $cyEnd)
    {
        $part2d = DB::table('tblissps AS isp')
            ->leftJoin('tblissp_diagrams AS diagrams', 'isp.ssp_id', '=', 'diagrams.ssp_id')
            ->select(
                'diagrams.ssp_ntwrklayout AS ntwrklayout',
                'diagrams.ssp_existing_ntwrklayout AS existing_ntwrklayout'
            )
            ->where('isp.ssp_agn_id', '=', $agency_id)
            ->where(DB::raw('YEAR(isp.ssp_date)'), '>=', $cyStart)
            ->where(DB::raw('YEAR(isp.ssp_date)'), '<=', $cyEnd)
            ->first();
        // return $part2d ? (array) $part2d : [];
        return $part2d;
    }

    //generate PDF Part III. A. Internal ICT Projects
    public function pdfPart3A($agency_id, $user_level, $cyStart, $cyEnd)
    {
        $part3a = DB::table('tblict_projects')
            ->where(function($query) {
                $query->where('prj_category', 1)
                    ->orWhere('prj_category', 2)  // Include GIA projects
                    ->orWhere('prj_category', 3)  // Include Cross Agency ICT Projects
                    ->orWhere('prj_category', 4); // The GAA projects
            })
            ->where('prj_yr_start', '<=', $cyEnd)
            ->where('prj_yr_end', '>=', $cyStart)
            ->orderBy('prj_rank', 'asc');

        if ($user_level == 1) {
            $part3a = $part3a->get();
        } else {
            $part3a = $part3a->where('prj_agn_id', $agency_id)->get();
        }
          // Check if there are no projects
        if ($part3a->isEmpty()) {
            return response()->json(['message' => 'No projects found.'], 404); // Adjust this line as needed
        }

        return $part3a;
    }




    //generate PDF Part III. B. Cross-Agency ICT Projects
    public function pdfPart3B($agency_id, $user_level, $cyStart, $cyEnd)
    {
        // $part3b = DB::table('tblict_projects')
        //     ->where('prj_category', 3);

        // if ($user_level == 1) {
        //     $part3b = $part3b->get();
        // } else {
        //     $part3b = $part3b->where('prj_agn_id', $agency_id)->get();
        // }
        $part3b = DB::table('tblict_projects AS ict_proj')
            // Join for prj_lead_agn_id
            ->leftJoin('tbldost_agencies AS lead_agencies', function ($join) {
                $join->whereRaw('FIND_IN_SET(lead_agencies.agn_id, ict_proj.prj_lead_agn_id)');
            })

            // Join for prj_implmnt_agncy
            ->leftJoin('tbldost_agencies AS impl_agencies', function ($join) {
                $join->whereRaw('FIND_IN_SET(impl_agencies.agn_id, ict_proj.prj_implmnt_agncy)');
            })

            // Select fields and concatenate results
            ->select(
                'prj_id',
                'prj_agn_id',
                'prj_name',
                'prj_rank',
                'prj_objectives',
                'prj_yr_start',
                'prj_yr_end',
                'prj_deliverables',
                DB::raw('GROUP_CONCAT(DISTINCT lead_agencies.agn_name SEPARATOR ", ") AS lead_agency_description'),
                DB::raw('GROUP_CONCAT(DISTINCT impl_agencies.agn_name SEPARATOR ", ") AS implementing_agency_descriptions')
            )

            // Where conditions
            ->whereNot('ict_proj.prj_yr_start', '>', $cyEnd)
            ->whereNot('ict_proj.prj_yr_end', '<', $cyStart)
            ->where('ict_proj.prj_category', 3);

        if ($user_level == 1) {
            $part3b = $part3b->groupBy('prj_id', 'prj_agn_id', 'prj_name', 'prj_rank', 'prj_objectives', 'prj_yr_start', 'prj_yr_end', 'prj_deliverables')
                ->get();
        } else {
            $part3b = $part3b->where('prj_agn_id', $agency_id)->groupBy('prj_id', 'prj_agn_id', 'prj_name', 'prj_rank', 'prj_objectives', 'prj_yr_start', 'prj_yr_end', 'prj_deliverables')
                ->get();
        }

        return $part3b;
    }
    //generate PDF Part III. C. Performance Measurement Framework
    public function pdfPart3C($agency_id, $cyStart, $cyEnd)
    {
        $part3c = PMFModel::select(
            'msm_id',
            'msm_hierarchy as hierarchy',
            'msm_outcome as outcome',
            'msm_method as methods',
            'msm_rspnsble as rspnsble',
            'prj.prj_name', // Include prj_name in the select statement
            'prj.prj_category', // Include prj_category in the select statement
            'prj.prj_yr_start', // Include prj_yr_start for sorting
            DB::raw("CASE
            WHEN prj.prj_category = '1' THEN 'Internal ICT Projects'
            WHEN prj.prj_category = '2' THEN 'GIA'
            WHEN prj.prj_category = '3' THEN 'Cross Agency ICT Projects'
            WHEN prj.prj_category = '4' THEN 'GAA'
            ELSE 'Unknown'
            END AS category_name") // Add mapping for category names

        )
            ->join('tblict_project_ovis', 'ovi_msm_id', '=', 'msm_id')
            ->join('tblict_projects AS prj', 'msm_prj_id', '=', 'prj_id')
            ->whereNot('prj.prj_yr_start', '>', $cyEnd)
            ->whereNot('prj.prj_yr_end', '<', $cyStart)
            ->where('prj_agn_id', $agency_id);
        // Group by necessary fields and order the results
        $part3c = $part3c->groupBy('msm_id', 'msm_hierarchy', 'msm_outcome', 'msm_method', 'msm_rspnsble', 'prj.prj_name', 'prj.prj_category', 'prj.prj_yr_start' , 'category_name') // Include prj_name in the group by
            ->orderByRaw("FIELD(prj.prj_category, 1, 2, 3, 4) ASC") // Sort by project category
            ->orderBy('prj.prj_yr_start', 'asc')
            ->get();

        $pmfArray = [];

        foreach ($part3c as $row) {
            $hierarchy = ($row['hierarchy'] == 1) ? 'Intermediate Outcome'
                : (($row['hierarchy'] == 2) ? 'Immediate Outcome' : 'Output');

            $data = [
                'id' => $row['msm_id'],
                'hierarchy' =>  $hierarchy,
                'outcome' => $row['outcome'],
                'indicator' => ProjectOvisModel::select('ovi_indicator')->where('ovi_msm_id', $row['msm_id'])->get(),
                'baseline' => ProjectOvisModel::select('ovi_baseline')->where('ovi_msm_id', $row['msm_id'])->get(),
                'targets' => ProjectOvisModel::select('ovi_target')->where('ovi_msm_id', $row['msm_id'])->get(),
                'methods' => $row['methods'],
                'responsibility' => $row['rspnsble'],
                'project_name' => $row['prj_name'], // Add project_name to the data structure
                'prj_category' => $row['prj_category'], // Add prj_category to the data structure
                'category_name' => $row['category_name'], // Add category_name to the data structure

            ];

            array_push($pmfArray, $data);
        }
        //return response()->json($pmfArray);
        // $part3c = DB::table('tblict_project_ovis AS ovi')
        //     ->join('tblict_project_measurements AS msm', 'ovi.ovi_msm_id', '=', 'msm.msm_id')
        //     ->join('tblict_projects AS prj', 'msm.msm_prj_id', '=', 'prj.prj_id')
        //     ->select(
        //         'msm.msm_outcome AS outcome',
        //         'msm.msm_hierarchy AS hierarchy',
        //         'ovi.ovi_indicator AS indicator',
        //         'ovi.ovi_baseline AS baseline',
        //         'ovi.ovi_target AS target',
        //         'msm.msm_method AS method',
        //         'msm.msm_rspnsble AS responsibility'
        //     );

        return json_encode($pmfArray);
    }
    //generate PDF Part IV. A. Deployment of ICT Equipment and Services
    public function pdfPart4A($agency_id, $cyStart, $cyEnd, $user_level, $selectedAgency)
    {
        $officeProductivityQuery = DB::table('tblict_equipment_distributions as e')
            ->join('tblresource_requirements as r', 'e.dst_res_id', '=', 'r.res_id')
            ->join('tblobject_items as i', 'r.res_itm_id', '=', 'i.itm_id')
            ->join('tbl_library_item_category as c', 'i.itm_cat_id', '=', 'c.cat_id')
            ->join('tbldost_agency_offices as o', 'r.res_ofc_id', '=', 'o.ofc_id')
            ->select(
                'e.dst_ict_id',
                'e.dst_year',
                DB::raw('SUM(e.dst_qty) as total_qty'),
                'e.dst_cost',
                'e.dst_res_id',
                'r.res_id',
                'r.res_agn_id',
                'r.res_ofc_id',
                'r.res_category',
                'r.res_classif',
                'r.res_classif_related',
                'r.res_aclass',
                'r.res_itm_id',
                'r.res_name',
                'r.res_classif_rel_name',
                'r.res_ict_ongoing',
                'i.itm_id',
                'i.itm_name',
                'i.itm_desc',
                'i.itm_cost',
                'i.itm_cost_date',
                'i.itm_unit',
                'i.itm_cat_id',
                'c.cat_id',
                'c.cat_name',
                'c.cat_datetime',
                'o.ofc_id',
                'o.ofc_agn_id',
                'o.ofc_code',
                'o.ofc_name',
                'o.ofc_head_fname',
                'o.ofc_head_mi',
                'o.ofc_head_lname',
                'o.ofc_head_sfx',
                'o.ofc_ofc_id'
            )
            ->where('r.res_category', 1) // Office Productivity
            ->whereBetween('e.dst_year', [$cyStart, $cyEnd])
            ->groupBy(
                'e.dst_ict_id',
                'e.dst_year',
                'e.dst_cost',
                'e.dst_res_id',
                'r.res_id',
                'r.res_agn_id',
                'r.res_ofc_id',
                'r.res_category',
                'r.res_classif',
                'r.res_classif_related',
                'r.res_aclass',
                'r.res_itm_id',
                'r.res_name',
                'r.res_classif_rel_name',
                'r.res_ict_ongoing',
                'i.itm_id',
                'i.itm_name',
                'i.itm_desc',
                'i.itm_cost',
                'i.itm_cost_date',
                'i.itm_unit',
                'i.itm_cat_id',
                'c.cat_id',
                'c.cat_name',
                'c.cat_datetime',
                'o.ofc_id',
                'o.ofc_agn_id',
                'o.ofc_code',
                'o.ofc_name',
                'o.ofc_head_fname',
                'o.ofc_head_mi',
                'o.ofc_head_lname',
                'o.ofc_head_sfx',
                'o.ofc_ofc_id'
            );

        $internalICTProjectsQuery = DB::table('tblict_equipment_distributions as e')
            ->join('tblict_equipment_services as es', 'e.dst_ict_id', '=', 'es.ict_id')
            ->join('tblict_projects as p', 'es.ict_prj_id', '=', 'p.prj_id')
            ->join('tblobject_items as i', 'es.ict_itm_id', '=', 'i.itm_id')
            ->join('tbl_library_item_category as c', 'i.itm_cat_id', '=', 'c.cat_id')
            ->join('tbldost_agency_offices as o', 'es.ict_ofc_id', '=', 'o.ofc_id')
            ->select(
                'e.dst_ict_id',
                'e.dst_year',
                DB::raw('SUM(e.dst_qty) as total_qty'),
                'e.dst_cost',
                'e.dst_res_id',
                'p.prj_id',
                'p.prj_agn_id',
                'p.prj_name',
                'p.prj_rank',
                'p.prj_objectives',
                'p.prj_yr_start',
                'p.prj_yr_end',
                'p.prj_deliverables',
                'p.prj_lead_agn_id',
                'p.prj_implmnt_agncy',
                'p.prj_category',
                'o.ofc_id',
                'o.ofc_agn_id',
                'o.ofc_code',
                'o.ofc_name',
                'o.ofc_head_fname',
                'o.ofc_head_mi',
                'o.ofc_head_lname',
                'o.ofc_head_sfx',
                'o.ofc_ofc_id',
                'es.ict_id',
                'es.ict_agn_id',
                'es.ict_ofc_id',
                'es.ict_category',
                'es.ict_prj_id',
                'es.ict_aclass',
                'es.ict_itm_id',
                'es.ict_name',
                'i.itm_id',
                'i.itm_name',
                'i.itm_desc',
                'i.itm_cost',
                'i.itm_cost_date',
                'i.itm_unit',
                'i.itm_cat_id',
                'c.cat_id',
                'c.cat_name',
                'c.cat_datetime',
            )
            // ->where('es.ict_category', 2)
            ->where('p.prj_category', 1)
            ->whereBetween('e.dst_year', [$cyStart, $cyEnd])
            ->orderBy('p.prj_rank')
            ->groupBy(
                'e.dst_ict_id',
                'e.dst_year',
                'e.dst_cost',
                'e.dst_res_id',
                'p.prj_id',
                'p.prj_agn_id',
                'p.prj_name',
                'p.prj_rank',
                'p.prj_objectives',
                'p.prj_yr_start',
                'p.prj_yr_end',
                'p.prj_deliverables',
                'p.prj_lead_agn_id',
                'p.prj_implmnt_agncy',
                'p.prj_category',
                'o.ofc_id',
                'o.ofc_agn_id',
                'o.ofc_code',
                'o.ofc_name',
                'o.ofc_head_fname',
                'o.ofc_head_mi',
                'o.ofc_head_lname',
                'o.ofc_head_sfx',
                'o.ofc_ofc_id',
                'es.ict_id',
                'es.ict_agn_id',
                'es.ict_ofc_id',
                'es.ict_category',
                'es.ict_prj_id',
                'es.ict_aclass',
                'es.ict_itm_id',
                'es.ict_name',
                'i.itm_id',
                'i.itm_name',
                'i.itm_desc',
                'i.itm_cost',
                'i.itm_cost_date',
                'i.itm_unit',
                'i.itm_cat_id',
                'c.cat_id',
                'c.cat_name',
                'c.cat_datetime',
            );

        if ($user_level == 1) {
            if ($selectedAgency != null) {
                $internalICTProjects = $internalICTProjectsQuery->where('es.ict_agn_id', $selectedAgency)->get();
            } else {
                $internalICTProjects = $internalICTProjectsQuery->get();
            }
        } else {
            $internalICTProjects = $internalICTProjectsQuery->where('es.ict_agn_id', $agency_id)->get();
        }

        $internalICTProjects = $internalICTProjects->groupBy('prj_id')->map(function ($group) use ($agency_id, $user_level, $selectedAgency) {
            // Get the project based on agency
            $project = $user_level == 1
                ? ($selectedAgency
                    ? $group->where('ict_agn_id', $selectedAgency)->first()
                    : $group->first())
                : $group->where('ict_agn_id', $agency_id)->first();

            // Initialize categories
            $categories = [];
            foreach ($group as $item) {
                $categoryId = $item->cat_id;
                $categoryName = $item->cat_name;

                // Ensure the category exists and initialize the 'items' key
                if (!isset($categories[$categoryId])) {
                    $categories[$categoryId] = [
                        'cat_name' => $categoryName,
                        'items' => [] // Initialize 'items' as an empty array
                    ];
                }

                // Fetch offices associated with the item
                $offices = DB::table('tbldost_agency_offices')
                    ->where('ofc_id', $item->ofc_id)
                    ->select('ofc_id', 'ofc_name', 'ofc_code', 'ofc_head_fname', 'ofc_head_lname')
                    ->get()
                    ->toArray();

                // Add the item to the category's 'items' array
                $categories[$categoryId]['items'][] = [
                    'itm_name' => $item->itm_name,
                    'ofc_name' => $item->ofc_name,
                    'offices' => $offices, // Populate the offices key
                    'quantities' => [
                        $item->dst_year => $item->total_qty,
                    ],
                    'aclass' => $item->ict_aclass,
                ];
            }

            return [
                'prj_id' => $project->prj_id,
                'prj_name' => $project->prj_name,
                'prj_rank' => $project->prj_rank,
                'prj_objectives' => $project->prj_objectives,
                'prj_yr_start' => $project->prj_yr_start,
                'prj_yr_end' => $project->prj_yr_end,
                'prj_deliverables' => $project->prj_deliverables,
                'categories' => $categories, // Add categories here
            ];
        })->values()->toArray();

        // GIA Projects controller
        $giaProjectsQuery = DB::table('tblict_equipment_distributions as e')
            ->join('tblict_equipment_services as es', 'e.dst_ict_id', '=', 'es.ict_id')
            ->join('tblict_projects as p', 'es.ict_prj_id', '=', 'p.prj_id')
            ->join('tblobject_items as i', 'es.ict_itm_id', '=', 'i.itm_id')
            ->join('tbl_library_item_category as c', 'i.itm_cat_id', '=', 'c.cat_id')
            ->join('tbldost_agency_offices as o', 'es.ict_ofc_id', '=', 'o.ofc_id')
            ->select(
                'e.dst_ict_id',
                'e.dst_year',
                DB::raw('SUM(e.dst_qty) as total_qty'),
                'e.dst_cost',
                'e.dst_res_id',
                'p.prj_id',
                'p.prj_agn_id',
                'p.prj_name',
                'p.prj_rank',
                'p.prj_objectives',
                'p.prj_yr_start',
                'p.prj_yr_end',
                'p.prj_deliverables',
                'p.prj_lead_agn_id',
                'p.prj_implmnt_agncy',
                'p.prj_category',
                'o.ofc_id',
                'o.ofc_agn_id',
                'o.ofc_code',
                'o.ofc_name',
                'o.ofc_head_fname',
                'o.ofc_head_mi',
                'o.ofc_head_lname',
                'o.ofc_head_sfx',
                'o.ofc_ofc_id',
                'es.ict_id',
                'es.ict_agn_id',
                'es.ict_ofc_id',
                'es.ict_category',
                'es.ict_prj_id',
                'es.ict_aclass',
                'es.ict_itm_id',
                'es.ict_name',
                'i.itm_id',
                'i.itm_name',
                'i.itm_desc',
                'i.itm_cost',
                'i.itm_cost_date',
                'i.itm_unit',
                'i.itm_cat_id',
                'c.cat_id',
                'c.cat_name',
                'c.cat_datetime',
            )
            ->where('p.prj_category', 2) // GIA Projects
            ->whereBetween('e.dst_year', [$cyStart, $cyEnd])
            ->orderBy('p.prj_rank')
            ->groupBy(
                'e.dst_ict_id',
                'e.dst_year',
                'e.dst_cost',
                'e.dst_res_id',
                'p.prj_id',
                'p.prj_agn_id',
                'p.prj_name',
                'p.prj_rank',
                'p.prj_objectives',
                'p.prj_yr_start',
                'p.prj_yr_end',
                'p.prj_deliverables',
                'p.prj_lead_agn_id',
                'p.prj_implmnt_agncy',
                'p.prj_category',
                'o.ofc_id',
                'o.ofc_agn_id',
                'o.ofc_code',
                'o.ofc_name',
                'o.ofc_head_fname',
                'o.ofc_head_mi',
                'o.ofc_head_lname',
                'o.ofc_head_sfx',
                'o.ofc_ofc_id',
                'es.ict_id',
                'es.ict_agn_id',
                'es.ict_ofc_id',
                'es.ict_category',
                'es.ict_prj_id',
                'es.ict_aclass',
                'es.ict_itm_id',
                'es.ict_name',
                'i.itm_id',
                'i.itm_name',
                'i.itm_desc',
                'i.itm_cost',
                'i.itm_cost_date',
                'i.itm_unit',
                'i.itm_cat_id',
                'c.cat_id',
                'c.cat_name',
                'c.cat_datetime',
            );

        if ($user_level == 1) {
            if ($selectedAgency != null) {
                $giaProjects = $giaProjectsQuery->where('es.ict_agn_id', $selectedAgency)->get();
            } else {
                $giaProjects = $giaProjectsQuery->get();
            }
        } else {
            $giaProjects = $giaProjectsQuery->where('es.ict_agn_id', $agency_id)->get();
        }

        // Group GIA Projects by project ID
        $giaProjects = $giaProjects->groupBy('prj_id')->map(function ($group) use ($agency_id, $user_level, $selectedAgency) {
            $project = $user_level == 1
                ? ($selectedAgency
                    ? $group->where('ict_agn_id', $selectedAgency)->first()
                    : $group->first())
                : $group->where('ict_agn_id', $agency_id)->first();

            $categories = [];
            foreach ($group as $item) {
                $categoryId = $item->cat_id;
                $categoryName = $item->cat_name;

                if (!isset($categories[$categoryId])) {
                    $categories[$categoryId] = [
                        'cat_name' => $categoryName,
                        'items' => []
                    ];
                }

                $categories[$categoryId]['items'][] = [
                    'itm_name' => $item->itm_name,
                    'ofc_name' => $item->ofc_name,
                    'quantities' => [
                        $item->dst_year => $item->total_qty,
                    ],
                    'aclass' => $item->ict_aclass,
                ];
            }

            return [
                'prj_id' => $project->prj_id,
                'prj_name' => $project->prj_name,
                'prj_rank' => $project->prj_rank,
                'prj_objectives' => $project->prj_objectives,
                'prj_yr_start' => $project->prj_yr_start,
                'prj_yr_end' => $project->prj_yr_end,
                'prj_deliverables' => $project->prj_deliverables,
                'categories' => $categories,
            ];
        })->values()->toArray();

        // GAA Projects controller
        $gaaProjectsQuery = DB::table('tblict_equipment_distributions as e')
            ->join('tblict_equipment_services as es', 'e.dst_ict_id', '=', 'es.ict_id')
            ->join('tblict_projects as p', 'es.ict_prj_id', '=', 'p.prj_id')
            ->join('tblobject_items as i', 'es.ict_itm_id', '=', 'i.itm_id')
            ->join('tbl_library_item_category as c', 'i.itm_cat_id', '=', 'c.cat_id')
            ->join('tbldost_agency_offices as o', 'es.ict_ofc_id', '=', 'o.ofc_id')
            ->select(
                'e.dst_ict_id',
                'e.dst_year',
                DB::raw('SUM(e.dst_qty) as total_qty'),
                'e.dst_cost',
                'e.dst_res_id',
                'p.prj_id',
                'p.prj_agn_id',
                'p.prj_name',
                'p.prj_rank',
                'p.prj_objectives',
                'p.prj_yr_start',
                'p.prj_yr_end',
                'p.prj_deliverables',
                'p.prj_lead_agn_id',
                'p.prj_implmnt_agncy',
                'p.prj_category',
                'o.ofc_id',
                'o.ofc_agn_id',
                'o.ofc_code',
                'o.ofc_name',
                'o.ofc_head_fname',
                'o.ofc_head_mi',
                'o.ofc_head_lname',
                'o.ofc_head_sfx',
                'o.ofc_ofc_id',
                'es.ict_id',
                'es.ict_agn_id',
                'es.ict_ofc_id',
                'es.ict_category',
                'es.ict_prj_id',
                'es.ict_aclass',
                'es.ict_itm_id',
                'es.ict_name',
                'i.itm_id',
                'i.itm_name',
                'i.itm_desc',
                'i.itm_cost',
                'i.itm_cost_date',
                'i.itm_unit',
                'i.itm_cat_id',
                'c.cat_id',
                'c.cat_name',
                'c.cat_datetime',
            )
            ->where('p.prj_category', 4) // GAA Projects
            ->whereBetween('e.dst_year', [$cyStart, $cyEnd])
            ->orderBy('p.prj_rank')
            ->groupBy(
                'e.dst_ict_id',
                'e.dst_year',
                'e.dst_cost',
                'e.dst_res_id',
                'p.prj_id',
                'p.prj_agn_id',
                'p.prj_name',
                'p.prj_rank',
                'p.prj_objectives',
                'p.prj_yr_start',
                'p.prj_yr_end',
                'p.prj_deliverables',
                'p.prj_lead_agn_id',
                'p.prj_implmnt_agncy',
                'p.prj_category',
                'o.ofc_id',
                'o.ofc_agn_id',
                'o.ofc_code',
                'o.ofc_name',
                'o.ofc_head_fname',
                'o.ofc_head_mi',
                'o.ofc_head_lname',
                'o.ofc_head_sfx',
                'o.ofc_ofc_id',
                'es.ict_id',
                'es.ict_agn_id',
                'es.ict_ofc_id',
                'es.ict_category',
                'es.ict_prj_id',
                'es.ict_aclass',
                'es.ict_itm_id',
                'es.ict_name',
                'i.itm_id',
                'i.itm_name',
                'i.itm_desc',
                'i.itm_cost',
                'i.itm_cost_date',
                'i.itm_unit',
                'i.itm_cat_id',
                'c.cat_id',
                'c.cat_name',
                'c.cat_datetime',
            );

        if ($user_level == 1) {
            if ($selectedAgency != null) {
                $gaaProjects = $gaaProjectsQuery->where('es.ict_agn_id', $selectedAgency)->get();
            } else {
                $gaaProjects = $gaaProjectsQuery->get();
            }
        } else {
            $gaaProjects = $gaaProjectsQuery->where('es.ict_agn_id', $agency_id)->get();
        }

        // Group GAA Projects by project ID
        $gaaProjects = $gaaProjects->groupBy('prj_id')->map(function ($group) use ($agency_id, $user_level, $selectedAgency) {
            $project = $user_level == 1
                ? ($selectedAgency
                    ? $group->where('ict_agn_id', $selectedAgency)->first()
                    : $group->first())
                : $group->where('ict_agn_id', $agency_id)->first();

            $categories = [];
            foreach ($group as $item) {
                $categoryId = $item->cat_id;
                $categoryName = $item->cat_name;

                if (!isset($categories[$categoryId])) {
                    $categories[$categoryId] = [
                        'cat_name' => $categoryName,
                        'items' => []
                    ];
                }

                $categories[$categoryId]['items'][] = [
                    'itm_name' => $item->itm_name,
                    'ofc_name' => $item->ofc_name,
                    'quantities' => [
                        $item->dst_year => $item->total_qty,
                    ],
                    'aclass' => $item->ict_aclass,
                ];
            }

            return [
                'prj_id' => $project->prj_id,
                'prj_name' => $project->prj_name,
                'prj_rank' => $project->prj_rank,
                'prj_objectives' => $project->prj_objectives,
                'prj_yr_start' => $project->prj_yr_start,
                'prj_yr_end' => $project->prj_yr_end,
                'prj_deliverables' => $project->prj_deliverables,
                'categories' => $categories,
            ];
        })->values()->toArray();

        // Cross Agency Projects controller
        $crossAgencyICTProjectsQuery = DB::table('tblict_equipment_distributions as e')
            ->join('tblict_equipment_services as es', 'e.dst_ict_id', '=', 'es.ict_id')
            ->join('tblict_projects as p', 'es.ict_prj_id', '=', 'p.prj_id')
            ->join('tblobject_items as i', 'es.ict_itm_id', '=', 'i.itm_id')
            ->join('tbl_library_item_category as c', 'i.itm_cat_id', '=', 'c.cat_id')
            ->join('tbldost_agency_offices as o', 'es.ict_ofc_id', '=', 'o.ofc_id')
            ->select(
                'e.dst_ict_id',
                'e.dst_year',
                DB::raw('SUM(e.dst_qty) as total_qty'),
                'e.dst_cost',
                'e.dst_res_id',
                'p.prj_id',
                'p.prj_agn_id',
                'p.prj_name',
                'p.prj_rank',
                'p.prj_objectives',
                'p.prj_yr_start',
                'p.prj_yr_end',
                'p.prj_deliverables',
                'p.prj_lead_agn_id',
                'p.prj_implmnt_agncy',
                'p.prj_category',
                'o.ofc_id',
                'o.ofc_agn_id',
                'o.ofc_code',
                'o.ofc_name',
                'o.ofc_head_fname',
                'o.ofc_head_mi',
                'o.ofc_head_lname',
                'o.ofc_head_sfx',
                'o.ofc_ofc_id',
                'es.ict_id',
                'es.ict_agn_id',
                'es.ict_ofc_id',
                'es.ict_category',
                'es.ict_prj_id',
                'es.ict_aclass',
                'es.ict_itm_id',
                'es.ict_name',
                'i.itm_id',
                'i.itm_name',
                'i.itm_desc',
                'i.itm_cost',
                'i.itm_cost_date',
                'i.itm_unit',
                'i.itm_cat_id',
                'c.cat_id',
                'c.cat_name',
                'c.cat_datetime',
            )
            ->where('p.prj_category', 3) // Cross-Agency Projects
            ->whereBetween('e.dst_year', [$cyStart, $cyEnd])
            ->orderBy('p.prj_rank')
            ->groupBy(
                'e.dst_ict_id',
                'e.dst_year',
                'e.dst_cost',
                'e.dst_res_id',
                'p.prj_id',
                'p.prj_agn_id',
                'p.prj_name',
                'p.prj_rank',
                'p.prj_objectives',
                'p.prj_yr_start',
                'p.prj_yr_end',
                'p.prj_deliverables',
                'p.prj_lead_agn_id',
                'p.prj_implmnt_agncy',
                'p.prj_category',
                'o.ofc_id',
                'o.ofc_agn_id',
                'o.ofc_code',
                'o.ofc_name',
                'o.ofc_head_fname',
                'o.ofc_head_mi',
                'o.ofc_head_lname',
                'o.ofc_head_sfx',
                'o.ofc_ofc_id',
                'es.ict_id',
                'es.ict_agn_id',
                'es.ict_ofc_id',
                'es.ict_category',
                'es.ict_prj_id',
                'es.ict_aclass',
                'es.ict_itm_id',
                'es.ict_name',
                'i.itm_id',
                'i.itm_name',
                'i.itm_desc',
                'i.itm_cost',
                'i.itm_cost_date',
                'i.itm_unit',
                'i.itm_cat_id',
                'c.cat_id',
                'c.cat_name',
                'c.cat_datetime',
            );

        if ($user_level == 1) {
            if ($selectedAgency != null) {
                $crossAgencyProjects = $crossAgencyICTProjectsQuery->where('es.ict_agn_id', $selectedAgency)->get();
            } else {
                $crossAgencyProjects = $crossAgencyICTProjectsQuery->get();

            }
        } else {
            $crossAgencyProjects = $crossAgencyICTProjectsQuery->where('es.ict_agn_id', $agency_id)->get();
        }

        // Group Cross agency Projects by project ID
        $crossAgencyProjects = $crossAgencyProjects->groupBy('prj_id')->map(function ($group) use ($agency_id, $user_level, $selectedAgency) {
            $project = $user_level == 1
                ? ($selectedAgency
                    ? $group->where('ict_agn_id', $selectedAgency)->first()
                    : $group->first())
                : $group->where('ict_agn_id', $agency_id)->first();

            $categories = [];
            foreach ($group as $item) {
                $categoryId = $item->cat_id;
                $categoryName = $item->cat_name;

                if (!isset($categories[$categoryId])) {
                    $categories[$categoryId] = [
                        'cat_name' => $categoryName,
                        'items' => []
                    ];
                }

                $categories[$categoryId]['items'][] = [
                    'itm_name' => $item->itm_name,
                    'ofc_name' => $item->ofc_name,
                    'quantities' => [
                        $item->dst_year => $item->total_qty,
                    ],
                    'aclass' => $item->ict_aclass,
                ];
            }

            return [
                'prj_id' => $project->prj_id,
                'prj_name' => $project->prj_name,
                'prj_rank' => $project->prj_rank,
                'prj_objectives' => $project->prj_objectives,
                'prj_yr_start' => $project->prj_yr_start,
                'prj_yr_end' => $project->prj_yr_end,
                'prj_deliverables' => $project->prj_deliverables,
                'categories' => $categories,
            ];
        })->values()->toArray();



        $continuingCostsQuery = DB::table('tblict_equipment_distributions as e')
            ->join('tblresource_requirements as r', 'e.dst_res_id', '=', 'r.res_id')
            ->join('tblobject_items as i', 'r.res_itm_id', '=', 'i.itm_id')
            ->join('tbl_library_item_category as c', 'i.itm_cat_id', '=', 'c.cat_id')
            ->join('tbldost_agency_offices as o', 'r.res_ofc_id', '=', 'o.ofc_id')
            ->select(
                'e.dst_ict_id',
                'e.dst_year',
                DB::raw('SUM(e.dst_qty) as total_qty'),
                'e.dst_cost',
                'e.dst_res_id',
                'r.res_id',
                'r.res_agn_id',
                'r.res_ofc_id',
                'r.res_category',
                'r.res_classif',
                'r.res_classif_related',
                'r.res_aclass',
                'r.res_itm_id',
                'r.res_name',
                'r.res_classif_rel_name',
                'res_ict_ongoing',
                'i.itm_id',
                'i.itm_name',
                'i.itm_desc',
                'i.itm_cost',
                'i.itm_cost_date',
                'i.itm_unit',
                'i.itm_cat_id',
                'c.cat_id',
                'c.cat_name',
                'c.cat_datetime',
                'o.ofc_id',
                'o.ofc_agn_id',
                'o.ofc_code',
                'o.ofc_name',
                'o.ofc_head_fname',
                'o.ofc_head_mi',
                'o.ofc_head_lname',
                'o.ofc_head_sfx',
                'o.ofc_ofc_id'
            )
            ->where('r.res_category', 2) // Continuing Costs
            ->whereBetween('e.dst_year', [$cyStart, $cyEnd])
            ->groupBy(
                'e.dst_ict_id',
                'e.dst_year',
                'e.dst_cost',
                'e.dst_res_id',
                'r.res_id',
                'r.res_agn_id',
                'r.res_ofc_id',
                'r.res_category',
                'r.res_classif',
                'r.res_classif_related',
                'r.res_aclass',
                'r.res_itm_id',
                'r.res_name',
                'r.res_classif_rel_name',
                'res_ict_ongoing',
                'i.itm_id',
                'i.itm_name',
                'i.itm_desc',
                'i.itm_cost',
                'i.itm_cost_date',
                'i.itm_unit',
                'i.itm_cat_id',
                'c.cat_id',
                'c.cat_name',
                'c.cat_datetime',
                'o.ofc_id',
                'o.ofc_agn_id',
                'o.ofc_code',
                'o.ofc_name',
                'o.ofc_head_fname',
                'o.ofc_head_mi',
                'o.ofc_head_lname',
                'o.ofc_head_sfx',
                'o.ofc_ofc_id'
            );

        if ($user_level == 1) {
            if ($selectedAgency != null) {
                $officeProductivity = $officeProductivityQuery->where('r.res_agn_id', $selectedAgency)->get();
                $crossAgencyProjects = $crossAgencyICTProjectsQuery->where('es.ict_agn_id', $selectedAgency)->get();
                $continuingCosts = $continuingCostsQuery->where('r.res_agn_id', $selectedAgency)->get();
            } else {
                $officeProductivity = $officeProductivityQuery->get();
                $crossAgencyProjects = $crossAgencyICTProjectsQuery->get();
                $continuingCosts = $continuingCostsQuery->get();
            }
        } else {
            $officeProductivity = $officeProductivityQuery->where('r.res_agn_id', $agency_id)->get();
            $crossAgencyICTProjects = $crossAgencyICTProjectsQuery->where('es.ict_agn_id', $agency_id)->get();
            $continuingCosts = $continuingCostsQuery->where('r.res_agn_id', $agency_id)->get();
        }

        $part4a = [
            'resourceRequirements' => [
                'officeProductivity' => $officeProductivity,
                'continuingCosts' => $continuingCosts,
            ],
            'equipmentServices' => [
                'internalICTProjects' => $internalICTProjects,
                'crossAgencyProjects' => $crossAgencyProjects,
                'giaProjects' => $giaProjects,
                'gaaProjects' => $gaaProjects,
            ],
        ];

        return $part4a;
    }
    //generate PDF Part IV. B. ICT Organizational Structure
    public function pdfPart4B($agency_id, $cyStart, $cyEnd, $user_level, $selectedAgency)
    {

        $agencyProfileQuery = DB::table('tbldost_agency_profiles')
            ->select('agn_ict_orgchart');

        $diagramsQuery = DB::table('tblissp_diagrams AS diagrams')
            ->leftJoin('tblissps AS isps', 'diagrams.ssp_id', '=', 'isps.ssp_id')
            ->where(DB::raw('YEAR(ssp_date)'), '>=', $cyStart)
            ->where(DB::raw('YEAR(ssp_date)'), '<=', $cyEnd)
            ->select('diagrams.ssp_ict_orgchart', 'diagrams.ssp_ict_orgplcmnt');

        $exisitingOrgStructure = DB::table('tblict_org_structure as structure')
            ->leftJoin('tblissps AS isps', 'structure.org_ssp_id', '=', 'isps.ssp_id')
            ->where(DB::raw('YEAR(ssp_date)'), '>=', $cyStart)
            ->where(DB::raw('YEAR(ssp_date)'), '<=', $cyEnd)
            ->where('org_chart_type', 'existing')
            ->selectRaw('org_pos_type as type, org_position as position, org_sg as sGrade, org_no_personnel as pCount');

        $proposedOrgStructure = DB::table('tblict_org_structure as structure')
            ->leftJoin('tblissps AS isps', 'structure.org_ssp_id', '=', 'isps.ssp_id')
            ->where(DB::raw('YEAR(ssp_date)'), '>=', $cyStart)
            ->where(DB::raw('YEAR(ssp_date)'), '<=', $cyEnd)
            ->where('org_chart_type', 'proposed')
            ->selectRaw('org_pos_type as type, org_position as position, org_sg as sGrade, org_no_personnel as pCount');

        // SELECT org_ssp_id, org_pos_type, org_position, org_sg, org_no_personnel, org_chart_type FROM tblict_org_structure left join tblissps on org_ssp_id = ssp_id where  org_chart_type = 'existing' and ssp_agn_id = 1 and org_ssp_id = 6 order by org_pos_type asc, org_position asc LIMIT 100
        if ($user_level == 1) {
            if ($selectedAgency != null) {
                $agency_profile = $agencyProfileQuery->where('agn_id', $selectedAgency)->first();
                $diagrams = $diagramsQuery->where('isps.ssp_agn_id', $selectedAgency)->first();
                $exisitingOrgStructure = $exisitingOrgStructure->where('isps.ssp_agn_id', $selectedAgency)->orderBy('org_pos_type', 'desc')->orderBy('org_position', 'asc')->get();
                $proposedOrgStructure = $proposedOrgStructure->where('isps.ssp_agn_id', $selectedAgency)->orderBy('org_pos_type', 'desc')->orderBy('org_position', 'asc')->get();
            } else {
                $agency_profile = $agencyProfileQuery->where('agn_id', $agency_id)->first();
                $diagrams = $diagramsQuery->where('isps.ssp_agn_id', $agency_id)->first();
                $exisitingOrgStructure = $exisitingOrgStructure->where('isps.ssp_agn_id', $agency_id)->orderBy('org_pos_type', 'desc')->orderBy('org_position', 'asc')->get();
                $proposedOrgStructure = $proposedOrgStructure->where('isps.ssp_agn_id', $agency_id)->orderBy('org_pos_type', 'desc')->orderBy('org_position', 'asc')->get();
            }
        } else {
            $agency_profile = $agencyProfileQuery->where('agn_id', $agency_id)->first();
            $diagrams = $diagramsQuery->where('isps.ssp_agn_id', $agency_id)->first();
            $exisitingOrgStructure = $exisitingOrgStructure->where('isps.ssp_agn_id', $agency_id)->orderBy('org_pos_type', 'desc')->orderBy('org_position', 'asc')->get();
            $proposedOrgStructure = $proposedOrgStructure->where('isps.ssp_agn_id', $agency_id)->orderBy('org_pos_type', 'desc')->orderBy('org_position', 'asc')->get();
        }

        $part4b = [
            'agency_profile' => $agency_profile,
            'diagrams' => $diagrams,
            'exisitingOrgStructure' => $exisitingOrgStructure,
            'proposedOrgStructure' => $proposedOrgStructure
        ];
        return $part4b;
    }
    //generate PDF Part V. A. ICT Projects Implementation Schedule
    public function pdfPart5A($agency_id, $cyStart, $cyEnd, $user_level)
    {
        $part5a = DB::table('tblict_projects AS prj')
            ->join('tbldost_agencies AS agn', 'prj.prj_agn_id', '=', 'agn.agn_id')
            ->whereNot('prj_yr_start', '>', $cyEnd)
            ->whereNot('prj_yr_end', '<', $cyStart)
            ->whereIn('prj_category', [1]) // Filter only ICT project categories
            ->select('prj.*');

        if ($user_level == 1) {
            $part5a = $part5a
                ->orderBy('agn.agn_group', 'asc')
                ->get();
        } else {
            $part5a = $part5a
                ->where('prj_agn_id', '=', $agency_id)
                ->get();
        }
        return $part5a;
    }
    //generate PDF Part V. B. Information Systems (IS) Implementation Schedule
    public function pdfPart5B($agency_id, $cyStart, $cyEnd, $user_level)
    {
        $part5b = DB::table('tblinfo_systems as sys')
            ->join('tbldost_agencies AS agn', 'sys.sys_agn_id', '=', 'agn.agn_id')
            ->whereNot('sys_yr_start', '>', $cyEnd)
            ->whereNot('sys_yr_end', '<', $cyStart);
        if ($user_level == 1) {
            $part5b = $part5b
                ->orderBy('agn.agn_group', 'asc')
                ->get();
        } else {
            $part5b = $part5b
                ->where('sys_agn_id', '=', $agency_id)
                ->get();
        }
        return $part5b;
    }
    //generate PDF Part V. C. Summary of Investments
    public function pdfPart5C($agency_id, $cyStart, $cyEnd, $user_level, $selectedAgency)
    {

        // $officeProductivityQuery = DB::table('tblict_equipment_distributions as e')
        //     ->join('tblresource_requirements as r', 'e.dst_res_id', '=', 'r.res_id')
        //     ->join('tblobject_items as i', 'r.res_itm_id', '=', 'i.itm_id')
        //     ->join('tbl_library_item_category as c', 'i.itm_cat_id', '=', 'c.cat_id')
        //     ->join('tbldost_agency_offices as o', 'r.res_ofc_id', '=', 'o.ofc_id')
        //     ->select(
        //         'e.dst_ict_id', 'e.dst_year', DB::raw('SUM(e.dst_qty) as total_qty'), DB::raw('SUM(e.dst_cost) as total_cost'), 'e.dst_res_id',
        //         'r.res_id', 'r.res_agn_id', 'r.res_ofc_id', 'r.res_category', 'r.res_classif',
        //         'r.res_classif_related', 'r.res_aclass', 'r.res_itm_id', 'r.res_name', 'r.res_classif_rel_name', 'r.res_ict_ongoing',
        //         'i.itm_id', 'i.itm_name', 'i.itm_desc', 'i.itm_cost', 'i.itm_cost_date', 'i.itm_unit', 'i.itm_cat_id',
        //         'c.cat_id', 'c.cat_name', 'c.cat_datetime',
        //         'o.ofc_id', 'o.ofc_agn_id', 'o.ofc_code', 'o.ofc_name', 'o.ofc_head_fname', 'o.ofc_head_mi',
        //         'o.ofc_head_lname', 'o.ofc_head_sfx', 'o.ofc_ofc_id'
        //     )
        //     ->where('r.res_category', 1) // Office Productivity
        //     ->whereIn('e.dst_year', [$cyStart, $cyStart + 1, $cyEnd])
        //     ->groupBy(
        //         'e.dst_ict_id', 'e.dst_year', 'e.dst_res_id',
        //         'r.res_id', 'r.res_agn_id', 'r.res_ofc_id', 'r.res_category', 'r.res_classif',
        //         'r.res_classif_related', 'r.res_aclass', 'r.res_itm_id', 'r.res_name', 'r.res_classif_rel_name', 'r.res_ict_ongoing',
        //         'i.itm_id', 'i.itm_name', 'i.itm_desc', 'i.itm_cost', 'i.itm_cost_date', 'i.itm_unit', 'i.itm_cat_id',
        //         'c.cat_id', 'c.cat_name', 'c.cat_datetime',
        //         'o.ofc_id', 'o.ofc_agn_id', 'o.ofc_code', 'o.ofc_name', 'o.ofc_head_fname', 'o.ofc_head_mi',
        //         'o.ofc_head_lname', 'o.ofc_head_sfx', 'o.ofc_ofc_id'
        //     );

        // $internalICTProjectsQuery = DB::table('tblict_equipment_distributions as e')
        //     ->join('tblict_equipment_services as es', 'e.dst_ict_id', '=', 'es.ict_id')
        //     ->join('tblict_projects as p', 'es.ict_prj_id', '=', 'p.prj_id')
        //     ->join('tblobject_items as i', 'es.ict_itm_id', '=', 'i.itm_id')
        //     ->join('tbl_library_item_category as c', 'i.itm_cat_id', '=', 'c.cat_id')
        //     ->join('tbldost_agency_offices as o', 'es.ict_ofc_id', '=', 'o.ofc_id')
        //     ->select(
        //         'e.dst_ict_id', 'e.dst_year', DB::raw('SUM(e.dst_qty) as total_qty'), DB::raw('SUM(e.dst_cost) as total_cost'), 'e.dst_res_id',
        //         'p.prj_id', 'p.prj_agn_id', 'p.prj_name', 'p.prj_rank', 'p.prj_objectives',
        //         'p.prj_yr_start', 'p.prj_yr_end', 'p.prj_deliverables', 'p.prj_lead_agn_id',
        //         'p.prj_implmnt_agncy', 'p.prj_category',
        //         'o.ofc_id', 'o.ofc_agn_id', 'o.ofc_code', 'o.ofc_name', 'o.ofc_head_fname',
        //         'o.ofc_head_mi', 'o.ofc_head_lname', 'o.ofc_head_sfx', 'o.ofc_ofc_id',
        //         'es.ict_id', 'es.ict_agn_id', 'es.ict_ofc_id', 'es.ict_category', 'es.ict_prj_id',
        //         'es.ict_aclass', 'es.ict_itm_id', 'es.ict_name',
        //         'i.itm_id', 'i.itm_name', 'i.itm_desc', 'i.itm_cost', 'i.itm_cost_date', 'i.itm_unit', 'i.itm_cat_id',
        //         'c.cat_id', 'c.cat_name', 'c.cat_datetime',
        //     )
        //     ->where('es.ict_category', 2)
        //     ->where('p.prj_category', 1)
        //     ->whereIn('e.dst_year', [$cyStart, $cyStart + 1, $cyEnd])
        //     ->orderBy('p.prj_rank')
        //     ->groupBy(
        //         'e.dst_ict_id', 'e.dst_year', 'e.dst_res_id',
        //         'p.prj_id', 'p.prj_agn_id', 'p.prj_name', 'p.prj_rank', 'p.prj_objectives',
        //         'p.prj_yr_start', 'p.prj_yr_end', 'p.prj_deliverables', 'p.prj_lead_agn_id',
        //         'p.prj_implmnt_agncy', 'p.prj_category',
        //         'o.ofc_id', 'o.ofc_agn_id', 'o.ofc_code', 'o.ofc_name', 'o.ofc_head_fname',
        //         'o.ofc_head_mi', 'o.ofc_head_lname', 'o.ofc_head_sfx', 'o.ofc_ofc_id',
        //         'es.ict_id', 'es.ict_agn_id', 'es.ict_ofc_id', 'es.ict_category', 'es.ict_prj_id',
        //         'es.ict_aclass', 'es.ict_itm_id', 'es.ict_name',
        //         'i.itm_id', 'i.itm_name', 'i.itm_desc', 'i.itm_cost', 'i.itm_cost_date', 'i.itm_unit', 'i.itm_cat_id',
        //         'c.cat_id', 'c.cat_name', 'c.cat_datetime',
        //     );


        // $crossAgencyICTProjectsQuery = DB::table('tblict_equipment_distributions as e')
        //     ->join('tblict_equipment_services as es', 'e.dst_ict_id', '=', 'es.ict_id')
        //     ->join('tblict_projects as p', 'es.ict_prj_id', '=', 'p.prj_id')
        //     ->join('tblobject_items as i', 'es.ict_itm_id', '=', 'i.itm_id')
        //     ->join('tbl_library_item_category as c', 'i.itm_cat_id', '=', 'c.cat_id')
        //     ->join('tbldost_agency_offices as o', 'es.ict_ofc_id', '=', 'o.ofc_id')
        //     ->select(
        //         'e.dst_ict_id', 'e.dst_year', DB::raw('SUM(e.dst_qty) as total_qty'), DB::raw('SUM(e.dst_cost) as total_cost'), 'e.dst_res_id',
        //         'p.prj_id', 'p.prj_agn_id', 'p.prj_name', 'p.prj_rank', 'p.prj_objectives',
        //         'p.prj_yr_start', 'p.prj_yr_end', 'p.prj_deliverables', 'p.prj_lead_agn_id',
        //         'p.prj_implmnt_agncy', 'p.prj_category',
        //         'o.ofc_id', 'o.ofc_agn_id', 'o.ofc_code', 'o.ofc_name', 'o.ofc_head_fname',
        //         'o.ofc_head_mi', 'o.ofc_head_lname', 'o.ofc_head_sfx', 'o.ofc_ofc_id',
        //         'es.ict_id', 'es.ict_agn_id', 'es.ict_ofc_id', 'es.ict_category', 'es.ict_prj_id',
        //         'es.ict_aclass', 'es.ict_itm_id', 'es.ict_name',
        //         'i.itm_id', 'i.itm_name', 'i.itm_desc', 'i.itm_cost', 'i.itm_cost_date', 'i.itm_unit', 'i.itm_cat_id',
        //         'c.cat_id', 'c.cat_name', 'c.cat_datetime',
        //     )
        //     ->where('es.ict_category', 3)
        //     ->where('p.prj_category', 2)
        //     ->whereIn('e.dst_year', [$cyStart, $cyStart + 1, $cyEnd])
        //     ->orderBy('p.prj_rank')
        //     ->groupBy(
        //         'e.dst_ict_id', 'e.dst_year', 'e.dst_res_id',
        //         'p.prj_id', 'p.prj_agn_id', 'p.prj_name', 'p.prj_rank', 'p.prj_objectives',
        //         'p.prj_yr_start', 'p.prj_yr_end', 'p.prj_deliverables', 'p.prj_lead_agn_id',
        //         'p.prj_implmnt_agncy', 'p.prj_category',
        //         'o.ofc_id', 'o.ofc_agn_id', 'o.ofc_code', 'o.ofc_name', 'o.ofc_head_fname',
        //         'o.ofc_head_mi', 'o.ofc_head_lname', 'o.ofc_head_sfx', 'o.ofc_ofc_id',
        //         'es.ict_id', 'es.ict_agn_id', 'es.ict_ofc_id', 'es.ict_category', 'es.ict_prj_id',
        //         'es.ict_aclass', 'es.ict_itm_id', 'es.ict_name',
        //         'i.itm_id', 'i.itm_name', 'i.itm_desc', 'i.itm_cost', 'i.itm_cost_date', 'i.itm_unit', 'i.itm_cat_id',
        //         'c.cat_id', 'c.cat_name', 'c.cat_datetime',
        //     );


        // $continuingCostsQuery = DB::table('tblict_equipment_distributions as e')
        //     ->join('tblresource_requirements as r', 'e.dst_res_id', '=', 'r.res_id')
        //     ->join('tblobject_items as i', 'r.res_itm_id', '=', 'i.itm_id')
        //     ->join('tbl_library_item_category as c', 'i.itm_cat_id', '=', 'c.cat_id')
        //     ->join('tbldost_agency_offices as o', 'r.res_ofc_id', '=', 'o.ofc_id')
        //     ->select(
        //         'e.dst_ict_id', 'e.dst_year', DB::raw('SUM(e.dst_qty) as total_qty'), DB::raw('SUM(e.dst_cost) as total_cost'), 'e.dst_res_id',
        //         'r.res_id', 'r.res_agn_id', 'r.res_ofc_id', 'r.res_category', 'r.res_classif',
        //         'r.res_classif_related', 'r.res_aclass', 'r.res_itm_id', 'r.res_name', 'r.res_classif_rel_name', 'r.res_ict_ongoing',
        //         'i.itm_id', 'i.itm_name', 'i.itm_desc', 'i.itm_cost', 'i.itm_cost_date', 'i.itm_unit', 'i.itm_cat_id',
        //         'c.cat_id', 'c.cat_name', 'c.cat_datetime',
        //         'o.ofc_id', 'o.ofc_agn_id', 'o.ofc_code', 'o.ofc_name', 'o.ofc_head_fname', 'o.ofc_head_mi',
        //         'o.ofc_head_lname', 'o.ofc_head_sfx', 'o.ofc_ofc_id'
        //     )
        //     ->where('r.res_category', 2) // Continuing Costs
        //     ->whereIn('e.dst_year', [$cyStart, $cyStart + 1, $cyEnd])
        //     ->groupBy(
        //         'e.dst_ict_id', 'e.dst_year', 'e.dst_res_id',
        //         'r.res_id', 'r.res_agn_id', 'r.res_ofc_id', 'r.res_category', 'r.res_classif',
        //         'r.res_classif_related', 'r.res_aclass', 'r.res_itm_id', 'r.res_name', 'r.res_classif_rel_name', 'r.res_ict_ongoing',
        //         'i.itm_id', 'i.itm_name', 'i.itm_desc', 'i.itm_cost', 'i.itm_cost_date', 'i.itm_unit', 'i.itm_cat_id',
        //         'c.cat_id', 'c.cat_name', 'c.cat_datetime',
        //         'o.ofc_id', 'o.ofc_agn_id', 'o.ofc_code', 'o.ofc_name', 'o.ofc_head_fname', 'o.ofc_head_mi',
        //         'o.ofc_head_lname', 'o.ofc_head_sfx', 'o.ofc_ofc_id'
        //     );


        // if ($user_level == 1) {
        //     if ($selectedAgency != null) {
        //         $officeProductivity = $officeProductivityQuery->where('r.res_agn_id', $selectedAgency)->get();
        //         $internalICTProjects = $internalICTProjectsQuery->where('es.ict_agn_id', $selectedAgency)->get();
        //         $crossAgencyICTProjects = $crossAgencyICTProjectsQuery->where('es.ict_agn_id', $selectedAgency)->get();
        //         $continuingCosts = $continuingCostsQuery->where('r.res_agn_id', $selectedAgency)->get();
        //     }
        //     else {
        //         $officeProductivity = $officeProductivityQuery->get();
        //         $internalICTProjects = $internalICTProjectsQuery->get();
        //         $crossAgencyICTProjects = $crossAgencyICTProjectsQuery->get();
        //         $continuingCosts = $continuingCostsQuery->get();
        //     }

        // } else {
        //     $officeProductivity = $officeProductivityQuery->where('r.res_agn_id', $agency_id)->get();
        //     $internalICTProjects = $internalICTProjectsQuery->where('es.ict_agn_id', $agency_id)->get();
        //     $crossAgencyICTProjects = $crossAgencyICTProjectsQuery->where('es.ict_agn_id', $agency_id)->get();
        //     $continuingCosts = $continuingCostsQuery->where('r.res_agn_id', $agency_id)->get();
        // }


        // $part5c = [
        //     'resourceRequirements' => [
        //         'officeProductivity' => $officeProductivity,
        //         'continuingCosts' => $continuingCosts,
        //     ],
        //     'equipmentServices' => [
        //         'internalICTProjects' => $internalICTProjects,
        //         'crossAgencyICTProjects' => $crossAgencyICTProjects,
        //     ],
        // ];

        $category = [1, 2]; // 1-CO 2-MOOE

        $officeProductivityArray = [];
        $continuingCostArray = [];
        $internalArray = [];
        $internalProjectsArray = [];
        $giaArray = [];
        $giaProjectsArray = [];
        $crossArray = [];
        $crossProjectsArray = [];
        $gaaArray = [];
        $gaaProjectsArray = [];

        $totalCostOP = 0;
        $totalCostCC = 0;
        $totalCostInternal = 0;
        $totalCostGia = 0;
        $totalCostCross = 0;
        $totalCostGaa = 0;

        // office productivity
        foreach ($category as $cat) {
            $itemCategories = DB::table('tbl_library_item_category')->get();


            $catDesc = ($cat == 1) ? 'CAPITAL OUTLAY' : 'MAINTENANCE AND OTHER OPERATING EXPENSE';

            foreach ($itemCategories as $item) {

                $detailedCostItems = DB::table('tblobject_items')
                    ->where('itm_class', $cat)
                    ->where('itm_cat_id', $item->cat_id)
                    ->orderBy('itm_id', 'desc')
                    ->pluck('itm_name')
                    ->toArray();
                $detailedCostItems  = implode(', ', $detailedCostItems);
                $officeProductivityArray['ITEM (Allotment Class/Object of Expenditures)'][$catDesc][$item->cat_name][] = $detailedCostItems;

                for ($year = $cyStart; $year <= $cyEnd; $year++) {

                    $officeProductivity = DB::table('tblresource_requirements')
                        ->leftJoin('tblobject_items', 'res_itm_id', '=', 'itm_id')
                        ->leftJoin('tbl_library_item_category', 'itm_cat_id', '=', 'cat_id')
                        ->leftJoin('tblict_equipment_distributions', 'res_id', '=', 'dst_res_id')
                        ->leftJoin('tbldost_agency_offices', 'res_ofc_id', '=', 'ofc_id')
                        ->where('itm_class', $cat)
                        ->where('itm_cat_id', $item->cat_id)
                        ->where('dst_year', $year)
                        ->where('res_category', 1)
                        ->select('dst_qty', 'dst_cost');

                    if ($user_level == 1) {
                        if ($selectedAgency != null) {
                            $officeProductivity = $officeProductivity->where('res_agn_id', $selectedAgency)->get();
                        } else {
                            $officeProductivity = $officeProductivity->get();
                        }
                    } else {
                        $officeProductivity = $officeProductivity->where('res_agn_id', $agency_id)->get();
                    }

                    // Extract the 'dst_cost' column into an array
                    $dstCosts = $officeProductivity->pluck('dst_cost')->toArray();
                    $totalCostOP += array_sum($dstCosts);

                    $officeProductivity = $officeProductivity->toArray();

                    $officeProductivityArray[$year][$catDesc][$item->cat_name][] = $officeProductivity;
                }
            }
        }

        // continuing cost
        foreach ($category as $cat) {
            $itemCategories = DB::table('tbl_library_item_category')->get();


            $catDesc = ($cat == 1) ? 'CAPITAL OUTLAY' : 'MAINTENANCE AND OTHER OPERATING EXPENSE';

            foreach ($itemCategories as $item) {

                $detailedCostItems = DB::table('tblobject_items')
                    ->where('itm_class', $cat)
                    ->where('itm_cat_id', $item->cat_id)
                    ->orderBy('itm_id', 'desc')
                    ->pluck('itm_name')
                    ->toArray();
                $detailedCostItems  = implode(', ', $detailedCostItems);
                $continuingCostArray['ITEM (Allotment Class/Object of Expenditures)'][$catDesc][$item->cat_name][] = $detailedCostItems;

                for ($year = $cyStart; $year <= $cyEnd; $year++) {

                    $continuingCost = DB::table('tblresource_requirements')
                        ->leftJoin('tblobject_items', 'res_itm_id', '=', 'itm_id')
                        ->leftJoin('tbl_library_item_category', 'itm_cat_id', '=', 'cat_id')
                        ->leftJoin('tblict_equipment_distributions', 'res_id', '=', 'dst_res_id')
                        ->leftJoin('tbldost_agency_offices', 'res_ofc_id', '=', 'ofc_id')
                        ->where('itm_class', $cat)
                        ->where('itm_cat_id', $item->cat_id)
                        ->where('dst_year', $year)
                        ->where('res_category', 2)
                        ->select('dst_qty', 'dst_cost');

                    if ($user_level == 1) {
                        if ($selectedAgency != null) {
                            $continuingCost = $continuingCost->where('res_agn_id', $selectedAgency)->get();
                        } else {
                            $continuingCost = $continuingCost->get();
                        }
                    } else {
                        $continuingCost = $continuingCost->where('res_agn_id', $agency_id)->get();
                    }

                    // Extract the 'dst_cost' column into an array
                    $dstCosts = $continuingCost->pluck('dst_cost')->toArray();
                    $totalCostCC += array_sum($dstCosts);

                    $continuingCost = $continuingCost->toArray();
                    $continuingCostArray[$year][$catDesc][$item->cat_name][] = $continuingCost;
                }
            }
        }

        // internal
        $internalProjects = DB::table('tblict_projects')->select('prj_name', 'prj_id')->where('prj_category', 1)->get();
        foreach ($internalProjects as $row) {

            foreach ($category as $cat) {
                $itemCategories = DB::table('tbl_library_item_category')->get();

                $catDesc = ($cat == 1) ? 'CAPITAL OUTLAY' : 'MAINTENANCE AND OTHER OPERATING EXPENSE';

                foreach ($itemCategories as $item) {
                    // Detailed Cost Items
                    $detailedCostItems = DB::table('tblobject_items')
                        ->where('itm_class', $cat)
                        ->where('itm_cat_id', $item->cat_id)
                        ->pluck('itm_name')
                        ->toArray();
                    $detailedCostItems = implode(', ', $detailedCostItems);
                    $internalArray['ITEM (Allotment Class/Object of Expenditures)'][$catDesc][$item->cat_name][] = $detailedCostItems;


                    for ($year = $cyStart; $year <= $cyEnd; $year++) {

                        // internal projects
                        // $internalProjects = DB::table('tblict_projects')->select('prj_name','prj_id')->where('prj_category', 1)->get();
                        // foreach($internalProjects as $index => $row){

                        $resourceReqs =  DB::table('tblict_equipment_services')
                            ->leftJoin('tblobject_items', 'ict_itm_id', '=', 'itm_id')
                            ->leftJoin('tbl_library_item_category', 'itm_cat_id', '=', 'cat_id')
                            ->leftJoin('tblict_equipment_distributions', 'ict_id', '=', 'dst_ict_id')
                            ->leftJoin('tbldost_agency_offices', 'ict_ofc_id', '=', 'ofc_id')
                            ->where('itm_class', $cat)
                            ->where('itm_cat_id', $item->cat_id)
                            ->where('dst_year', $year)
                            ->where('ict_prj_id', $row->prj_id)
                            ->select('dst_qty', 'dst_cost');

                        if ($user_level == 1) {
                            if ($selectedAgency != null) {
                                $resourceReqs = $resourceReqs->where('ict_agn_id', $selectedAgency)->get();
                            } else {
                                $resourceReqs = $resourceReqs->get();
                            }
                        } else {
                            $resourceReqs = $resourceReqs->where('ict_agn_id', $agency_id)->get();
                        }

                        // Extract the 'dst_cost' column into an array
                        $dstCosts = $resourceReqs->pluck('dst_cost')->toArray();
                        $totalCostInternal += array_sum($dstCosts);

                        $resourceReqs = $resourceReqs->toArray();
                        $internalArray[$year][$catDesc][$item->cat_name][] = $resourceReqs;

                        // }
                    }
                }
            }

            $internalProjectsArray[$row->prj_name] = $internalArray;
            $internalArray = [];
        }

        // gia
        $giaProjects = DB::table('tblict_projects')->select('prj_name', 'prj_id')->where('prj_category', 2)->get();
        foreach ($giaProjects as $row) {

            foreach ($category as $cat) {
                $itemCategories = DB::table('tbl_library_item_category')->get();

                $catDesc = ($cat == 1) ? 'CAPITAL OUTLAY' : 'MAINTENANCE AND OTHER OPERATING EXPENSE';

                foreach ($itemCategories as $item) {
                    // Detailed Cost Items
                    $detailedCostItems = DB::table('tblobject_items')
                        ->where('itm_class', $cat)
                        ->where('itm_cat_id', $item->cat_id)
                        ->pluck('itm_name')
                        ->toArray();
                    $detailedCostItems = implode(', ', $detailedCostItems);
                    $giaArray['ITEM (Allotment Class/Object of Expenditures)'][$catDesc][$item->cat_name][] = $detailedCostItems;


                    for ($year = $cyStart; $year <= $cyEnd; $year++) {

                        // internal projects
                        // $internalProjects = DB::table('tblict_projects')->select('prj_name','prj_id')->where('prj_category', 1)->get();
                        // foreach($internalProjects as $index => $row){

                        $resourceReqs =  DB::table('tblict_equipment_services')
                            ->leftJoin('tblobject_items', 'ict_itm_id', '=', 'itm_id')
                            ->leftJoin('tbl_library_item_category', 'itm_cat_id', '=', 'cat_id')
                            ->leftJoin('tblict_equipment_distributions', 'ict_id', '=', 'dst_ict_id')
                            ->leftJoin('tbldost_agency_offices', 'ict_ofc_id', '=', 'ofc_id')
                            ->where('itm_class', $cat)
                            ->where('itm_cat_id', $item->cat_id)
                            ->where('dst_year', $year)
                            ->where('ict_prj_id', $row->prj_id)
                            ->select('dst_qty', 'dst_cost');

                        if ($user_level == 1) {
                            if ($selectedAgency != null) {
                                $resourceReqs = $resourceReqs->where('ict_agn_id', $selectedAgency)->get();
                            } else {
                                $resourceReqs = $resourceReqs->get();
                            }
                        } else {
                            $resourceReqs = $resourceReqs->where('ict_agn_id', $agency_id)->get();
                        }

                        // Extract the 'dst_cost' column into an array
                        $dstCosts = $resourceReqs->pluck('dst_cost')->toArray();
                        $totalCostGia += array_sum($dstCosts);

                        $resourceReqs = $resourceReqs->toArray();
                        $giaArray[$year][$catDesc][$item->cat_name][] = $resourceReqs;

                        // }
                    }
                }
            }

            $giaProjectsArray[$row->prj_name] = $giaArray;
            $giaArray = [];
        }

        // cross
        $crossProjects = DB::table('tblict_projects')->select('prj_name', 'prj_id')->where('prj_category', 3)->get();
        foreach ($crossProjects as $row) {

            foreach ($category as $cat) {
                $itemCategories = DB::table('tbl_library_item_category')->get();

                $catDesc = ($cat == 1) ? 'CAPITAL OUTLAY' : 'MAINTENANCE AND OTHER OPERATING EXPENSE';

                foreach ($itemCategories as $item) {
                    // Detailed Cost Items
                    $detailedCostItems = DB::table('tblobject_items')
                        ->where('itm_class', $cat)
                        ->where('itm_cat_id', $item->cat_id)
                        ->pluck('itm_name')
                        ->toArray();
                    $detailedCostItems = implode(', ', $detailedCostItems);
                    $crossArray['ITEM (Allotment Class/Object of Expenditures)'][$catDesc][$item->cat_name][] = $detailedCostItems;


                    for ($year = $cyStart; $year <= $cyEnd; $year++) {

                        // internal projects
                        // $internalProjects = DB::table('tblict_projects')->select('prj_name','prj_id')->where('prj_category', 1)->get();
                        // foreach($internalProjects as $index => $row){

                        $resourceReqs =  DB::table('tblict_equipment_services')
                            ->leftJoin('tblobject_items', 'ict_itm_id', '=', 'itm_id')
                            ->leftJoin('tbl_library_item_category', 'itm_cat_id', '=', 'cat_id')
                            ->leftJoin('tblict_equipment_distributions', 'ict_id', '=', 'dst_ict_id')
                            ->leftJoin('tbldost_agency_offices', 'ict_ofc_id', '=', 'ofc_id')
                            ->where('itm_class', $cat)
                            ->where('itm_cat_id', $item->cat_id)
                            ->where('dst_year', $year)
                            ->where('ict_prj_id', $row->prj_id)
                            ->select('dst_qty', 'dst_cost');

                        if ($user_level == 1) {
                            if ($selectedAgency != null) {
                                $resourceReqs = $resourceReqs->where('ict_agn_id', $selectedAgency)->get();
                            } else {
                                $resourceReqs = $resourceReqs->get();
                            }
                        } else {
                            $resourceReqs = $resourceReqs->where('ict_agn_id', $agency_id)->get();
                        }

                        // Extract the 'dst_cost' column into an array
                        $dstCosts = $resourceReqs->pluck('dst_cost')->toArray();
                        $totalCostCross += array_sum($dstCosts);

                        $resourceReqs = $resourceReqs->toArray();
                        $crossArray[$year][$catDesc][$item->cat_name][] = $resourceReqs;

                        // }
                    }
                }
            }

            $crossProjectsArray[$row->prj_name] = $crossArray;
            $crossArray = [];
        }

        // gaa
        $gaaProjects = DB::table('tblict_projects')->select('prj_name', 'prj_id')->where('prj_category', 3)->get();
        foreach ($gaaProjects as $row) {

            foreach ($category as $cat) {
                $itemCategories = DB::table('tbl_library_item_category')->get();

                $catDesc = ($cat == 1) ? 'CAPITAL OUTLAY' : 'MAINTENANCE AND OTHER OPERATING EXPENSE';

                foreach ($itemCategories as $item) {
                    // Detailed Cost Items
                    $detailedCostItems = DB::table('tblobject_items')
                        ->where('itm_class', $cat)
                        ->where('itm_cat_id', $item->cat_id)
                        ->pluck('itm_name')
                        ->toArray();
                    $detailedCostItems = implode(', ', $detailedCostItems);
                    $gaaArray['ITEM (Allotment Class/Object of Expenditures)'][$catDesc][$item->cat_name][] = $detailedCostItems;


                    for ($year = $cyStart; $year <= $cyEnd; $year++) {

                        // internal projects
                        // $internalProjects = DB::table('tblict_projects')->select('prj_name','prj_id')->where('prj_category', 1)->get();
                        // foreach($internalProjects as $index => $row){

                        $resourceReqs =  DB::table('tblict_equipment_services')
                            ->leftJoin('tblobject_items', 'ict_itm_id', '=', 'itm_id')
                            ->leftJoin('tbl_library_item_category', 'itm_cat_id', '=', 'cat_id')
                            ->leftJoin('tblict_equipment_distributions', 'ict_id', '=', 'dst_ict_id')
                            ->leftJoin('tbldost_agency_offices', 'ict_ofc_id', '=', 'ofc_id')
                            ->where('itm_class', $cat)
                            ->where('itm_cat_id', $item->cat_id)
                            ->where('dst_year', $year)
                            ->where('ict_prj_id', $row->prj_id)
                            ->select('dst_qty', 'dst_cost');

                        if ($user_level == 1) {
                            if ($selectedAgency != null) {
                                $resourceReqs = $resourceReqs->where('ict_agn_id', $selectedAgency)->get();
                            } else {
                                $resourceReqs = $resourceReqs->get();
                            }
                        } else {
                            $resourceReqs = $resourceReqs->where('ict_agn_id', $agency_id)->get();
                        }

                        // Extract the 'dst_cost' column into an array
                        $dstCosts = $resourceReqs->pluck('dst_cost')->toArray();
                        $totalCostGaa += array_sum($dstCosts);

                        $resourceReqs = $resourceReqs->toArray();
                        $gaaArray[$year][$catDesc][$item->cat_name][] = $resourceReqs;

                        // }
                    }
                }
            }

            $gaaProjectsArray[$row->prj_name] = $gaaArray;
            $gaaArray = [];
        }

        $data = [
            'officeProductivity' => $officeProductivityArray,
            'continuingCost' => $continuingCostArray,
            'internal' => $internalProjectsArray,
            'gia' => $giaProjectsArray,
            'cross' => $crossProjectsArray,
            'gaa' => $gaaProjectsArray,
            'totalCostOP' => $totalCostOP,
            'totalCostCC' => $totalCostCC,
            'totalCostInternal' => $totalCostInternal,
            'totalCostGia' => $totalCostGia,
            'totalCostCross' => $totalCostCross,
            'totalCostGaa' => $totalCostGaa,
            'grandTotal' => $totalCostOP + $totalCostCC + $totalCostInternal + $totalCostGia +  $totalCostCross + $totalCostGaa
        ];

        return $data;
    }
    //generate PDF Part V. D. Cost Breakdown
    public function pdfPart5D($agency_id, $cyStart, $cyEnd, $user_level, $selectedAgency)
    {

        // $officeProductivityQuery = DB::table('tblict_equipment_distributions as e')
        //     ->join('tblresource_requirements as r', 'e.dst_res_id', '=', 'r.res_id')
        //     ->join('tblobject_items as i', 'r.res_itm_id', '=', 'i.itm_id')
        //     ->join('tbl_library_item_category as c', 'i.itm_cat_id', '=', 'c.cat_id')
        //     ->join('tbldost_agency_offices as o', 'r.res_ofc_id', '=', 'o.ofc_id')
        //     ->select(
        //         'e.dst_ict_id', 'e.dst_year', DB::raw('SUM(e.dst_qty) as total_qty'), DB::raw('SUM(e.dst_cost) as total_cost'), 'e.dst_res_id',
        //         'r.res_id', 'r.res_agn_id', 'r.res_ofc_id', 'r.res_category', 'r.res_classif',
        //         'r.res_classif_related', 'r.res_aclass', 'r.res_itm_id', 'r.res_name', 'r.res_classif_rel_name', 'r.res_ict_ongoing',
        //         'i.itm_id', 'i.itm_name', 'i.itm_desc', 'i.itm_cost', 'i.itm_cost_date', 'i.itm_unit', 'i.itm_cat_id',
        //         'c.cat_id', 'c.cat_name', 'c.cat_datetime',
        //         'o.ofc_id', 'o.ofc_agn_id', 'o.ofc_code', 'o.ofc_name', 'o.ofc_head_fname', 'o.ofc_head_mi',
        //         'o.ofc_head_lname', 'o.ofc_head_sfx', 'o.ofc_ofc_id'
        //     )
        //     ->where('r.res_category', 1) // Office Productivity
        //     ->whereIn('e.dst_year', [$cyStart, $cyStart + 1, $cyEnd])
        //     ->groupBy(
        //         'e.dst_ict_id', 'e.dst_year', 'e.dst_res_id',
        //         'r.res_id', 'r.res_agn_id', 'r.res_ofc_id', 'r.res_category', 'r.res_classif',
        //         'r.res_classif_related', 'r.res_aclass', 'r.res_itm_id', 'r.res_name', 'r.res_classif_rel_name', 'r.res_ict_ongoing',
        //         'i.itm_id', 'i.itm_name', 'i.itm_desc', 'i.itm_cost', 'i.itm_cost_date', 'i.itm_unit', 'i.itm_cat_id',
        //         'c.cat_id', 'c.cat_name', 'c.cat_datetime',
        //         'o.ofc_id', 'o.ofc_agn_id', 'o.ofc_code', 'o.ofc_name', 'o.ofc_head_fname', 'o.ofc_head_mi',
        //         'o.ofc_head_lname', 'o.ofc_head_sfx', 'o.ofc_ofc_id'
        //     );

        // $internalICTProjectsQuery = DB::table('tblict_equipment_distributions as e')
        //     ->join('tblict_equipment_services as es', 'e.dst_ict_id', '=', 'es.ict_id')
        //     ->join('tblict_projects as p', 'es.ict_prj_id', '=', 'p.prj_id')
        //     ->join('tblobject_items as i', 'es.ict_itm_id', '=', 'i.itm_id')
        //     ->join('tbl_library_item_category as c', 'i.itm_cat_id', '=', 'c.cat_id')
        //     ->join('tbldost_agency_offices as o', 'es.ict_ofc_id', '=', 'o.ofc_id')
        //     ->select(
        //         'e.dst_ict_id', 'e.dst_year', DB::raw('SUM(e.dst_qty) as total_qty'), DB::raw('SUM(e.dst_cost) as total_cost'), 'e.dst_res_id',
        //         'p.prj_id', 'p.prj_agn_id', 'p.prj_name', 'p.prj_rank', 'p.prj_objectives',
        //         'p.prj_yr_start', 'p.prj_yr_end', 'p.prj_deliverables', 'p.prj_lead_agn_id',
        //         'p.prj_implmnt_agncy', 'p.prj_category',
        //         'o.ofc_id', 'o.ofc_agn_id', 'o.ofc_code', 'o.ofc_name', 'o.ofc_head_fname',
        //         'o.ofc_head_mi', 'o.ofc_head_lname', 'o.ofc_head_sfx', 'o.ofc_ofc_id',
        //         'es.ict_id', 'es.ict_agn_id', 'es.ict_ofc_id', 'es.ict_category', 'es.ict_prj_id',
        //         'es.ict_aclass', 'es.ict_itm_id', 'es.ict_name',
        //         'i.itm_id', 'i.itm_name', 'i.itm_desc', 'i.itm_cost', 'i.itm_cost_date', 'i.itm_unit', 'i.itm_cat_id',
        //         'c.cat_id', 'c.cat_name', 'c.cat_datetime',
        //     )
        //     ->where('es.ict_category', 2)
        //     ->where('p.prj_category', 1)
        //     ->whereIn('e.dst_year', [$cyStart, $cyStart + 1, $cyEnd])
        //     ->orderBy('p.prj_rank')
        //     ->groupBy(
        //         'e.dst_ict_id', 'e.dst_year', 'e.dst_res_id',
        //         'p.prj_id', 'p.prj_agn_id', 'p.prj_name', 'p.prj_rank', 'p.prj_objectives',
        //         'p.prj_yr_start', 'p.prj_yr_end', 'p.prj_deliverables', 'p.prj_lead_agn_id',
        //         'p.prj_implmnt_agncy', 'p.prj_category',
        //         'o.ofc_id', 'o.ofc_agn_id', 'o.ofc_code', 'o.ofc_name', 'o.ofc_head_fname',
        //         'o.ofc_head_mi', 'o.ofc_head_lname', 'o.ofc_head_sfx', 'o.ofc_ofc_id',
        //         'es.ict_id', 'es.ict_agn_id', 'es.ict_ofc_id', 'es.ict_category', 'es.ict_prj_id',
        //         'es.ict_aclass', 'es.ict_itm_id', 'es.ict_name',
        //         'i.itm_id', 'i.itm_name', 'i.itm_desc', 'i.itm_cost', 'i.itm_cost_date', 'i.itm_unit', 'i.itm_cat_id',
        //         'c.cat_id', 'c.cat_name', 'c.cat_datetime',
        //     );

        // $crossAgencyICTProjectsQuery = DB::table('tblict_equipment_distributions as e')
        //     ->join('tblict_equipment_services as es', 'e.dst_ict_id', '=', 'es.ict_id')
        //     ->join('tblict_projects as p', 'es.ict_prj_id', '=', 'p.prj_id')
        //     ->join('tblobject_items as i', 'es.ict_itm_id', '=', 'i.itm_id')
        //     ->join('tbl_library_item_category as c', 'i.itm_cat_id', '=', 'c.cat_id')
        //     ->join('tbldost_agency_offices as o', 'es.ict_ofc_id', '=', 'o.ofc_id')
        //     ->select(
        //         'e.dst_ict_id', 'e.dst_year', DB::raw('SUM(e.dst_qty) as total_qty'), DB::raw('SUM(e.dst_cost) as total_cost'), 'e.dst_res_id',
        //         'p.prj_id', 'p.prj_agn_id', 'p.prj_name', 'p.prj_rank', 'p.prj_objectives',
        //         'p.prj_yr_start', 'p.prj_yr_end', 'p.prj_deliverables', 'p.prj_lead_agn_id',
        //         'p.prj_implmnt_agncy', 'p.prj_category',
        //         'o.ofc_id', 'o.ofc_agn_id', 'o.ofc_code', 'o.ofc_name', 'o.ofc_head_fname',
        //         'o.ofc_head_mi', 'o.ofc_head_lname', 'o.ofc_head_sfx', 'o.ofc_ofc_id',
        //         'es.ict_id', 'es.ict_agn_id', 'es.ict_ofc_id', 'es.ict_category', 'es.ict_prj_id',
        //         'es.ict_aclass', 'es.ict_itm_id', 'es.ict_name',
        //         'i.itm_id', 'i.itm_name', 'i.itm_desc', 'i.itm_cost', 'i.itm_cost_date', 'i.itm_unit', 'i.itm_cat_id',
        //         'c.cat_id', 'c.cat_name', 'c.cat_datetime',
        //     )
        //     ->where('es.ict_category', 3)
        //     ->where('p.prj_category', 2)
        //     ->whereIn('e.dst_year', [$cyStart, $cyStart + 1, $cyEnd])
        //     ->orderBy('p.prj_rank')
        //     ->groupBy(
        //         'e.dst_ict_id', 'e.dst_year', 'e.dst_res_id',
        //         'p.prj_id', 'p.prj_agn_id', 'p.prj_name', 'p.prj_rank', 'p.prj_objectives',
        //         'p.prj_yr_start', 'p.prj_yr_end', 'p.prj_deliverables', 'p.prj_lead_agn_id',
        //         'p.prj_implmnt_agncy', 'p.prj_category',
        //         'o.ofc_id', 'o.ofc_agn_id', 'o.ofc_code', 'o.ofc_name', 'o.ofc_head_fname',
        //         'o.ofc_head_mi', 'o.ofc_head_lname', 'o.ofc_head_sfx', 'o.ofc_ofc_id',
        //         'es.ict_id', 'es.ict_agn_id', 'es.ict_ofc_id', 'es.ict_category', 'es.ict_prj_id',
        //         'es.ict_aclass', 'es.ict_itm_id', 'es.ict_name',
        //         'i.itm_id', 'i.itm_name', 'i.itm_desc', 'i.itm_cost', 'i.itm_cost_date', 'i.itm_unit', 'i.itm_cat_id',
        //         'c.cat_id', 'c.cat_name', 'c.cat_datetime',
        //     );


        // $continuingCostsQuery = DB::table('tblict_equipment_distributions as e')
        //     ->join('tblresource_requirements as r', 'e.dst_res_id', '=', 'r.res_id')
        //     ->join('tblobject_items as i', 'r.res_itm_id', '=', 'i.itm_id')
        //     ->join('tbl_library_item_category as c', 'i.itm_cat_id', '=', 'c.cat_id')
        //     ->join('tbldost_agency_offices as o', 'r.res_ofc_id', '=', 'o.ofc_id')
        //     ->select(
        //         'e.dst_ict_id', 'e.dst_year', DB::raw('SUM(e.dst_qty) as total_qty'), DB::raw('SUM(e.dst_cost) as total_cost'), 'e.dst_res_id',
        //         'r.res_id', 'r.res_agn_id', 'r.res_ofc_id', 'r.res_category', 'r.res_classif',
        //         'r.res_classif_related', 'r.res_aclass', 'r.res_itm_id', 'r.res_name', 'r.res_classif_rel_name', 'r.res_ict_ongoing',
        //         'i.itm_id', 'i.itm_name', 'i.itm_desc', 'i.itm_cost', 'i.itm_cost_date', 'i.itm_unit', 'i.itm_cat_id',
        //         'c.cat_id', 'c.cat_name', 'c.cat_datetime',
        //         'o.ofc_id', 'o.ofc_agn_id', 'o.ofc_code', 'o.ofc_name', 'o.ofc_head_fname', 'o.ofc_head_mi',
        //         'o.ofc_head_lname', 'o.ofc_head_sfx', 'o.ofc_ofc_id'
        // );





        $category = [1, 2]; // 1-CO 2-MOOE

        $mithiArray = [];
        $internalArray = [];
        $giaArray = [];
        $crossArray = [];
        $gaaArray = [];

        $mithiExist = false;
        $internalExist = false;
        $giaExist = false;
        $crossExist = false;
        $gaaExist = false;

        $totalCost = 0;

        // mithi
        for ($year = $cyStart; $year <= $cyEnd; $year++) {
            foreach ($category as $cat) {
                $itemCategories = DB::table('tbl_library_item_category')->get();


                $catDesc = ($cat == 1) ? 'CAPITAL OUTLAY' : 'MAINTENANCE AND OTHER OPERATING EXPENSE';

                foreach ($itemCategories as $item) {
                    // Detailed Cost Items
                    $detailedCostItems = DB::table('tblobject_items')
                        ->where('itm_class', $cat)
                        ->where('itm_cat_id', $item->cat_id)
                        ->orderBy('itm_id', 'desc')
                        ->pluck('itm_name')
                        ->toArray();
                    $detailedCostItems = implode(', ', $detailedCostItems);
                    $mithiArray[$year]['Detailed Cost Items'][$catDesc][$item->cat_name][] = $detailedCostItems;

                    $officeProductivity = DB::table('tblresource_requirements')
                        ->leftJoin('tblobject_items', 'res_itm_id', '=', 'itm_id')
                        ->leftJoin('tbl_library_item_category', 'itm_cat_id', '=', 'cat_id')
                        ->leftJoin('tblict_equipment_distributions', 'res_id', '=', 'dst_res_id')
                        ->leftJoin('tbldost_agency_offices', 'res_ofc_id', '=', 'ofc_id')
                        ->where('itm_class', $cat)
                        ->where('itm_cat_id', $item->cat_id)
                        ->where('dst_year', $year)
                        ->where('res_category', 1);

                    if ($user_level == 1) {
                        if ($selectedAgency != null) {
                            $officeProductivity = $officeProductivity->where('res_agn_id', $selectedAgency)->get();
                        } else {
                            $officeProductivity = $officeProductivity->get();
                        }
                    } else {
                        $officeProductivity = $officeProductivity->where('res_agn_id', $agency_id)->get();
                    }

                    $officeProductivity = $officeProductivity->pluck('dst_cost')
                        ->toArray();
                    $totalCost += array_sum($officeProductivity);
                    $officeProductivity = implode(', ', $officeProductivity);
                    $mithiArray[$year]['Office Productivity'][$catDesc][$item->cat_name][] = $officeProductivity;


                    // continuing cost
                    $continuingCost = DB::table('tblresource_requirements')
                        ->leftJoin('tblobject_items', 'res_itm_id', '=', 'itm_id')
                        ->leftJoin('tbl_library_item_category', 'itm_cat_id', '=', 'cat_id')
                        ->leftJoin('tblict_equipment_distributions', 'res_id', '=', 'dst_res_id')
                        ->leftJoin('tbldost_agency_offices', 'res_ofc_id', '=', 'ofc_id')
                        ->where('itm_class', $cat)
                        ->where('itm_cat_id', $item->cat_id)
                        ->where('dst_year', $year)
                        ->where('res_category', 2);

                    if ($user_level == 1) {
                        if ($selectedAgency != null) {
                            $continuingCost = $continuingCost->where('res_agn_id', $selectedAgency)->get();
                        } else {
                            $continuingCost = $continuingCost->get();
                        }
                    } else {
                        $continuingCost = $continuingCost->where('res_agn_id', $agency_id)->get();
                    }

                    $continuingCost = $continuingCost->pluck('dst_cost')
                        ->toArray();

                    $totalCost += array_sum($continuingCost);
                    $continuingCost = implode(', ', $continuingCost);
                    $mithiArray[$year]['Continuing Cost'][$catDesc][$item->cat_name][] = $continuingCost;
                }
            }
        }

        // internal
        for ($year = $cyStart; $year <= $cyEnd; $year++) {
            foreach ($category as $cat) {
                $itemCategories = DB::table('tbl_library_item_category')->get();



                $catDesc = ($cat == 1) ? 'CAPITAL OUTLAY' : 'MAINTENANCE AND OTHER OPERATING EXPENSE';

                foreach ($itemCategories as $item) {
                    // Detailed Cost Items
                    $detailedCostItems = DB::table('tblobject_items')
                        ->where('itm_class', $cat)
                        ->where('itm_cat_id', $item->cat_id)
                        ->pluck('itm_name')
                        ->toArray();
                    $detailedCostItems = implode(', ', $detailedCostItems);
                    $internalArray[$year]['Detailed Cost Items'][$catDesc][$item->cat_name][] = $detailedCostItems;


                    // internal projects
                    $internalProjects = DB::table('tblict_projects')->select('prj_name', 'prj_id')->where('prj_category', 1)->get();

                    foreach ($internalProjects as $index => $row) {

                        $resourceReqs =  DB::table('tblict_equipment_services')
                            ->leftJoin('tblobject_items', 'ict_itm_id', '=', 'itm_id')
                            ->leftJoin('tbl_library_item_category', 'itm_cat_id', '=', 'cat_id')
                            ->leftJoin('tblict_equipment_distributions', 'ict_id', '=', 'dst_ict_id')
                            ->leftJoin('tbldost_agency_offices', 'ict_ofc_id', '=', 'ofc_id')
                            ->where('itm_class', $cat)
                            ->where('itm_cat_id', $item->cat_id)
                            ->where('dst_year', $year)
                            ->where('ict_prj_id', $row->prj_id);

                        if ($user_level == 1) {
                            if ($selectedAgency != null) {
                                $resourceReqs = $resourceReqs->where('ict_agn_id', $selectedAgency)->get();
                            } else {
                                $resourceReqs = $resourceReqs->get();
                            }
                        } else {
                            $resourceReqs = $resourceReqs->where('ict_agn_id', $agency_id)->get();
                        }

                        $resourceReqs = $resourceReqs->pluck('dst_cost')
                            ->toArray();

                        $totalCost += array_sum($resourceReqs);
                        $resourceReqs = implode(', ', $resourceReqs);
                        $internalArray[$year]['Project ' . $index + 1 . ': ' . Str::limit($row->prj_name, 10)][$catDesc][$item->cat_name][] = $resourceReqs;
                    }
                }
            }
        }

        // gia
        for ($year = $cyStart; $year <= $cyEnd; $year++) {
            foreach ($category as $cat) {
                $itemCategories = DB::table('tbl_library_item_category')->get();



                $catDesc = ($cat == 1) ? 'CAPITAL OUTLAY' : 'MAINTENANCE AND OTHER OPERATING EXPENSE';

                foreach ($itemCategories as $item) {
                    // Detailed Cost Items
                    $detailedCostItems = DB::table('tblobject_items')
                        ->where('itm_class', $cat)
                        ->where('itm_cat_id', $item->cat_id)
                        ->pluck('itm_name')
                        ->toArray();
                    $detailedCostItems = implode(', ', $detailedCostItems);
                    $giaArray[$year]['Detailed Cost Items'][$catDesc][$item->cat_name][] = $detailedCostItems;


                    // gia projects
                    $giaProjects = DB::table('tblict_projects')->select('prj_name', 'prj_id')->where('prj_category', 2)->get();
                    foreach ($giaProjects as $index => $row) {

                        $resourceReqs =  DB::table('tblict_equipment_services')
                            ->leftJoin('tblobject_items', 'ict_itm_id', '=', 'itm_id')
                            ->leftJoin('tbl_library_item_category', 'itm_cat_id', '=', 'cat_id')
                            ->leftJoin('tblict_equipment_distributions', 'ict_id', '=', 'dst_ict_id')
                            ->leftJoin('tbldost_agency_offices', 'ict_ofc_id', '=', 'ofc_id')
                            ->where('itm_class', $cat)
                            ->where('itm_cat_id', $item->cat_id)
                            ->where('dst_year', $year)
                            ->where('ict_prj_id', $row->prj_id);

                        if ($user_level == 1) {
                            if ($selectedAgency != null) {
                                $resourceReqs = $resourceReqs->where('ict_agn_id', $selectedAgency)->get();
                            } else {
                                $resourceReqs = $resourceReqs->get();
                            }
                        } else {
                            $resourceReqs = $resourceReqs->where('ict_agn_id', $agency_id)->get();
                        }

                        $resourceReqs = $resourceReqs->pluck('dst_cost')
                            ->toArray();

                        $totalCost += array_sum($resourceReqs);
                        $resourceReqs = implode(', ', $resourceReqs);
                        $giaArray[$year]['Project ' . $index + 1 . ': ' . Str::limit($row->prj_name, 10)][$catDesc][$item->cat_name][] = $resourceReqs;
                    }
                }
            }
        }

        // cross
        for ($year = $cyStart; $year <= $cyEnd; $year++) {
            foreach ($category as $cat) {
                $itemCategories = DB::table('tbl_library_item_category')->get();



                $catDesc = ($cat == 1) ? 'CAPITAL OUTLAY' : 'MAINTENANCE AND OTHER OPERATING EXPENSE';

                foreach ($itemCategories as $item) {
                    // Detailed Cost Items
                    $detailedCostItems = DB::table('tblobject_items')
                        ->where('itm_class', $cat)
                        ->where('itm_cat_id', $item->cat_id)
                        ->pluck('itm_name')
                        ->toArray();
                    $detailedCostItems = implode(', ', $detailedCostItems);
                    $crossArray[$year]['Detailed Cost Items'][$catDesc][$item->cat_name][] = $detailedCostItems;

                    // cross agency projects
                    $crossProjects = DB::table('tblict_projects')->select('prj_name', 'prj_id')->where('prj_category', 3)->get();
                    foreach ($crossProjects as $index => $row) {

                        $resourceReqs =  DB::table('tblict_equipment_services')
                            ->leftJoin('tblobject_items', 'ict_itm_id', '=', 'itm_id')
                            ->leftJoin('tbl_library_item_category', 'itm_cat_id', '=', 'cat_id')
                            ->leftJoin('tblict_equipment_distributions', 'ict_id', '=', 'dst_ict_id')
                            ->leftJoin('tbldost_agency_offices', 'ict_ofc_id', '=', 'ofc_id')
                            ->where('itm_class', $cat)
                            ->where('itm_cat_id', $item->cat_id)
                            ->where('dst_year', $year)
                            ->where('ict_agn_id', $agency_id)
                            ->where('ict_prj_id', $row->prj_id);

                        if ($user_level == 1) {
                            if ($selectedAgency != null) {
                                $resourceReqs = $resourceReqs->where('ict_agn_id', $selectedAgency)->get();
                            } else {
                                $resourceReqs = $resourceReqs->get();
                            }
                        } else {
                            $resourceReqs = $resourceReqs->where('ict_agn_id', $agency_id)->get();
                        }

                        $resourceReqs = $resourceReqs->pluck('dst_cost')
                            ->toArray();

                        $totalCost += array_sum($resourceReqs);
                        $resourceReqs = implode(', ', $resourceReqs);
                        $crossArray[$year]['Project ' . $index + 1 . ': ' . Str::limit($row->prj_name, 10)][$catDesc][$item->cat_name][] = $resourceReqs;
                    }
                }
            }
        }

        // gaa
        for ($year = $cyStart; $year <= $cyEnd; $year++) {
            foreach ($category as $cat) {
                $itemCategories = DB::table('tbl_library_item_category')->get();



                $catDesc = ($cat == 1) ? 'CAPITAL OUTLAY' : 'MAINTENANCE AND OTHER OPERATING EXPENSE';

                foreach ($itemCategories as $item) {
                    // Detailed Cost Items
                    $detailedCostItems = DB::table('tblobject_items')
                        ->where('itm_class', $cat)
                        ->where('itm_cat_id', $item->cat_id)
                        ->pluck('itm_name')
                        ->toArray();
                    $detailedCostItems = implode(', ', $detailedCostItems);
                    $gaaArray[$year]['Detailed Cost Items'][$catDesc][$item->cat_name][] = $detailedCostItems;

                    // cross agency projects
                    $crossProjects = DB::table('tblict_projects')->select('prj_name', 'prj_id')->where('prj_category', 4)->get();
                    foreach ($crossProjects as $index => $row) {

                        $resourceReqs =  DB::table('tblict_equipment_services')
                            ->leftJoin('tblobject_items', 'ict_itm_id', '=', 'itm_id')
                            ->leftJoin('tbl_library_item_category', 'itm_cat_id', '=', 'cat_id')
                            ->leftJoin('tblict_equipment_distributions', 'ict_id', '=', 'dst_ict_id')
                            ->leftJoin('tbldost_agency_offices', 'ict_ofc_id', '=', 'ofc_id')
                            ->where('itm_class', $cat)
                            ->where('itm_cat_id', $item->cat_id)
                            ->where('dst_year', $year)
                            ->where('ict_agn_id', $agency_id)
                            ->where('ict_prj_id', $row->prj_id);

                        if ($user_level == 1) {
                            if ($selectedAgency != null) {
                                $resourceReqs = $resourceReqs->where('ict_agn_id', $selectedAgency)->get();
                            } else {
                                $resourceReqs = $resourceReqs->get();
                            }
                        } else {
                            $resourceReqs = $resourceReqs->where('ict_agn_id', $agency_id)->get();
                        }

                        $resourceReqs = $resourceReqs->pluck('dst_cost')
                            ->toArray();

                        $totalCost += array_sum($resourceReqs);
                        $resourceReqs = implode(', ', $resourceReqs);
                        $gaaArray[$year]['Project ' . $index + 1 . ': ' . Str::limit($row->prj_name, 10)][$catDesc][$item->cat_name][] = $resourceReqs;
                    }
                }
            }
        }

        $data = [
            'mithi' => $mithiArray,
            'internal' => $internalArray,
            'gia' => $giaArray,
            'cross' => $crossArray,
            'gaa' => $gaaArray,
            'totalCost' => $totalCost
        ];

        return $data;
    }
}
