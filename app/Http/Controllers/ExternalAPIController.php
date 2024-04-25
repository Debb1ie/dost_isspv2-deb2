<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ExternalAPIController extends Controller
{
    public function getPositions()
    {
        $response = Http::get('http://10.10.99.38/hrmisv10/xml/api/positions', [
            'fingerprint' => '!7D$0@9'
        ]);

        if ($response->successful()) {
            $positions = $response->json();
            return $positions;
        } else {
            return response()->json(['error' => 'Failed to fetch data from the API'], $response->status());
        }
    }

    // public function getAllOffices()
    // {
    //     $response = Http::get('http://10.10.99.38/hrmisv10/xml/api/all_offices', [
    //         'fingerprint' => '!7D$0@9'
    //     ]);

    //     if ($response->successful()) {
    //         $positions = $response->json();
    //         return $positions;
    //     } else {
    //         return response()->json(['error' => 'Failed to fetch data from the API'], $response->status());
    //     }
    // }

    // public function getExecutives()
    // {
    //     $response = Http::get('http://10.10.99.38/hrmisv10/xml/api/getExecutives', [
    //         'fingerprint' => '!7D$0@9%s'
    //     ]);

    //     if ($response->successful()) {
    //         $positions = $response->json();
    //         return $positions;
    //     } else {
    //         return response()->json(['error' => 'Failed to fetch data from the API'], $response->status());
    //     }
    // }

    // public function getServices()
    // {
    //     $response = Http::get('http://10.10.99.38/hrmisv10/xml/api/getServices', [
    //         'fingerprint' => '!7D$0@9%s'
    //     ]);

    //     if ($response->successful()) {
    //         $positions = $response->json();
    //         return $positions;
    //     } else {
    //         return response()->json(['error' => 'Failed to fetch data from the API'], $response->status());
    //     }
    // }

    // public function getDivisions()
    // {
    //     $response = Http::get('http://10.10.99.38/hrmisv10/xml/api/getDivisions', [
    //         'fingerprint' => '!7D$0@9%s'
    //     ]);

    //     if ($response->successful()) {
    //         $positions = $response->json();
    //         return $positions;
    //     } else {
    //         return response()->json(['error' => 'Failed to fetch data from the API'], $response->status());
    //     }
    // }

    // public function getUnits()
    // {
    //     $response = Http::get('http://10.10.99.38/hrmisv10/xml/api/getUnits', [
    //         'fingerprint' => '!7D$0@9%s'
    //     ]);

    //     if ($response->successful()) {
    //         $positions = $response->json();
    //         return $positions;
    //     } else {
    //         return response()->json(['error' => 'Failed to fetch data from the API'], $response->status());
    //     }
    // }
}