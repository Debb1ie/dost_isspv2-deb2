<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\UserProfileModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Inertia\Inertia;
use Illuminate\Support\Facades\DB;

class UserLogsController extends Controller
{
    // public function index()
    // {
    //     //return Inertia::render('Report', ['userData' => $userData]); 
    //     return Inertia::render('UserLogs');
    // }
    
    //Call this function to save logs/transactions per user
    public function save_logs($action){
        try{
            //Record logs to database
            return DB::table('tblaudit_trail')->insert([
                'log_usr_id' => auth()->user()->usr_id,
                'log_action' => $action
            ]);
        }catch (Throwable $th) {
            throw $th;
            return false;
        }
    }
        
}
