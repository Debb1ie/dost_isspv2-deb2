<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use App\Models\AgencyProfileModel;
use App\Models\VisionMissionStatement;
use App\Models\ISPStatusModel;
use App\Http\Controllers\UserLogsController;
use Carbon\Carbon;

class AgencyProfileController extends Controller
{
    public function index()
    { 
        $get_data1 = AgencyProfileModel::where('agn_id', auth()->user()->usr_agn_id)->first();
        $get_data2 = VisionMissionStatement::where('agn_id', auth()->user()->usr_agn_id)->first(); 
        return Inertia::render('AgencyProfilePage', ['agency_profile1' => $get_data1, 'agency_profile2' => $get_data2]);
    }

    public function getAgencies(){
        //Get list of agencies
        $agn_list = AgencyProfileModel::orderBy('agn_name', 'ASC')->get();

        return response()->json($agn_list);
    }

    public function saveAgencyProfile(Request $request) {
        try {   
            $messages = [
                'required' => 'This field is required.',
            ];
            $validator = Validator::make($request->all(), [
                'file_org_chart' => 'required',
                'oc_no_reg_offices' => 'required',
                'oc_no_prov_offices' => 'required',
                'oc_no_other_offices' => 'required',
                'oc_no_actual_plntlla_pos' => 'required',
            ], $messages);
    
    
            if ($validator->fails()) {
                return response()->json(['status' => 'validation', 'errors' => $validator->errors()]);
            }
            // Access request data
            $data = $request->all();
            if (auth()->user()->usr_id) {
                //Check if affiliated agency of the user is existing or not
                if(AgencyProfileModel::where('agn_id', auth()->user()->usr_agn_id)->count() > 0){
                    $timestamp = Carbon::now();
                    //Check if request is add or edit

                    //Save Agency Profile Part 1
                    $agencyProfile = AgencyProfileModel::where('agn_id', auth()->user()->usr_agn_id)
                    ->update([
                        'agn_plantilla' => $data['oc_no_actual_plntlla_pos'],
                        'agn_regional' => $data['oc_no_reg_offices'],
                        'agn_provincial' => $data['oc_no_prov_offices'],
                        'agn_other_offices' => $data['oc_no_other_offices'],
                    ]);

                    // Get the ID of the last saved record
                    //$lastSavedId = $agencyProfile->agn_id;

                    //Set Org & Functional charts
                    if ($request->hasFile('file_org_chart')) {
                        $originalFile1 = $request->file('file_org_chart');
                        //$modifiedFilename1 = $originalFile1->getClientOriginalName();
                        $modifiedFilename1 = time(). 'OC-'. $originalFile1->getClientOriginalName();
                        $originalFile1->storeAs('public/file_uploads/', $modifiedFilename1); 
                        $data['file_org_chart'] = $modifiedFilename1;
                    } else {
                        if($data['file_org_chart'] != ''){
                            $data['file_org_chart'] = $data['file_org_chart'];
                        }else{
                            $data['file_org_chart'] = "";
                        }
                    }
                    
                    //Save Agency Profile additional information
                    $cnt_rec = VisionMissionStatement::where('agn_id', auth()->user()->usr_agn_id)->count();

                    if($cnt_rec > 0){
                        $visMis = VisionMissionStatement::where('agn_id', auth()->user()->usr_agn_id)
                        ->update([
                            'agn_org_chart' => $data['file_org_chart'],
                        ]);
                    }else{
                        $visMis = VisionMissionStatement::create([
                            'agn_id' => auth()->user()->usr_agn_id,
                            'agn_mndt_legal' => '',
                            'agn_mndt_func' => '',
                            'agn_vision' => '',
                            'agn_mission' => '',
                            'agn_func_chart' => '',
                            'agn_org_chart' => $data['file_org_chart'],
                            'agn_ict_orgchart' => '',
                        ]);
                    }
                    //Save or update status of submission
                    ISPStatusModel::create(
                        [
                            'sts_agn_id' => auth()->user()->usr_agn_id,
                            'sts_time' => date('Y-m-d H:i:s'),
                            'sts_stage' =>  'In-preparation',
                            'sts_remarks' => '',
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

    public function saveVisionMission(Request $request) {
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
            if (auth()->user()->usr_id) {
                //Check if affiliated agency of the user is existing or not
                if(AgencyProfileModel::where('agn_id', auth()->user()->usr_agn_id)->count() > 0){
                    if ($request->hasFile('file_func_chart')) {
                        $originalFile2 = $request->file('file_func_chart');
                        //$modifiedFilename1 = $originalFile2->getClientOriginalName();
                        $modifiedFilename2 = time(). 'FIC-'. $originalFile2->getClientOriginalName();
                        $originalFile2->storeAs('public/file_uploads/', $modifiedFilename2); 
                        $data['file_func_chart'] = $modifiedFilename2;
                    } else {
                        if($data['file_func_chart'] != ''){
                            $data['file_func_chart'] = $data['file_func_chart'];
                        }else{
                            $data['file_func_chart'] = "";
                        }
                    }
                    //Update Agency Profile additional information
                    $cnt_rec = VisionMissionStatement::where('agn_id', auth()->user()->usr_agn_id)->count();
    
                    if($cnt_rec > 0){
                        $visMis = VisionMissionStatement::where('agn_id', auth()->user()->usr_agn_id)
                        ->update([
                            'agn_mndt_legal' => $data['agn_legal_basis'],
                            'agn_mndt_func' => $data['agn_functions'],
                            'agn_vision' => $data['agn_vision'],
                            'agn_mission' => $data['agn_mission'],
                            'agn_func_chart' => $data['file_func_chart'],
                        ]);
                    }else{
                        $visMis = VisionMissionStatement::create([
                            'agn_id' => auth()->user()->usr_agn_id,
                            'agn_mndt_legal' => $data['agn_legal_basis'],
                            'agn_mndt_func' => $data['agn_functions'],
                            'agn_vision' => $data['agn_vision'],
                            'agn_mission' => $data['agn_mission'],
                            'agn_func_chart' => $data['file_func_chart'],
                            'agn_org_chart' => '',
                            'agn_ict_orgchart' => '',
                        ]);
                    }
                    //Save or update status of submission
                    ISPStatusModel::create(
                        [
                            'sts_agn_id' => auth()->user()->usr_agn_id,
                            'sts_time' => date('Y-m-d H:i:s'),
                            'sts_stage' =>  'In-preparation',
                            'sts_remarks' => '',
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
}