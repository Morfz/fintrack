<?php

namespace App\Services;

use App\Models\Transaction;
use App\Models\User;
use Illuminate\Support\Collection;

class ReportGenerationService
{
    public function monthly(User $user, int $month, int $year): array
    {
        $transactions = Transaction::withoutGlobalScopes()
            ->where('user_id', $user->id)
            ->whereMonth('date', $month)
            ->whereYear('date', $year)
            ->with(['category' => fn($q) => $q->withoutGlobalScopes()])
            ->orderByDesc('date')
            ->get();

        $income  = $transactions->where('type', 'income')->sum('amount');
        $expense = $transactions->where('type', 'expense')->sum('amount');

        return [
            'transactions' => $transactions,
            'income'       => (float) $income,
            'expense'      => (float) $expense,
            'balance'      => (float) ($income - $expense),
            'month'        => $month,
            'year'         => $year,
        ];
    }

    public function categoryBreakdown(User $user, int $month, int $year): Collection
    {
        return Transaction::withoutGlobalScopes()
            ->selectRaw('category_id, type, SUM(amount) as total')
            ->where('user_id', $user->id)
            ->whereMonth('date', $month)
            ->whereYear('date', $year)
            ->with(['category' => fn($q) => $q->withoutGlobalScopes()])
            ->groupBy('category_id', 'type')
            ->get();
    }

    public function dailyTrend(User $user, int $month, int $year): array
    {
        $rows = Transaction::withoutGlobalScopes()
            ->selectRaw('DAY(date) as day, type, SUM(amount) as total')
            ->where('user_id', $user->id)
            ->whereMonth('date', $month)
            ->whereYear('date', $year)
            ->groupBy('day', 'type')
            ->orderBy('day')
            ->get();

        $daysInMonth = cal_days_in_month(CAL_GREGORIAN, $month, $year);
        $labels = range(1, $daysInMonth);
        $income  = array_fill(1, $daysInMonth, 0);
        $expense = array_fill(1, $daysInMonth, 0);

        foreach ($rows as $row) {
            if ($row->type === 'income') {
                $income[$row->day] = (float) $row->total;
            } else {
                $expense[$row->day] = (float) $row->total;
            }
        }

        return [
            'labels'  => $labels,
            'income'  => array_values($income),
            'expense' => array_values($expense),
        ];
    }
}
