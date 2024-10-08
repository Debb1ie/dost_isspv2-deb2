<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;
use App\Models\ISPStatusModel;
use App\Models\HumanResourceModel;

class ValidateEditableSPAP
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();
        $start = $request->input('verifyStartYear');
        $end = $request->input('verifyEndYear');
        $agencyID = $request->input('agencyID');
        if($agencyID > 0){
            $agencyID = $agencyID;
        }else{
            $agencyID = $user->usr_agn_id;
        } 
        //Get ISSP ID
        $get_issp = HumanResourceModel::orderBy('ssp_date', 'DESC')->whereBetween('ssp_date', [$start.'-01-01', $end.'-12-31'])->where('ssp_agn_id', $agencyID)->first();
        $cnt_status = ISPStatusModel::orderBy('sts_time', 'DESC')->where('sts_ssp_id', $get_issp->ssp_id)->where('sts_agn_id', $agencyID)->first(); 

        // Check if the user level is 1, then proceed without restriction
        // if ($usr_level == 1) {
        //     return $next($request);
        // }

        // Check the status stage
        $stsStage = $cnt_status ? $cnt_status->sts_stage : null;

        // If stsStage is for review/approval(2) or submitted(4) and above, then it should be considered disabled
        if ($stsStage == 2 || $stsStage >=4 ) {
            // Here you can decide how to handle the request when it is "disabled"
            // For example, you could return a 403 Forbidden response
            return response()->json(['status' => 'failed', 'error' =>  "You do not have the permission to edit or submit this Form."]);
        }

        return $next($request);
    }
}