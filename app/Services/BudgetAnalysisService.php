<?php

namespace App\Services;

use App\Models\Budget;
use App\Models\Category;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Support\Collection;

class BudgetAnalysisService
{
    public function getBudgetProgress(User $user, int $month, int $year): Collection
    {
        $budgets = Budget::withoutGlobalScopes()
            ->where('user_id', $user->id)
            ->where('month', $month)
            ->where('year', $year)
            ->with(['category' => fn($q) => $q->withoutGlobalScopes()])
            ->get();

        return $budgets->map(function (Budget $budget) use ($user, $month, $year) {
            $spent = (float) Transaction::withoutGlobalScopes()
                ->where('user_id', $user->id)
                ->where('category_id', $budget->category_id)
                ->where('type', 'expense')
                ->whereMonth('date', $month)
                ->whereYear('date', $year)
                ->sum('amount');

            $amount = (float) $budget->amount;
            $percentage = $amount > 0 ? min(round(($spent / $amount) * 100, 1), 999) : 0;
            $remaining = max($amount - $spent, 0);

            return (object) [
                'budget'     => $budget,
                'category'   => $budget->category,
                'amount'     => $amount,
                'spent'      => $spent,
                'remaining'  => $remaining,
                'percentage' => $percentage,
                'status'     => $percentage >= 100 ? 'danger' : ($percentage >= 80 ? 'warning' : 'success'),
            ];
        });
    }

    public function getWarnings(User $user, int $month, int $year): Collection
    {
        return $this->getBudgetProgress($user, $month, $year)
            ->filter(fn($item) => $item->percentage >= 80);
    }

    public function getMonthlyTotals(User $user, int $month, int $year): array
    {
        $income = (float) Transaction::withoutGlobalScopes()
            ->where('user_id', $user->id)
            ->where('type', 'income')
            ->whereMonth('date', $month)
            ->whereYear('date', $year)
            ->sum('amount');

        $expense = (float) Transaction::withoutGlobalScopes()
            ->where('user_id', $user->id)
            ->where('type', 'expense')
            ->whereMonth('date', $month)
            ->whereYear('date', $year)
            ->sum('amount');

        return [
            'income'  => $income,
            'expense' => $expense,
            'balance' => $income - $expense,
        ];
    }
}
