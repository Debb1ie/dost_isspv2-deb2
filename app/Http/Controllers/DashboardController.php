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
use Illuminate\Http\Request;
use App\Http\Controllers\UserLogsController;
use Illuminate\Support\Facades\Validator;
use Inertia\Inertia;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function dashboardPage()
    {
        $user = Auth::user();
        if ($user->usr_firstLogin == 0){
            return Inertia::render('Auth/UpdatePassword'); 
        }
        $cnt_status = ISPStatusModel::orderBy('sts_time', 'DESC')->where('sts_agn_id', auth()->user()->usr_agn_id)->first();
        return Inertia::render('Dashboard', ['check_status' => $cnt_status]);
    }

    public function getSPAPConditions(){
        $user = Auth::user();
        
        $usr_level = $user->usr_level;
        $cnt_status = ISPStatusModel::orderBy('sts_time', 'DESC')->where('sts_agn_id', auth()->user()->usr_agn_id)->first();

        return response()->json([
            'usr_level' => $usr_level,
            'checkStatus' => $cnt_status,
        ]);
    }

    public function updateStatus($status, UserLogsController $log){
        //Save or update status of submission
        ISPStatusModel::create(
            [
                'sts_agn_id' => auth()->user()->usr_agn_id,
                'sts_time' => date('Y-m-d H:i:s'),
                'sts_stage' =>  $status,
                'sts_remarks' => '',
            ]
        );

        //Save Logs
        $log->save_logs('Updated ISSP record Status to: ' . $status);

        return response()->json(['status' => 'success', 'data' => null]);
    }

    public function getTotalBudgetData()
    {
        //SP302 and 401 ang basis
        //Display HR Data for System Secretariat / Agency Focal Person and others
        if(auth()->user()->usr_level == 1){
            //ICT Equipment Resources - SP302
            $coAmount1 = ICTEquipmentServices::join('tblict_equipment_distributions', 'ict_id', '=', 'dst_ict_id')->where('ict_aclass', 1)->sum('dst_cost');
            $mooeAmount1 = ICTEquipmentServices::join('tblict_equipment_distributions', 'ict_id', '=', 'dst_ict_id')->where('ict_aclass', 2)->sum('dst_cost');
            $psAmount1 = ICTEquipmentServices::join('tblict_equipment_distributions', 'ict_id', '=', 'dst_ict_id')->where('ict_aclass', 3)->sum('dst_cost');
            //Resource Requirements - SP401
            $coAmount2 = ResourceRequirementsModel::join('tblict_equipment_distributions', 'res_id', '=', 'dst_res_id')->where('res_aclass', 1)->sum('dst_cost');
            $mooeAmount2 = ResourceRequirementsModel::join('tblict_equipment_distributions', 'res_id', '=', 'dst_res_id')->where('res_aclass', 2)->sum('dst_cost');
            $psAmount2 = ResourceRequirementsModel::join('tblict_equipment_distributions', 'res_id', '=', 'dst_res_id')->where('res_aclass', 3)->sum('dst_cost');
        }else{
            //ICT Equipment Resources - SP302
            $coAmount1 = ICTEquipmentServices::join('tblict_equipment_distributions', 'ict_id', '=', 'dst_ict_id')->where('ict_aclass', 1)->where('ict_agn_id', auth()->user()->usr_agn_id)->sum('dst_cost');
            $mooeAmount1 = ICTEquipmentServices::join('tblict_equipment_distributions', 'ict_id', '=', 'dst_ict_id')->where('ict_aclass', 2)->where('ict_agn_id', auth()->user()->usr_agn_id)->sum('dst_cost');
            $psAmount1 = ICTEquipmentServices::join('tblict_equipment_distributions', 'ict_id', '=', 'dst_ict_id')->where('ict_aclass', 3)->where('ict_agn_id', auth()->user()->usr_agn_id)->sum('dst_cost');
            //Resource Requirements - SP401
            $coAmount2 = ResourceRequirementsModel::join('tblict_equipment_distributions', 'res_id', '=', 'dst_res_id')->where('res_aclass', 1)->where('ict_agn_id', auth()->user()->usr_agn_id)->sum('dst_cost');
            $mooeAmount2 = ResourceRequirementsModel::join('tblict_equipment_distributions', 'res_id', '=', 'dst_res_id')->where('res_aclass', 2)->where('ict_agn_id', auth()->user()->usr_agn_id)->sum('dst_cost');
            $psAmount2 = ResourceRequirementsModel::join('tblict_equipment_distributions', 'res_id', '=', 'dst_res_id')->where('res_aclass', 3)->where('ict_agn_id', auth()->user()->usr_agn_id)->sum('dst_cost');
        }
        //Total costs per account classification
        $coAmount = $coAmount1 + $coAmount2;
        $mooeAmount = $mooeAmount1 + $mooeAmount2;
        $psAmount = $psAmount1 + $psAmount2;

        return response()->json([
            'co' => $coAmount,
            'mooe' => $mooeAmount,
            'ps' => $psAmount,
            'totalAmount' => $coAmount + $mooeAmount + $psAmount,
        ]);
    }

    public function fetchHRData()
    {
        //Display HR Data for System Secretariat / Agency Focal Person and others
        if(auth()->user()->usr_level == 1){
            $plantilla = HumanResourceModel::sum('ssp_prmnt_male') + HumanResourceModel::sum('ssp_prmnt_female');
            $contractOfService = HumanResourceModel::sum('ssp_cos_male') + HumanResourceModel::sum('ssp_cos_female');
            $nonPermanent = HumanResourceModel::sum('ssp_nprmnt_male') + HumanResourceModel::sum('ssp_nprmnt_female');
        }else{
            $getHRData = HumanResourceModel::where('ssp_agn_id', auth()->user()->usr_agn_id)->first();
            $plantilla = $getHRData->ssp_prmnt_male + $getHRData->ssp_prmnt_female;
            $contractOfService = $getHRData->ssp_cos_male + $getHRData->ssp_cos_female;
            $nonPermanent = $getHRData->ssp_nprmnt_male + $getHRData->ssp_nprmnt_female;
        }
        
        //Get total employees
        $totalHR = $plantilla + $contractOfService + $nonPermanent;
    
        $hrData = [
            'plantilla' => $plantilla,
            'contractOfService' => $contractOfService,
            'nonPermanent' => $nonPermanent,
            'totalHR' => $totalHR
        ];
    
        return response()->json($hrData);
    }

    public function getInfoSystemsData()
    {
        //Display IS Data for System Secretariat / Agency Focal Person and others
        if(auth()->user()->usr_level == 1){
            $forDevelopment = ProposedISModel::where('sys_status', 1)->count();
            $forEnhancement = ProposedISModel::where('sys_status', 2)->count();
        }else{
            $forDevelopment = ProposedISModel::where('sys_status', 1)->where('sys_agn_id', auth()->user()->usr_agn_id)->count();
            $forEnhancement = ProposedISModel::where('sys_status', 2)->where('sys_agn_id', auth()->user()->usr_agn_id)->count();
        }

        $totalIS = $forDevelopment + $forEnhancement;

        $infoSystemsData = [
            'forDevelopment' => $forDevelopment,
            'forEnhancement' => $forEnhancement,
            'totalIS' => $totalIS
        ];

        return response()->json($infoSystemsData);
    }

    public function getICTProjectsData()
    {
        //Display ICT Projects Data for System Secretariat / Agency Focal Person and others
        if(auth()->user()->usr_level == 1){
            $gaa = ICTProjectsModel::where('prj_category', 1)->count();
            $gia = ICTProjectsModel::where('prj_category', 2)->count();
            $ca = ICTProjectsModel::where('prj_category', 3)->count();
        }else{
            $gaa = ICTProjectsModel::where('prj_category', 1)->where('prj_agn_id', auth()->user()->usr_agn_id)->count();
            $gia = ICTProjectsModel::where('prj_category', 2)->where('prj_agn_id', auth()->user()->usr_agn_id)->count();
            $ca = ICTProjectsModel::where('prj_category', 3)->where('prj_agn_id', auth()->user()->usr_agn_id)->count();
        } 
         //Internal Projects = GAA, GIA, Cross Agency / CA
        $totalICTProjects = $gaa + $gia + $ca;

        $ictProjectsData = [
            'gaa' => $gaa,
            'gia' => $gia,
            'ca' => $ca,
            'totalICTProjects' => $totalICTProjects
        ];

        return response()->json($ictProjectsData);
    }

    public function getAgencyProfiles()
    {
        if(auth()->user()->usr_level == 1){
            $agencies = AgencyProfileModel::all();
            return response()->json($agencies);
        }else{
            $offices = LibraryOffices::where('ofc_agn_id', auth()->user()->usr_agn_id)->get();
            return response()->json($offices);
        }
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
