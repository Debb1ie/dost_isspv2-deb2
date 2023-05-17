<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;

class LibraryController extends Controller
{
    public function partFourPage()
    {
        return Inertia::render('PartFour');
    }
}
