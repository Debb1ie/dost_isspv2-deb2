<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\UserProfileModel;
use App\Models\HumanResourceModel;
use App\Models\informationSystemModel;
use App\Models\ProposedISModel;
use App\Models\ICTProjectsModel;
use App\Models\fundingSourceModel;
use App\Models\AgencyProfileModel;
use App\Models\LibraryOffices;
use App\Models\ISPStatusModel;
use App\Models\ICTEquipmentServices;
use App\Models\ResourceRequirementsModel;
use App\Models\RevisionHistoryModel;
use Illuminate\Http\Request;
use App\Http\Controllers\UserLogsController;
use App\Http\Controllers\AgencyProfileController;
use Illuminate\Support\Facades\Validator;
use Inertia\Inertia;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function dashboardPage()
    {
        $user = Auth::user();
        // dd($user->usr_firstLogin);
        if ($user->usr_firstLogin === 0 && $user->usr_level != 1){
            return Inertia::render('Auth/UpdatePassword'); 
        }
        //$cnt_status = ISPStatusModel::orderBy('sts_time', 'DESC')->where('sts_agn_id', auth()->user()->usr_agn_id)->first();
        return Inertia::render('Dashboard');
    }

    public function getSPAPConditions($agencyID, $start, $end){
        $user = Auth::user();
        
        $agencyID =  $agencyID > 0 ? $agencyID : auth()->user()->usr_agn_id;
        $ssp_rec = DB::table('tblissps')->select('ssp_id')->where('ssp_agn_id', $agencyID)->whereBetween('ssp_date', [$start . '-01-01', $end . '-12-31'])->orderBy('ssp_date', 'DESC')->first();
        $usr_level = $user->usr_level;
        $cnt_status = $ssp_rec ? ISPStatusModel::orderBy('sts_time', 'DESC')->where('sts_ssp_id', $ssp_rec->ssp_id)->first() : null;

        return response()->json([
            'usr_level' => $usr_level,
            'checkStatus' => $cnt_status,
        ]);
    }

    public function updateStatus($status, $start, $end, UserLogsController $log){
        //Save or update status of submission
        $user_agn_id = auth()->user()->usr_agn_id;
        //Check for any empty entries/required fields
        //Define tables and required fields
        $get_issp = HumanResourceModel::where('ssp_agn_id', $user_agn_id)->whereBetween('ssp_date', [$start.'-01-01', $end.'-12-31'])->orderBy('ssp_date', 'DESC')->first();
        $year = $get_issp->ssp_date;
        
        // $cnt_status = $get_issp ? ISPStatusModel::orderBy('sts_time', 'DESC')->where('sts_ssp_id', $get_issp->ssp_id)->first() : null;
       
        $tables = [
            'tbldost_agencies' => [
                'table_name' => 'Agency Profile', 
                'id_field' => 'agn_id', // Dynamic ID field for this table
                'fields' => ['agn_plantilla' => 'No. of Actual Plantilla Positions']
            ],
            'tbldost_agency_profiles' => [
                'table_name' => 'Agency Mandate', 
                'id_field' => 'agn_id', // Dynamic ID field for this table
                'fields' => ['agn_mndt_legal' => 'Legal Basis', 'agn_mndt_func' => 'Functions', 'agn_vision' => 'Vision Statement', 
                            'agn_mission' => 'Mission Statement', 'agn_func_chart' => 'Functional Interface Chart', 
                            'agn_org_chart' => 'Organizational Chart', 'agn_ict_orgchart' => 'Existing ICT Organizational Structure',]
            ],
            //With ssp_id and year
            'tblissps' => [
                'table_name' => 'Human Resources', 
                'id_field' => 'ssp_agn_id', // Dynamic ID field for this table
                'fields' => ['ssp_prmnt_male' => 'Permanent Male Employees', 'ssp_prmnt_female' => 'Permanent Female Employees', 
                            'ssp_cos_male' => 'COS Male Employees', 'ssp_cos_female' => 'COS Female Employees', 
                            'ssp_nprmnt_male' => 'Non-Permanent Male Employees', 'ssp_nprmnt_female' => 'Non-Permanent Female Employees']
            ],
            'tblagency_mfos' => [
                'table_name' => 'MFOs', 
                'id_field' => 'mfo_ssp_id', // Dynamic ID field for this table
                'fields' => ['mfo_desc' => 'MFO Description']
            ],
            'tblissp_diagrams' => [
                'table_name' => 'ISSP Diagrams', 
                'id_field' => 'ssp_id', // Dynamic ID field for this table
                'fields' => ['ssp_ict_situation' => 'Present ICT Situation', 'ssp_isdiagram' => 'IS Interface Chart', 'ssp_ntwrklayout' => 'Proposed Network Layout', 
                            'ssp_ict_orgchart' => 'Proposed ICT Organizational Structure', 'ssp_ict_orgplcmnt' => 'Proposed ICT Organizational Structure Replacement',
                            'ssp_existing_ntwrklayout' => 'Existing Network Layout']
            ],
            'tblinfo_systems' => [
                'table_name' => 'Proposed IS', 
                'id_field' => 'sys_agn_id', // Dynamic ID field for this table
                'fields' => ['sys_name' => 'System name', 'sys_desc' => 'System description', 'sys_yr_start' => 'Start Year', 'sys_yr_end' => 'End Year', 
                            'sys_status' => 'System status', 'sys_strategy' => 'System strategy', 'sys_scheme' => 'System computings scheme', 'sys_owner' => 'System Owner']
            ],
            'tblinfo_system_databases' => [
                'table_name' => 'Database Required', 
                'id_field' => 'db_agn_id', // Dynamic ID field for this table
                'fields' => ['db_name' => 'Database name', 'db_desc' => 'Database description', 'db_status' => 'Database status', 
                            'db_storage' => 'Database storage', 'db_owner' => 'Database Owner', 'db_yr_start' => 'Start Year', 'db_yr_end' => 'End Year']
            ],
            'tblict_projects' => [
                'table_name' => 'ICT Projects', 
                'id_field' => 'prj_agn_id', // Dynamic ID field for this table
                'fields' => ['prj_name' => 'Project name', 'prj_objectives' => 'Project Objectives', 'prj_yr_start' => 'Start Year', 'prj_yr_end' => 'End Year', 'prj_deliverables' => 'Project Deliverables']
            ],
            'tblict_equipment_services' => [
                'table_name' => 'ICT Resource Requirements', 
                'id_field' => 'ict_agn_id', // Dynamic ID field for this table
                'fields' => ['ict_ofc_id' => 'ICT Item Office', 'ict_category' => 'ICT Item category', 'ict_aclass' => 'ICT Item class', 'ict_itm_id' => 'ICT Item']
            ],
            'tblresource_requirements' => [
                'table_name' => 'Resource Requirements', 
                'id_field' => 'res_agn_id', // Dynamic ID field for this table
                'fields' => ['res_ofc_id' => 'Resource requirement office', 'res_category' => 'Resource requirement category', 'res_aclass' => 'Resource requirement class', 'res_itm_id' => 'Resource requirement item']
            ],
            'tblict_project_measurements' => [
                'table_name' => 'Performance Measurement Framework', 
                'id_field' => 'msm_prj_id', // Dynamic ID field for this table
                'fields' => ['msm_hierarchy' => 'Hierarchy type', 'msm_outcome' => 'Hierarchy of Targeted Results', 'msm_method' => 'Data Collection Methods', 'msm_rspnsble' => 'Responsible to Collect Data']
            ],
        ];

        $errors = [];
        $unfilledErrors = [];
        $num = 1;
        foreach ($tables as $table => $info) {
            $idField = $info['id_field']; // Get the dynamic ID field name
            $fields = $info['fields']; // Get the required fields
            $tbl_name = $info['table_name']; // Get the required fields
            // Check if entry exists
            if($tbl_name == 'Human Resources'){
                $entry = DB::table('tblissps')
                ->where('ssp_date', 'LIKE', '%'.$year.'%')
                ->where('ssp_agn_id', $user_agn_id)
                ->first();
            }else if($tbl_name == 'MFOs'){
                $entry = DB::table('tblagency_mfos')
                ->join('tblissps', 'tblissps.ssp_id', '=', 'tblagency_mfos.mfo_ssp_id')
                ->where('tblissps.ssp_date', 'LIKE', '%'.$year.'%')
                ->where('tblissps.ssp_agn_id', $user_agn_id)
                ->first();
            }else if($tbl_name == 'ISSP Diagrams'){
                $entry = DB::table('tblissp_diagrams')
                ->join('tblissps', 'tblissps.ssp_id', '=', 'tblissp_diagrams.ssp_id')
                ->where('tblissps.ssp_date', 'LIKE', '%'.$year.'%')
                ->where('tblissps.ssp_agn_id', $user_agn_id)
                ->first();
            }else if($tbl_name == 'Proposed IS'){
                $entry = DB::table($table)
                    ->where($idField, $user_agn_id)
                    ->where(function($query) use ($year) {
                        $query->where('sys_yr_start', '<=', $year)
                            ->where('sys_yr_end', '>=', $year);
                    })
                    ->first();
            }else if($tbl_name == 'Database Required'){
                $entry = DB::table($table)->where($idField, $user_agn_id)->where(function($query) use ($year) {
                    $query->where('db_yr_start', '<=', $year)
                          ->where('db_yr_end', '>=', $year);
                })->first();
            }else if($tbl_name == 'ICT Projects'){
                $entry = DB::table('tblict_projects')
                ->where(function($query) use ($year) {
                    $query->where('tblict_projects.prj_yr_start', '<=', $year)
                          ->where('tblict_projects.prj_yr_end', '>=', $year);
                })
                ->where('tblict_projects.prj_agn_id', $user_agn_id)
                ->first();
            }else if($tbl_name == 'Performance Measurement Framework'){
                $entry = DB::table('tblict_project_measurements')
                ->join('tblict_projects', 'tblict_projects.prj_id', '=', 'tblict_project_measurements.msm_prj_id')
                ->where(function($query) use ($year) {
                    $query->where('tblict_projects.prj_yr_start', '<=', $year)
                          ->where('tblict_projects.prj_yr_end', '>=', $year);
                })
                ->where('tblict_projects.prj_agn_id', $user_agn_id)
                ->first();
            }else if($tbl_name == 'ICT Resource Requirements'){
                $entry = DB::table('tblict_equipment_services')
                ->join('tblict_projects', 'tblict_projects.prj_id', '=', 'tblict_equipment_services.ict_prj_id')
                ->where(function($query) use ($year) {
                    $query->where('tblict_projects.prj_yr_start', '<=', $year)
                          ->where('tblict_projects.prj_yr_end', '>=', $year);
                })
                ->where('tblict_projects.prj_agn_id', $user_agn_id)
                ->first();
            }else if($tbl_name == 'Resource Requirements'){
                $entry = DB::table('tblresource_requirements')
                ->join('tblict_equipment_distributions', 'tblresource_requirements.res_id', '=', 'tblict_equipment_distributions.dst_res_id')
                ->where('tblict_equipment_distributions.dst_year', '=', $year)
                ->where('tblresource_requirements.res_agn_id', $user_agn_id)
                ->first();
            }else{
                $entry = DB::table($table)->where($idField, $user_agn_id)->first();
            }

            if (!$entry) {
                $errors[] = "*No entry found in <b>$tbl_name</b>.";
                continue;
            }

            //$emptyFields = [];
            // Check if required fields are not empty
            foreach ($fields as $field => $label) {
                if (empty($entry->$field)) {
                    $unfilledErrors[] = " $num. <b>'$label'</b> in <b>$tbl_name</b>,";   
                    $num++;
                }
            }
        }

        // Return result
        if(empty($errors) && empty($unfilledErrors)) {
            ISPStatusModel::create(
                [
                    'sts_agn_id' => $user_agn_id,
                    'sts_ssp_id' => $get_issp->ssp_id,
                    'sts_time' => date('Y-m-d H:i:s'),
                    'sts_stage' =>  $status,
                    'sts_remarks' => '',
                    'sts_usr_id' => auth()->user()->usr_id
                ]
            );
            
            //Update revision no of ISSP to done or submitted for approval
            // $revision_no =  $get_issp->ssp_revision ? substr($get_issp->ssp_revision, 0, -5) : null;
           
            // $revision_no =  ($get_issp->ssp_revision && $get_issp->ssp_revision > 0) ? substr($get_issp->ssp_revision, 0, -5) : null;
            // $get_issp->ssp_revision = ($revision_no !== null && $revision_no > 0) ? $revision_no . '-done' : null;
            // $get_issp->save();
           

            // Save revision history
            // RevisionHistoryModel::updateOrCreate(
            //     ['rev_ssp_id' => $get_issp->ssp_id, 'rev_no' => $revision_no],
            //     [
            //         'rev_ssp_id' => $get_issp->ssp_id,
            //         'rev_no' => $revision_no,
            //         'rev_date' => date('Y-m-d')
            //     ]
            // );

            //Save Logs
            $log->save_logs('Updated ISSP record Status to: ' . $status);
    
            
            return response()->json(['status' => 'success', 'data' => null]);
        }else{
            //dd($errors);
            return response()->json([
                'status' => 'error',
                'errors' => array_merge($unfilledErrors, $errors)
            ]);
        }
    }

    public function updateStatusFromAdmin($status, $agencyID, $sspID, $remarks, UserLogsController $log){
        //Update revision no of ISSP to done or submitted for approval
        if ($status == 3) {
            $getISSPData = HumanResourceModel::find($sspID);
                // Determine the new revision number
                $revision_no = $getISSPData->ssp_revision 
                ? (int) substr($getISSPData->ssp_revision, 0, strrpos($getISSPData->ssp_revision, '-')) + 1 
                : 1;

            // Set the new revision value
            $getISSPData->ssp_revision = $revision_no . '-curr';

            // Save the updated data
            $getISSPData->save();
        }
        //Save or update status of submission
        $remarks = $remarks == 'null' ? '' : $remarks;
        ISPStatusModel::create(
            [
                'sts_agn_id' => $agencyID,
                'sts_ssp_id' => $sspID,
                'sts_time' => date('Y-m-d H:i:s'),
                'sts_stage' =>  $status,
                'sts_remarks' => $remarks,
                'sts_usr_id' => auth()->user()->usr_id,
            ]
        );
        
        //Save Logs
        $log->save_logs('Updated ISSP record Status to: ' . $status);

        return response()->json(['status' => 'success', 'data' => null]);
    }

    public function getTotalBudgetData($start, $end, $agn)
    {
        //Display HR Data for System Secretariat / Agency Focal Person and others
        $agencyID = $agn > 0 ? $agn : auth()->user()->usr_agn_id;
        if(auth()->user()->usr_level == 0 || auth()->user()->usr_level == 1){
            //ICT Equipment Resources - SP302 
            $resultsICT = ICTEquipmentServices::join('tblict_equipment_distributions', 'ict_id', '=', 'dst_ict_id')
                ->selectRaw('SUM(CASE WHEN ict_aclass = 1 THEN dst_cost ELSE 0 END) AS coAmount1')
                ->selectRaw('SUM(CASE WHEN ict_aclass = 2 THEN dst_cost ELSE 0 END) AS mooeAmount1')
                ->whereBetween('dst_year', [$start, $end])
                ->where('ict_agn_id', '=', $agencyID)
                ->first();

            $coAmount1 = $resultsICT->coAmount1;
            $mooeAmount1 = $resultsICT->mooeAmount1;
            //Resource Requirements - SP401
            $resultsRes = ResourceRequirementsModel::join('tblict_equipment_distributions', 'res_id', '=', 'dst_res_id')
                ->selectRaw('SUM(CASE WHEN res_aclass = 1 THEN dst_cost ELSE 0 END) AS coAmount2')
                ->selectRaw('SUM(CASE WHEN res_aclass = 2 THEN dst_cost ELSE 0 END) AS mooeAmount2')
                ->whereBetween('dst_year', [$start, $end])
                ->where('res_agn_id', '=', $agencyID)
                ->first();

            $coAmount2 = $resultsRes->coAmount2;
            $mooeAmount2 = $resultsRes->mooeAmount2;
        }else{
            //ICT Equipment Resources - SP302
            $resultsICT = ICTEquipmentServices::join('tblict_equipment_distributions', 'ict_id', '=', 'dst_ict_id')
                ->selectRaw('SUM(CASE WHEN ict_aclass = 1 THEN dst_cost ELSE 0 END) AS coAmount1')
                ->selectRaw('SUM(CASE WHEN ict_aclass = 2 THEN dst_cost ELSE 0 END) AS mooeAmount1')
                ->whereBetween('dst_year', [$start, $end])
                ->where('ict_agn_id', $agencyID)
                ->first();

            $coAmount1 = $resultsICT->coAmount1;
            $mooeAmount1 = $resultsICT->mooeAmount1;
            //Resource Requirements - SP401
            $resultsRes = ResourceRequirementsModel::join('tblict_equipment_distributions', 'res_id', '=', 'dst_res_id')
                ->selectRaw('SUM(CASE WHEN res_aclass = 1 THEN dst_cost ELSE 0 END) AS coAmount2')
                ->selectRaw('SUM(CASE WHEN res_aclass = 2 THEN dst_cost ELSE 0 END) AS mooeAmount2')
                ->whereBetween('dst_year', [$start, $end])
                ->where('res_agn_id', $agencyID)
                ->first();

            $coAmount2 = $resultsRes->coAmount2;
            $mooeAmount2 = $resultsRes->mooeAmount2;
            //$psAmount2 = $resultsRes->psAmount2;
        }
        //Total costs per account classification
        $check_status = new AgencyProfileController();
        $ssp_rec = DB::table('tblissps')->select('ssp_id')->where('ssp_agn_id', $agencyID)->whereBetween('ssp_date', [$start . '-01-01', $end . '-12-31'])->orderBy('ssp_date', 'DESC')->first();
        $coAmount = ((!$ssp_rec && auth()->user()->usr_level != 3) || ($ssp_rec && $check_status->check_access($check_status->cnt_status($ssp_rec->ssp_id)))) ? 0 : $coAmount1 + $coAmount2;
        $mooeAmount = ((!$ssp_rec && auth()->user()->usr_level != 3) || ($ssp_rec && $check_status->check_access($check_status->cnt_status($ssp_rec->ssp_id)))) ? 0 : $mooeAmount1 + $mooeAmount2;
        return response()->json([
            'co' => $coAmount,
            'mooe' => $mooeAmount,
            //'ps' => $psAmount,
            'totalAmount' => $coAmount + $mooeAmount,
        ]);
    }
    //Get drilldown array for CO/MOOE
    public function getDrilldownArrayBudget($category, $start, $end, $agencyID)
    {
        $agencyID = $agencyID > 0 ? $agencyID : auth()->user()->usr_agn_id;
        $totalRecords = 0;
        $resultsICT = ICTEquipmentServices::join('tblict_equipment_distributions', 'ict_id', '=', 'dst_ict_id')
            ->selectRaw('SUM(CASE WHEN ict_aclass = 1 THEN dst_cost ELSE 0 END) AS coAmount1')
            ->selectRaw('SUM(CASE WHEN ict_aclass = 2 THEN dst_cost ELSE 0 END) AS mooeAmount1')
            ->whereBetween('dst_year', [$start, $end])
            ->where('ict_agn_id', $agencyID)
            ->first();
        //Resource Requirements - SP401
        $resultsRes = ResourceRequirementsModel::join('tblict_equipment_distributions', 'res_id', '=', 'dst_res_id')
            ->selectRaw('SUM(CASE WHEN res_aclass = 1 THEN dst_cost ELSE 0 END) AS coAmount2')
            ->selectRaw('SUM(CASE WHEN res_aclass = 2 THEN dst_cost ELSE 0 END) AS mooeAmount2')
            ->whereBetween('dst_year', [$start, $end])
            ->where('res_agn_id', $agencyID)
            ->first();
        $coAmount = $resultsICT->coAmount1 + $resultsRes->coAmount2;
        $mooeAmount = $resultsICT->mooeAmount1 + $resultsRes->mooeAmount2;
        //$psAmount= $resultsICT->psAmount1 + $resultsRes->psAmount2;

        //Get Budget drilldown per category item
        $breakdownICT = DB::table('tblict_equipment_services AS eqp')
            ->Join('tblict_equipment_distributions AS dst', 'eqp.ict_id', '=', 'dst.dst_ict_id')
            ->Join('tblobject_items AS obj', 'eqp.ict_itm_id', '=', 'obj.itm_id')
            ->Join('tbl_library_item_category AS cat', 'obj.itm_cat_id', '=', 'cat.cat_id')
            ->select(DB::raw('SUM(dst.dst_cost) AS TotalCost'), 'cat.cat_name')
            ->whereBetween('dst.dst_year', [$start, $end])
            ->where('eqp.ict_agn_id', $agencyID);

        $breakdownRes = DB::table('tblresource_requirements AS res')
            ->Join('tblict_equipment_distributions AS dst', 'res.res_id', '=', 'dst.dst_res_id')
            ->Join('tblobject_items AS obj', 'res.res_itm_id', '=', 'obj.itm_id')
            ->Join('tbl_library_item_category AS cat', 'obj.itm_cat_id', '=', 'cat.cat_id')
            ->select(DB::raw('SUM(dst.dst_cost) AS TotalCost'), 'cat.cat_name AS cat_name')
            ->whereBetween('dst.dst_year', [$start, $end])
            ->where('res.res_agn_id', $agencyID);
        $data = [];
        switch ($category) {
            case 'CO':
                $coData1 = clone $breakdownICT;
                $coData2 = clone $breakdownRes;
                $coData1 = $coData1->where('eqp.ict_aclass', 1)
                                ->groupBy('obj.itm_cat_id', 'cat.cat_name')
                                ->get()->toArray();
                $coData2 = $coData2->where('res.res_aclass', 1)
                                ->groupBy('obj.itm_cat_id', 'cat.cat_name')
                                ->get()->toArray();
                $coData = array_merge($coData1, $coData2);
                $aggregatedData = [];

                //Loop through the merged data and aggregate totals by category
                foreach ($coData as $item) {
                    $catName = $item->cat_name;
                    $totalCost = (float)$item->TotalCost; // Convert to float for accurate summation
                    
                    if (!isset($aggregatedData[$catName])) {
                        $aggregatedData[$catName] = 0;
                    }
                    
                    $aggregatedData[$catName] += $totalCost;
                }
                foreach ($aggregatedData as $catName => $totalCost) {
                    $percentageCO = ($coAmount > 0) ? round(($totalCost / $coAmount) * 100) : 0;
                    $data[] = [
                        $catName, $percentageCO, $totalCost,
                    ];
                }
                break;
            case 'MOOE':
                $mooeData1 = clone $breakdownICT;
                $mooeData2 = clone $breakdownRes;
                $mooeData1 = $mooeData1->where('eqp.ict_aclass', 2)
                        ->groupBy('obj.itm_cat_id', 'cat.cat_name')
                        ->get()->toArray();
                $mooeData2 = $mooeData2->where('res.res_aclass', 2)
                        ->groupBy('obj.itm_cat_id', 'cat.cat_name')
                        ->get()->toArray();
                $mooeData = array_merge($mooeData1, $mooeData2);
                $aggregatedData = [];

                // Loop through the merged data and aggregate totals by category
                foreach ($mooeData as $item) {
                    $catName = $item->cat_name;
                    $totalCost = (float)$item->TotalCost; // Convert to float for accurate summation
                    
                    if (!isset($aggregatedData[$catName])) {
                        $aggregatedData[$catName] = 0;
                    }
                    
                    $aggregatedData[$catName] += $totalCost;
                }
                foreach ($aggregatedData as $catName => $totalCost) {
                    $percentageMOOE = ($mooeAmount > 0) ? round(($totalCost / $mooeAmount) * 100) : 0;
                    $data[] = [
                        $catName, $percentageMOOE, $totalCost,
                    ];
                }
                break;
            default:
                break;
        }
        return response()->json($data);
    }

    public function fetchHRData($start, $end, $agencyID)
    {
        $agencyID = $agencyID > 0 ? $agencyID : auth()->user()->usr_agn_id;
        $plantilla=0;$contractOfService=0;$nonPermanent=0;
        //Display HR Data for System Secretariat / Agency Focal Person and others
        if(auth()->user()->usr_level == 0 || auth()->user()->usr_level == 1){
            $resultsHR = HumanResourceModel::selectRaw('SUM(ssp_prmnt_male + ssp_prmnt_female) AS plantilla')
                ->selectRaw('SUM(ssp_cos_male + ssp_cos_female) AS contractOfService')
                ->selectRaw('SUM(ssp_nprmnt_male + ssp_nprmnt_female) AS nonPermanent')
                ->whereBetween('ssp_date', [$start . '-01-01', $end . '-12-31'])
                ->where('ssp_agn_id', '=', $agencyID)
                ->groupBy('ssp_date')
                ->orderBy('ssp_date', 'DESC')
                ->first();
            if($resultsHR){
                $plantilla = $resultsHR->plantilla;
                $contractOfService = $resultsHR->contractOfService;
                $nonPermanent = $resultsHR->nonPermanent;
            }
        }else{
            $getHRData = HumanResourceModel::where('ssp_agn_id', $agencyID)
                ->whereBetween('ssp_date', [$start . '-01-01', $end . '-12-31'])
                ->orderBy('ssp_date', 'DESC')
                ->first();
            if($getHRData){
                $plantilla = $getHRData->ssp_prmnt_male + $getHRData->ssp_prmnt_female;
                $contractOfService = $getHRData->ssp_cos_male + $getHRData->ssp_cos_female;
                $nonPermanent = $getHRData->ssp_nprmnt_male + $getHRData->ssp_nprmnt_female;
            } 
        }
        
        //Get total employees
        $totalHR = $plantilla + $contractOfService + $nonPermanent;
        $check_status = new AgencyProfileController();
        $ssp_rec = DB::table('tblissps')->select('ssp_id')->where('ssp_agn_id', $agencyID)->whereBetween('ssp_date', [$start . '-01-01', $end . '-12-31'])->orderBy('ssp_date', 'DESC')->first();
        if((!$ssp_rec && auth()->user()->usr_level != 3) || ($ssp_rec && $check_status->check_access($check_status->cnt_status($ssp_rec->ssp_id)))){
            $plantilla = 0;
            $contractOfService = 0;
            $nonPermanent = 0;
            $totalHR = 0;
        }
    
        $hrData = [
            'plantilla' => $plantilla,
            'contractOfService' => $contractOfService,
            'nonPermanent' => $nonPermanent,
            'totalHR' => $totalHR
        ];
        return response()->json($hrData);
    }

    public function getInfoSystemsData($start, $end, $agencyID)
    {
        $agencyID = $agencyID > 0 ? $agencyID : auth()->user()->usr_agn_id;
        //Display IS Data for System Secretariat / Agency Focal Person and others
        if(auth()->user()->usr_level == 0 || auth()->user()->usr_level == 1){
            $resultsIS = ProposedISModel::selectRaw('SUM(CASE WHEN sys_status = 1 THEN 1 ELSE 0 END) AS forDevelopment')
                ->selectRaw('SUM(CASE WHEN sys_status = 2 THEN 1 ELSE 0 END) AS forEnhancement')
                ->where('sys_yr_start', '<=', $end)
                ->where('sys_yr_end', '>=', $start)
                ->where('sys_agn_id', '=', $agencyID)
                ->first();
        }else{
            $resultsIS = ProposedISModel::selectRaw('SUM(CASE WHEN sys_status = 1 THEN 1 ELSE 0 END) AS forDevelopment')
                ->selectRaw('SUM(CASE WHEN sys_status = 2 THEN 1 ELSE 0 END) AS forEnhancement')
                ->where('sys_yr_start', '<=', $end)
                ->where('sys_yr_end', '>=', $start)
                ->where('sys_agn_id', $agencyID)
                ->first(); 
        }
        
        $forDevelopment = $resultsIS->forDevelopment;
        $forEnhancement = $resultsIS->forEnhancement;
        $totalIS = $forDevelopment + $forEnhancement;
        $check_status = new AgencyProfileController();
        $ssp_rec = DB::table('tblissps')->select('ssp_id')->where('ssp_agn_id', $agencyID)->whereBetween('ssp_date', [$start . '-01-01', $end . '-12-31'])->orderBy('ssp_date', 'DESC')->first();
        if((!$ssp_rec && auth()->user()->usr_level != 3) || ($ssp_rec && $check_status->check_access($check_status->cnt_status($ssp_rec->ssp_id)))){
            $forDevelopment = 0;
            $forEnhancement = 0;
            $totalIS = 0;
        }
        $infoSystemsData = [
            'forDevelopment' => $forDevelopment,
            'forEnhancement' => $forEnhancement,
            'totalIS' => $totalIS
        ];
        return response()->json($infoSystemsData);
    }

    public function getICTProjectsData($start, $end, $agencyID)
    {
        $agencyID = $agencyID > 0 ? $agencyID : auth()->user()->usr_agn_id;
        //Display ICT Projects Data for System Secretariat / Agency Focal Person and others
        if(auth()->user()->usr_level == 0 || auth()->user()->usr_level == 1){
            $resultsFunding = ICTProjectsModel::selectRaw('SUM(CASE WHEN prj_category = 1 THEN 1 ELSE 0 END) AS gaa')
                ->selectRaw('SUM(CASE WHEN prj_category = 2 THEN 1 ELSE 0 END) AS gia')
                ->selectRaw('SUM(CASE WHEN prj_category = 3 THEN 1 ELSE 0 END) AS ca')
                ->where('prj_yr_start', '<=', $end)
                ->where('prj_yr_end', '>=', $start)
                ->where('prj_agn_id', '=', $agencyID)
                ->first();
        }else{
            $resultsFunding = ICTProjectsModel::selectRaw('SUM(CASE WHEN prj_category = 1 THEN 1 ELSE 0 END) AS gaa')
                ->selectRaw('SUM(CASE WHEN prj_category = 2 THEN 1 ELSE 0 END) AS gia')
                ->selectRaw('SUM(CASE WHEN prj_category = 3 THEN 1 ELSE 0 END) AS ca')
                ->where('prj_yr_start', '<=', $end)
                ->where('prj_yr_end', '>=', $start)
                ->where('prj_agn_id', $agencyID)
                ->first();
        } 
        //Internal Projects = GAA, GIA, Cross Agency / CA
        $gaa = $resultsFunding->gaa;
        $gia = $resultsFunding->gia;
        $ca = $resultsFunding->ca;
        $totalICTProjects = $gaa + $gia + $ca;
        $check_status = new AgencyProfileController();
        $ssp_rec = DB::table('tblissps')->select('ssp_id')->where('ssp_agn_id', $agencyID)->whereBetween('ssp_date', [$start . '-01-01', $end . '-12-31'])->orderBy('ssp_date', 'DESC')->first();
        if((!$ssp_rec && auth()->user()->usr_level != 3) || ($ssp_rec && $check_status->check_access($check_status->cnt_status($ssp_rec->ssp_id)))){
            $gaa = 0;
            $gia = 0;
            $ca = 0;
            $totalICTProjects = 0;
        }
        $ictProjectsData = [
            'gaa' => $gaa,
            'gia' => $gia,
            'ca' => $ca,
            'totalICTProjects' => $totalICTProjects
        ];
        return response()->json($ictProjectsData);
    }

    public function getAgencyProfiles($start, $end, $agencyID)
    {
        if (auth()->user()->usr_level == 0 || auth()->user()->usr_level == 1) {
            $latest_time = DB::table('tblissp_status AS status_time')
                ->select('status_time.sts_agn_id', DB::raw('MAX(status_time.sts_time) AS latest_sts_time'))
                ->groupBy('status_time.sts_agn_id', 'status_time.sts_ssp_id');

            $result = DB::table('tbldost_agencies AS agencies')
                ->leftJoinSub($latest_time, 'latest_status', function ($join) {
                    $join->on('agencies.agn_id', '=', 'latest_status.sts_agn_id');
                })
                ->leftJoin('tblissp_status AS status', function ($join) {
                    $join->on('status.sts_agn_id', '=', 'agencies.agn_id')
                        ->on('status.sts_time', '=', 'latest_status.latest_sts_time');
                })
                ->leftJoin('tblissps AS isp', function ($join) {
                    $join->on('isp.ssp_agn_id', '=', 'agencies.agn_id')
                    ->on('isp.ssp_id', '=', 'status.sts_ssp_id');
                })
                ->leftJoin('tblusers AS user', function ($join) {
                    $join->on('user.usr_id', '=', 'status.sts_usr_id');
                })
                ->select(
                    'agencies.agn_id',
                    'agencies.agn_code',
                    'agencies.agn_name',
                    'user.usr_fname AS agn_cntct_fname',
                    'user.usr_lname AS agn_cntct_lname',
                    'user.usr_mname AS agn_cntct_mi',
                    'user.usr_sfx AS agn_cntct_sfx',
                    'user.email AS agn_cntct_email',
                    'user.usr_contact AS agn_cntct_num',
                    'latest_status.latest_sts_time AS latest_sts_time',
                    'status.sts_agn_id',
                    'status.sts_ssp_id',
                    'status.sts_remarks',
                    'isp.ssp_revision',
                    DB::raw("DATE_FORMAT(latest_status.latest_sts_time, '%M %d, %Y') AS formatted_date"),
                    DB::raw("CASE
                        WHEN status.sts_stage = 1 THEN 'In Preparation'
                        WHEN status.sts_stage = 2 THEN 'For Review/Approval'
                        WHEN status.sts_stage = 3 THEN 'For Revision'
                        WHEN status.sts_stage = 4 THEN 'Approved'
                        WHEN status.sts_stage = 5 THEN 'Submitted'
                        WHEN status.sts_stage = 6 THEN 'Reviewed'
                        WHEN status.sts_stage = 7 THEN 'Submitted to DICT'
                        WHEN status.sts_stage = 8 THEN 'Completed'
                        ELSE 'No Activity'
                        END AS sts_stage_desc"
                    ),
                    DB::raw("CASE
                        WHEN status.sts_stage = 1 THEN '1'
                        WHEN status.sts_stage = 2 THEN '2'
                        WHEN status.sts_stage = 3 THEN '3'
                        WHEN status.sts_stage = 4 THEN '4'
                        WHEN status.sts_stage = 5 THEN '5'
                        WHEN status.sts_stage = 6 THEN '6'
                        WHEN status.sts_stage = 7 THEN '7'
                        WHEN status.sts_stage = 8 THEN '8'
                        ELSE 'No Activity'
                        END AS sts_stage"
                    )
                )
                ->groupBy(
                    'agencies.agn_id',
                    'agencies.agn_code',
                    'agencies.agn_name',
                    'user.usr_fname',
                    'user.usr_lname',
                    'user.usr_mname',
                    'user.usr_sfx',
                    'user.email',
                    'user.usr_contact',
                    'latest_status.latest_sts_time',
                    'status.sts_stage',
                    'status.sts_agn_id',
                    'status.sts_ssp_id',
                    'status.sts_remarks'
                )
                ->whereBetween('isp.ssp_date', [$start . '-01-01', $end . '-12-31'])
                ->get();

            return response()->json($result);
        } else {
            $offices = LibraryOffices::where('ofc_agn_id', auth()->user()->usr_agn_id)->get();
            return response()->json($offices);
        }
    }
    
    public function getAdmin($usr_lvl) {
        $result = DB::table('tblusers')
                     ->select('usr_fname', 'usr_mname', 'usr_lname')
                     ->where('usr_level', $usr_lvl)
                     ->get();
        return response()->json($result);
    }

    public function getStatus($start, $end, $agnId = null) 
    {
        try{
            //Get status details and notifications
            $get_rec = HumanResourceModel::where('ssp_agn_id', $agnId)->whereBetween('ssp_date', [$start . '-01-01', $end . '-12-31'])
                        ->orderBy('ssp_date', 'DESC')->first();
            if($get_rec){
                $get_status = ISPStatusModel::where('sts_agn_id', $agnId)->where('sts_ssp_id', $get_rec->ssp_id)->orderBy('sts_time', 'DESC')->first();
                $result = DB::table('tblissp_status')
                    ->select('sts_agn_id', DB::raw("CONCAT(DATE_FORMAT(DATE(sts_time), '%M %d, %Y'), ' | ', TIME_FORMAT(sts_time, '%I:%i %p')) AS formatted_date"), 'sts_stage', 'sts_remarks')
                    ->where('sts_agn_id', $agnId)
                    ->where('sts_ssp_id', $get_rec->ssp_id)
                    ->whereNotNull('sts_remarks')
                    ->where('sts_remarks', '!=', '')
                    ->orderBy('sts_time', 'desc')
                    ->limit(1)
                    ->get();
            }else{
                $get_status = [];
                $result = [];
            }
    
            return response()->json(['get_status' => $get_status, 'result' => $result]);
        }catch(Exception $e){
            return response()->json(['error' => $e->getMessage()], 500);
        }
        
    }

    public function fetchDrilldownData($category, $start, $end, $agencyID)
    {
        $agencyID = $agencyID > 0 ? $agencyID : auth()->user()->usr_agn_id;
        $totalRecords = 0;
        $getHRData = HumanResourceModel::select('*')
            ->where('ssp_agn_id', $agencyID)
            ->whereBetween('ssp_date', [$start . '-01-01', $end . '-12-31'])
            ->orderBy('ssp_date', 'DESC')
            ->first();

        switch ($category) {
            case 'Plantilla':
                $plantillaMale = $getHRData->ssp_prmnt_male ?? 0;
                $plantillaFemale = $getHRData->ssp_prmnt_female ?? 0;
                $totalRecords = $plantillaMale + $plantillaFemale;
                $data = [
                    ['Male', ($totalRecords > 0) ? round(($plantillaMale / $totalRecords) * 100) : 0, $plantillaMale],
                    ['Female', ($totalRecords > 0) ? round(($plantillaFemale / $totalRecords) * 100) : 0, $plantillaFemale]
                ];
                break;
            case 'COS':
                $cosMale = $getHRData->ssp_cos_male ?? 0;
                $cosFemale = $getHRData->ssp_cos_female ?? 0;
                $totalRecords = $cosMale + $cosFemale;
                $data = [
                    ['Male', ($totalRecords > 0) ? round(($cosMale / $totalRecords) * 100) : 0, $cosMale],
                    ['Female', ($totalRecords > 0) ? round(($cosFemale / $totalRecords) * 100) : 0, $cosFemale]
                ];
                break;
            case 'Non-Permanent':
                $nonPermaMale = $getHRData->ssp_nprmnt_male;
                $nonPermaFemale = $getHRData->ssp_nprmnt_female;
                $totalRecords = $nonPermaMale  + $nonPermaFemale;
                $data = [
                    ['Male', ($totalRecords > 0) ? round(($nonPermaMale / $totalRecords) * 100) : 0, $nonPermaMale],
                    ['Female', ($totalRecords > 0) ? round(($nonPermaFemale / $totalRecords) * 100) : 0, $nonPermaFemale]
                ];
                break;
            default:
                $data = [];
        }
        return response()->json($data);
    }

    public function firstLoginPage()
    {
        return Inertia::render("FirstLogin");
    }

    public function firstLoginSubmit(Request $request)
    {

        $messages = [
            'required' => 'This field is required.',
        ];

        Validator::make($request->all(), [
            'usr_nm_first' => ['required'],
            'usr_nm_middle' => ['required'],
            'usr_nm_last' => 'required',
        ], $messages)->validate();

        if (auth()->id()) {
            $user = new UserProfileModel();
            $user->usr_id = auth()->id();
            $user->usr_nm_first = $request->usr_nm_first;
            $user->usr_nm_middle = $request->usr_nm_middle;
            $user->usr_nm_last = $request->usr_nm_last;
            $user->save();

            $mainUserTable = User::find(auth()->id());
            $mainUserTable->name = $user->usr_nm_first . " " . $user->usr_nm_middle . " " . $user->usr_nm_last;
            $mainUserTable->save();

             return redirect()->route('dashboard')->with("message", "Welcome " . $user->usr_nm_last);
            
        }

        return redirect()->route('logout');
    }
}