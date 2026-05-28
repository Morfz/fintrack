<x-app-layout>
    @section('title', 'Transaksi')

    @php
        // Group transactions by date for a premium timeline view
        $groupedTransactions = $transactions->groupBy(function($tx) {
            return $tx->date->format('Y-m-d');
        });
        
        $colorPalettes = ['#6366f1', '#f59e0b', '#10b981', '#ec4899', '#3b82f6'];
    @endphp

    <div class="px-6 py-6 max-w-2xl mx-auto space-y-6 animate-fade-in" x-data="{ showFilter: {{ request()->hasAny(['search','type','category_id','date_from','date_to']) ? 'true' : 'false' }} }">
        
        <!-- HEADER SECTION -->
        <div class="flex items-center justify-between">
            <h1 class="text-2xl font-extrabold text-navy dark:text-white tracking-tight">
                Transaksi Saya
            </h1>
            
            <div class="flex items-center gap-2">
                <button @click="showFilter = !showFilter" :class="showFilter ? 'bg-navy text-white dark:bg-white dark:text-navy border-transparent' : 'bg-white dark:bg-navy text-gray-500 hover:text-navy dark:hover:text-white border-gray-100 dark:border-gray-800'" class="flex items-center gap-1.5 px-4 py-2 text-xs font-bold rounded-2xl border transition-all shadow-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3c2.755 0 5.455.477 8 1.4V7.5L14 13.5v5.5l-4 2v-7.5L4 7.5V4.4A23.959 23.959 0 0112 3z"/></svg>
                    Filter
                    @if(request()->hasAny(['search','type','category_id','date_from','date_to']))
                        <span class="w-2 h-2 bg-amber-400 rounded-full"></span>
                    @endif
                </button>

                <a href="{{ route('transactions.create') }}" class="flex items-center gap-1.5 px-4 py-2 bg-navy dark:bg-white text-white dark:text-navy rounded-2xl hover:scale-[1.02] transition-all font-bold text-xs shadow-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                    </svg>
                    Tambah
                </a>
            </div>
        </div>

        <!-- WALLET BALANCES SYSTEM (Bank, E-Wallet, Cash Cards) -->
        <div class="space-y-3">
            <h3 class="text-xs font-bold text-gray-400 uppercase tracking-widest px-1">Dompet & Saldo</h3>
            <div class="grid grid-cols-3 gap-3">
                <!-- Bank Card -->
                <div class="bg-gradient-to-br from-indigo-500 to-blue-600 text-white rounded-3xl p-4 shadow-md space-y-3 relative overflow-hidden">
                    <div class="absolute -right-6 -bottom-6 w-20 h-20 bg-white/10 rounded-full blur-xl pointer-events-none"></div>
                    <div class="flex items-center justify-between">
                        <span class="text-[9px] uppercase tracking-wider font-extrabold opacity-75">Bank</span>
                        <span class="text-sm">🏦</span>
                    </div>
                    <div class="space-y-0.5">
                        <span class="block text-[8px] opacity-75 font-semibold">Saldo</span>
                        <span class="text-[11px] sm:text-xs font-extrabold tracking-tight truncate block">
                            Rp{{ number_format($walletBalances['Bank'], 0, ',', '.') }}
                        </span>
                    </div>
                </div>

                <!-- E-Wallet Card -->
                <div class="bg-gradient-to-br from-purple-500 to-pink-600 text-white rounded-3xl p-4 shadow-md space-y-3 relative overflow-hidden">
                    <div class="absolute -right-6 -bottom-6 w-20 h-20 bg-white/10 rounded-full blur-xl pointer-events-none"></div>
                    <div class="flex items-center justify-between">
                        <span class="text-[9px] uppercase tracking-wider font-extrabold opacity-75">E-Wallet</span>
                        <span class="text-sm">💳</span>
                    </div>
                    <div class="space-y-0.5">
                        <span class="block text-[8px] opacity-75 font-semibold">Saldo</span>
                        <span class="text-[11px] sm:text-xs font-extrabold tracking-tight truncate block">
                            Rp{{ number_format($walletBalances['E-Wallet'], 0, ',', '.') }}
                        </span>
                    </div>
                </div>

                <!-- Cash Card -->
                <div class="bg-gradient-to-br from-emerald-500 to-teal-600 text-white rounded-3xl p-4 shadow-md space-y-3 relative overflow-hidden">
                    <div class="absolute -right-6 -bottom-6 w-20 h-20 bg-white/10 rounded-full blur-xl pointer-events-none"></div>
                    <div class="flex items-center justify-between">
                        <span class="text-[9px] uppercase tracking-wider font-extrabold opacity-75">Cash</span>
                        <span class="text-sm">💵</span>
                    </div>
                    <div class="space-y-0.5">
                        <span class="block text-[8px] opacity-75 font-semibold">Saldo</span>
                        <span class="text-[11px] sm:text-xs font-extrabold tracking-tight truncate block">
                            Rp{{ number_format($walletBalances['Cash'], 0, ',', '.') }}
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- FILTER PANEL (Collapsible widget) -->
        <div x-show="showFilter" x-transition class="bg-white dark:bg-navy border border-gray-100 dark:border-gray-800/40 rounded-[28px] p-5 shadow-[0_8px_30px_rgba(0,0,0,0.01)]">
            <form method="GET" action="{{ route('transactions.index') }}" class="space-y-4">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div class="sm:col-span-2">
                        <label class="block text-[9px] uppercase font-bold text-gray-400 tracking-wider mb-1.5">Kata Kunci</label>
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari catatan..." class="text-xs font-semibold bg-gray-50 dark:bg-navy-dark border-transparent focus:border-navy dark:focus:border-white h-10">
                    </div>

                    <div>
                        <label class="block text-[9px] uppercase font-bold text-gray-400 tracking-wider mb-1.5">Jenis</label>
                        <select name="type" class="text-xs font-semibold bg-gray-50 dark:bg-navy-dark border-transparent focus:border-navy dark:focus:border-white h-10">
                            <option value="">Semua Jenis</option>
                            <option value="income" {{ request('type') === 'income' ? 'selected' : '' }}>Pemasukan</option>
                            <option value="expense" {{ request('type') === 'expense' ? 'selected' : '' }}>Pengeluaran</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-[9px] uppercase font-bold text-gray-400 tracking-wider mb-1.5">Kategori</label>
                        <select name="category_id" class="text-xs font-semibold bg-gray-50 dark:bg-navy-dark border-transparent focus:border-navy dark:focus:border-white h-10">
                            <option value="">Semua Kategori</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->icon }} {{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-[9px] uppercase font-bold text-gray-400 tracking-wider mb-1.5">Dompet / Sumber</label>
                        <select name="wallet" class="text-xs font-semibold bg-gray-50 dark:bg-navy-dark border-transparent focus:border-navy dark:focus:border-white h-10">
                            <option value="">Semua Dompet</option>
                            <option value="Cash" {{ request('wallet') === 'Cash' ? 'selected' : '' }}>Cash</option>
                            <option value="Bank" {{ request('wallet') === 'Bank' ? 'selected' : '' }}>Bank</option>
                            <option value="E-Wallet" {{ request('wallet') === 'E-Wallet' ? 'selected' : '' }}>E-Wallet</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-[9px] uppercase font-bold text-gray-400 tracking-wider mb-1.5">Dari Tanggal</label>
                        <input type="date" name="date_from" value="{{ request('date_from') }}" class="text-xs font-semibold bg-gray-50 dark:bg-navy-dark border-transparent focus:border-navy dark:focus:border-white h-10">
                    </div>

                    <div>
                        <label class="block text-[9px] uppercase font-bold text-gray-400 tracking-wider mb-1.5">Sampai Tanggal</label>
                        <input type="date" name="date_to" value="{{ request('date_to') }}" class="text-xs font-semibold bg-gray-50 dark:bg-navy-dark border-transparent focus:border-navy dark:focus:border-white h-10">
                    </div>
                </div>

                <div class="flex gap-2 pt-2">
                    <button type="submit" class="flex-1 py-2.5 bg-navy dark:bg-white text-white dark:text-navy rounded-2xl font-bold text-xs hover:opacity-90">
                        Terapkan
                    </button>
                    <a href="{{ route('transactions.index') }}" class="flex-1 py-2.5 bg-gray-50 hover:bg-gray-100 dark:bg-navy-dark dark:hover:bg-gray-800 text-center text-gray-500 dark:text-gray-300 rounded-2xl font-bold text-xs border border-gray-100 dark:border-gray-850">
                        Reset
                    </a>
                </div>
            </form>
        </div>

        <!-- TIMELINE TRANSACTION GROUPS -->
        @if($transactions->isEmpty())
            <div class="bg-white dark:bg-navy p-12 rounded-[32px] text-center border border-gray-100 dark:border-gray-800/40 text-gray-400 flex flex-col items-center justify-center">
                <span class="text-4xl mb-3">💸</span>
                <p class="text-xs font-bold text-navy dark:text-white">Tidak ada transaksi ditemukan</p>
                <p class="text-[10px] text-gray-400 mt-1">Belum ada catatan keuangan yang sesuai filter Anda.</p>
                <a href="{{ route('transactions.create') }}" class="mt-4 px-5 py-2.5 bg-navy dark:bg-white text-white dark:text-navy rounded-full text-xs font-bold">Catat Sekarang</a>
            </div>
        @else
            <div class="space-y-6">
                @foreach($groupedTransactions as $dateString => $txs)
                    @php
                        $dateObj = \Carbon\Carbon::parse($dateString);
                        // Calculate total for this day
                        $dayIncome = (float) $txs->where('type', 'income')->sum('amount');
                        $dayExpense = (float) $txs->where('type', 'expense')->sum('amount');
                        $dayDiff = $dayIncome - $dayExpense;
                    @endphp
                    <div class="space-y-2">
                        <!-- Date Divider Row -->
                        <div class="flex items-center justify-between text-xs font-bold text-gray-400 px-1">
                            <span>{{ $dateObj->translatedFormat('l, d F Y') }}</span>
                            <span class="font-extrabold {{ $dayDiff >= 0 ? 'text-emerald-600 dark:text-emerald-400' : 'text-navy dark:text-white' }}">
                                {{ $dayDiff >= 0 ? '+' : '-' }}Rp{{ number_format(abs($dayDiff), 0, ',', '.') }}
                            </span>
                        </div>

                        <!-- Card List Under Date -->
                        <div class="space-y-2">
                            @foreach($txs as $tx)
                                <a href="{{ route('transactions.show', $tx) }}" class="bg-white dark:bg-navy border border-gray-100 dark:border-gray-800/40 rounded-[24px] p-4 shadow-[0_4px_20px_rgba(0,0,0,0.01)] hover:shadow-[0_4px_20px_rgba(0,0,0,0.025)] transition-all flex items-center justify-between hover:scale-[1.005] group">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-xl flex items-center justify-center text-lg flex-shrink-0" style="background-color: {{ ($tx->category->color ?? '#6366f1') . '15' }}">
                                            {{ $tx->category->icon ?? '💰' }}
                                        </div>
                                        <div>
                                            <h4 class="text-xs font-bold text-navy dark:text-white truncate max-w-[130px] sm:max-w-[200px]">{{ $tx->description }}</h4>
                                            <div class="flex items-center gap-1.5 text-[9px] text-gray-400 font-semibold mt-0.5">
                                                <span>{{ $tx->category->name ?? '-' }}</span>
                                                <span>•</span>
                                                <span class="text-indigo-500 dark:text-indigo-400 font-bold">{{ $tx->wallet }}</span>
                                                @if($tx->receipt_path)
                                                    <span>•</span>
                                                    <span class="text-emerald-500">📎 Struk</span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                    <span class="text-xs font-extrabold {{ $tx->type === 'income' ? 'text-emerald-600 dark:text-emerald-400' : 'text-navy dark:text-white' }}">
                                        {{ $tx->type === 'income' ? '+' : '-' }}Rp{{ number_format($tx->amount, 0, ',', '.') }}
                                    </span>
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- PAGINATION -->
            <div class="pt-4">
                {{ $transactions->links() }}
            </div>
        @endif
    </div>
</x-app-layout>
