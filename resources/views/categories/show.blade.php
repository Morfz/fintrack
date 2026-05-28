<x-app-layout>
    @section('title', 'Kategori: ' . $category->name)

    @php
        // Calculate previous and next months for switcher
        $prevMonth = $month == 1 ? 12 : $month - 1;
        $prevYear = $month == 1 ? $year - 1 : $year;
        $nextMonth = $month == 12 ? 1 : $month + 1;
        $nextYear = $month == 12 ? $year + 1 : $year;

        // Custom palette of purples/indigo colors for descriptions donut chart
        $purplePalettes = ['#6366f1', '#818cf8', '#a5b4fc', '#c7d2fe', '#e0e7ff'];
    @endphp

    <div class="px-6 py-6 max-w-2xl mx-auto space-y-6">

        <!-- HEADER WITH BACK Tombol -->
        <div class="flex items-center justify-between">
            <a href="{{ route('reports.index') }}" class="p-2 bg-white dark:bg-navy border border-gray-100 dark:border-gray-800 rounded-2xl text-gray-500 hover:text-navy dark:hover:text-white transition-all shadow-sm">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
            </a>
            <h1 class="text-xl font-extrabold text-navy dark:text-white tracking-tight">
                {{ $category->name }}
            </h1>
            <div class="w-9 h-9"></div> <!-- Empty spacer for balance -->
        </div>

        <!-- FILTER PERIODE (Weekly, Monthly, Yearly, Custom) -->
        <div class="flex items-center justify-between bg-white/50 dark:bg-navy/30 p-1.5 rounded-full shadow-[0_4px_20px_rgba(0,0,0,0.02)] border border-gray-100 dark:border-gray-800/30">
            <button class="flex-1 text-center py-2 px-3 rounded-full text-xs font-bold text-gray-400 hover:text-navy dark:hover:text-white transition-all">Weekly</button>
            <button class="flex-1 text-center py-2 px-3 rounded-full text-xs font-bold bg-navy text-white dark:bg-white dark:text-navy transition-all">Monthly</button>
            <button class="flex-1 text-center py-2 px-3 rounded-full text-xs font-bold text-gray-400 hover:text-navy dark:hover:text-white transition-all">Yearly</button>
            <button class="flex-1 text-center py-2 px-3 rounded-full text-xs font-bold text-gray-400 hover:text-navy dark:hover:text-white transition-all">Custom Range</button>
        </div>

        <!-- MONTH SWITCHER -->
        <div class="flex items-center justify-between px-4">
            <a href="{{ route('categories.show', [$category->id, 'month' => $prevMonth, 'year' => $prevYear]) }}" class="p-1.5 rounded-xl hover:bg-gray-100 dark:hover:bg-gray-800 text-gray-400 transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
            </a>
            <span class="text-sm font-extrabold text-navy dark:text-white">
                {{ \Carbon\Carbon::createFromDate($year, $month, 1)->translatedFormat('F Y') }}
            </span>
            <a href="{{ route('categories.show', [$category->id, 'month' => $nextMonth, 'year' => $nextYear]) }}" class="p-1.5 rounded-xl hover:bg-gray-100 dark:hover:bg-gray-800 text-gray-400 transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
            </a>
        </div>

        <!-- TWO SUMMARY CARDS -->
        <div class="grid grid-cols-2 gap-4">
            <!-- Total Card -->
            <div class="bg-white dark:bg-navy p-5 rounded-[24px] border border-gray-100 dark:border-gray-800/40 shadow-[0_8px_30px_rgba(0,0,0,0.015)] space-y-4">
                <div class="flex items-center justify-between text-gray-400">
                    <div class="w-8 h-8 rounded-xl bg-purple-100 dark:bg-purple-950/40 text-purple-600 dark:text-purple-300 flex items-center justify-center">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <span class="text-[10px] uppercase font-bold tracking-wider">Total</span>
                </div>
                <div>
                    <span class="block text-xs text-gray-400 font-semibold">Pengeluaran</span>
                    <span class="text-base sm:text-lg font-extrabold text-navy dark:text-white">Rp{{ number_format($totalSpent, 2, ',', '.') }}</span>
                </div>
            </div>

            <!-- Top Subcategory Card -->
            <div class="bg-white dark:bg-navy p-5 rounded-[24px] border border-gray-100 dark:border-gray-800/40 shadow-[0_8px_30px_rgba(0,0,0,0.015)] space-y-4">
                <div class="flex items-center justify-between text-gray-400">
                    <div class="w-8 h-8 rounded-xl bg-purple-100 dark:bg-purple-950/40 text-purple-600 dark:text-purple-300 flex items-center justify-center">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8H5a2 2 0 00-2 2v10a2 2 0 002 2h14a2 2 0 002-2v-10a2 2 0 00-2-2h-7m1 0V5a2 2 0 00-2-2H8a2 2 0 00-2 2v3m4 0h4"/></svg>
                    </div>
                    <span class="text-[10px] uppercase font-bold tracking-wider">Top Sub</span>
                </div>
                <div>
                    <span class="block text-xs text-gray-400 font-semibold">Paling Sering</span>
                    <span class="text-base sm:text-lg font-extrabold text-navy dark:text-white truncate block max-w-full" title="{{ $topSubcategoryName }}">{{ $topSubcategoryName }}</span>
                </div>
            </div>
        </div>

        <!-- DONUT CHART (Subcategory breakdown) -->
        <div class="bg-white dark:bg-navy p-6 rounded-[32px] border border-gray-100 dark:border-gray-800/40 shadow-[0_10px_30px_rgba(0,0,0,0.015)] space-y-6">
            <h3 class="text-xs font-bold text-navy dark:text-white uppercase tracking-wider">Proporsi Pengeluaran</h3>
            
            @if($subcategories->isEmpty())
                <div class="flex flex-col items-center justify-center py-10 text-gray-400">
                    <span class="text-3xl mb-2">📊</span>
                    <p class="text-xs font-semibold">Tidak ada transaksi di periode ini</p>
                </div>
            @else
                <!-- Chart Area -->
                <div class="flex flex-col sm:flex-row items-center justify-center gap-6">
                    <!-- Canvas wrapper with centered total text -->
                    <div class="relative w-44 h-44 flex-shrink-0">
                        <canvas id="subDonutChart" width="176" height="176"></canvas>
                        <div class="absolute inset-0 flex flex-col items-center justify-center pointer-events-none text-center">
                            <span class="text-[9px] uppercase font-bold text-gray-400 tracking-wider">Total</span>
                            <span class="text-[10px] sm:text-xs font-extrabold text-navy dark:text-white truncate max-w-[120px]">
                                Rp{{ number_format($totalSpent, 0, ',', '.') }}
                            </span>
                        </div>
                    </div>

                    <!-- Custom legend -->
                    <div class="flex-1 w-full space-y-2">
                        @foreach($subcategories->take(5) as $index => $sub)
                            <div class="flex items-center justify-between text-xs font-semibold">
                                <div class="flex items-center gap-2">
                                    <span class="w-3 h-3 rounded-full flex-shrink-0" style="background-color: {{ $purplePalettes[$index % 5] }}"></span>
                                    <span class="text-gray-500 truncate max-w-[120px]">{{ $sub->name }}</span>
                                </div>
                                <span class="text-navy dark:text-white">{{ $sub->percentage }}%</span>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Subcategory progress bar details -->
                <div class="space-y-4 pt-4 border-t border-gray-50 dark:border-gray-800/40">
                    @foreach($subcategories as $index => $sub)
                        <div class="space-y-2">
                            <div class="flex items-center justify-between text-xs font-semibold">
                                <span class="text-gray-500">{{ $sub->name }}</span>
                                <div class="text-right">
                                    <span class="text-navy dark:text-white font-extrabold">Rp{{ number_format($sub->total, 0, ',', '.') }}</span>
                                    <span class="text-gray-400 ml-1">({{ $sub->percentage }}%)</span>
                                </div>
                            </div>
                            <div class="w-full bg-gray-50 dark:bg-gray-800 rounded-full h-1.5 overflow-hidden">
                                <div class="h-1.5 rounded-full transition-all duration-500" style="width: {{ $sub->percentage }}%; background-color: {{ $purplePalettes[$index % 5] }}"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- DAILY SPENDING BAR CHART -->
        <div class="bg-white dark:bg-navy p-6 rounded-[32px] border border-gray-100 dark:border-gray-800/40 shadow-[0_10px_30px_rgba(0,0,0,0.015)] space-y-4">
            <h3 class="text-xs font-bold text-navy dark:text-white uppercase tracking-wider">Tren Harian</h3>
            @if($transactions->isEmpty())
                <div class="flex flex-col items-center justify-center py-6 text-gray-400">
                    <p class="text-xs">Belum ada pengeluaran harian</p>
                </div>
            @else
                <div class="h-32 w-full">
                    <canvas id="subBarChart" class="w-full h-full"></canvas>
                </div>
            @endif
        </div>

        <!-- RECENT TRANSACTIONS (Grouped by Date) -->
        <div class="space-y-3">
            <h3 class="text-sm font-bold text-navy dark:text-white uppercase tracking-wider">Recent Transactions</h3>
            
            @if($groupedTransactions->isEmpty())
                <div class="bg-white dark:bg-navy p-8 rounded-[32px] text-center border border-gray-100 dark:border-gray-800/40 text-gray-400">
                    <p class="text-xs">Belum ada transaksi pengeluaran</p>
                </div>
            @else
                <div class="space-y-4">
                    @foreach($groupedTransactions as $dateString => $txs)
                        @php
                            $dateObj = \Carbon\Carbon::parse($dateString);
                            $dayTotal = (float) $txs->sum('amount');
                        @endphp
                        <div class="space-y-2">
                            <!-- Date group header -->
                            <div class="flex items-center justify-between text-xs font-bold text-gray-400 px-1">
                                <span>{{ $dateObj->translatedFormat('l, d F Y') }}</span>
                                <span class="text-navy dark:text-white font-extrabold">-Rp{{ number_format($dayTotal, 0, ',', '.') }}</span>
                            </div>

                            <!-- List of transaction cards for this date -->
                            <div class="space-y-2">
                                @foreach($txs as $tx)
                                    <div class="bg-white dark:bg-navy border border-gray-100 dark:border-gray-800/40 rounded-[24px] p-4 shadow-[0_4px_20px_rgba(0,0,0,0.01)] flex items-center justify-between hover:scale-[1.005] transition-all">
                                        <div class="flex items-center gap-3">
                                            <div class="w-10 h-10 rounded-xl bg-purple-100 dark:bg-purple-950/40 text-purple-600 dark:text-purple-300 flex items-center justify-center text-lg flex-shrink-0">
                                                {{ $category->icon }}
                                            </div>
                                            <div>
                                                <h4 class="text-xs font-bold text-navy dark:text-white">{{ $tx->description }}</h4>
                                                <div class="flex items-center gap-1.5 text-[9px] text-gray-400 font-semibold mt-0.5">
                                                    <span>Cash</span>
                                                    <span>•</span>
                                                    <span>{{ $tx->created_at->format('H:i') }}</span>
                                                </div>
                                            </div>
                                        </div>
                                        <span class="text-xs font-extrabold text-navy dark:text-white">
                                            -Rp{{ number_format($tx->amount, 0, ',', '.') }}
                                        </span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

    </div>

    @push('scripts')
    <script type="module">
        const subData = {{ Js::from($subcategories) }};
        const dailyData = {{ Js::from($dailyTrend) }};
        const isDark = localStorage.getItem('darkMode') === 'true';
        const textColor = isDark ? '#9ca3af' : '#6b7280';
        const gridColor = isDark ? 'rgba(255,255,255,0.05)' : 'rgba(0,0,0,0.05)';
        const purplePalettes = {{ Js::from($purplePalettes) }};

        // Donut Chart
        if (subData.length > 0) {
            new Chart(document.getElementById('subDonutChart'), {
                type: 'doughnut',
                data: {
                    labels: subData.map(s => s.name),
                    datasets: [{
                        data: subData.map(s => parseFloat(s.total)),
                        backgroundColor: purplePalettes.slice(0, subData.length),
                        borderWidth: 0,
                        hoverOffset: 6
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '72%',
                    plugins: {
                        legend: { display: false }
                    }
                }
            });
        }

        // Daily Bar Chart
        if (dailyData.data && dailyData.data.length > 0) {
            new Chart(document.getElementById('subBarChart'), {
                type: 'bar',
                data: {
                    labels: dailyData.labels,
                    datasets: [{
                        label: 'Pengeluaran',
                        data: dailyData.data,
                        backgroundColor: '#6366f1',
                        borderRadius: 4,
                        barThickness: 6
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        x: {
                            grid: { display: false },
                            ticks: { color: textColor, maxTicksLimit: 12, font: { size: 9 } }
                        },
                        y: {
                            grid: { color: gridColor },
                            ticks: {
                                color: textColor,
                                font: { size: 9 },
                                callback: v => v >= 1000 ? (v/1000).toFixed(0)+'K' : v
                            }
                        }
                    }
                }
            });
        }
    </script>
    @endpush
</x-app-layout>
