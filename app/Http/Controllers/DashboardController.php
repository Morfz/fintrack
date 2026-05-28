<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Services\BudgetAnalysisService;
use App\Services\ReportGenerationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function __construct(
        private BudgetAnalysisService $budgetService,
        private ReportGenerationService $reportService
    ) {}

    public function __invoke(Request $request)
    {
        $user  = Auth::user();
        $month = (int) $request->get('month', now()->month);
        $year  = (int) $request->get('year', now()->year);

        $totals   = $this->budgetService->getMonthlyTotals($user, $month, $year);
        $walletBalances = $user->getWalletBalances();
        $totals['balance'] = $walletBalances['total'];
        $warnings = $this->budgetService->getWarnings($user, $month, $year);
        $trend    = $this->reportService->dailyTrend($user, $month, $year);
        
        // Calculate monthly budget metrics
        $budgetProgress = $this->budgetService->getBudgetProgress($user, $month, $year);
        $totalBudget = (float) $budgetProgress->sum('amount');
        $totalBudgetSpent = (float) $budgetProgress->sum('spent');
        $budgetPercentage = $totalBudget > 0 ? (int) min(round(($totalBudgetSpent / $totalBudget) * 100), 999) : 0;

        // Expense by category for donut chart
        $expenseByCategory = Transaction::withoutGlobalScopes()
            ->selectRaw('category_id, SUM(amount) as total')
            ->where('user_id', $user->id)
            ->where('type', 'expense')
            ->whereMonth('date', $month)
            ->whereYear('date', $year)
            ->with(['category' => fn($q) => $q->withoutGlobalScopes()])
            ->groupBy('category_id')
            ->get();

        $recentTransactions = Transaction::withoutGlobalScopes()
            ->where('user_id', $user->id)
            ->with(['category' => fn($q) => $q->withoutGlobalScopes()])
            ->orderByDesc('date')
            ->orderByDesc('created_at')
            ->limit(5)
            ->get();

        return view('dashboard', compact(
            'totals', 'warnings', 'trend',
            'expenseByCategory', 'recentTransactions',
            'month', 'year', 'totalBudget', 'totalBudgetSpent', 'budgetPercentage'
        ));
    }
}
