<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;

class AgencyController extends Controller
{
    public function getAgency()
    {
        $query = AgencyProfileModel::orderBy('agn_name', 'ASC')->get();
        return $query;
    }
}