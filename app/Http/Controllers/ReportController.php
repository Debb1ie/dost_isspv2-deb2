<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\UserProfileModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Inertia\Inertia;

class ReportController extends Controller
{
    public function reportPage()
    {
        //return Inertia::render('Report', ['userData' => $userData]); 
        return Inertia::render('Report');
    }

    
}
