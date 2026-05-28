<x-app-layout>
    @section('title', 'Statistik')

    @php
        // Fetch previous month's expenses to calculate percentage change dynamically
        $prevMonth = $month == 1 ? 12 : $month - 1;
        $prevYear = $month == 1 ? $year - 1 : $year;

        $prevMonthExpense = (float) \App\Models\Transaction::withoutGlobalScopes()
            ->where('user_id', auth()->id())
            ->where('type', 'expense')
            ->whereMonth('date', $prevMonth)
            ->whereYear('date', $prevYear)
            ->sum('amount');

        $currentExpense = (float) $report['expense'];
        $isDown = true;
        $percentDiff = 0;

        if ($prevMonthExpense > 0) {
            $diff = $prevMonthExpense - $currentExpense;
            $percentDiff = round(($diff / $prevMonthExpense) * 100, 1);
            if ($percentDiff < 0) {
                $isDown = false;
                $percentDiff = abs($percentDiff);
            }
        } else {
            $percentDiff = $currentExpense > 0 ? 100 : 0;
            $isDown = false;
        }

        // Group transactions by date for Daily Overview
        $groupedTransactions = $report['transactions']->groupBy(function($tx) {
            return $tx->date->format('Y-m-d');
        });

        // Filter breakdowns for Income & Expense tabs
        $expenseBreakdowns = $breakdown->filter(fn($b) => $b->type === 'expense')->sortByDesc('total')->values();
        $incomeBreakdowns = $breakdown->filter(fn($b) => $b->type === 'income')->sortByDesc('total')->values();

        // Color palettes
        $colorPalettes = ['#6366f1', '#f59e0b', '#10b981', '#ec4899', '#3b82f6', '#f97316', '#14b8a6', '#8b5cf6', '#6b7280'];
    @endphp

    <div x-data="{ activeTab: 'expense' }" class="px-6 py-6 max-w-2xl mx-auto space-y-6">

        <!-- HEADER SECTION & MONTH SELECTOR -->
        <div class="flex items-center justify-between">
            <h1 class="text-2xl font-extrabold text-navy dark:text-white tracking-tight">
                Statistics
            </h1>
            
            <form method="GET" action="{{ route('reports.index') }}" class="flex items-center gap-2">
                <select name="month" onchange="this.form.submit()" class="text-xs font-bold border-gray-100 dark:border-gray-800 bg-white dark:bg-navy rounded-xl px-2.5 py-1.5 focus:ring-0 focus:border-navy text-gray-500 dark:text-gray-300">
                    @for($m = 1; $m <= 12; $m++)
                        <option value="{{ $m }}" {{ $m == $month ? 'selected' : '' }}>{{ \Carbon\Carbon::createFromDate(2000, $m, 1)->translatedFormat('M') }}</option>
                    @endfor
                </select>
                <select name="year" onchange="this.form.submit()" class="text-xs font-bold border-gray-100 dark:border-gray-800 bg-white dark:bg-navy rounded-xl px-2.5 py-1.5 focus:ring-0 focus:border-navy text-gray-500 dark:text-gray-300">
                    @for($y = now()->year; $y >= now()->year - 3; $y--)
                        <option value="{{ $y }}" {{ $y == $year ? 'selected' : '' }}>{{ $y }}</option>
                    @endfor
                </select>
            </form>
        </div>

        <!-- DYNAMIC COMPARISON BANNER -->
        @if($percentDiff > 0)
            <div class="flex items-center gap-3 p-4 {{ $isDown ? 'bg-pastel-green dark:bg-emerald-950/30 text-pastel-green-text border border-emerald-100/50' : 'bg-pastel-red dark:bg-rose-950/30 text-pastel-red-text border border-rose-100/50' }} rounded-2xl animate-fade-in">
                <div class="w-8 h-8 rounded-xl {{ $isDown ? 'bg-emerald-500/10 text-emerald-600' : 'bg-rose-500/10 text-rose-600' }} flex items-center justify-center text-lg font-bold flex-shrink-0">
                    @if($isDown)
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 13.5L12 21m0 0l-7.5-7.5M12 21V3"/></svg>
                    @else
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 10.5L12 3m0 0l7.5 7.5M12 3v18"/></svg>
                    @endif
                </div>
                <span class="text-xs font-bold">
                    Expenses {{ $isDown ? 'down' : 'up' }} {{ $percentDiff }}% from last Month
                </span>
            </div>
        @endif

        <!-- INCOME VS EXPENSE TABS SELECTOR -->
        <div class="flex bg-white/50 dark:bg-navy/30 p-1 rounded-full border border-gray-100 dark:border-gray-800/30">
            <button @click="activeTab = 'income'" :class="activeTab === 'income' ? 'bg-navy text-white dark:bg-white dark:text-navy' : 'text-gray-400'" class="flex-1 text-center py-2.5 rounded-full text-xs font-bold transition-all duration-200">
                Income
            </button>
            <button @click="activeTab = 'expense'" :class="activeTab === 'expense' ? 'bg-navy text-white dark:bg-white dark:text-navy' : 'text-gray-400'" class="flex-1 text-center py-2.5 rounded-full text-xs font-bold transition-all duration-200">
                Expense
            </button>
        </div>

        <!-- DONUT CHART VIEW CARD -->
        <div class="bg-white dark:bg-navy p-6 rounded-[32px] border border-gray-100 dark:border-gray-800/40 shadow-[0_10px_30px_rgba(0,0,0,0.015)] space-y-6">
            
            <!-- Expense Donut Chart -->
            <div x-show="activeTab === 'expense'" class="space-y-6">
                @if($expenseBreakdowns->isEmpty())
                    <div class="flex flex-col items-center justify-center py-10 text-gray-400">
                        <span class="text-3xl mb-2">📊</span>
                        <p class="text-xs font-semibold">Tidak ada pengeluaran bulan ini</p>
                    </div>
                @else
                    <div class="flex flex-col sm:flex-row items-center justify-center gap-6">
                        <!-- Chart container -->
                        <div class="relative w-44 h-44 flex-shrink-0">
                            <canvas id="expenseDonutChart" width="176" height="176"></canvas>
                            <div class="absolute inset-0 flex flex-col items-center justify-center pointer-events-none text-center">
                                <span class="text-[9px] uppercase font-bold text-gray-400 tracking-wider">Total</span>
                                <span class="text-[10px] sm:text-xs font-extrabold text-navy dark:text-white truncate max-w-[120px]">
                                    Rp{{ number_format($report['expense'], 0, ',', '.') }}
                                </span>
                            </div>
                        </div>

                        <!-- Legend list -->
                        <div class="flex-1 w-full space-y-2">
                            @foreach($expenseBreakdowns->take(5) as $index => $b)
                                @php
                                    $pct = $report['expense'] > 0 ? round(($b->total / $report['expense']) * 100) : 0;
                                @endphp
                                <div class="flex items-center justify-between text-xs font-semibold">
                                    <div class="flex items-center gap-2">
                                        <span class="w-3 h-3 rounded-full flex-shrink-0" style="background-color: {{ $b->category->color ?? $colorPalettes[$index % 9] }}"></span>
                                        <span class="text-gray-500 truncate max-w-[120px]">{{ $b->category->name }}</span>
                                    </div>
                                    <span class="text-navy dark:text-white">{{ $pct }}%</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            <!-- Income Donut Chart -->
            <div x-show="activeTab === 'income'" class="space-y-6">
                @if($incomeBreakdowns->isEmpty())
                    <div class="flex flex-col items-center justify-center py-10 text-gray-400">
                        <span class="text-3xl mb-2">📊</span>
                        <p class="text-xs font-semibold">Tidak ada pemasukan bulan ini</p>
                    </div>
                @else
                    <div class="flex flex-col sm:flex-row items-center justify-center gap-6">
                        <!-- Chart container -->
                        <div class="relative w-44 h-44 flex-shrink-0">
                            <canvas id="incomeDonutChart" width="176" height="176"></canvas>
                            <div class="absolute inset-0 flex flex-col items-center justify-center pointer-events-none text-center">
                                <span class="text-[9px] uppercase font-bold text-gray-400 tracking-wider">Total</span>
                                <span class="text-[10px] sm:text-xs font-extrabold text-navy dark:text-white truncate max-w-[120px]">
                                    Rp{{ number_format($report['income'], 0, ',', '.') }}
                                </span>
                            </div>
                        </div>

                        <!-- Legend list -->
                        <div class="flex-1 w-full space-y-2">
                            @foreach($incomeBreakdowns->take(5) as $index => $b)
                                @php
                                    $pct = $report['income'] > 0 ? round(($b->total / $report['income']) * 100) : 0;
                                @endphp
                                <div class="flex items-center justify-between text-xs font-semibold">
                                    <div class="flex items-center gap-2">
                                        <span class="w-3 h-3 rounded-full flex-shrink-0" style="background-color: {{ $b->category->color ?? $colorPalettes[$index % 9] }}"></span>
                                        <span class="text-gray-500 truncate max-w-[120px]">{{ $b->category->name }}</span>
                                    </div>
                                    <span class="text-navy dark:text-white">{{ $pct }}%</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

        </div>

        <!-- CATEGORIES LIST WITH PROGRESS BARS -->
        <div class="bg-white dark:bg-navy p-6 rounded-[32px] border border-gray-100 dark:border-gray-800/40 shadow-[0_10px_30px_rgba(0,0,0,0.015)] space-y-4">
            <h3 class="text-xs font-bold text-navy dark:text-white uppercase tracking-wider">Rincian Kategori</h3>
            
            <!-- Expense items -->
            <div x-show="activeTab === 'expense'" class="space-y-4">
                @forelse($expenseBreakdowns as $index => $b)
                    @php
                        $pct = $report['expense'] > 0 ? round(($b->total / $report['expense']) * 100) : 0;
                    @endphp
                    <a href="{{ route('categories.show', $b->category_id) }}" class="block space-y-2 group">
                        <div class="flex items-center justify-between text-xs font-semibold">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-xl flex items-center justify-center" style="background-color: {{ ($b->category->color ?? $colorPalettes[$index % 9]) . '15' }}">
                                    <span class="text-base">{{ $b->category->icon ?? '💰' }}</span>
                                </div>
                                <span class="text-gray-500 group-hover:text-navy dark:group-hover:text-white transition-colors">{{ $b->category->name }}</span>
                            </div>
                            <div class="text-right">
                                <span class="text-navy dark:text-white font-extrabold">Rp{{ number_format($b->total, 0, ',', '.') }}</span>
                                <span class="text-gray-400 ml-1">({{ $pct }}%)</span>
                            </div>
                        </div>
                        <div class="w-full bg-gray-50 dark:bg-gray-800/60 rounded-full h-1.5 overflow-hidden">
                            <div class="h-1.5 rounded-full transition-all duration-500" style="width: {{ $pct }}%; background-color: {{ $b->category->color ?? $colorPalettes[$index % 9] }}"></div>
                        </div>
                    </a>
                @empty
                    <p class="text-xs text-gray-400 text-center py-4">Belum ada rincian pengeluaran</p>
                @endforelse
            </div>

            <!-- Income items -->
            <div x-show="activeTab === 'income'" class="space-y-4">
                @forelse($incomeBreakdowns as $index => $b)
                    @php
                        $pct = $report['income'] > 0 ? round(($b->total / $report['income']) * 100) : 0;
                    @endphp
                    <a href="{{ route('categories.show', $b->category_id) }}" class="block space-y-2 group">
                        <div class="flex items-center justify-between text-xs font-semibold">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-xl flex items-center justify-center" style="background-color: {{ ($b->category->color ?? $colorPalettes[$index % 9]) . '15' }}">
                                    <span class="text-base">{{ $b->category->icon ?? '💰' }}</span>
                                </div>
                                <span class="text-gray-500 group-hover:text-navy dark:group-hover:text-white transition-colors">{{ $b->category->name }}</span>
                            </div>
                            <div class="text-right">
                                <span class="text-navy dark:text-white font-extrabold">Rp{{ number_format($b->total, 0, ',', '.') }}</span>
                                <span class="text-gray-400 ml-1">({{ $pct }}%)</span>
                            </div>
                        </div>
                        <div class="w-full bg-gray-50 dark:bg-gray-800/60 rounded-full h-1.5 overflow-hidden">
                            <div class="h-1.5 rounded-full transition-all duration-500" style="width: {{ $pct }}%; background-color: {{ $b->category->color ?? $colorPalettes[$index % 9] }}"></div>
                        </div>
                    </a>
                @empty
                    <p class="text-xs text-gray-400 text-center py-4">Belum ada rincian pemasukan</p>
                @endforelse
            </div>
        </div>

        <!-- DAILY OVERVIEW GROUPED TRANSACTIONS -->
        <div class="space-y-3">
            <h3 class="text-sm font-bold text-navy dark:text-white uppercase tracking-wider">Daily Overview</h3>
            
            @if($groupedTransactions->isEmpty())
                <div class="bg-white dark:bg-navy p-8 rounded-[32px] text-center border border-gray-100 dark:border-gray-800/40 text-gray-400">
                    <p class="text-xs">Belum ada transaksi bulan ini</p>
                </div>
            @else
                <div class="space-y-4">
                    @foreach($groupedTransactions as $dateString => $txs)
                        @php
                            $dateObj = \Carbon\Carbon::parse($dateString);
                            // Sum income vs expenses for this day
                            $dayIncome = (float) $txs->where('type', 'income')->sum('amount');
                            $dayExpense = (float) $txs->where('type', 'expense')->sum('amount');
                            $dayDiff = $dayIncome - $dayExpense;
                        @endphp
                        <div class="space-y-2">
                            <!-- Date divider row -->
                            <div class="flex items-center justify-between text-xs font-bold text-gray-400 px-1">
                                <span>{{ $dateObj->translatedFormat('l, d F Y') }}</span>
                                <span class="font-extrabold {{ $dayDiff >= 0 ? 'text-emerald-600 dark:text-emerald-400' : 'text-navy dark:text-white' }}">
                                    {{ $dayDiff >= 0 ? '+' : '-' }}Rp{{ number_format(abs($dayDiff), 0, ',', '.') }}
                                </span>
                            </div>

                            <!-- Cards under date -->
                            <div class="space-y-2">
                                @foreach($txs as $tx)
                                    <div class="bg-white dark:bg-navy border border-gray-100 dark:border-gray-800/40 rounded-[24px] p-4 shadow-[0_4px_20px_rgba(0,0,0,0.01)] flex items-center justify-between">
                                        <div class="flex items-center gap-3">
                                            <div class="w-10 h-10 rounded-xl flex items-center justify-center text-lg flex-shrink-0" style="background-color: {{ ($tx->category->color ?? '#6366f1') . '15' }}">
                                                {{ $tx->category->icon ?? '💰' }}
                                            </div>
                                            <div>
                                                <h4 class="text-xs font-bold text-navy dark:text-white">{{ $tx->description }}</h4>
                                                <div class="flex items-center gap-1.5 text-[9px] text-gray-400 font-semibold mt-0.5">
                                                    <span>{{ $tx->category->name ?? '-' }}</span>
                                                    <span>•</span>
                                                    <span>{{ $tx->created_at->format('H:i') }}</span>
                                                </div>
                                            </div>
                                        </div>
                                        <span class="text-xs font-extrabold {{ $tx->type === 'income' ? 'text-emerald-600 dark:text-emerald-400' : 'text-navy dark:text-white' }}">
                                            {{ $tx->type === 'income' ? '+' : '-' }}Rp{{ number_format($tx->amount, 0, ',', '.') }}
                                        </span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- EXPORTS PANEL -->
        <div class="bg-white dark:bg-navy p-6 rounded-[32px] border border-gray-100 dark:border-gray-800/40 shadow-[0_10px_30px_rgba(0,0,0,0.015)] space-y-4">
            <h3 class="text-xs font-bold text-navy dark:text-white uppercase tracking-wider">Export Laporan</h3>
            <div class="grid grid-cols-2 gap-4">
                <form method="POST" action="{{ route('reports.pdf') }}">
                    @csrf
                    <input type="hidden" name="month" value="{{ $month }}">
                    <input type="hidden" name="year" value="{{ $year }}">
                    <button type="submit" class="w-full py-3 bg-red-50 hover:bg-red-100 text-red-700 dark:bg-rose-950/20 dark:text-rose-300 dark:hover:bg-rose-950/40 text-xs font-bold rounded-2xl flex items-center justify-center gap-2 border border-red-100/50 dark:border-rose-900/30 transition-all">
                        📄 Export PDF
                    </button>
                </form>
                <form method="POST" action="{{ route('reports.excel') }}">
                    @csrf
                    <input type="hidden" name="month" value="{{ $month }}">
                    <input type="hidden" name="year" value="{{ $year }}">
                    <button type="submit" class="w-full py-3 bg-emerald-50 hover:bg-emerald-100 text-emerald-700 dark:bg-emerald-950/20 dark:text-emerald-300 dark:hover:bg-emerald-950/40 text-xs font-bold rounded-2xl flex items-center justify-center gap-2 border border-emerald-100/50 dark:border-emerald-900/30 transition-all">
                        📊 Export Excel
                    </button>
                </form>
            </div>
        </div>

    </div>

    @push('scripts')
    <script type="module">
        const expenseData = {{ Js::from($expenseBreakdowns) }};
        const incomeData = {{ Js::from($incomeBreakdowns) }};
        const colorPalettes = {{ Js::from($colorPalettes) }};

        // Render Expense Donut
        if (expenseData.length > 0) {
            new Chart(document.getElementById('expenseDonutChart'), {
                type: 'doughnut',
                data: {
                    labels: expenseData.map(e => e.category?.name ?? 'Lainnya'),
                    datasets: [{
                        data: expenseData.map(e => parseFloat(e.total)),
                        backgroundColor: expenseData.map((e, i) => e.category?.color ?? colorPalettes[i % 9]),
                        borderWidth: 0,
                        hoverOffset: 6
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '72%',
                    plugins: { legend: { display: false } }
                }
            });
        }

        // Render Income Donut
        if (incomeData.length > 0) {
            new Chart(document.getElementById('incomeDonutChart'), {
                type: 'doughnut',
                data: {
                    labels: incomeData.map(e => e.category?.name ?? 'Lainnya'),
                    datasets: [{
                        data: incomeData.map(e => parseFloat(e.total)),
                        backgroundColor: incomeData.map((e, i) => e.category?.color ?? colorPalettes[i % 9]),
                        borderWidth: 0,
                        hoverOffset: 6
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '72%',
                    plugins: { legend: { display: false } }
                }
            });
        }
    </script>
    @endpush
</x-app-layout>
