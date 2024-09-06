<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;
use App\Models\ISPStatusModel;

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
        // if($user->usr_level === 1){
        //     $agencyID = $request->input('agencyID');
        //     //dd($agencyID);
        // }else{
        //     $agencyID = $user->usr_agn_id;
        // } 
        $cnt_status = ISPStatusModel::orderBy('sts_time', 'DESC')->where('sts_agn_id', $user->usr_agn_id)->first(); 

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