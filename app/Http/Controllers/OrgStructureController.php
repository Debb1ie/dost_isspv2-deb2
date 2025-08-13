<?php

/**
 * ==============================================================================
 * System Name   : ISSP - IS
 * File Name     : OrgStructureController (Controllers/OrgStructureController.php)
 * Purpose       : Handles CRUD operations and logic for the Strategic Plan and Organizational 
 *                 Structure module, including managing ICT budgets, ICT use cases, and 
 *                 strategic MFO concerns.
 * Programmer/s  : 
 * Modified Date  : July 2025
 * Copyright     : © 2024 DOST. All rights reserved.
 * ==============================================================================
 */

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use App\Models\AgencyProfileModel;
use App\Models\AuditTrailLogsModel;
use App\Models\CurrentAnnualIctBudgetModel ;
use App\Models\HumanResourceModel;
use App\Models\ResourceOrganizationalStructure;
use App\Models\LibraryFundingSource;
use App\Models\ISPStatusModel;
use App\Models\RevisionHistoryModel;
use App\Models\AgencyOutcomeModel;
use Carbon\Carbon;
use App\Rules\UniqueBudgetSrcFund;
use App\Http\Controllers\AgencyProfileController;
use App\Http\Controllers\UserLogsController;
use App\Models\VisionMissionStatement;
use App\Models\LibraryOffices;
use App\Models\fundingSourceModel;


class OrgStructureController extends Controller
{
    //Get ORganizational Structure data of agency based on selected year/s
    public function getOrgStructure($start, $end, $agencyID){
        try {
            $currentVersion = 0;
            $agencyID = $agencyID > 0 ? $agencyID : auth()->user()->usr_agn_id;
            // Base query
            $latestRecord_isp = DB::table('tblissps AS isp')

            ->select('agn.agn_name', 'agn.agn_plantilla', 'isp.*', 'diagram.ssp_ict_situation', 'diagram.ssp_isdiagram', 'diagram.ssp_ntwrklayout', 'diagram.ssp_ict_orgchart', 'diagram.ssp_ict_orgplcmnt', 'diagram.ssp_existing_ntwrklayout')
            ->join('tbldost_agencies AS agn', 'agn.agn_id', '=', 'isp.ssp_agn_id')
            ->leftJoin('tblissp_diagrams AS diagram', 'isp.ssp_id', '=', 'diagram.ssp_id')
            ->where('isp.ssp_agn_id', $agencyID);

            // Try to get the latest record within the date range
            $latestRecord = $latestRecord_isp->whereBetween('isp.ssp_date', [$start . '-01-01', $end . '-12-31'])
                                            ->orderBy('isp.ssp_date', 'DESC')
                                            ->first();

            // If no record is found, get the latest record before the range
            if (!$latestRecord) {
                $latestRecord =  DB::table('tblissps AS isp')
                    ->select('agn.agn_name', 'agn.agn_plantilla', 'isp.*', 'diagram.ssp_ict_situation', 'diagram.ssp_isdiagram', 'diagram.ssp_ntwrklayout', 'diagram.ssp_ict_orgchart', 'diagram.ssp_ict_orgplcmnt', 'diagram.ssp_existing_ntwrklayout')
                    ->join('tbldost_agencies AS agn', 'agn.agn_id', '=', 'isp.ssp_agn_id')
                    ->leftJoin('tblissp_diagrams AS diagram', 'isp.ssp_id', '=', 'diagram.ssp_id')
                    ->where('isp.ssp_agn_id', $agencyID)
                    ->where('isp.ssp_date', '<', $start . '-01-01') // Ensure date is before the start
                    ->orderBy('isp.ssp_date', 'DESC')
                    ->first();
            }

            $latest_entry = null;
            if($latestRecord && (is_null($latestRecord->ssp_isdiagram) || $latestRecord->ssp_isdiagram == "") && (is_null($latestRecord->ssp_ntwrklayout) || $latestRecord->ssp_ntwrklayout == "")) {
                $get_strat_diagrams = DB::table('tblissps AS isp')
                    ->select('diagram.ssp_isdiagram', 'diagram.ssp_ntwrklayout')
                    ->leftJoin('tblissp_diagrams AS diagram', 'isp.ssp_id', '=', 'diagram.ssp_id')
                    ->where('isp.ssp_agn_id', $agencyID)
                    ->where('isp.ssp_date', '<', $latestRecord->ssp_date) // Ensure date is before the start
                    ->orderBy('isp.ssp_date', 'DESC')
                    ->get();
                //Loop through all records to find the latest entry with both fields not null
                foreach ($get_strat_diagrams as $record) {
                    if ($record->ssp_isdiagram && $record->ssp_ntwrklayout) {
                        $latest_entry = $record;
                        break; // Exit loop once the latest entry is found
                    }
                }
            }
            if ($latest_entry) {
                // Replace values in the latest record with those from the replacement record
                $latestRecord->ssp_isdiagram = $latest_entry->ssp_isdiagram;
                $latestRecord->ssp_ntwrklayout = $latest_entry->ssp_ntwrklayout;
            }
            //Get agency name
            $get_agn_data = AgencyProfileModel::select('agn_name', 'agn_plantilla')->where('agn_id', $agencyID)->first();
            // Merge agency name with latest record data
            $latestRecordData = $latestRecord ? (array) $latestRecord : [];
            $latestRecordData['agn_name'] = $get_agn_data ? $get_agn_data->agn_name : null;
            $latestRecordData['agn_plantilla'] = $get_agn_data ? $get_agn_data->agn_plantilla : 0;
            //Check status
            $check_status = new AgencyProfileController();
            $ssp_rec = DB::table('tblissps')->select('ssp_id')->where('ssp_agn_id', $agencyID)->whereBetween('ssp_date', [$start . '-01-01', $end . '-12-31'])->orderBy('ssp_date', 'DESC')->first();
            $latestRecordData = (!$ssp_rec && auth()->user()->usr_level != 3) || ($ssp_rec && $check_status->check_access($check_status->cnt_status($ssp_rec->ssp_id))) ? [] : $latestRecordData;
            return response()->json($latestRecordData);
        } catch (\Exception $e) {
            // Display the error message
            return $e->getMessage();
        }
    }


    public function getCurrentAgency($agencyID)
{
    try {
        if (!$agencyID) {
            return response()->json([
                'success' => false,
                'message' => 'No agency ID provided'
            ]);
        }

        $agency = DB::table('tbldost_agencies')
            ->select('agn_id', 'agn_name')
            ->where('agn_id', $agencyID)
            ->first();

        if (!$agency) {
            return response()->json([
                'success' => false,
                'message' => 'Agency not found'
            ]);
        }

        return response()->json([
            'success' => true,
            'data' => $agency
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Error fetching agency',
            'error' => $e->getMessage()
        ]);
    }
}

public function getAgencyPlantilla($userAgencyID)
{
    try {
        // Ensure $userAgencyID is valid
        if (!$userAgencyID) {
            return response()->json(['success' => false, 'message' => 'User Agency ID is missing.']);
        }

        // Fetch the agency plantilla data
        $agencyPlantilla = AgencyProfileModel::select('agn_plantilla')
            ->where('agn_id', $userAgencyID)
            ->first();

        // Log result for debugging
        \Log::info('Agency Plantilla Query Result:', ['data' => $agencyPlantilla]);

        // If no data is found
        if (!$agencyPlantilla) {
            return response()->json(['success' => false, 'message' => 'No plantilla data found.']);
        }

        // Return the data
        return response()->json(['success' => true, 'data' => $agencyPlantilla->agn_plantilla]);

    } catch (\Exception $e) {
        \Log::error('Error fetching agency plantilla:', ['error' => $e->getMessage()]);
        return response()->json(['success' => false, 'message' => 'Server error.']);
    }
}


