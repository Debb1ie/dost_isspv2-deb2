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
use App\Models\ISPStatusModel;
use Illuminate\Http\Request;
use App\Http\Controllers\UserLogsController;
use Illuminate\Support\Facades\Validator;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function dashboardPage()
    {
        //return Inertia::render('Dashboard', ['userData' => $userData]); 
        return Inertia::render('Dashboard');
    }

    public function updateStatus($status, UserLogsController $log){
        //Save or update status of submission
        ISPStatusModel::updateOrCreate(
            ['sts_agn_id' => auth()->user()->usr_agn_id],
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
        $giaTotal = fundingSourceModel::where('fnd_source', 'GIA')->sum('fnd_amount');
        $gaaTotal = fundingSourceModel::where('fnd_source', 'GAA')->sum('fnd_amount');

        return response()->json([
            'gia' => $giaTotal,
            'gaa' => $gaaTotal,
            'budgetTotal' => $giaTotal + $gaaTotal,
        ]);
    }

    public function fetchHRData()
    {
        // $hrData = [
        //     'plantilla' => HumanResourceModel::sum('ssp_prmnt_male') + HumanResourceModel::sum('ssp_prmnt_female'),
        //     'contractOfService' => HumanResourceModel::sum('ssp_cos_male') + HumanResourceModel::sum('ssp_cos_female'),
        //     'nonPermanent' => HumanResourceModel::sum('ssp_nprmnt_male') + HumanResourceModel::sum('ssp_nprmnt_female'),
        // ];

        // return response()->json($hrData);

        $plantilla = HumanResourceModel::sum('ssp_prmnt_male') + HumanResourceModel::sum('ssp_prmnt_female');
        $contractOfService = HumanResourceModel::sum('ssp_cos_male') + HumanResourceModel::sum('ssp_cos_female');
        $nonPermanent = HumanResourceModel::sum('ssp_nprmnt_male') + HumanResourceModel::sum('ssp_nprmnt_female');
    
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
        $forDevelopment = ProposedISModel::where('sys_status', 1)->count();
        $forEnhancement = ProposedISModel::where('sys_status', 2)->count();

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
        $ip = ICTProjectsModel::where('prj_category', 'IP')->count();
        $gia = ICTProjectsModel::where('prj_category', 'GIA')->count();
        $ca = ICTProjectsModel::where('prj_category', 'CA')->count();

        $totalICTProjects = $ip + $gia + $ca;

        $ictProjectsData = [
            'ip' => $ip,
            'gia' => $gia,
            'ca' => $ca,
            'totalICTProjects' => $totalICTProjects
        ];

        return response()->json($ictProjectsData);
    }

    public function getAgencyProfiles()
    {
        $agencies = AgencyProfileModel::all();
        return response()->json($agencies);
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
