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
        
        // Always allow Super Admin (usr_level = 0) to bypass all restrictions
        if ($user->usr_level == 0) {
            return $next($request);
        }
        
        $start = $request->input('verifyStartYear');
        $end = $request->input('verifyEndYear');
        $agencyID = $request->input('agencyID') > 0 ? $request->input('agencyID') : $user->usr_agn_id;
        //Get ISSP ID
        $get_issp = HumanResourceModel::orderBy('ssp_date', 'DESC')->whereBetween('ssp_date', [$start.'-01-01', $end.'-12-31'])->where('ssp_agn_id', $agencyID)->first();
        $cnt_status = $get_issp ? ISPStatusModel::orderBy('sts_time', 'DESC')->where('sts_ssp_id', $get_issp->ssp_id)->where('sts_agn_id', $agencyID)->first() : null; 

        // Check if the user level is 1 (ISSP Secretariat), then proceed without restriction
        if ($user->usr_level == 1) {
            return $next($request);
        }

        // Check the status stage
        $stsStage = $cnt_status ? $cnt_status->sts_stage : null;

        // If stsStage is for review/approval(2) and not Super Admin or IS Planner or submitted(4) and above, then it should be considered disabled
        if (($stsStage == 2 && ($user->usr_level != 0 && $user->usr_level != 2)) || $stsStage >=4) {
            // Here you can decide how to handle the request when it is "disabled"
            // For example, you could return a 403 Forbidden response
            return response()->json(['status' => 'failed', 'error' =>  "You do not have the permission to edit or submit this Form."]);
        }

        return $next($request);
    }
}