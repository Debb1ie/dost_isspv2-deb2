<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;

class IctProjectController extends Controller
{
    public function partThreePage()
    {
        return Inertia::render('PartThree');
    }
}
