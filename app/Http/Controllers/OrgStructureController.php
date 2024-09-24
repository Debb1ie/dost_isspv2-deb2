<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use App\Models\AgencyProfileModel;
use App\Models\CurrentAnnualICTBudgetModel;
use App\Models\HumanResourceModel;
use App\Models\ResourceOrganizationalStructure;
use App\Models\LibraryFundingSource;
use App\Models\ISPStatusModel;
use Carbon\Carbon;
use App\Rules\UniqueBudgetSrcFund;
use App\Http\Controllers\AgencyProfileController;
use App\Http\Controllers\UserLogsController;

class OrgStructureController extends Controller
{
    //Get ORganizational Structure data of agency based on selected year/s
    public function getOrgStructure($start, $end, $agencyID){
        try {
            $agencyID = $agencyID > 0 ? $agencyID : auth()->user()->usr_agn_id;
            // Base query
            $latestRecord_isp = DB::table('tblissps AS isp')
            ->select('agn.agn_name', 'isp.*', 'diagram.*')
            ->join('tbldost_agencies AS agn', 'agn.agn_id', '=', 'isp.ssp_agn_id')
            ->join('tblissp_diagrams AS diagram', 'isp.ssp_id', '=', 'diagram.ssp_id')
            ->where('isp.ssp_agn_id', $agencyID);

            // Try to get the latest record within the date range
            $latestRecord = $latestRecord_isp->whereBetween('isp.ssp_date', [$start . '-01-01', $end . '-12-31'])
                                            ->orderBy('isp.ssp_date', 'DESC')
                                            ->first();

            // If no record is found, get the latest record before the range
            if (!$latestRecord) {
                $latestRecord =  DB::table('tblissps AS isp')
                    ->select('agn.agn_name', 'isp.*', 'diagram.*')
                    ->join('tbldost_agencies AS agn', 'agn.agn_id', '=', 'isp.ssp_agn_id')
                    ->join('tblissp_diagrams AS diagram', 'isp.ssp_id', '=', 'diagram.ssp_id')
                    ->where('isp.ssp_agn_id', $agencyID)
                    ->where('isp.ssp_date', '<', $start . '-01-01') // Ensure date is before the start
                    ->orderBy('isp.ssp_date', 'DESC')
                    ->first();   
            }
            
            $latest_entry = null;
            if($latestRecord && (is_null($latestRecord->ssp_isdiagram) || $latestRecord->ssp_isdiagram == "") && (is_null($latestRecord->ssp_ntwrklayout) || $latestRecord->ssp_ntwrklayout == "")) {
                $get_strat_diagrams = DB::table('tblissps AS isp')
                    ->select('diagram.ssp_isdiagram', 'diagram.ssp_ntwrklayout')
                    ->join('tblissp_diagrams AS diagram', 'isp.ssp_id', '=', 'diagram.ssp_id')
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
            $get_agn_name = AgencyProfileModel::select('agn_name')->where('agn_id', $agencyID)->first(); 
            $agnName = $get_agn_name ? $get_agn_name->agn_name : null;

            // Merge agency name with latest record data
            $latestRecordData = $latestRecord ? (array) $latestRecord : [];
            $latestRecordData['agn_name'] = $agnName;

            $check_status = new AgencyProfileController();
            $ssp_rec = DB::table('tblissps')->select('ssp_id')->where('ssp_agn_id', $agencyID)->whereBetween('ssp_date', [$start . '-01-01', $end . '-12-31'])->orderBy('ssp_date', 'DESC')->first();
            $latestRecordData = (!$ssp_rec && auth()->user()->usr_level != 3) || ($ssp_rec && $check_status->check_access($check_status->cnt_status($ssp_rec->ssp_id))) ? [] : $latestRecordData;
            return response()->json($latestRecordData);
        } catch (\Exception $e) {
            // Display the error message
            return $e->getMessage();
        }
    }

    public function getStrategicConcerns(Request $request, $id)
    {
        $page = $request->input('page', 1); 
        $perPage = $request->input('per_page', 100); 
        $orderByColumn = $request->input('column', 'ofc_code'); 
        $orderDirection = $request->input('direction', 'ASC'); 
        $searchString = $request->input('search', ''); 
    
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
                'con.con_desc',
                'use.use_desc'
            );
    
        if (!empty($searchString)) {
            $query->where(function($q) use ($searchString) {
                $q->where('mfo.mfo_desc', 'LIKE', "%{$searchString}%")
                  ->orWhere('ops.ops_desc', 'LIKE', "%{$searchString}%")
                  ->orWhere('con.con_desc', 'LIKE', "%{$searchString}%")
                  ->orWhere('use.use_desc', 'LIKE', "%{$searchString}%");
            });
        }
        $query->where('mfo.mfo_ssp_id', $id);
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
                $useDescs = [];
                foreach ($opsItems as $item) {
                    $conDescs[] = $item['con_desc'] ?? ''; // Ensure 'con_desc' exists
                    $useDescs[] = $item['use_desc'] ?? ''; // Ensure 'use_desc' exists
                }
                $combinedConDesc = implode('|', array_unique($conDescs));
                $combinedUseDesc = implode('|', array_unique($useDescs));
    
                $tableData[] = [
                    'mfo_id' => $opsItems[0]['mfo_id'],
                    'ops_id' => $opsItems[0]['ops_id'],
                    'mfo_desc' => $mfoDesc,
                    'ops_desc' => $opsDesc,
                    'con_desc' => $combinedConDesc,
                    'use_desc' => $combinedUseDesc,
                ];
            }
        }

        $tableData = $id > 0 ? $tableData : [];
        
        // Return the table data along with pagination info
        return $tableData;
    }

    //get ICT Budget
    public function getICTBudget($id){
        $get_funds = CurrentAnnualICTBudgetModel::where('fnd_ssp_id', $id)->get();
        $agn_id = DB::table('tblissps')->select('ssp_agn_id')->where('ssp_id', $id)->first();
        if($id > 0){
            $check_status = new AgencyProfileController();
            $get_funds = (!$agn_id && auth()->user()->usr_level != 3) || ($agn_id && $check_status->check_access($check_status->cnt_status($id))) ? [] : $get_funds;
        }
        
        return response()->json($get_funds);
    }

    //get ICT Uses
    public function getICTUses($id){
        $get_ict_use = DB::table('tblagency_mfo_concerns AS con')
            ->join('tblagency_mfo_ict_uses AS use', 'use.use_con_id', '=', 'con.con_id')
            ->where('con.con_ops_id', $id)->get();
        return response()->json($get_ict_use);
    }

    // Saving organizational structure
    public function saveOrgStructure(Request $request, UserLogsController $log)
    {
        try {   
            $messages = [
                'required' => 'This field is required.',
                // 'unique_budget_src_fund' => 'This Funding source is already selected.',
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
                // 'budget.*.budget_src_fund' => ['required', new UniqueBudgetSrcFund],
                'budget.*.budget_src_fund' => 'required',
                'budget.*.budget_amount' => 'required',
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
                    $sspYear = $data['ssp_startYear'];
                    // Prepare the query to find the record
                    $query = HumanResourceModel::where('ssp_id', $sspID)
                    ->where('ssp_agn_id', $agencyID)
                    ->where('ssp_date', 'LIKE', "%{$sspYear}%");

                    // Find the record
                    $existingRecord = $query->first();

                    // Determine the date value
                    $sspDate = $existingRecord &&  $sspYear == date('Y')
                    ? date('Y-m-d') : $sspYear . '-01-01';

                    // Update or create the record
                    if ($existingRecord) {
                        $existingRecord->update([
                            'ssp_date' => $sspDate,
                            'ssp_prmnt_male' => $data['male_filled_up'] ?? 0,
                            'ssp_prmnt_female' => $data['female_filled_up'] ?? 0,
                            'ssp_cos_male' => $data['male_contractual'] ?? 0,
                            'ssp_cos_female' => $data['female_contractual'] ?? 0,
                            'ssp_nprmnt_male' => $data['male_non_permanent'] ?? 0,
                            'ssp_nprmnt_female' => $data['female_non_permanent'] ?? 0,
                            'ssp_ict_situation' => $data['present_ict_situation'] ?? 0,
                        ]);
                        $humanResource = $existingRecord;
                        $action = 'Updated Existing';
                    } else {
                        $humanResource = HumanResourceModel::create([
                            'ssp_agn_id' => $agencyID,
                            'ssp_date' => $sspDate,
                            'ssp_prmnt_male' => $data['male_filled_up'] ?? 0,
                            'ssp_prmnt_female' => $data['female_filled_up'] ?? 0,
                            'ssp_cos_male' => $data['male_contractual'] ?? 0,
                            'ssp_cos_female' => $data['female_contractual'] ?? 0,
                            'ssp_nprmnt_male' => $data['male_non_permanent'] ?? 0,
                            'ssp_nprmnt_female' => $data['female_non_permanent'] ?? 0,
                            'ssp_ict_situation' => $data['present_ict_situation'] ?? 0,
                        ]);
                        $action = 'Added New';
                        //Save MFOs based from previous issp
                        $record_mfo = DB::table('tblagency_mfos')->where('mfo_ssp_id', $sspID);
                        if($record_mfo->count() > 0){
                            foreach ($record_mfo->get() as $mfo) {
                                //Create a new instance for each mfo object
                                $newMFO = DB::table('tblagency_mfos')->insertGetId([
                                    'mfo_ssp_id' => $humanResource->ssp_id,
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
                    $ssp_id = $humanResource->ssp_id; 
                    //Save Logs
                    $log->save_logs($action . ' Organizational Structure Record of ISSP Id: ' . $ssp_id);
                    //Save or update ICT Present situation
                    if($this->cnt_record('tblissp_diagrams', 'ssp_id', $ssp_id) > 0){
                        ResourceOrganizationalStructure::where('ssp_id', $ssp_id)
                        ->update([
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

                    // Save/update budget data
                    foreach ($request->budget as $ict_budget) {
                        //print_r($ict_budget['budget_amount']);
                        $cnt_fnd = DB::table('tblagency_fund_sources')->where('fnd_ssp_id', $ssp_id)->where('fnd_time', $ict_budget['budget_fnd_time'])->count();
                        if($cnt_fnd > 0){
                            CurrentAnnualICTBudgetModel::where('fnd_ssp_id', $ssp_id)->where('fnd_time', $ict_budget['budget_fnd_time'])
                            ->update([
                                'fnd_source' => $ict_budget['budget_src_fund'],
                                'fnd_amount' =>  str_replace(',', '', $ict_budget['budget_amount']),
                            ]);
                        }else{
                            CurrentAnnualICTBudgetModel::create([
                                'fnd_ssp_id' => $ssp_id,
                                'fnd_time' => date('Y-m-d H:i:s.') . sprintf('%03d', (int)((microtime(true) - floor(microtime(true))) * 1000)),
                                'fnd_source' => $ict_budget['budget_src_fund'],
                                'fnd_amount' =>  str_replace(',', '', $ict_budget['budget_amount']),
                            ]);
                        }
                    }
                    //Set status ID
                    $lastStatus = ISPStatusModel::orderBy('sts_time', 'DESC')->where('sts_agn_id', $agencyID)->first();
                    $sts_stat = $lastStatus && $lastStatus->sts_stage != null ? $lastStatus->sts_stage : 1;
                    //Save or update status of submission
                    ISPStatusModel::create(
                        [
                            'sts_agn_id' => $agencyID,
                            'sts_ssp_id' => $ssp_id,
                            'sts_time' => date('Y-m-d H:i:s'),
                            'sts_stage' =>  $sts_stat,
                            'sts_remarks' => '',
                            'sts_usr_id' => auth()->user()->usr_id,
                        ]
                    );
                    return response()->json(['status' => 'success', 'data' => null]);
                }else{
                    return response()->json(['status' => 'invalid', 'error' => "Please contact System Administrator or update your affiliated Agency instead."]);
                }   
            } 
        }catch (Exception $e) {
            // Rollback database changes
            DB::rollBack();
            
            return response()->json(['status' => 'failed', 'error' =>  "An error occured. ".$e->getMessage()]);
        }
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
                        $record_hr = HumanResourceModel::where('ssp_agn_id', $agencyID)->where('ssp_date', 'LIKE', "%{$sspYear}%")->count();
                        if($record_hr == 0){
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
                            $record_budget = CurrentAnnualICTBudgetModel::where('fnd_ssp_id', $data['ssp_id'])->get();
                            foreach ($record_budget as $budget) {
                                $newBudget = CurrentAnnualICTBudgetModel::create([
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
                    //Save / update MFO
                    $mfo_id = $data['mfo_id'];//must be actual ID
                    //Save / Update MFO Operations
                    if($mfo_id > 0){
                        $mfo = DB::table('tblagency_mfos')
                        ->where('mfo_id', $mfo_id) 
                        ->update(
                        [
                            'mfo_ssp_id' => $ssp_id,
                            'mfo_desc' => $data['major_final_output']
                        ]);
                        $newOrUpdatedMfoId = $mfo_id;
                        $action = 'Updated existing MFO';
                    }else{
                        $newOrUpdatedMfoId = DB::table('tblagency_mfos')->insertGetId(
                            [
                                'mfo_ssp_id' => $ssp_id,
                                'mfo_desc' => $data['major_final_output']
                            ]
                        );
                        $action = 'Addew new MFO';
                    }
                    //Save Logs
                    $log->save_logs($action . ' entry to: ' . $data['major_final_output']);
                    //Save / Update MFO Operations
                    $mfo_ops_id = $data['ops_id'];;//must be actual ID
                    if($mfo_ops_id > 0){
                        $mfo_ops = DB::table('tblagency_mfo_operations')
                        ->where('ops_id', $mfo_ops_id) 
                        ->update(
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
                    foreach ($request->ict_use as $ict_item) {
                        //Save/ Update MFO intended use of ICT
                        $mfo_con_id = $ict_item['con_id'];//must be actual ID
                        if($mfo_con_id > 0){
                            $mfo_con = DB::table('tblagency_mfo_concerns')
                            ->where('con_id', $mfo_con_id) 
                            ->update(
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
                    }
                    //Set status ID
                    $lastStatus = ISPStatusModel::orderBy('sts_time', 'DESC')->where('sts_agn_id', $agencyID)->first();
                    $sts_stat = $lastStatus && $lastStatus->sts_stage != null ? $lastStatus->sts_stage : 1;
                    //Save or update status of submission
                    ISPStatusModel::create(
                        [
                            'sts_agn_id' => $agencyID,
                            'sts_ssp_id' => $ssp_id,
                            'sts_time' => date('Y-m-d H:i:s'),
                            'sts_stage' =>  $sts_stat,
                            'sts_remarks' => '',
                            'sts_usr_id' => auth()->user()->usr_id,
                        ]
                    );
                    return response()->json(['status' => 'success', 'data' => null]);
                }else{
                    return response()->json(['status' => 'invalid', 'error' => "Please contact System Administrator or update your affiliated Agency instead."]);
                }
            }
        }catch (Exception $e) {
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
                CurrentAnnualICTBudgetModel::where('fnd_time', $id)->delete();
                $action = 'ICT Budget';
            }else if($type == 'ict_use'){
                DB::table('tblagency_mfo_concerns')->where('con_id', $id)->delete();
                $action = 'Strategic concern for ICT Use';
            }else{
                DB::table('tblagency_mfos')->where('mfo_id', $id)->delete();
                $action = 'Strategic MFO';
            }
            //Save Logs
            $log->save_logs('Deleted ' . $action . ' with ID number: ' . $id);
            return response()->json(['status' => 'success', 'data' => null]);
        }catch (Exception $e) {
            // Rollback database changes
            DB::rollBack();
            
            return response()->json(['status' => 'failed', 'error' =>  "An error occured. ".$e->getMessage()]);
        }
    }
}
