<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\AgencyProfileModel;
use App\Models\VisionMissionStatement;
use App\Models\LibraryOffices;
use App\Models\AgencyOutcomeModel;
use App\Models\ISPStatusModel;
use App\Models\AuditTrailLogsModel;
use App\Models\HumanResourceModel;
use App\Models\RevisionHistoryModel;
// use App\Http\Controllers\AgencyProfileController;
use Carbon\Carbon;

class AgencyProfileController extends Controller
{
    public function index()
    {
        return Inertia::render('AgencyProfilePage', ['agency_profile1' => [], 'agency_profile2' => []]);
    }

    public function getAgencies()
    {
        //Get list of agencies, default by status = Active
        $agn_list = AgencyProfileModel::orderBy('agn_name', 'ASC')->where('agn_isActive', 1)->get();

        return response()->json($agn_list);
    }

    /**
     * get agency id and name for default value in filter agency in side menu
     *
     * @return The JSON response containing the agency details.
     */

    public function getAgencyID()
    {
        $output = AgencyProfileModel::select('agn_id', 'agn_code', 'agn_name')->where('agn_id', auth()->user()->usr_agn_id)->get();
        return response()->json($output);
    }

    public function getAgencyIDFromAdmin($id)
    {
        $output = AgencyProfileModel::select('agn_id', 'agn_code', 'agn_name')->where('agn_id', $id);
        return response()->json($output);
    }

    public function saveAgencyProfile(Request $request)
    {
        try {
            $messages = [
                'required' => 'This field is required.',
            ];
            $validator = Validator::make($request->all(), [
                'file_org_chart' => 'required',
                'oc_no_actual_plntlla_pos' => 'required',
            ], $messages);


            if ($validator->fails()) {
                return response()->json(['status' => 'validation', 'errors' => $validator->errors()]);
            }
            // Access request data
            $data = $request->all();
            $agencyID =  $data['agencyID'] > 0 ? $data['agencyID'] : auth()->user()->usr_agn_id;
            $start = $request->verifyStartYear;
            $end = $request->verifyEndYear;

            if (auth()->user()->usr_id) {
                //Check if affiliated agency of the user is existing or not
                if (AgencyProfileModel::where('agn_id', $agencyID)->count() > 0) {
                    $timestamp = Carbon::now();
                    //Check if request is add or edit

                    //Save Agency Profile Part 1
                    $agencyProfile = AgencyProfileModel::where('agn_id', $agencyID)
                        ->update([
                            'agn_plantilla' => $data['oc_no_actual_plntlla_pos'] ?? 0,
                            'agn_regional' => $data['oc_no_reg_offices'] ?? 0,
                            'agn_provincial' => $data['oc_no_prov_offices'] ?? 0,
                            'agn_other_offices' => $data['oc_no_other_offices'] ?? 0,
                        ]);

                    //Set Org & Functional charts
                    if ($request->hasFile('file_org_chart')) {
                        $originalFile1 = $request->file('file_org_chart');
                        //$modifiedFilename1 = $originalFile1->getClientOriginalName();
                        $modifiedFilename1 = $originalFile1->getClientOriginalName();
                        $originalFile1->storeAs('public/file_uploads/', $modifiedFilename1);
                        $data['file_org_chart'] = $modifiedFilename1;
                    } else {
                        if ($data['file_org_chart'] != '') {
                            $data['file_org_chart'] = $data['file_org_chart'];
                        } else {
                            $data['file_org_chart'] = "";
                        }
                    }

                    //Save Agency Profile additional information
                    $cnt_rec = VisionMissionStatement::where('agn_id', $agencyID)->count();

                    if ($cnt_rec > 0) {
                        $visMis = VisionMissionStatement::where('agn_id', $agencyID)
                            ->update([
                                'agn_org_chart' => $data['file_org_chart'],
                            ]);
                    } else {
                        $visMis = VisionMissionStatement::create([
                            'agn_id' => $agencyID,
                            'agn_mndt_legal' => '',
                            'agn_mndt_func' => '',
                            'agn_vision' => '',
                            'agn_mission' => '',
                            'agn_func_chart' => '',
                            'agn_org_chart' => $data['file_org_chart'],
                            'agn_ict_orgchart' => '',
                        ]);
                    }

                    return response()->json(['status' => 'success', 'data' => null]);
                } else {
                    return response()->json(['status' => 'invalid', 'error' => "Please contact System Administrator or update your affiliated Agency instead."]);
                }
            }
        } catch (Exception $e) {
            // Rollback database changes
            DB::rollBack();

            return response()->json(['status' => 'failed', 'error' =>  "An error occured. " . $e->getMessage()]);
        }
    }

