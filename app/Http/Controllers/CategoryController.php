<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCategoryRequest;
use App\Models\Category;
use Illuminate\Support\Facades\Auth;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::withoutGlobalScopes()
            ->where('user_id', Auth::id())
            ->withCount(['transactions' => fn($q) => $q->withoutGlobalScopes()])
            ->get();

        return view('categories.index', compact('categories'));
    }

    public function create()
    {
        return view('categories.create');
    }

    public function store(StoreCategoryRequest $request)
    {
        Category::create(array_merge($request->validated(), ['user_id' => Auth::id()]));

        return redirect()->route('categories.index')
            ->with('success', 'Kategori berhasil ditambahkan!');
    }

    public function edit(Category $category)
    {
        $this->authorize('update', $category);
        return view('categories.edit', compact('category'));
    }

    public function update(StoreCategoryRequest $request, Category $category)
    {
        $this->authorize('update', $category);
        $category->update($request->validated());

        return redirect()->route('categories.index')
            ->with('success', 'Kategori berhasil diperbarui!');
    }

    public function destroy(Category $category)
    {
        $this->authorize('delete', $category);

        if ($category->transactions()->withoutGlobalScopes()->count() > 0) {
            return redirect()->route('categories.index')
                ->with('error', 'Kategori tidak bisa dihapus karena masih memiliki transaksi.');
        }

        $category->delete();

        return redirect()->route('categories.index')
            ->with('success', 'Kategori berhasil dihapus!');
    }

    public function show(Category $category, \Illuminate\Http\Request $request)
    {
        $month = (int) $request->get('month', now()->month);
        $year  = (int) $request->get('year', now()->year);

        // Get all transactions in this category for the selected month & year
        $transactions = \App\Models\Transaction::withoutGlobalScopes()
            ->where('user_id', Auth::id())
            ->where('category_id', $category->id)
            ->whereMonth('date', $month)
            ->whereYear('date', $year)
            ->orderByDesc('date')
            ->orderByDesc('created_at')
            ->get();

        $totalSpent = (float) $transactions->sum('amount');

        // Group by description to represent subcategories
        $subcategoriesGrouped = $transactions->groupBy('description');
        
        $subcategories = $subcategoriesGrouped->map(function ($items, $description) use ($totalSpent) {
            $total = (float) $items->sum('amount');
            $percentage = $totalSpent > 0 ? round(($total / $totalSpent) * 100) : 0;
            return (object) [
                'name' => $description ?: 'Lainnya',
                'total' => $total,
                'percentage' => $percentage
            ];
        })->sortByDesc('total')->values();

        // Top Subcategory
        $topSubcategory = $subcategories->first();
        $topSubcategoryName = $topSubcategory ? $topSubcategory->name : '-';

        // Daily trend for the bar chart
        $dailyTrendRows = \App\Models\Transaction::withoutGlobalScopes()
            ->selectRaw('DAY(date) as day, SUM(amount) as total')
            ->where('user_id', Auth::id())
            ->where('category_id', $category->id)
            ->whereMonth('date', $month)
            ->whereYear('date', $year)
            ->groupBy('day')
            ->orderBy('day')
            ->get();

        $daysInMonth = cal_days_in_month(CAL_GREGORIAN, $month, $year);
        $labels = range(1, $daysInMonth);
        $dailyData = array_fill(1, $daysInMonth, 0);
        foreach ($dailyTrendRows as $row) {
            $dailyData[$row->day] = (float) $row->total;
        }

        $dailyTrend = [
            'labels' => $labels,
            'data' => array_values($dailyData)
        ];

        // Group recent transactions by date
        $groupedTransactions = $transactions->groupBy(function($tx) {
            return $tx->date->format('Y-m-d');
        });

        return view('categories.show', compact(
            'category', 'transactions', 'totalSpent', 'subcategories', 
            'topSubcategoryName', 'dailyTrend', 'groupedTransactions', 'month', 'year'
        ));
    }
}
