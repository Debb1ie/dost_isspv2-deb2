<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use App\Models\AgencyProfileModel;
use App\Models\VisionMissionStatement;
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
                'agn_cntct_email.email' => 'Please input a valid email address.',
                'isp_des_email.email' => 'Please input a valid email address.',
                'agn_web_link.url' => 'Please enter a valid website URL.',
            ];
            $validator = Validator::make($request->all(), [
                'agn_head_fname' => 'required',
                'agn_head_lname' => 'required',
                'agn_cntct_fname' => 'required',
                'agn_cntct_lname' => 'required',
                'agn_cntct_no' => 'required',
                'agn_cntct_email' => 'required|email',
                'agn_web_link' => 'required|url',
                'isp_des_fname' => 'required',
                'isp_des_lname' => 'required',
                'isp_des_position' => 'required',
                'isp_des_email' => 'required|email',
                'isp_des_cntct_no' => 'required',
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
                $timestamp = Carbon::now();
                //Check if request is add or edit

                //Save Agency Profile Part 1
                $agencyProfile = AgencyProfileModel::where('agn_id', auth()->user()->usr_agn_id)
                ->update([
                    //'agn_code' => '',
                    //'agn_name' => '',
                    'agn_head_fname' => $data['agn_head_fname'],
                    'agn_head_mi' => $data['agn_head_mi'],
                    'agn_head_lname' => $data['agn_head_lname'],
                    'agn_head_sfx' => $data['agn_head_sfx'],
                    'agn_cntct_fname' => $data['agn_cntct_fname'],
                    'agn_cntct_mi' => $data['agn_cntct_mi'],
                    'agn_cntct_lname' => $data['agn_cntct_lname'],
                    'agn_cntct_sfx' => $data['agn_cntct_sfx'],
                    'agn_cntct_num' => $data['agn_cntct_no'],
                    'agn_cntct_email' => $data['agn_cntct_email'],
                    'agn_website' => $data['agn_web_link'],
                    'agn_group' => '',
                    'agn_isp_fname' => $data['isp_des_fname'],
                    'agn_isp_mi' => $data['isp_des_mi'],
                    'agn_isp_lname' => $data['isp_des_lname'],
                    'agn_isp_sfx' => $data['isp_des_sfx'],
                    'agn_isp_position' => $data['isp_des_position'],
                    'agn_isp_office' => '',
                    'agn_isp_email' => $data['isp_des_email'],
                    'agn_isp_contact' => $data['isp_des_cntct_no'],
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

                return redirect('/agency-profile');
            }
            return response()->json(['status' => 'success', 'data' => null]);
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
                
                return redirect('/agency-profile');
            }
            return response()->json(['status' => 'success', 'data' => null]);
        }catch (Exception $e) {
            // Rollback database changes
            DB::rollBack();
            
            return response()->json(['status' => 'failed', 'error' =>  "An error occured. ".$e->getMessage()]);
        }
    }
}