    public function saveVisionMission(Request $request)
    {
        try {
            $messages = [
                'required' => 'This field is required.',
            ];
            $validator = Validator::make($request->all(), [
                'agn_legal_basis' => 'required',
                'agn_functions' => 'required',
                'agn_vision' => 'required',
                'agn_mission' => 'required',
                'file_func_chart' => 'required',
            ], $messages);


            if ($validator->fails()) {
                return response()->json(['status' => 'validation', 'errors' => $validator->errors()]);
            }
            // Access request data
            $data = $request->all();
            $agencyID =  $data['agencyID'] > 0 ? $data['agencyID'] : auth()->user()->usr_agn_id;
            if (auth()->user()->usr_id) {
                //Check if affiliated agency of the user is existing or not
                if (AgencyProfileModel::where('agn_id', $agencyID)->count() > 0) {
                    if ($request->hasFile('file_func_chart')) {
                        $originalFile2 = $request->file('file_func_chart');
                        //$modifiedFilename1 = $originalFile2->getClientOriginalName();
                        $modifiedFilename2 = $originalFile2->getClientOriginalName();
                        $originalFile2->storeAs('public/file_uploads/', $modifiedFilename2);
                        $data['file_func_chart'] = $modifiedFilename2;
                    } else {
                        if ($data['file_func_chart'] != '') {
                            $data['file_func_chart'] = $data['file_func_chart'];
                        } else {
                            $data['file_func_chart'] = "";
                        }
                    }
                    //Update Agency Profile additional information
                    $cnt_rec = VisionMissionStatement::where('agn_id', $agencyID)->count();

                    if ($cnt_rec > 0) {
                        $visMis = VisionMissionStatement::where('agn_id', $agencyID)
                            ->update([
                                'agn_mndt_legal' => $data['agn_legal_basis'],
                                'agn_mndt_func' => $data['agn_functions'],
                                'agn_vision' => $data['agn_vision'],
                                'agn_mission' => $data['agn_mission'],
                                'agn_func_chart' => $data['file_func_chart'],
                            ]);
                    } else {
                        $visMis = VisionMissionStatement::create([
                            'agn_id' => $agencyID,
                            'agn_mndt_legal' => $data['agn_legal_basis'],
                            'agn_mndt_func' => $data['agn_functions'],
                            'agn_vision' => $data['agn_vision'],
                            'agn_mission' => $data['agn_mission'],
                            'agn_func_chart' => $data['file_func_chart'],
                            'agn_org_chart' => '',
                            'agn_ict_orgchart' => '',
                        ]);
                    }

                    return response()->json(['status' => 'success', 'data' => null]);
                } else {
                    return response()->json(['status' => 'invalid', 'error' => "Please contact System Administrator or update your affiliated Agency instead."]);
                }
            }
        } catch (Exception $e) {
            // Rollback database changes
            DB::rollBack();

            return response()->json(['status' => 'failed', 'error' =>  "An error occured. " . $e->getMessage()]);
        }
    }

