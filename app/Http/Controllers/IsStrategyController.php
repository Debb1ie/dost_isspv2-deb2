<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;

class IsStrategyController extends Controller
{
    public function partTwoPage()
    {
        return Inertia::render('PartTwo');
    }
}
