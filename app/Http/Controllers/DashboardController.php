<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\UserProfileModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function dashboardPage()
    {
        //return Inertia::render('Dashboard', ['userData' => $userData]); 
        return Inertia::render('Dashboard');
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