    // Save org Outcome
    public function saveOrgOutcome(Request $request)
{
    try {
        $validator = Validator::make($request->all(), [
            'outcome_title' => 'required',
            'outcome_body' => 'required',
        ], [
            'required' => 'This field is required.',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => 'validation', 'errors' => $validator->errors()]);
        }

        $agencyID = $request->agencyID > 0 ? $request->agencyID : auth()->user()->usr_agn_id;

        $outcome = AgencyOutcomeModel::create([
            'agn_id' => $agencyID,
            'outcome_title' => $request->outcome_title,
            'outcome_body' => $request->outcome_body,
        ]);

        return response()->json(['status' => 'success', 'data' => $outcome]);
    
    } catch (\Exception $e) {
        return response()->json(['status' => 'failed', 'error' => 'An error occurred. ' . $e->getMessage()]);
    }
}


    // Save org Outcome
    public function saveOrgOutcome(Request $request)
{
    try {
        $validator = Validator::make($request->all(), [
            'outcome_title' => 'required',
            'outcome_body' => 'required',
        ], [
            'required' => 'This field is required.',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => 'validation', 'errors' => $validator->errors()]);
        }

        $agencyID = $request->agencyID > 0 ? $request->agencyID : auth()->user()->usr_agn_id;

        $outcome = AgencyOutcomeModel::create([
            'agn_id' => $agencyID,
            'outcome_title' => $request->outcome_title,
            'outcome_body' => $request->outcome_body,
        ]);

        return response()->json(['status' => 'success', 'data' => $outcome]);
    
    } catch (\Exception $e) {
        return response()->json(['status' => 'failed', 'error' => 'An error occurred. ' . $e->getMessage()]);
    }
}


    public function getAgencyProfile($start, $end, $agencyID)
    {
        $agencyID = $agencyID > 0 ? $agencyID : auth()->user()->usr_agn_id;
        $ssp_rec = DB::table('tblissps')->select('ssp_id')->where('ssp_agn_id', $agencyID)->whereBetween('ssp_date', [$start . '-01-01', $end . '-12-31'])->orderBy('ssp_date', 'DESC')->first();
        //get agency details
        $get_data = DB::table('tbldost_agencies AS agn')->leftJoin('tbldost_agency_profiles AS pfl', 'agn.agn_id', '=', 'pfl.agn_id')
            ->where('agn.agn_id', $agencyID)
            ->first();
        //check user validation to view
        if (auth()->user()->usr_level != 2 && auth()->user()->usr_level != 3) {
            if (!$ssp_rec || ($ssp_rec && $this->check_access($this->cnt_status($ssp_rec->ssp_id)))) {
                $get_data->agn_org_chart = "";
                $get_data->agn_other_offices = 0;
                $get_data->agn_plantilla = 0;
                $get_data->agn_provincial = 0;
                $get_data->agn_regional = 0;
            }
        }
        //get agency focal persons
        $get_focals = User::orderBy('usr_id', 'ASC')->where('usr_agn_id', $agencyID)->where('usr_level', 3)->get();
        return response()->json(['agency_data' => $get_data, 'agency_focal_persons' => $get_focals]);
    }

    public function getOrgOutcomes(Request $request)
{
    try {
        $agencyID = $request->agencyID > 0 ? $request->agencyID : auth()->user()->usr_agn_id;

        $outcomes = AgencyOutcomeModel::where('agn_id', $agencyID)
            ->select('outcome_title', 'outcome_body') // assuming you have office_id
            ->get();

        // Fetching office names
        $offices = LibraryOffices::where('ofc_agn_id', $agencyID)
            ->select('ofc_id', 'ofc_name')
            ->get()
            ->keyBy('ofc_id'); // key the offices by their id for easier merging

        // Merging office names with outcomes
        $outcomesWithOffice = $outcomes->map(function ($outcome) use ($offices) {
            $office = $offices->get($outcome->ofc_id); // get office by its id
            $outcome->ofc_name = $office ? $office->ofc_name : '—'; // Add office name to outcome
            return $outcome;
        });

        return response()->json(['status' => 'success', 'data' => $outcomesWithOffice]);

    } catch (\Exception $e) {
        return response()->json(['status' => 'failed', 'error' => 'An error occurred. ' . $e->getMessage()]);
    }
}


public function updateAgencyOutcome(Request $request, $outcome_id)
{
    try {
        $validator = Validator::make($request->all(), [
            'outcome_title' => 'required|string',
            'outcome_body' => 'required|string',
        ], [
            'required' => 'This field is required.',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => 'validation', 'errors' => $validator->errors()]);
        }

        $outcome = AgencyOutcomeModel::find($outcome_id);

        if (!$outcome) {
            return response()->json(['status' => 'not_found', 'error' => 'Outcome not found.']);
        }

        $outcome->update([
            'outcome_title' => $request->outcome_title,
            'outcome_body' => $request->outcome_body,
        ]);

        return response()->json(['status' => 'success', 'data' => $outcome]);

    } catch (\Exception $e) {
        return response()->json(['status' => 'failed', 'error' => 'An error occurred. ' . $e->getMessage()]);
    }
}

public function fetchOfficeName(Request $request)
{
    try {
        $agencyID = $request->agencyID > 0 ? $request->agencyID : auth()->user()->usr_agn_id;

        $offices = LibraryOffices::where('ofc_agn_id', $agencyID)
            ->select('ofc_id', 'ofc_name')
            ->get();

        return response()->json([
            'status' => 'success',
            'data' => $offices
        ]);

    } catch (\Exception $e) {
        return response()->json([
            'status' => 'failed',
            'error' => 'An error occurred. ' . $e->getMessage()
        ]);
    }
}


    public function getOrgOutcomes(Request $request)
{
    try {
        $agencyID = $request->agencyID > 0 ? $request->agencyID : auth()->user()->usr_agn_id;

        $outcomes = AgencyOutcomeModel::where('agn_id', $agencyID)
            ->select('outcome_title', 'outcome_body') // assuming you have office_id
            ->get();

        // Fetching office names
        $offices = LibraryOffices::where('ofc_agn_id', $agencyID)
            ->select('ofc_id', 'ofc_name')
            ->get()
            ->keyBy('ofc_id'); // key the offices by their id for easier merging

        // Merging office names with outcomes
        $outcomesWithOffice = $outcomes->map(function ($outcome) use ($offices) {
            $office = $offices->get($outcome->ofc_id); // get office by its id
            $outcome->ofc_name = $office ? $office->ofc_name : '—'; // Add office name to outcome
            return $outcome;
        });

        return response()->json(['status' => 'success', 'data' => $outcomesWithOffice]);

    } catch (\Exception $e) {
        return response()->json(['status' => 'failed', 'error' => 'An error occurred. ' . $e->getMessage()]);
    }
}


