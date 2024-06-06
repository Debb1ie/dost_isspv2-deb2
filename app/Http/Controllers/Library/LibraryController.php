<?php

namespace App\Http\Controllers\Library;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Inertia\Inertia;
use Illuminate\Support\Facades\Validator;

class LibraryController extends Controller
{
    public function libraryPage()
    {
        return Inertia::render('LibraryPage');
    }
}