    public function getHumanResources($start, $end, $agencyID)
{
    try {
        $agencyID = $agencyID > 0 ? $agencyID : auth()->user()->usr_agn_id;

        $latestRecord = HumanResourceModel::where('ssp_agn_id', $agencyID)
            ->whereBetween('ssp_date', [$start . '-01-01', $end . '-12-31'])
            ->orderBy('ssp_date', 'DESC')
            ->first();

        if (!$latestRecord) {
            $latestRecord = HumanResourceModel::where('ssp_agn_id', $agencyID)
                ->where('ssp_date', '<', $start . '-01-01')
                ->orderBy('ssp_date', 'DESC')
                ->first();
        }

        return response()->json([
            'success' => true,
            'data' => $latestRecord ? [$latestRecord] : []
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Error fetching data',
            'error' => $e->getMessage()
        ]);
    }
}

public function getAgencyOrgChart($agencyID)
{
    // Retrieve the org chart based on the logged-in user's agency ID
    $agency = VisionMissionStatement::where('agn_id', $agencyID)->first();

    if ($agency && $agency->agn_org_chart) {
        return response()->json([
            'success' => true,
            'data' => $agency->agn_org_chart
        ]);
    }

    return response()->json([
        'success' => false,
        'message' => 'No organizational chart available for this agency.'
    ]);
}

public function getAgencyOffices($agencyID)
{
    // Retrieve all offices related to the given agency ID
    $offices = LibraryOffices::where('ofc_agn_id', $agencyID)
        ->select('ofc_name', 'ofc_function')
        ->get();

    if ($offices->isNotEmpty()) {
        return response()->json([
            'success' => true,
            'data' => $offices
        ]);
    }

    return response()->json([
        'success' => false,
        'message' => 'No offices found for this agency.'
    ]);
}

public function getFundingSources($agencyID)
{
    // Step 1: Get the latest ssp_id for the agency
    $humanResource = HumanResourceModel::where('ssp_agn_id', $agencyID)
        ->orderBy('ssp_date', 'desc') // Get the latest record
        ->first();

    if (!$humanResource) {
        return response()->json([
            'success' => false,
            'message' => 'No funding sources available for this agency.'
        ]);
    }

    // Step 2: Fetch funding sources linked to the retrieved ssp_id with JOIN
    $fundingSources = fundingSourceModel::where('fnd_ssp_id', $humanResource->ssp_id) // <-- Fix: Use $humanResource->ssp_id
        ->join('tbl_library_funding_source', 'tbl_library_funding_source.fnd_id', '=', 'tblagency_fund_sources.fnd_source')
        ->select(
            'tbl_library_funding_source.fnd_name',
            'tbl_library_funding_source.fnd_code',
            'tblagency_fund_sources.fnd_amount'
        )
        ->orderBy('tblagency_fund_sources.fnd_time', 'desc') // Get latest entries
        ->get();

    if ($fundingSources->isEmpty()) {
        return response()->json([
            'success' => false,
            'message' => 'No funding sources available.'
        ]);
    }

    // Step 3: Format output
    $fundingDetails = $fundingSources->map(function ($fund) {
        return [
            'name' => $fund->fnd_name,
            'code' => $fund->fnd_code,
            'amount' => number_format($fund->fnd_amount, 2), // Format to 2 decimal places
        ];
    });

    return response()->json([
        'success' => true,
        'data' => $fundingDetails
    ]);
}

public function getOfficeName($userAgencyID)
{
    $office = LibraryOffices::where('ofc_agn_id', $userAgencyID)->first();

    if (!$office) {
        return response()->json([
            'success' => false,
            'message' => 'No matching office found for agency ID ' . $userAgencyID,
            'data' => 'No Office'
        ]);
    }

    return response()->json([
        'success' => true,
        'data' => $office->ofc_name ?? 'No Office'
    ]);
}


public function getAgencyOfficeCounts($agencyID)
{
    $agency = AgencyProfileModel::find($agencyID);

    if (!$agency) {
        return response()->json([
            'success' => false,
            'message' => 'Agency not found.'
        ]);
    }

    return response()->json([
        'success' => true,
        'data' => [
            'regional' => $agency->agn_regional,
            'provincial' => $agency->agn_provincial,
            'other_offices' => $agency->agn_other_offices,
            'plantilla' => $agency->agn_plantilla,
        ]
    ]);
}

public function getAgencyOutcomes($agn_id)
    {
        // Fetch outcomes from AgencyOutcomeModel where agn_id matches
        $outcomes = AgencyOutcomeModel::where('agn_id', $agn_id)
                                      ->get(['outcome_title', 'outcome_body']); // Retrieve specific columns
        
        // Check if outcomes exist
        if ($outcomes->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'No outcomes found for agency ID ' . $agn_id,
                'data' => []
            ]);
        }

        // Return outcomes as JSON response
        return response()->json([
            'success' => true,
            'data' => $outcomes
        ]);
    }

    public function generateOrgStructurePdf($start, $end, $agencyID)
{
    $org_structure = json_decode($this->getOrgStructure($start, $end, $agencyID)->getContent(), true);

    $pdf = \PDF::loadView('part1-b', compact('org_structure')); // Load part1-b.blade.php

    return $pdf->download('org-structure.pdf');
}

    public function getStrategicConcerns(Request $request, $id, $start, $end)
    {
        $page = $request->input('page', 1);
        $perPage = $request->input('per_page', 100);
        $orderByColumn = $request->input('column', 'ofc_code');
        $orderDirection = $request->input('direction', 'ASC');
        $searchString = $request->input('search', '');

        $cnt_rec = DB::table('tblagency_mfos AS mfo')->where('mfo_ssp_id', $id)->join('tblissps AS isp', 'isp.ssp_id', '=', 'mfo.mfo_ssp_id')->first();
        $query = DB::table('tblagency_mfos AS mfo')
            ->join('tblissps AS isp', 'isp.ssp_id', '=', 'mfo.mfo_ssp_id')
            ->join('tblagency_mfo_operations AS ops', 'ops.ops_mfo_id', '=', 'mfo.mfo_id')
            ->join('tblagency_mfo_concerns AS con', 'con.con_ops_id', '=', 'ops.ops_id')
            ->join('tblagency_mfo_ict_uses AS use', 'use.use_con_id', '=', 'con.con_id')
            ->select(
                'mfo.mfo_id',
                'mfo.mfo_desc',
                'ops.ops_id',
                'ops.ops_desc',
                'con.con_id',
                'con.con_desc',
                'use.use_desc'
            );

        if (!empty($searchString)) {
            $query  ->where(function($q) use ($searchString) {
                $q  ->where('mfo.mfo_desc', 'LIKE', "%{$searchString}%")
                    ->orWhere('ops.ops_desc', 'LIKE', "%{$searchString}%")
                    ->orWhere('con.con_desc', 'LIKE', "%{$searchString}%")
                    ->orWhere('use.use_desc', 'LIKE', "%{$searchString}%");
            });
        }
        if($cnt_rec){
            $sspId = $id;
            $query->where('mfo.mfo_ssp_id', $id);
        }else{
            $sspId = null; // Initialize outside the loop
            $getPrevRecord1 = DB::table('tblissps')->whereBetween('ssp_date', [$start.'-01-01', $end.'-12-31'])->orderBy('ssp_date', 'DESC')->select('ssp_id')->get();
            if($getPrevRecord1){
                $getPrevRecord2 = DB::table('tblissps')->where('ssp_date', '<', $start . '-01-01')->orderBy('ssp_date', 'DESC')->select('ssp_id')->get();

                foreach ($getPrevRecord2 as $prev) {
                    if (DB::table('tblagency_mfos')->where('mfo_ssp_id', $prev->ssp_id)->exists()) {
                        $sspId = $prev->ssp_id;
                        break; // Use break instead of return to exit the loop
                    }
                }
            }else{
                $getPrevRecord2 = DB::table('tblissps')->where('ssp_date', '<', $start . '-01-01')->orderBy('ssp_date', 'DESC')->select('ssp_id')->get();

                foreach ($getPrevRecord2 as $prev) {
                    if (DB::table('tblagency_mfos')->where('mfo_ssp_id', $prev->ssp_id)->exists()) {
                        $sspId = $prev->ssp_id;
                        break; // Use break instead of return to exit the loop
                    }
                }
            }
            $query->where('mfo.mfo_ssp_id', $sspId);
        }

        $query->orderBy($orderByColumn, $orderDirection);

            // Use paginate method for infinite scrolling
        $paginatedResults = $query->paginate($perPage, ['*'], 'page', $page);

        // Convert the results to an array
        $arrayResult = json_decode(json_encode($paginatedResults->items()), true);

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
                $useConsID = [];
                $useDescs = [];
                foreach ($opsItems as $item) {
                    $useConsID[] = $item['con_id'] ?? ''; // Ensure 'con_id' exists
                    $conDescs[] = $item['con_desc'] ?? ''; // Ensure 'con_desc' exists
                    $useDescs[] = $item['use_desc'] ?? ''; // Ensure 'use_desc' exists
                }
                $combinedConID = implode('|', array_unique($useConsID));
                $combinedConDesc = implode('|', array_unique($conDescs));
                $combinedUseDesc = implode('|', array_unique($useDescs));

                $tableData[] = [
                    'mfo_id' => $opsItems[0]['mfo_id'],
                    'ops_id' => $opsItems[0]['ops_id'],
                    'mfo_desc' => $mfoDesc,
                    'ops_desc' => $opsDesc,
                    'con_id' => intval($combinedConID),
                    'con_desc' => $combinedConDesc,
                    'use_desc' => $combinedUseDesc,
                ];
            }
        }

        return $tableData ? $tableData : [];
        // Return the table data along with pagination info
        // $currentVersion = isset($cnt_rec->ssp_revision) ? intval(substr($cnt_rec->ssp_revision, 0, -5)) : null;
        // //Check previous record based on selected version
        // if($version > 0 && $currentVersion != $version){
        //     $getPreviousVersion = AuditTrailLogsModel::where('alt_ssp_id', $sspId)
        //         ->whereIn('alt_field', [
        //             'mfo_desc',
        //             'ops_desc',
        //             'con_desc',
        //             //'use_desc',
        //         ])->where('log_ssp_revision', $version)->select('alt_field', 'alt_value', 'alt_mfo_id', 'alt_ops_id', 'alt_con_id')->get();

        //     //loop through the fields from selected version
        //     $getPrevVersionresults = [];
        //     foreach ($getPreviousVersion as $item) {
        //         if ($item->alt_field === 'mfo_desc') {
        //             $getPrevVersionresults['mfo_desc'] = $item->alt_value;
        //             $getPrevVersionresults['mfo_id'] = $item->alt_mfo_id;
        //         } elseif ($item->alt_field === 'ops_desc') {
        //             $getPrevVersionresults['ops_desc'] = $item->alt_value;
        //             $getPrevVersionresults['ops_id'] = $item->alt_ops_id;
        //         } elseif ($item->alt_field === 'con_desc') {
        //             $getPrevVersionresults['con_desc'] = $item->alt_value;
        //             $getPrevVersionresults['con_id'] = $item->alt_con_id;
        //         }
        //     }

        //     if($getPrevVersionresults){
        //         // Loop through tableData and replace values
        //         foreach ($tableData as &$entry) {
        //             if (isset($entry['mfo_id']) && isset($getPrevVersionresults['mfo_id']) &&
        //                 $entry['mfo_id'] === $getPrevVersionresults['mfo_id'] && !empty($getPrevVersionresults['mfo_desc'])) {
        //                 $entry['mfo_desc'] = $getPrevVersionresults['mfo_desc'];
        //             }
        //             if (isset($entry['ops_id']) && isset($getPrevVersionresults['ops_id']) &&
        //                 $entry['ops_id'] === $getPrevVersionresults['ops_id'] && !empty($getPrevVersionresults['ops_desc'])) {
        //                 $entry['ops_desc'] = $getPrevVersionresults['ops_desc'];
        //             }
        //             if (isset($entry['con_id']) && isset($getPrevVersionresults['con_id']) &&
        //                 $entry['con_id'] === $getPrevVersionresults['con_id'] && !empty($getPrevVersionresults['con_desc'])) {
        //                 $entry['con_desc'] = $getPrevVersionresults['con_desc'];
        //             }
        //         }
        //     }
        // }
    }

    //get ICT Budget
    public function getICTBudget($data) {
        $values = explode('-', $data);
        $sspId = $values[0];

        // Initial query for funds
        $get_funds = CurrentAnnualIctBudgetModel ::where('fnd_ssp_id', $sspId);

        // Fetch agency information
        $agn_id = DB::table('tblissps')->select('ssp_agn_id')->where('ssp_id', $sspId)->first();

        // // Check if version is greater than 0
        // if ($version > 0) {
        //     // Check if there are funds with a specific version
        //     $filteredFunds = $get_funds->where('fnd_version', 'LIKE', "%{$version}%")->get();

        //     if ($filteredFunds->isNotEmpty()) {
        //         $get_all_funds = $filteredFunds; // Use the filtered results
        //     } else {
        //         // If no funds found, filter by the agn_id's ssp_revision
        //         $get_all_funds = CurrentAnnualIctBudgetModel ::where('fnd_ssp_id', $sspId)->where('fnd_version', $agn_id->ssp_revision)->get();
        //     }
        // } else {
        //     // If version is 0, just retrieve funds without additional filtering
        //     $get_all_funds = $get_funds->get();
        // }
        $get_all_funds = $get_funds->get();
        // Check access permissions based on agn_id
        if ($agn_id) {
            $check_status = new AgencyProfileController();
            $hasAccess = (!$agn_id && auth()->user()->usr_level != 3) || ($agn_id && $check_status->check_access($check_status->cnt_status($sspId)));
            $get_all_funds = $hasAccess ? [] : $get_all_funds;
        }

        return response()->json($get_all_funds);
    }

    //get ICT Uses
    public function getICTUses($id){
        $get_ict_use = DB::table('tblagency_mfo_concerns AS con')
            ->join('tblagency_mfo_ict_uses AS use', 'use.use_con_id', '=', 'con.con_id')
            ->where('con.con_ops_id', $id)->get();
        return response()->json($get_ict_use);
    }

    // Helper function to find last index
    public function array_last_index_of(array $array, $value)
    {
        $index = -1;
        foreach ($array as $key => $val) {
            if ($val === $value) {
                $index = $key;
            }
        }
        return $index;
    }

    // Saving organizational structure
    public function saveOrgStructure(Request $request, UserLogsController $log)
    {
        try {
            $messages = [
                'required' => 'This field is required.',
            ];
             // Validate the request data
            $validator = Validator::make($request->all(), [
                'male_filled_up' => 'required',
                'female_filled_up' => 'required',
                'male_contractual' => 'required',
                'female_contractual' => 'required',
                'male_non_permanent' => 'required',
                'female_non_permanent' => 'required',
                'present_ict_situation' => 'required',
                'budget.*.budget_amount' => 'required',
                'budget.*.budget_src_fund' => ['required', function ($attribute, $value, $fail) use ($request) {
                    $budgetSrcFunds = $request->input('budget.*.budget_src_fund');
                    // Filter out empty values
                    $filteredFunds = array_filter($budgetSrcFunds, function($fund) {
                        return !empty($fund);
                    });

                    $duplicates = array_count_values($filteredFunds);

                    // Get the index of the current field
                    $currentIndex = (int) substr($attribute, strpos($attribute, '.') + 1);

                    // Check if the current value has duplicates
                    if (isset($duplicates[$value]) && $duplicates[$value] > 1) {
                        // Check how many times this value has been seen before this index
                        $occurrencesBefore = 0;

                        for ($i = 0; $i < $currentIndex; $i++) {
                            if ($budgetSrcFunds[$i] === $value) {
                                $occurrencesBefore++;
                            }
                        }

                        // If the value has been seen before, add the error
                        if ($occurrencesBefore > 0) {
                            $fail("This source of funds has already been selected.");
                        }
                    }
                }],
            ], $messages);

            // Check if validation fails
            if ($validator->fails()) {
                return response()->json(['status' => 'validation', 'errors' => $validator->errors()]);
            }
            // Proceed if the user is authenticated
            if (auth()->user()->usr_id) {
                $data = $request->all();
                $agencyID = $data['ssp_agency'] > 0 ? $data['ssp_agency'] : auth()->user()->usr_agn_id;
                if(AgencyProfileModel::where('agn_id', $agencyID)->count() > 0){
                    // Access request data
                    $sspID = $data['ssp_id'] != 'undefined' ? $data['ssp_id'] : 0;
                    $ssp_startYear = $data['ssp_startYear'];
                    $ssp_endYear = $data['ssp_endYear'];
                    // Prepare the query to find the record
                    $query = HumanResourceModel::where('ssp_id', $sspID)
                    ->where('ssp_agn_id', $agencyID)
                    ->where('ssp_date', 'LIKE', "%{$ssp_startYear}%");

                    // Find the record
                    $existingRecord = $query->first();

                    // Determine the date value
                    $sspDate = $existingRecord &&  $ssp_startYear == date('Y')
                    ? date('Y-m-d') : $ssp_startYear . '-01-01';

                    if ($existingRecord) {
                        //Check latest status if ISSP
                        $check_status = new AgencyProfileController();
                        $getLastStatus = $check_status->cnt_status($sspID);
                        //Update or create the record if not for revision or existing for revision
                        $getAlteredData = AuditTrailLogsModel::where('log_ssp_id', $sspID)->orderBy('log_ssp_revision', 'DESC')->first();
                        $sts_stat = $getLastStatus;
                        //update versions
                        if(strpos($existingRecord->ssp_revision, '-curr')){
                            $old_ssp_revision = substr($existingRecord->ssp_revision, 0, -5);
                            $new_ssp_revision = $existingRecord->ssp_revision;
                        }else{
                            $old_ssp_revision =  $getAlteredData && $getAlteredData->log_ssp_revision > 0 ? $getAlteredData->log_ssp_revision + 1 : 1;
                            $new_ssp_revision =  $old_ssp_revision + 1 . '-curr';
                        }
                        //Modify the verison of the ISSP
                        if($getLastStatus === 3){
                            $newValues = [
                                'ssp_prmnt_male' => $data['male_filled_up'] ,
                                'ssp_prmnt_female' => $data['female_filled_up'] ,
                                'ssp_cos_male' => $data['male_contractual'] ,
                                'ssp_cos_female' => $data['female_contractual'] ,
                                'ssp_nprmnt_male' => $data['male_non_permanent'] ,
                                'ssp_nprmnt_female' => $data['female_non_permanent'] ,
                            ];
                            // Array to hold altered data
                            $alteredData = [];

                            // Compare existing values with new values
                            foreach ($newValues as $column => $newValue) {
                                $newValueInt = is_numeric($newValue) ? intval($newValue) : $newValue;
                                $oldValue = is_numeric($existingRecord->$column) ? intval($existingRecord->$column) : $existingRecord->$column;
                                if ($existingRecord->$column != null && $oldValue !== $newValueInt) {
                                    // Store the previous
                                    $alteredData[] = [
                                        'ssp_id' => $sspID,
                                        'action' => 'Update',
                                        'module' => 'Human Resources',
                                        'mod_field' => $column,
                                        'old_value' => $oldValue,
                                        'new_value' => $newValueInt,
                                        'log_ssp_revision' => $old_ssp_revision
                                    ];
                                }
                            }
                            // If there are changes, save them to another table
                            if (!empty($alteredData)) {
                                foreach ($alteredData as $change) {
                                    AuditTrailLogsModel::create(
                                        [
                                            'log_usr_id' => auth()->user()->usr_id,
                                            'log_ssp_id' => $change['ssp_id'],
                                            'log_action' => $change['action'],
                                            'log_module' => $change['module'],
                                            'log_mod_field' => $change['mod_field'],
                                            'log_new_value' => $change['new_value'],
                                            'log_old_value' => $change['old_value'],
                                            'log_ssp_revision' => $change['log_ssp_revision'],
                                        ]
                                    );
                                }
                            }
                        }
                        //Update existing record
                        $existingRecord->update([
                            'ssp_date' => $sspDate,
                            'ssp_prmnt_male' => $data['male_filled_up'] ?? 0,
                            'ssp_prmnt_female' => $data['female_filled_up'] ?? 0,
                            'ssp_cos_male' => $data['male_contractual'] ?? 0,
                            'ssp_cos_female' => $data['female_contractual'] ?? 0,
                            'ssp_nprmnt_male' => $data['male_non_permanent'] ?? 0,
                            'ssp_nprmnt_female' => $data['female_non_permanent'] ?? 0,
                        ]);
                        $humanResource = $existingRecord;
                        $action = 'Updated Existing';

                        //Update the new record's version
                        $humanResource->ssp_revision = $new_ssp_revision ? $new_ssp_revision : null;
                        $humanResource->save();

                        //Save ICT budget
                        $record_budget = CurrentAnnualIctBudgetModel ::where('fnd_ssp_id', $sspID)->get();
                        foreach ($record_budget as $budget) {
                            $existingBudget = CurrentAnnualIctBudgetModel ::where([
                                'fnd_ssp_id' => $sspID,
                                'fnd_source' => $budget->fnd_source,
                                'fnd_amount' => $budget->fnd_amount,
                            ])->first();

                            // If no existing record, create a new one
                            if (!$existingBudget) {
                                $newBudget = CurrentAnnualIctBudgetModel ::create([
                                    'fnd_ssp_id' => $sspID,
                                    'fnd_time' => date('Y-m-d H:i:s.') . sprintf('%03d', (int)((microtime(true) - floor(microtime(true))) * 1000)),
                                    'fnd_source' => $budget->fnd_source,
                                    'fnd_amount' => $budget->fnd_amount,
                                ]);
                            }
                        }
                    }else{
                        $sts_stat = 1;
                        $old_ssp_revision =  null;
                        $new_ssp_revision =  null;

                        $humanResource = HumanResourceModel::create([
                            'ssp_agn_id' => $agencyID,
                            'ssp_date' => $sspDate,
                            'ssp_prmnt_male' => $data['male_filled_up'] ?? 0,
                            'ssp_prmnt_female' => $data['female_filled_up'] ?? 0,
                            'ssp_cos_male' => $data['male_contractual'] ?? 0,
                            'ssp_cos_female' => $data['female_contractual'] ?? 0,
                            'ssp_nprmnt_male' => $data['male_non_permanent'] ?? 0,
                            'ssp_nprmnt_female' => $data['female_non_permanent'] ?? 0,
                        ]);

                        //Save New Added Logs
                        AuditTrailLogsModel::create(
                            [
                                'log_usr_id' => auth()->user()->usr_id,
                                'log_ssp_id' =>  $humanResource->ssp_id,
                                'log_action' => 'Added ISSP Record for Agency:  ' . $agencyID . ' as of: ' . $sspDate,
                                'log_module' => 'Strategic Plan / Organizational Structure',
                            ]
                        );
                    }
                    //Save previous data if none
                    $ssp_id = $humanResource->ssp_id;
                    //Save MFOs based from previous issp
                    if(DB::table('tblagency_mfos')->where('mfo_ssp_id', $ssp_id)->count() > 0){
                        $sspId = $ssp_id;
                    }else{
                        $sspId = null; // Initialize outside the loop
                        $getPrevRecord1 = DB::table('tblissps')->whereBetween('ssp_date', [$ssp_startYear.'-01-01', $ssp_endYear.'-12-31'])->orderBy('ssp_date', 'DESC')->select('ssp_id')->get();
                        if($getPrevRecord1){
                            $getPrevRecord2 = DB::table('tblissps')->where('ssp_date', '<', $ssp_startYear . '-01-01')->orderBy('ssp_date', 'DESC')->select('ssp_id')->get();

                            foreach ($getPrevRecord2 as $prev) {
                                if (DB::table('tblagency_mfos')->where('mfo_ssp_id', $prev->ssp_id)->exists()) {
                                    $sspId = $prev->ssp_id;
                                    break; // Use break instead of return to exit the loop
                                }
                            }
                        }else{
                            $getPrevRecord2 = DB::table('tblissps')->where('ssp_date', '<', $ssp_startYear . '-01-01')->orderBy('ssp_date', 'DESC')->select('ssp_id')->get();

                            foreach ($getPrevRecord2 as $prev) {
                                if (DB::table('tblagency_mfos')->where('mfo_ssp_id', $prev->ssp_id)->exists()) {
                                    $sspId = $prev->ssp_id;
                                    break; // Use break instead of return to exit the loop
                                }
                            }
                        }

                        //Save previous mfo records
                        if($sspId > 0){
                            foreach (DB::table('tblagency_mfos')->where('mfo_ssp_id', $sspId)->get() as $mfo) {
                                //Create a new instance for each mfo object
                                $newMFO = DB::table('tblagency_mfos')->insertGetId([
                                    'mfo_ssp_id' => $sspId,
                                    'mfo_desc' => $mfo->mfo_desc,
                                ]);
                                //Save operations
                                $record_ops = DB::table('tblagency_mfo_operations')->where('ops_mfo_id', $mfo->mfo_id)->get();
                                foreach ($record_ops as $ops) {
                                    $newOps = DB::table('tblagency_mfo_operations')->insertGetId([
                                        'ops_mfo_id' => $newMFO,
                                        'ops_desc' => $ops->ops_desc,
                                    ]);

                                    //Save ict concerns
                                    $record_cons = DB::table('tblagency_mfo_concerns')->where('con_ops_id', $ops->ops_id)->get();
                                    foreach ($record_cons as $con) {
                                        $newCon = DB::table('tblagency_mfo_concerns')->insertGetId([
                                            'con_ops_id' => $newOps,
                                            'con_desc' => $con->con_desc,
                                        ]);

                                        //Save ict uses
                                        $record_uses = DB::table('tblagency_mfo_ict_uses')->where('use_con_id', $con->con_id)->first();
                                        DB::table('tblagency_mfo_ict_uses')->insert([
                                            'use_con_id' => $newCon,
                                            'use_time' => date('Y-m-d H:i:s.') . sprintf('%03d', (int)((microtime(true) - floor(microtime(true))) * 1000)),
                                            'use_desc' => $record_uses->use_desc,
                                        ]);
                                    }
                                }
                            }
                        }
                    }
                    $newValues = [];
                    $alteredData = [];
                    $previousRecord = [];
                    //Save or update ICT Present situation
                    if($this->cnt_record('tblissp_diagrams', 'ssp_id', $ssp_id) > 0){
                        $ssp_diagrams = ResourceOrganizationalStructure::select('ssp_ict_situation')->where('ssp_id', $ssp_id)->first();
                        $newValues += [
                            'ssp_ict_situation' => $data['present_ict_situation'] ,
                        ];
                        // Array to hold altered data
                        $previousRecord = $ssp_diagrams ? $ssp_diagrams->toArray() : [];
                        //Update data
                        ResourceOrganizationalStructure::where('ssp_id', $ssp_id)->update([
                            'ssp_ict_situation' => $data['present_ict_situation'],
                        ]);
                    }else{
                        ResourceOrganizationalStructure::create([
                            'ssp_id' => $ssp_id,
                            'ssp_ict_situation' => $data['present_ict_situation'],
                            'ssp_isdiagram' => '',
                            'ssp_ntwrklayout' => '',
                            'ssp_ict_orgchart' => '',
                            'ssp_ict_orgplcmnt' => '',
                        ]);
                    }
                    // Compare existing values with new values
                    foreach ($newValues as $column => $newValue) {
                        $newValueInt = is_numeric($newValue) ? intval($newValue) : $newValue;
                        $oldValue = is_numeric($previousRecord[$column]) ? intval($previousRecord[$column]) : $previousRecord[$column];
                        if (isset($previousRecord[$column]) && $previousRecord[$column] != null && $oldValue !== $newValueInt) {
                            // Determine the altered portion: the difference between new and old value
                            // Initialize the added and removed portions
                            $addedPortion = '';
                            $removedPortion = '';

                            // If both values are strings, find the added and removed portions
                            if (is_string($newValueInt) && is_string($oldValue)) {
                                $addedPortion = $this->getAddedPortion($oldValue, $newValueInt);
                                $removedPortion = $this->getStringDifference($oldValue, $newValueInt);
                            }
                            // If values are numeric, no added or removed portion, just capture the new value
                            else if (is_numeric($newValueInt) && is_numeric($oldValue)) {
                                $addedPortion = $newValueInt;
                                $removedPortion = ""; // No removed portion for numeric values
                            }
                            // Store the previous
                            $alteredData[] = [
                                'ssp_id' => $ssp_id,
                                'action' => 'Update',
                                'module' => 'Present ICT Situation',
                                'mod_field' => $column,
                                'mod_id' => 0,
                                'old_value' => $removedPortion,
                                'new_value' => $addedPortion,
                                'ssp_revision' => $old_ssp_revision
                            ];
                        }
                    }
                    // Save/update budget data
                    foreach ($request->budget as $ict_budget) {
                        $cnt_fnd = DB::table('tblagency_fund_sources')->where('fnd_ssp_id', $ssp_id)->where('fnd_time', $ict_budget['budget_fnd_time'])->first();
                        if($cnt_fnd){
                            // Ensure 'dst_year' and 'dst_qty' are set in the new data
                            if (isset($ict_budget['budget_src_fund']) && isset($ict_budget['budget_amount'])) {
                                $new_fnd_source = $ict_budget['budget_src_fund'];
                                $fnd_time = $ict_budget['budget_fnd_time'];
                                $new_fnd_amount = str_replace(',', '', $ict_budget['budget_amount']);

                                // Find the corresponding record in the existing data based on dst_year and dst_ict_id
                                $matchingOldFnd = null;
                                $cnt_records = DB::table('tblagency_fund_sources')->where('fnd_ssp_id', $ssp_id)->get();
                                //$existingDistributions = EquipmentDistributionModel::where('dst_ict_id', $request->rr_id)->get();
                                foreach ($cnt_records as $oldData) {
                                    if (isset($oldData->fnd_source) && isset($oldData->fnd_time) && isset($oldData->fnd_amount)
                                        && $oldData->fnd_time == $fnd_time) {
                                        $matchingOldFnd = $oldData;
                                        break;
                                    }
                                }
                                // If a matching old ict budget exists, compare the fund source and amount
                                if ($matchingOldFnd) {
                                    $oldFndSource = $matchingOldFnd->fnd_source; // old fund source from existing distribution
                                    $fund_source_old = LibraryFundingSource::find($oldFndSource);
                                    $fund_source_new = LibraryFundingSource::find($new_fnd_source);
                                    $oldAmount = $matchingOldFnd->fnd_amount; // old amount from existing distribution
                                    $oldTime = $matchingOldFnd->fnd_time; // old amount from existing distribution
                                    // If data are different, log the change
                                    if ($oldFndSource != $new_fnd_source) {
                                        $alteredData[] = [
                                            'ssp_id' => $ssp_id,
                                            'action' => 'Update',
                                            'module' => 'ICT Budget',
                                            'mod_field' => 'Funding Source',
                                            'mod_id' => $oldTime,
                                            'old_value' => $fund_source_old,
                                            'new_value' => $fund_source_new,
                                            'ssp_revision' => $old_ssp_revision,
                                        ];
                                    }
                                    // If data are different, log the change
                                    if ($oldAmount != $new_fnd_amount) {
                                        $alteredData[] = [
                                            'ssp_id' => $ssp_id,
                                            'action' => 'Update',
                                            'module' => 'ICT Budget',
                                            'mod_field' => 'Funding Amount',
                                            'mod_id' => $oldTime,
                                            'old_value' => "₱" . number_format($oldAmount, 2, '.', ','),
                                            'new_value' => "₱" . number_format($new_fnd_amount, 2, '.', ','),
                                            'ssp_revision' => $old_ssp_revision,
                                        ];
                                    }
                                }
                            }else {
                                // Handle case where dst_year or dst_qty is missing in the new data
                                \Log::error("Missing dst_year or dst_qty in new data", ['data' => $ict_budget]);
                            }
                            //Update data
                            CurrentAnnualIctBudgetModel ::where('fnd_ssp_id', $ssp_id)->where('fnd_time', $ict_budget['budget_fnd_time'])
                            ->update([
                                'fnd_source' => $ict_budget['budget_src_fund'],
                                'fnd_amount' =>  str_replace(',', '', $ict_budget['budget_amount']),
                            ]);
                        }else{
                            $fund_source = CurrentAnnualIctBudgetModel ::create([
                                'fnd_ssp_id' => $ssp_id,
                                'fnd_time' => date('Y-m-d H:i:s.') . sprintf('%03d', (int)((microtime(true) - floor(microtime(true))) * 1000)),
                                'fnd_source' => $ict_budget['budget_src_fund'],
                                'fnd_amount' =>  str_replace(',', '', $ict_budget['budget_amount']),
                            ]);
                            $fund_source = LibraryFundingSource::find($ict_budget['budget_src_fund']);
                            //Save New Added Logs
                            AuditTrailLogsModel::create(
                                [
                                    'log_usr_id' => auth()->user()->usr_id,
                                    'log_ssp_id' =>  $ssp_id,
                                    'log_action' => 'Added ICT Budget under Fund Source:<b>' . $fund_source->fnd_name . '(' . $fund_source->fnd_code . ')</b>, amounting to: <b>₱' . $ict_budget['budget_amount'].'</b>',
                                    'log_module' => 'Strategic Plan / Organizational Structure',
                                    'log_mod_id' => $fund_source->fnd_time,
                                    'log_ssp_revision' => $old_ssp_revision
                                ]
                            );
                        }
                    }
                    // If there are changes, save them to another table
                    if(!empty($alteredData) && $getLastStatus == 3) {
                        foreach ($alteredData as $change) {
                            AuditTrailLogsModel::create(
                                [
                                    'log_usr_id' => auth()->user()->usr_id,
                                    'log_ssp_id' => $change['ssp_id'],
                                    'log_action' => $change['action'],
                                    'log_module' => $change['module'],
                                    'log_mod_field' => $change['mod_field'],
                                    'log_mod_id' => $change['mod_id'],
                                    'log_new_value' => $change['new_value'],
                                    'log_old_value' => $change['old_value'],
                                    'log_ssp_revision' => $change['ssp_revision'],
                                ]
                            );
                        }
                    }

                    // get current status for revision
                    $get_status = ISPStatusModel::orderBy('sts_time', 'DESC')
                    ->where('sts_agn_id', $agencyID)
                    ->where('sts_ssp_id', $ssp_id)
                    ->whereBetween('sts_time', [$ssp_startYear.'-01-01', $ssp_endYear.'-12-31'])
                    ->select('sts_stage')->first();

                    $sts_stat = $get_status ? $get_status->sts_stage : null;

                    //Save or update status of submission
                    ISPStatusModel::updateOrCreate(
                        [
                            'sts_agn_id' => $agencyID,
                            'sts_ssp_id' => $ssp_id
                        ],
                        [
                            'sts_time' => date('Y-m-d H:i:s'),
                            'sts_stage' =>  $sts_stat ?? 1,
                            'sts_remarks' => '',
                        ]
                    );

                    return response()->json(['status' => 'success', 'data' => null]);
                }else{
                    return response()->json(['status' => 'invalid', 'error' => "Please contact System Administrator or update your affiliated Agency instead."]);
                }
            }
        }catch (\Exception $e) {
            // Rollback database changes
            DB::rollBack();

            return response()->json(['status' => 'failed', 'error' =>  "An error occured. ".$e->getMessage()]);
        }
    }

    private function getAddedPortion($oldValue, $newValue)
    {
        // Assuming the added portion is what’s different from the old value
        $addedPortion = str_replace($oldValue, '', $newValue);
        return $addedPortion;
    }

    /**
     * Get the removed portion of the string (i.e., what has been removed or changed).
     */
    private function getStringDifference($oldValue, $newValue)
    {
        // Get the difference (what is no longer in the new value)
        $removedPortion = str_replace($newValue, '', $oldValue);
        return $removedPortion;
    }

    public function cnt_record($tbl, $field, $id){
        $cnt_rec = DB::table($tbl)->where($field, $id)->count();

        return $cnt_rec;
    }

    //Save Strategic concerns
    public function saveStratConcern(Request $request, UserLogsController $log)
    {
        try{
            $messages = [
                'required' => 'This field is required.',
            ];
             // Validate the request data
            $validator = Validator::make($request->all(), [
                'major_final_output' => 'required',
                'critical_mngt' => 'required',
                'ict_use.*.problem' => 'required',
                'ict_use.*.intended' => 'required',
            ], $messages);

            // Check if validation fails
            if ($validator->fails()) {
                return response()->json(['status' => 'validation', 'errors' => $validator->errors()]);
            }
            // Proceed if the user is authenticated
            if (auth()->user()->usr_id) {
                $agencyID =  $request->agencyID > 0 ? $request->agencyID : auth()->user()->usr_agn_id;
                if(AgencyProfileModel::where('agn_id', $agencyID)->count() > 0){
                    //Access request data
                    $data = $request->all();
                    $sspYear = $data['ssp_startYear'];
                    if($data['ssp_id'] > 0){
                        //Get ISSP data from previous year with latest data
                        $humanResource = HumanResourceModel::where('ssp_agn_id', $agencyID)->where('ssp_date', 'LIKE', "%{$sspYear}%")->count();
                        if($humanResource == 0){
                            $issp_rec = HumanResourceModel::find($data['ssp_id']);
                            $newISSP = new HumanResourceModel();
                            //Copy the attributes (excluding the 'id' if it's auto-increment)
                            $newISSP->ssp_agn_id = $agencyID;
                            $newISSP->ssp_date = DB::raw('YEAR(ssp_date)') ==  $sspYear ? date('Y-m-d') : $sspYear.'-01-01';
                            $newISSP->ssp_prmnt_male = $issp_rec->ssp_prmnt_male;
                            $newISSP->ssp_prmnt_female = $issp_rec->ssp_prmnt_female;
                            $newISSP->ssp_cos_male = $issp_rec->ssp_cos_male;
                            $newISSP->ssp_cos_female = $issp_rec->ssp_cos_female;
                            $newISSP->ssp_nprmnt_male = $issp_rec->ssp_nprmnt_male;
                            $newISSP->ssp_nprmnt_female = $issp_rec->ssp_nprmnt_female;
                            //Save the new instance
                            $newISSP->save();
                            $ssp_id = $newISSP->ssp_id;
                            //Save new ict present situation
                            $ict_situation = ResourceOrganizationalStructure::find($data['ssp_id']);
                            $newRec = new ResourceOrganizationalStructure();
                            $newRec->ssp_id = $ssp_id;
                            $newRec->ssp_ict_situation = $ict_situation->ssp_ict_situation;
                            $newRec->ssp_isdiagram = $ict_situation->ssp_isdiagram;
                            $newRec->ssp_ntwrklayout = $ict_situation->ssp_ntwrklayout;
                            $newRec->ssp_ict_orgchart = $ict_situation->ssp_ict_orgchart;
                            $newRec->ssp_ict_orgplcmnt = $ict_situation->ssp_ict_orgplcmnt;
                            $newRec->save();
                            //Save ICT budget
                            $record_budget = CurrentAnnualIctBudgetModel ::where('fnd_ssp_id', $data['ssp_id'])->get();
                            foreach ($record_budget as $budget) {
                                $newBudget = CurrentAnnualIctBudgetModel ::create([
                                    'fnd_ssp_id' => $ssp_id,
                                    'fnd_time' =>  date('Y-m-d H:i:s.') . sprintf('%03d', (int)((microtime(true) - floor(microtime(true))) * 1000)),
                                    'fnd_source' => $budget->fnd_source,
                                    'fnd_amount' => $budget->fnd_amount,
                                ]);
                            }

                            //Save MFOs based from previous issp
                            $record_mfo = DB::table('tblagency_mfos')->where('mfo_ssp_id', $data['ssp_id']);
                            if($record_mfo->count() > 0){
                                foreach ($record_mfo->get() as $mfo) {
                                    //Create a new instance for each mfo object
                                    $newMFO = DB::table('tblagency_mfos')->insertGetId([
                                        'mfo_ssp_id' => $ssp_id,
                                        'mfo_desc' => $mfo->mfo_desc,
                                    ]);
                                    //Save operations
                                    $record_ops = DB::table('tblagency_mfo_operations')->where('ops_mfo_id', $mfo->mfo_id)->get();
                                    foreach ($record_ops as $ops) {
                                        $newOps = DB::table('tblagency_mfo_operations')->insertGetId([
                                            'ops_mfo_id' => $newMFO,
                                            'ops_desc' => $ops->ops_desc,
                                        ]);

                                        //Save ict concerns
                                        $record_cons = DB::table('tblagency_mfo_concerns')->where('con_ops_id', $ops->ops_id)->get();
                                        foreach ($record_cons as $con) {
                                            $newCon = DB::table('tblagency_mfo_concerns')->insertGetId([
                                                'con_ops_id' => $newOps,
                                                'con_desc' => $con->con_desc,
                                            ]);

                                            //Save ict uses
                                            $record_uses = DB::table('tblagency_mfo_ict_uses')->where('use_con_id', $con->con_id)->first();
                                            DB::table('tblagency_mfo_ict_uses')->insert([
                                                'use_con_id' => $newCon,
                                                'use_time' => date('Y-m-d H:i:s.') . sprintf('%03d', (int)((microtime(true) - floor(microtime(true))) * 1000)),
                                                'use_desc' => $record_uses->use_desc,
                                            ]);
                                        }
                                    }
                                }
                            }
                        }else{
                            $ssp_id = $data['ssp_id'];
                        }
                    }else{
                        //Save Human Resources
                        $humanResource = HumanResourceModel::create([
                            'ssp_agn_id' => $agencyID,
                            'ssp_date' => DB::raw('YEAR(ssp_date)') ==  $sspYear ? date('Y-m-d') : $sspYear.'-01-01',
                            'ssp_prmnt_male' => $data['male_filled_up'] ?? 0,
                            'ssp_prmnt_female' => $data['female_filled_up'] ?? 0,
                            'ssp_cos_male' => $data['male_contractual'] ?? 0,
                            'ssp_cos_female' => $data['female_contractual'] ?? 0,
                            'ssp_nprmnt_male' => $data['male_non_permanent'] ?? 0,
                            'ssp_nprmnt_female' => $data['female_non_permanent'] ?? 0,
                        ]);
                        $ssp_id = $humanResource->ssp_id;

                        ResourceOrganizationalStructure::create([
                            'ssp_id' => $ssp_id,
                            'ssp_ict_situation' => $data['present_ict_situation'] ?? '',
                            'ssp_isdiagram' => '',
                            'ssp_ntwrklayout' => '',
                            'ssp_ict_orgchart' => '',
                            'ssp_ict_orgplcmnt' => '',
                        ]);
                    }

                    $check_status = new AgencyProfileController();
                    $getLastStatus = $check_status->cnt_status($ssp_id);
                    $sts_stat = $getLastStatus;
                    $issp_record = HumanResourceModel::find($ssp_id);
                    // Update or create the record if not for revision or existing for revision
                    $getAlteredData = AuditTrailLogsModel::where('log_ssp_id', $ssp_id)->orderBy('log_ssp_revision', 'DESC')->first();

                    $old_ssp_revision = $getAlteredData->log_ssp_revision;

                    //update versions
                    //   `  if(strpos($issp_record->ssp_revision, '-curr')){
                    //         $old_ssp_revision = substr($issp_record->ssp_revision, 0, -5);
                    //         //$new_ssp_revision = $existingRecord->ssp_revision;
                    //     }else{
                    //         $old_ssp_revision =  $getAlteredData && $getAlteredData->log_ssp_revision > 0 ? $getAlteredData->log_ssp_revision + 1 : 1;
                    //         //`$new_ssp_revision =  $old_ssp_revision + 1 . '-curr';
                    //     }

                    $alteredData = [];
                    $newValues = [];
                    $previousRecord = [];
                    //Save / update MFO
                    $mfo_id = $data['mfo_id'];//must be actual ID
                    //Save / Update MFO Operations
                    if($mfo_id > 0){
                        $mfo = DB::table('tblagency_mfos')->where('mfo_id', $mfo_id)->first();
                        $newValues += [
                            'mfo_id' => $mfo_id,
                            'mfo_desc' => $data['major_final_output'],
                        ];
                        $previousRecord = $mfo ? (array)$mfo : [];
                        DB::table('tblagency_mfos')->where('mfo_id', $mfo_id)->update(
                        [
                            'mfo_ssp_id' => $ssp_id,
                            'mfo_desc' => $data['major_final_output']
                        ]);
                        $newOrUpdatedMfoId = $mfo_id;
                    }else{
                        $newOrUpdatedMfoId = DB::table('tblagency_mfos')->insertGetId(
                            [
                                'mfo_ssp_id' => $ssp_id,
                                'mfo_desc' => $data['major_final_output']
                            ]
                        );
                        //Save New Added Logs
                        $new_mfo = DB::table('tblagency_mfos')->where('mfo_id', $newOrUpdatedMfoId)->first();
                        AuditTrailLogsModel::create(
                            [
                                'log_usr_id' => auth()->user()->usr_id,
                                'log_ssp_id' =>  $ssp_id,
                                'log_action' => 'Added Strategic Concern for ICT Use entry with MFO name: <b>' . $new_mfo->mfo_desc.'</b>',
                                'log_module' => 'Strategic Plan / Organizational Structure',
                                'log_mod_id' => $newOrUpdatedMfoId,
                                'log_ssp_revision' => $old_ssp_revision
                            ]
                        );
                        $action = 'Addew new MFO';
                    }
                    //Save / Update MFO Operations
                    $mfo_ops_id = $data['ops_id'];;//must be actual ID
                    if($mfo_ops_id > 0){
                        $mfo_ops = DB::table('tblagency_mfo_operations')->where('ops_id', $mfo_ops_id)->first();
                        $newValues += [
                            'ops_id' => $mfo_ops_id,
                            'ops_desc' => $data['critical_mngt'],
                        ];
                        $previousRecord = array_merge($previousRecord, (array)$mfo_ops);
                        DB::table('tblagency_mfo_operations')->where('ops_id', $mfo_ops_id)->update(
                        [
                            'ops_mfo_id' => $newOrUpdatedMfoId,
                            'ops_desc' => $data['critical_mngt']
                        ]);
                        $newOrUpdatedMfoOpsId = $mfo_ops_id;
                    }else{
                        $newOrUpdatedMfoOpsId = DB::table('tblagency_mfo_operations')->insertGetId(
                            [
                                'ops_mfo_id' => $newOrUpdatedMfoId,
                                'ops_desc' => $data['critical_mngt']
                            ]
                        );
                    }
                    //Compare existing values with new values
                    foreach ($newValues as $column => $newValue) {
                        $newValueInt = is_numeric($newValue) ? intval($newValue) : $newValue;
                        if (isset($previousRecord[$column]) && $previousRecord[$column] != null && $previousRecord[$column] !== $newValueInt) {
                            // Store the previous
                            $modIdMap = [
                                'mfo_desc' => $newOrUpdatedMfoId,
                                'ops_desc' => $newOrUpdatedMfoOpsId,
                            ];

                            $modId = $modIdMap[$column] ?? 0;
                            $alteredData[] = [
                                'ssp_id' => $ssp_id,
                                'action' => 'Update',
                                'module' => 'Strategic Concerns for ICT Use',
                                'mod_field' => $column,
                                'mod_id' => $modId,
                                'old_value' => $previousRecord[$column],
                                'new_value' => $newValueInt,
                                'ssp_revision' => $old_ssp_revision
                            ];
                        }
                    }
                    //Loop through the ict use items
                    foreach ($request->ict_use as $ict_item) {
                        //Save/ Update MFO intended use of ICT
                        $mfo_con_id = $ict_item['con_id'];//must be actual ID
                        // Ensure 'dst_year' and 'dst_qty' are set in the new data
                        if (isset($ict_item['problem']) && isset($ict_item['intended'])) {
                            $int_time = $ict_item['int_time'];
                            $new_problem = $ict_item['problem'];
                            $new_intended = $ict_item['intended'];
                            if($mfo_con_id > 0){
                                $mfo_con = DB::table('tblagency_mfo_concerns')->join('tblagency_mfo_ict_uses', 'con_id', '=', 'use_con_id')->where('con_id', $mfo_con_id)->get();
                               // Find the corresponding record in the existing data based on dst_year and dst_ict_id
                                $matchingOldIct = null;
                                //$existingDistributions = EquipmentDistributionModel::where('dst_ict_id', $request->rr_id)->get();
                                foreach ($mfo_con as $oldData) {
                                    if (isset($oldData->con_desc) && isset($oldData->use_time) && isset($oldData->use_desc)
                                        && $oldData->con_id == $mfo_con_id  && $oldData->use_time == $int_time) {
                                        $matchingOldIct = $oldData;
                                        break;
                                    }
                                }
                                // If a matching old ict budget exists, compare the fund source and amount
                                if ($matchingOldIct) {
                                    $oldConDesc = $matchingOldIct->con_desc; // old fund source from existing distribution
                                    $oldUseDesc = $matchingOldIct->use_desc; // old amount from existing distribution
                                    $oldTime = $matchingOldIct->use_time; // old amount from existing distribution
                                    // If data are different, log the change
                                    if ($oldConDesc != $new_problem) {
                                        $alteredData[] = [
                                            'ssp_id' => $ssp_id,
                                            'action' => 'Update',
                                            'module' => 'Strategic Concerns for ICT Use',
                                            'mod_field' => 'con_desc',
                                            'mod_id' => $mfo_con_id,
                                            'old_value' => $oldConDesc,
                                            'new_value' => $new_problem,
                                            'ssp_revision' => $old_ssp_revision,
                                        ];
                                    }
                                    // If data are different, log the change
                                    if ($oldUseDesc != $new_intended) {
                                        $alteredData[] = [
                                            'ssp_id' => $ssp_id,
                                            'action' => 'Update',
                                            'module' => 'Strategic Concerns for ICT Use',
                                            'mod_field' => 'use_desc',
                                            'mod_id' => $oldTime,
                                            'old_value' => $oldUseDesc,
                                            'new_value' => $new_intended,
                                            'ssp_revision' => $old_ssp_revision,
                                        ];
                                    }
                                }
                                //$previousRecord = array_merge($previousRecord, (array)$mfo_con);
                                DB::table('tblagency_mfo_concerns')->where('con_id', $mfo_con_id)->update(
                                [
                                    'con_ops_id' => $newOrUpdatedMfoOpsId,
                                    'con_desc' => $ict_item['problem']
                                ]);
                                $newOrUpdatedMfoConId = $mfo_con_id;
                            }else{
                                $newOrUpdatedMfoConId = DB::table('tblagency_mfo_concerns')->insertGetId(
                                    [
                                        'con_ops_id' => $newOrUpdatedMfoOpsId,
                                        'con_desc' => $ict_item['problem']
                                    ]
                                );
                            }
                            //Save/ Update MFO intended use of ICT
                            $mfo_use = DB::table('tblagency_mfo_ict_uses')->updateOrInsert(
                            ['use_con_id' => $newOrUpdatedMfoConId, 'use_time' => $ict_item['int_time']],
                            [
                                'use_time' => $ict_item['int_time'] ?? date('Y-m-d H:i:s.') . sprintf('%03d', (int)((microtime(true) - floor(microtime(true))) * 1000)),
                                'use_desc' => $ict_item['intended']
                            ]);
                        }else {
                            // Handle case where dst_year or dst_qty is missing in the new data
                            \Log::error("Missing dst_year or dst_qty in new data", ['data' => $ict_budget]);
                        }
                    }
                    // If there are changes, save them to another table
                    if(!empty($alteredData) && $getLastStatus == 3) {
                        foreach ($alteredData as $change) {
                            AuditTrailLogsModel::create(
                                [
                                    'log_usr_id' => auth()->user()->usr_id,
                                    'log_ssp_id' => $change['ssp_id'],
                                    'log_action' => $change['action'],
                                    'log_module' => $change['module'],
                                    'log_mod_field' => $change['mod_field'],
                                    'log_mod_id' => $change['mod_id'],
                                    'log_new_value' => $change['new_value'],
                                    'log_old_value' => $change['old_value'],
                                    'log_ssp_revision' => $change['ssp_revision'],
                                ]
                            );
                        }
                    }

                    //Save or update status of submission
                    // ISPStatusModel::updateOrCreate(
                    //     [
                    //         'sts_agn_id' => $agencyID,
                    //         'sts_ssp_id' => $ssp_id,
                    //         'sts_usr_id' => auth()->user()->usr_id,
                    //     ],
                    //     [
                    //         'sts_time' => date('Y-m-d H:i:s'),
                    //         'sts_stage' =>  $sts_stat ?? 1,
                    //         'sts_remarks' => '',
                    //     ]
                    // );


                    return response()->json(['status' => 'success', 'data' => null]);
                }else{
                    return response()->json(['status' => 'invalid', 'error' => "Please contact System Administrator or update your affiliated Agency instead."]);
                }
            }
        }catch (\Exception $e) {
            // Rollback database changes
            DB::rollBack();

            return response()->json(['status' => 'failed', 'error' =>  "An error occured. ".$e->getMessage()]);
        }
    }

    //Get list of MFOs
    public function getMFOs($ssp_id)
    {
        $mfos = DB::table('tblagency_mfos')->select('mfo_desc')
                ->where('mfo_ssp_id', $ssp_id)
                ->orderBy('mfo_desc', 'ASC')
                ->get();
        return response()->json($mfos);
    }

    //Get list of Fund Sources
    public function getFundSources()
    {
        $funds = LibraryFundingSource::orderBy('fnd_id', 'ASC')->get();
        return response()->json($funds);
    }

    //Delete Records
    public function deleteStratConcern($id, $type, UserLogsController $log){
        try{
            if($type == 'budget'){
                CurrentAnnualIctBudgetModel ::where('fnd_time', $id)->delete();
                $action = 'ICT Budget';
            }else if($type == 'ict_use'){
                DB::table('tblagency_mfo_concerns')->where('con_id', $id)->delete();
                $action = 'Strategic concern for ICT Use';
            }else{
                DB::table('tblagency_mfos')->where('mfo_id', $id)->delete();
                $action = 'Strategic MFO';
            }

            //Save Delete Logs
            AuditTrailLogsModel::create(
                [
                    'log_usr_id' => auth()->user()->usr_id,
                    'log_action' => 'Deleted ' . $action . ' with ID number: ' . $id,
                    'log_module' => 'Strategic Plan / Organization Structure',
                    'log_mod_id' => $id,
                    'log_date' => now()
                ]
            );

            //Delete update entry
            AuditTrailLogsModel::where('log_mod_id', $id)->where('log_usr_id', auth()->user()->usr_id)->where('log_action', 'Updated Amount')->delete();

            return response()->json(['status' => 'success', 'data' => null]);
        }catch (\Exception $e) {
            // Rollback database changes
            DB::rollBack();

            return response()->json(['status' => 'failed', 'error' =>  "An error occured. ".$e->getMessage()]);
        }
    }

    //Auto save as draft per field
    public function saveAsDraftOrgStructure (Request $request){
        $agencyID = $request->agencyID > 0 ? $request->agencyID : auth()->user()->usr_agn_id;
        $module = $request->module;
        $field = $request->field;
        $startYear = $request->startYear;
        $endYear = $request->endYear;
        $sspID = $request->sspID;


        // get issp
        $get_issp = HumanResourceModel::orderBy('ssp_date', 'DESC')
        ->where('ssp_agn_id', $agencyID)
        ->whereBetween('ssp_date', [$startYear.'-01-01', $endYear.'-12-31'])
        ->select('ssp_id', 'ssp_revision')->first();

        // $sspID = $get_issp->ssp_id;
        $revNo = $get_issp->ssp_revision ?? 0;

        // check if revision no. exist then remove -curr or -done to be stored in audito trail logs
        if($revNo != 0){
            $revNo = substr($revNo, 0, -5);
        }

        // get current status for revision
        $get_status = ISPStatusModel::orderBy('sts_time', 'DESC')
        ->where('sts_agn_id', $agencyID)
        ->where('sts_ssp_id', $sspID)
        ->whereBetween('sts_time', [$startYear.'-01-01', $endYear.'-12-31'])
        ->select('sts_stage', 'sts_agn_id', 'sts_ssp_id', 'sts_usr_id', 'sts_time')->first();

        $sts_stat = $get_status ? $get_status->sts_stage : null;

        if($sts_stat == 3){
            //Save or update status of submission
            ISPStatusModel::create(
                [
                    'sts_agn_id' => $agencyID,
                    'sts_ssp_id' => $sspID,
                    'sts_usr_id' => auth()->user()->usr_id,
                    'sts_stage' => 1,
                    'sts_time' => now(),
                    'sts_remarks' => ''
                ]
            );
        }


        //check for existing SSP ID
        if($sspID > 0){
            $sspID = $sspID;
            $getAlteredData = AuditTrailLogsModel::where('log_ssp_id', $sspID)->orderBy('log_ssp_revision', 'DESC')->first();
            $existingISSPRecord = HumanResourceModel::find($sspID);

            //update versions
            if(strpos($existingISSPRecord->ssp_revision, '-curr')){
                $old_ssp_revision = substr($existingISSPRecord->ssp_revision, 0, -5);
                $new_ssp_revision = $existingISSPRecord->ssp_revision;
            }else{
                $old_ssp_revision =  $getAlteredData && $getAlteredData->log_ssp_revision > 0 ? $getAlteredData->log_ssp_revision + 1 : 1;
                $new_ssp_revision =  $old_ssp_revision + 1 . '-curr';
            }
        }else{
            //save new ssp record
            $humanResource = HumanResourceModel::create([
                'ssp_agn_id' => $agencyID,
                'ssp_date' => $startYear == date('Y') ? date('Y-m-d') : $startYear . '-01-01',
                'ssp_prmnt_male' => 0,
                'ssp_prmnt_female' => 0,
                'ssp_cos_male' => 0,
                'ssp_cos_female' => 0,
                'ssp_nprmnt_male' => 0,
                'ssp_nprmnt_female' => 0,
            ]);
            $sspID = $humanResource->ssp_id;
            ResourceOrganizationalStructure::create([
                'ssp_id' => $sspID,
                'ssp_ict_situation' => '',
                'ssp_isdiagram' => '',
                'ssp_ntwrklayout' => '',
                'ssp_ict_orgchart' => '',
                'ssp_ict_orgplcmnt' => '',
            ]);
        }

        //Check latest status if ISSP
        $check_status = new AgencyProfileController();
        $getLastStatus = $check_status->cnt_status($sspID);

        //Update the record from the database based on teh field given
        if($module == "org_structure"){

            $fieldMappingsForAudit = [
                'male_filled_up' => 'No. of Filled-Up Actual Plantilla Positions - Male',
                'female_filled_up' => 'No. of Filled-Up Actual Plantilla Positions - Female',
                'male_contractual' => 'Filled-Up Plantilla Positions - Male',
                'female_contractual' => 'Filled-Up Plantilla Positions - Female',
                'male_non_permanent' => 'Contractual - Male',
                'female_non_permanent' => 'Contractual - Female',
                'present_ict_situation' => 'Present ICT Situtation'
            ];

            $mod_field = $fieldMappingsForAudit[$field] ?? $field;

            $fieldMappings = [
                "male_filled_up" => "ssp_prmnt_male",
                "female_filled_up" => "ssp_prmnt_female",
                "male_contractual" => "ssp_cos_male",
                "female_contractual" => "ssp_cos_female",
                "male_non_permanent" => "ssp_nprmnt_male",
                "female_non_permanent" => "ssp_nprmnt_female",
                "present_ict_situation" => "ssp_ict_situation",
            ];

            $table_field = $fieldMappings[$field] ?? $field;
            $updatedValue = $request->updatedValue;
            $newValues = [
                $table_field => $updatedValue,
            ];

            // Perform the update if a valid field is found
            if($field == 'present_ict_situation'){
                //save revisions if the ISSP is for revision
                $existingRecord = ResourceOrganizationalStructure::select($table_field)->where('ssp_id', $sspID)->first();
                $oldValue = ResourceOrganizationalStructure::where('ssp_id', $agencyID)->first()->$table_field;
                ResourceOrganizationalStructure::where('ssp_id', $sspID)
                    ->update([
                        $table_field => $updatedValue
                ]);
                $autosave_field = 'autosave_msg_pis';
                $module_name = "Strategic Plan / Organizational Structure / Present ICT Situation";
            }else {
                //save revisions if the ISSP is for revision
                $existingRecord = HumanResourceModel::select($table_field)->where('ssp_id', $sspID)->first();
                $oldValue = HumanResourceModel::where('ssp_id', $agencyID)->first()->$table_field;
                HumanResourceModel::where('ssp_id', $sspID)
                    ->update([
                        $table_field => $updatedValue
                ]);
                $autosave_field = 'autosave_msg_hr';
                $module_name = "Strategic Plan / Organizational Structure / Human Resources";
            }

            if($oldValue != $updatedValue){

                $auditTrail = AuditTrailLogsModel::select('log_old_value')->where('log_mod_field', $table_field)
                ->where('log_ssp_revision', $revNo)
                ->where('log_usr_id', auth()->user()->usr_id)
                ->where('log_ssp_id', $sspID)->first();

                if($auditTrail){
                    // update new value only if old value is not empty
                    if($auditTrail->log_old_value){
                        // update trail log
                        AuditTrailLogsModel::where([
                            'log_usr_id' => auth()->user()->usr_id,
                            'log_ssp_id' => $sspID,
                            'log_ssp_revision' => $revNo,
                            'log_mod_field' => $table_field,
                        ])->update([
                            'log_new_value' => $updatedValue,
                            // 'log_old_value' => $oldValue,
                        ]);
                    }else{
                        // update trail log and set old value only if old value is empty
                        AuditTrailLogsModel::where([
                            'log_usr_id' => auth()->user()->usr_id,
                            'log_ssp_id' => $sspID,
                            'log_ssp_revision' => $revNo,
                            'log_mod_field' => $table_field,
                        ])->update([
                            'log_new_value' => $updatedValue,
                            'log_old_value' => $oldValue,
                        ]);
                    }
                }else{
                    // insert trail log
                    AuditTrailLogsModel::create(
                        [
                            'log_usr_id' => auth()->user()->usr_id,
                            'log_ssp_id' =>  $sspID,
                            'log_action' => 'Updated ' . $mod_field,
                            'log_module' => $module_name,
                            'log_mod_field' => $table_field,
                            'log_new_value' => $updatedValue,
                            'log_ssp_revision' => $revNo ?? '',
                        ]
                    );

                }
            }

            // if($getLastStatus === 3){
            //     //update the revision status of ISSP
            //     $existingISSPRecord->ssp_revision = $new_ssp_revision ? $new_ssp_revision : null;
            //     $existingISSPRecord->save();
            //     // Array to hold altered data
            //     $previousRecord = $existingRecord ? $existingRecord->toArray() : [];

            //     // Compare existing values with new values
            //     foreach ($newValues as $column => $newValue) {
            //         $newValueInt = is_numeric($newValue) ? intval($newValue) : $newValue;
            //         $oldValue = is_numeric($previousRecord[$column]) ? intval($previousRecord[$column]) : $previousRecord[$column];
            //         if ($previousRecord[$column] != null && $oldValue !== $newValueInt) {
            //             if($field == 'present_ict_situation'){
            //                 // Determine the altered portion: the difference between new and old value
            //                 // Initialize the added and removed portions
            //                 $addedPortion = '';
            //                 $removedPortion = '';

            //                 // If both values are strings, find the added and removed portions
            //                 if (is_string($newValueInt) && is_string($oldValue)) {
            //                     $addedPortion = $this->getAddedPortion($oldValue, $newValueInt);
            //                     $removedPortion = $this->getStringDifference($oldValue, $newValueInt);
            //                 }
            //                 // If values are numeric, no added or removed portion, just capture the new value
            //                 else if (is_numeric($newValueInt) && is_numeric($oldValue)) {
            //                     $addedPortion = $newValueInt;
            //                     $removedPortion = ""; // No removed portion for numeric values
            //                 }
            //                 // Store the previous
            //                 $newValueInt = $addedPortion;
            //                 $oldValue = $removedPortion;
            //             }
            //             // Store the previous
            //             AuditTrailLogsModel::create(
            //                 [
            //                     'log_usr_id' => auth()->user()->usr_id,
            //                     'log_ssp_id' => $sspID,
            //                     'log_action' => 'Update',
            //                     'log_module' => $module_name,
            //                     'log_mod_field' => $column,
            //                     'log_new_value' => $newValueInt,
            //                     'log_old_value' => $oldValue,
            //                     'log_ssp_revision' => $old_ssp_revision,
            //                 ]
            //             );
            //         }
            //     }
            // }
        }else{
            //Array to hold altered data
            $alteredData = [];
            foreach ($request->budget as $ict_budget) {
                if (isset($ict_budget['budget_src_fund']) && isset($ict_budget['budget_amount'])) {

                    $cnt_fnd = DB::table('tblagency_fund_sources')->where('fnd_ssp_id', $sspID)->where('fnd_time', $ict_budget['budget_fnd_time'])->first();

                    if($cnt_fnd){
                        $new_fnd_source = $ict_budget['budget_src_fund'];
                        $fnd_time = $ict_budget['budget_fnd_time'];
                        $new_fnd_amount = str_replace(',', '', $ict_budget['budget_amount']);

                        // Find the corresponding record in the existing data based on dst_year and dst_ict_id
                        $matchingOldFnd = null;
                        $cnt_records = DB::table('tblagency_fund_sources')->where('fnd_ssp_id', $sspID)->get();
                        //$existingDistributions = EquipmentDistributionModel::where('dst_ict_id', $request->rr_id)->get();
                        foreach ($cnt_records as $oldData) {
                            if (isset($oldData->fnd_source) && isset($oldData->fnd_time) && isset($oldData->fnd_amount)
                                && $oldData->fnd_time == $fnd_time) {
                                $matchingOldFnd = $oldData;
                                break;
                            }
                        }
                        // If a matching old ict budget exists, compare the fund source and amount
                        if ($matchingOldFnd) {
                            $oldFndSource = $matchingOldFnd->fnd_source; // old fund source from existing distribution
                            $fund_source_old = LibraryFundingSource::find($oldFndSource);
                            $fund_source_new = LibraryFundingSource::find($new_fnd_source);
                            $oldAmount = $matchingOldFnd->fnd_amount; // old amount from existing distribution
                            $oldTime = $matchingOldFnd->fnd_time; // old amount from existing distribution

                            // If data are different, log the change
                            if ($oldFndSource != $new_fnd_source) {
                                $alteredData[] = [
                                    'ssp_id' => $sspID,
                                    'action' => 'Updated Source of Funds',
                                    'module' => 'Strategic Plan / Organizational Structure / ICT Budget',
                                    // 'mod_field' => 'Funding Source',
                                    'mod_field' => 'fnd_source',
                                    'mod_id' => $oldTime,
                                    'old_value' => $fund_source_old,
                                    'new_value' => $fund_source_new,
                                ];

                                $log_mod_id = $oldTime;
                            }

                            // If data are different, log the change
                            if ($oldAmount != $new_fnd_amount) {
                                $alteredData[] = [
                                    'ssp_id' => $sspID,
                                    'action' => 'Updated Amount',
                                    'module' => 'Strategic Plan / Organizational Structure / ICT Budget',
                                    // 'mod_field' => 'Funding Amount',
                                    'mod_field' => 'fnd_amount',
                                    'mod_id' => $oldTime,
                                    'old_value' => number_format($oldAmount, 2, '.', ','),
                                    'new_value' => number_format($new_fnd_amount, 2, '.', ','),
                                    // 'old_value' => "₱" . number_format($oldAmount, 2, '.', ','),
                                    // 'new_value' => "₱" . number_format($new_fnd_amount, 2, '.', ','),
                                ];


                                $log_mod_id = $oldTime;

                            }
                        }
                        CurrentAnnualIctBudgetModel ::where('fnd_ssp_id', $sspID)->where('fnd_time', $ict_budget['budget_fnd_time'])
                            ->update([
                                'fnd_source' => $ict_budget['budget_src_fund'],
                                'fnd_amount' =>  str_replace(',', '', $ict_budget['budget_amount'] ?? 0),
                            ]);
                    }else{
                        CurrentAnnualIctBudgetModel ::create([
                            'fnd_ssp_id' => $sspID,
                            'fnd_time' => date('Y-m-d H:i:s.') . sprintf('%03d', (int)((microtime(true) - floor(microtime(true))) * 1000)),
                            'fnd_source' => $ict_budget['budget_src_fund'],
                            'fnd_amount' =>  str_replace(',', '', $ict_budget['budget_amount'] ?? 0),
                        ]);
                        $fund_source = LibraryFundingSource::find($ict_budget['budget_src_fund']);
                        //Save New Added Logs
                        AuditTrailLogsModel::create(
                            [
                                'log_usr_id' => auth()->user()->usr_id,
                                'log_ssp_id' =>  $sspID,
                                'log_action' => 'Added Fund Source:<b>' . $fund_source->fnd_name . '(' . $fund_source->fnd_code . ')</b>, amounting to: <b>₱' . $ict_budget['budget_amount'].'</b>',
                                'log_module' => 'Strategic Plan / Organizational Structure / ICT Budget',
                                'log_mod_id' => $fund_source->fnd_datetime,
                                'log_ssp_revision' => $revNo,
                            ]
                        );
                    }
                }
            }
            // If there are changes, save them to another table
            if(!empty($alteredData)) {
                foreach ($alteredData as $change) {
                    $auditTrail = AuditTrailLogsModel::select('log_old_value')->where('log_mod_id', $log_mod_id)
                    ->where('log_ssp_revision', $revNo)
                    ->where('log_usr_id', auth()->user()->usr_id)
                    ->where('log_ssp_id', $sspID)->first();

                    if($auditTrail){
                        // update new value only if old value is not empty
                        if($auditTrail->log_old_value){
                            // update trail log
                            AuditTrailLogsModel::where([
                                'log_usr_id' => auth()->user()->usr_id,
                                'log_ssp_id' => $sspID,
                                'log_ssp_revision' => $revNo,
                                'log_mod_field' => $change['mod_field'],
                                'log_mod_id' => $change['mod_id'],
                            ])->update([
                                'log_new_value' => $change['new_value'],
                                // 'log_old_value' => $oldValue,
                            ]);
                        }else{
                            // update trail log and set old value only if old value is empty
                            AuditTrailLogsModel::where([
                                'log_usr_id' => auth()->user()->usr_id,
                                'log_ssp_id' => $sspID,
                                'log_ssp_revision' => $revNo,
                                'log_mod_field' => $change['mod_field'],
                                'log_mod_id' => $change['mod_id'],
                            ])->update([
                                'log_new_value' => $change['new_value'],
                                'log_old_value' => $change['old_value'],
                            ]);
                        }
                    }else{
                        // insert trail log
                        AuditTrailLogsModel::create(
                            [
                                'log_usr_id' => auth()->user()->usr_id,
                                'log_ssp_id' =>  $sspID,
                                'log_action' => $change['action'],
                                'log_module' => $change['module'],
                                'log_mod_field' => $change['mod_field'],
                                'log_mod_id' => $change['mod_id'],
                                'log_new_value' => $change['new_value'],
                                'log_ssp_revision' => $revNo,
                            ]
                        );

                    }
                }
            }

            $autosave_field = 'autosave_msg_budget';
        }

        $updatedField = [
            $autosave_field => "Successfully saved as draft as of: " . Carbon::now()->format('M d, Y | h:i A'),
        ];

        return response()->json(['updatedField' => $updatedField, 'sspID' => $sspID]);
    }
}