public function updateAgencyOutcome(Request $request, $outcome_id)
{
    try {
        $validator = Validator::make($request->all(), [
            'outcome_title' => 'required|string',
            'outcome_body' => 'required|string',
        ], [
            'required' => 'This field is required.',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => 'validation', 'errors' => $validator->errors()]);
        }

        $outcome = AgencyOutcomeModel::find($outcome_id);

        if (!$outcome) {
            return response()->json(['status' => 'not_found', 'error' => 'Outcome not found.']);
        }

        $outcome->update([
            'outcome_title' => $request->outcome_title,
            'outcome_body' => $request->outcome_body,
        ]);

        return response()->json(['status' => 'success', 'data' => $outcome]);

    } catch (\Exception $e) {
        return response()->json(['status' => 'failed', 'error' => 'An error occurred. ' . $e->getMessage()]);
    }
}

public function fetchOfficeName(Request $request)
{
    try {
        $agencyID = $request->agencyID > 0 ? $request->agencyID : auth()->user()->usr_agn_id;

        $offices = LibraryOffices::where('ofc_agn_id', $agencyID)
            ->select('ofc_id', 'ofc_name')
            ->get();

        return response()->json([
            'status' => 'success',
            'data' => $offices
        ]);

    } catch (\Exception $e) {
        return response()->json([
            'status' => 'failed',
            'error' => 'An error occurred. ' . $e->getMessage()
        ]);
    }
}


    public function getVisionMission($start, $end, $agencyID)
    {
        $agencyID = $agencyID > 0 ? $agencyID : auth()->user()->usr_agn_id;
        $ssp_rec = DB::table('tblissps')->select('ssp_id')->where('ssp_agn_id', $agencyID)->whereBetween('ssp_date', [$start . '-01-01', $end . '-12-31'])->orderBy('ssp_date', 'DESC')->first();
        $get_data = VisionMissionStatement::where('agn_id', $agencyID)->first();
        if (auth()->user()->usr_level != 2 && auth()->user()->usr_level != 3) {
            if (!$ssp_rec || ($ssp_rec && $this->check_access($this->cnt_status($ssp_rec->ssp_id)))) {
                $get_data = [];
            }
        }
        return response()->json($get_data);
    }

    public function getAgencyCode($id)
    {
        $get_agn_code = AgencyProfileModel::select('agn_code')->where('agn_id', $id)->first();
        return response()->json($get_agn_code);
    }

    //Check access level
    public static function check_access($stat)
    {
        if (auth()->user()->usr_level == 1) { //admin
            if ($stat <= 3) {
                return true;
            }
        } else if (auth()->user()->usr_level == 4) { //Office Planner
            if ($stat == 1) {
                return true;
            }
        }
        return false;
    }
    public static function cnt_status($ssp_id)
    {
        $get_record = ISPStatusModel::orderBy('sts_time', 'DESC')->where('sts_ssp_id', $ssp_id)->first();
        $sts_stage = $get_record ? $get_record->sts_stage : 1;
        return $sts_stage;
    }

    //Auto save as draft per field
    public function saveAsDraftAgency(Request $request)
    {
        $agencyID = $request->agencyID > 0 ? $request->agencyID : auth()->user()->usr_agn_id;
        $module = $request->module;
        $field = $request->field;
        $start = $request->start;
        $end = $request->end;

        // get issp
        $get_issp = HumanResourceModel::orderBy('ssp_date', 'DESC')
        ->where('ssp_agn_id', $agencyID)
        ->whereBetween('ssp_date', [$start.'-01-01', $end.'-12-31'])
        ->select('ssp_id', 'ssp_revision')->first();

        $sspID = $get_issp->ssp_id;
        $revNo = $get_issp->ssp_revision ?? 0;

        // check if revision no. exist then remove -curr or -done to be stored in audito trail logs
        if($revNo != 0){
            $revNo = substr($revNo, 0, -5);
        }

        // get current status for revision
        $get_status = ISPStatusModel::orderBy('sts_time', 'DESC')
        ->where('sts_agn_id', $agencyID)
        ->where('sts_ssp_id', $sspID)
        ->whereBetween('sts_time', [$start.'-01-01', $end.'-12-31'])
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

        //Update the record from the database based on the field given
        if ($module == "agency") {

            $module = 'Agency Profile / Profile';

            $fieldMappingsForAudit = [
                "oc_no_reg_offices" => "No. of Regional/Extension Offices",
                "oc_no_prov_offices" => "No. of Provincial Offices",
                "oc_no_other_offices" => "No. of Other Offices",
                "oc_no_actual_plntlla_pos" => "No. of Actual Plantilla Positions",
                "file_org_chart" => "Organization Chart",
            ];

            $mod_field = $fieldMappingsForAudit[$field] ?? $field;

            $fieldMappings = [
                "oc_no_reg_offices" => "agn_regional",
                "oc_no_prov_offices" => "agn_provincial",
                "oc_no_other_offices" => "agn_other_offices",
                "oc_no_actual_plntlla_pos" => "agn_plantilla",
                "file_org_chart" => "agn_org_chart",
            ];

            $table_field = $fieldMappings[$field] ?? $field;

            // Perform the update if a valid field is found
            if ($field == 'file_org_chart') {

                $oldValue = VisionMissionStatement::where('agn_id', $agencyID)->first()->$table_field;

                if ($request->hasFile('file_org_chart')) {
                    $originalFile = $request->file('file_org_chart');
                    $modifiedFilename = $originalFile->getClientOriginalName();
                    $originalFile->storeAs('public/file_uploads/', $modifiedFilename);
                    $updatedValue = $modifiedFilename;

                    VisionMissionStatement::where('agn_id', $agencyID)
                        ->update([
                            $table_field => $updatedValue
                        ]);
                } else {
                    $updatedValue = $request->file_org_chart;
                }
                
            } else {

                $oldValue = AgencyProfileModel::where('agn_id', $agencyID)->first()->$table_field;

                $updatedValue = $request->updatedValue;
                AgencyProfileModel::where('agn_id', $agencyID)
                    ->update([
                        $table_field => $updatedValue,
                    ]); 
            }
            //return the response
            // $updatedField = "Successfully saved as draft as of: " . Carbon::now()->format('M d, Y | h:i A');

        } else {

            $module = 'Agency Profile / Mandate';

            $fieldMappingsForAudit = [
                'agn_mndt_legal' => 'Legal Basis',
                'agn_mndt_func' => 'Functions',
                'agn_vision' => 'Vision',
                'agn_mission' => 'Mission',
                'file_func_chart' => 'Functional Interface Chart'
            ];

            $mod_field = $fieldMappingsForAudit[$field] ?? $field;

            $fieldMappings = [
                "agn_legal_basis" => "agn_mndt_legal",
                "agn_functions" => "agn_mndt_func",
                'agn_vision' => 'agn_vision',
                'agn_mission' => 'agn_mission',
                "file_func_chart" => "agn_func_chart",
            ];

            $table_field = $fieldMappings[$field] ?? $field;
            // Perform the update if a valid field is found
            if ($field == 'file_func_chart') {
                if ($request->hasFile('file_func_chart')) {
                    $originalFile2 = $request->file('file_func_chart');
                    $modifiedFilename2 = $originalFile2->getClientOriginalName();
                    $originalFile2->storeAs('public/file_uploads/', $modifiedFilename2);
                    $updatedValue = $modifiedFilename2;
                } else {
                    $updatedValue = $request->file_func_chart;
                }
            } else {
                $updatedValue = $request->updatedValue;
            }

            $oldValue = VisionMissionStatement::where('agn_id', $agencyID)->first()->$table_field;

            VisionMissionStatement::where('agn_id', $agencyID)
                ->update([
                    $table_field => $updatedValue
                ]);

            //return the response
            // $updatedField = [
            //     $field => "Successfully saved as draft as of: " . Carbon::now()->format('M d, Y | h:i A'),
            // ];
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
                        'log_module' => $module,
                        'log_mod_field' => $table_field,
                        'log_new_value' => $updatedValue,
                        'log_ssp_revision' => $revNo ?? '',
                    ]
                );
    
            }
        }

        return response()->json(['success' => true, 200]);
    }
}
