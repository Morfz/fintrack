<?php

namespace App\Http\Controllers;

use App\Services\ReportGenerationService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PdfExportController extends Controller
{
    public function __construct(private ReportGenerationService $reportService) {}

    public function export(Request $request)
    {
        $request->validate([
            'month' => 'required|integer|min:1|max:12',
            'year'  => 'required|integer|min:2020|max:2100',
        ]);

        $month  = (int) $request->month;
        $year   = (int) $request->year;
        $user   = Auth::user();
        $report = $this->reportService->monthly($user, $month, $year);

        $pdf = Pdf::loadView('reports.pdf', compact('report', 'user', 'month', 'year'))
            ->setPaper('a4', 'portrait');

        $filename = 'laporan-' . $year . '-' . str_pad($month, 2, '0', STR_PAD_LEFT) . '.pdf';
        return $pdf->download($filename);
    }
}
