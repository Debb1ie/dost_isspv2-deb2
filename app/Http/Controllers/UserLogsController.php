<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\UserProfileModel;
use App\Models\AuditTrailLogsModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Inertia\Inertia;
use Illuminate\Support\Facades\DB;

class UserLogsController extends Controller
{
    //Call this function to save logs/transactions per user
    public function save_logs($action){
        try{
            //Record logs to database
            return AuditTrailLogsModel::create([
                'log_usr_id' => auth()->user()->usr_id,
                'log_action' => $action
            ]);
        }catch (Throwable $th) {
            throw $th;
            return false;
        }
    }
    //Call this function to save logs/transactions per user
    public function save_revision_logs($arrayValues){
        try{
            // $action,$module,$ssp_id,$field,$mod_id,$newValue,$oldValue
            //Record logs to database
            return AuditTrailLogsModel::create([
                'log_usr_id' => auth()->user()->usr_id,
                // 'log_agn_id' => ,
                // 'log_action' => 
                // 'log_module' => 
                // 'log_ssp_id' => 
                // 'log_mod_field' => 
                // 'log_mod_id' => 
                // 'log_new_value' => 
                // 'log_old_value' => 
            ]);
            // AlteredDataForVersioningModel::updateOrCreate(
            //     [
            //         'alt_ssp_id' => $change['alt_ssp_id'], 
            //         'alt_field' => $change['alt_field'],
            //         'alt_ssp_version' => $change['alt_ssp_version'],
            //     ],
            //     [
            //     'alt_ssp_id' => $change['alt_ssp_id'],
            //     'alt_field' => $change['alt_field'],
            //     'alt_value' => $change['alt_value'],
            //     'alt_ssp_version' => $change['alt_ssp_version'],
            //     'alt_dt_revised' => date('Y-m-d H:i:s')
            //     ]
            // );
        }catch (Throwable $th) {
            throw $th;
            return false;
        }
    }    
}
