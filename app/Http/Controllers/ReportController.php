<?php

namespace App\Http\Controllers;

use App\Services\ReportGenerationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReportController extends Controller
{
    public function __construct(private ReportGenerationService $reportService) {}

    public function index(Request $request)
    {
        $month = (int) $request->get('month', now()->month);
        $year  = (int) $request->get('year', now()->year);

        $report    = $this->reportService->monthly(Auth::user(), $month, $year);
        $breakdown = $this->reportService->categoryBreakdown(Auth::user(), $month, $year);
        $trend     = $this->reportService->dailyTrend(Auth::user(), $month, $year);

        return view('reports.index', compact('report', 'breakdown', 'trend', 'month', 'year'));
    }
}
