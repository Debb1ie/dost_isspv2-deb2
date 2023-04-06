<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;

class OrganizationProfileController extends Controller
{
    public function partOnePage()
    {
        return Inertia::render('PartOne', ['user' => auth()->user()]);
    }
}
