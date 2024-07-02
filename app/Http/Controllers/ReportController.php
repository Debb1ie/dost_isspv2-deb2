<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\UserProfileModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Inertia\Inertia;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    public function reportPage()
    {
        //return Inertia::render('Report', ['userData' => $userData]); 
        return Inertia::render('Report');
    }

    public function generatePDF() {
        $data = [
            'title' => 'test',
            'cy' => '2024-2026',
        ];

        $pdf = Pdf::loadView('pdf.test', compact('data'))->setPaper('a4', 'landscape');
        return $pdf->stream();
    }

    public function generatePart3A() {
        $data = [
            'title' => 'Part III. A.',
            'cy' => '2024-2026',
        ];

        $pdf = Pdf::loadView('pdf.part3a', compact('data'))->setPaper('a4', 'landscape');
        return $pdf->stream();
    }

    public function generatePart3B() {
        $data = [
            'title' => 'Part III. B.',
            'cy' => '2024-2026',
        ];

        $pdf = Pdf::loadView('pdf.part3b', compact('data'))->setPaper('a4', 'landscape');
        return $pdf->stream();
    }

    public function generatePart3C() {
        $data = [
            'title' => 'Part III. C.',
            'cy' => '2024-2026',
        ];

        $pdf = Pdf::loadView('pdf.part3c', compact('data'))->setPaper('a4', 'landscape');
        return $pdf->stream();
    }

    public function generatePart4A() {
        $data = [
            'title' => 'Part IV. A.',
            'cy' => '2024-2026',
        ];

        $pdf = Pdf::loadView('pdf.part4a', compact('data'))->setPaper('a4', 'landscape');
        return $pdf->stream();
    }

    public function generatePart4B() {
        $data = [
            'title' => 'Part IV. B.',
            'cy' => '2024-2026',
        ];

        $pdf = Pdf::loadView('pdf.part4b', compact('data'))->setPaper('a4', 'landscape');
        return $pdf->stream();
    }

    public function generatePart5AB() {
        $data = [
            'title' => 'Part V. A-B.',
            'cy' => '2024-2026',
        ];

        $pdf = Pdf::loadView('pdf.part5ab', compact('data'))->setPaper('a4', 'landscape');
        return $pdf->stream();
    }

    public function generatePart5C() {
        $data = [
            'title' => 'Part V. C.',
            'cy' => '2024-2026',
        ];

        $pdf = Pdf::loadView('pdf.part5c', compact('data'))->setPaper('a4', 'landscape');
        return $pdf->stream();
    }

    public function generatePart5D() {
        $data = [
            'title' => 'Part V. D.',
            'cy' => '2024-2026',
        ];

        $pdf = Pdf::loadView('pdf.part5d', compact('data'))->setPaper('a4', 'landscape');
        return $pdf->stream();
    }
    
}
