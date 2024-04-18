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
}