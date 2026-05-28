<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBudgetRequest;
use App\Models\Budget;
use App\Models\Category;
use App\Services\BudgetAnalysisService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BudgetController extends Controller
{
    public function __construct(private BudgetAnalysisService $budgetService) {}

    public function index(Request $request)
    {
        $month = (int) $request->get('month', now()->month);
        $year  = (int) $request->get('year', now()->year);

        $budgetProgress = $this->budgetService->getBudgetProgress(Auth::user(), $month, $year);
        $categories = Category::withoutGlobalScopes()
            ->where('user_id', Auth::id())
            ->where('type', 'expense')
            ->whereNotIn('id', Budget::withoutGlobalScopes()
                ->where('user_id', Auth::id())
                ->where('month', $month)
                ->where('year', $year)
                ->pluck('category_id'))
            ->get();

        return view('budgets.index', compact('budgetProgress', 'categories', 'month', 'year'));
    }

    public function store(StoreBudgetRequest $request)
    {
        Budget::withoutGlobalScopes()->updateOrCreate(
            [
                'user_id'     => Auth::id(),
                'category_id' => $request->category_id,
                'month'       => $request->month,
                'year'        => $request->year,
            ],
            ['amount' => $request->amount]
        );

        return redirect()->route('budgets.index', ['month' => $request->month, 'year' => $request->year])
            ->with('success', 'Budget berhasil disimpan!');
    }

    public function destroy(Budget $budget)
    {
        $this->authorize('delete', $budget);
        $budget->delete();

        return redirect()->route('budgets.index')
            ->with('success', 'Budget berhasil dihapus!');
    }
}
