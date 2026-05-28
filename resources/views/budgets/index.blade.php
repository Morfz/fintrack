<x-app-layout>
    @section('title', 'Budget Bulanan')

    <div class="px-6 py-6 max-w-2xl mx-auto space-y-6 animate-fade-in" x-data="{ openForm: false }">
        
        <!-- HEADER SECTION & MONTH SELECTOR -->
        <div class="flex items-center justify-between">
            <h1 class="text-2xl font-extrabold text-navy dark:text-white tracking-tight">
                Budget Bulanan
            </h1>
            
            <form method="GET" action="{{ route('budgets.index') }}" class="flex items-center gap-2">
                <select name="month" onchange="this.form.submit()" class="text-xs font-bold border-gray-100 dark:border-gray-800 bg-white dark:bg-navy rounded-xl px-2.5 py-1.5 focus:ring-0 focus:border-navy text-gray-500 dark:text-gray-300">
                    @for($m = 1; $m <= 12; $m++)
                        <option value="{{ $m }}" {{ $m == $month ? 'selected' : '' }}>{{ \Carbon\Carbon::createFromDate(2000, $m, 1)->translatedFormat('M') }}</option>
                    @endfor
                </select>
                <select name="year" onchange="this.form.submit()" class="text-xs font-bold border-gray-100 dark:border-gray-800 bg-white dark:bg-navy rounded-xl px-2.5 py-1.5 focus:ring-0 focus:border-navy text-gray-500 dark:text-gray-300">
                    @for($y = now()->year; $y >= now()->year - 2; $y--)
                        <option value="{{ $y }}" {{ $y == $year ? 'selected' : '' }}>{{ $y }}</option>
                    @endfor
                </select>
            </form>
        </div>

        <!-- ADD NEW BUDGET FORM (Collapsible widget) -->
        @if($categories->isNotEmpty())
            <div class="bg-white dark:bg-navy p-5 rounded-[24px] border border-gray-100 dark:border-gray-800/40 shadow-[0_8px_30px_rgba(0,0,0,0.01)] space-y-4">
                <button @click="openForm = !openForm" class="flex items-center gap-2 text-xs font-bold text-navy dark:text-white">
                    <div class="w-6 h-6 rounded-full bg-navy/10 dark:bg-white/10 flex items-center justify-center">
                        <svg class="w-3.5 h-3.5 transition-transform duration-200" :class="openForm ? 'rotate-45' : ''" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                        </svg>
                    </div>
                    <span>Tambah Budget Kategori</span>
                </button>

                <div x-show="openForm" x-transition class="pt-2">
                    <form method="POST" action="{{ route('budgets.store') }}" class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        @csrf
                        <input type="hidden" name="month" value="{{ $month }}">
                        <input type="hidden" name="year" value="{{ $year }}">

                        <div>
                            <select name="category_id" required class="text-xs font-bold bg-gray-50 dark:bg-navy-dark border-transparent focus:border-navy dark:focus:border-white h-11">
                                <option value="">Pilih Kategori</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}">{{ $cat->icon }} {{ $cat->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="relative">
                            <span class="absolute left-4 top-1/2 -translate-y-1/2 text-xs font-bold text-gray-400">Rp</span>
                            <input type="number" name="amount" required min="1000" placeholder="1.000.000" class="w-full pl-10 text-xs font-semibold bg-gray-50 dark:bg-navy-dark border-transparent focus:border-navy dark:focus:border-white h-11">
                        </div>

                        <button type="submit" class="w-full h-11 bg-navy dark:bg-white text-white dark:text-navy rounded-2xl font-bold text-xs hover:scale-[1.01] transition-all flex items-center justify-center">
                            Simpan Budget
                        </button>
                    </form>
                </div>
            </div>
        @endif

        <!-- BUDGET LISTING CARDS -->
        @if($budgetProgress->isEmpty())
            <div class="bg-white dark:bg-navy p-12 rounded-[32px] text-center border border-gray-100 dark:border-gray-800/40 text-gray-400 flex flex-col items-center justify-center">
                <span class="text-4xl mb-3">📈</span>
                <p class="text-xs font-bold text-navy dark:text-white">Belum ada budget ditetapkan</p>
                <p class="text-[10px] text-gray-400 mt-1">Tambah budget di atas untuk mulai memantau pengeluaran Anda.</p>
            </div>
        @else
            <div class="space-y-4">
                @foreach($budgetProgress as $item)
                    <div class="bg-white dark:bg-navy rounded-[24px] p-5 border border-gray-100 dark:border-gray-800/40 shadow-[0_8px_30px_rgba(0,0,0,0.01)] space-y-4">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <a href="{{ route('categories.show', $item->category->id) }}" class="w-10 h-10 rounded-xl flex items-center justify-center text-lg" style="background-color: {{ ($item->category->color ?? '#6366f1') . '15' }}">
                                    {{ $item->category->icon ?? '💰' }}
                                </a>
                                <div>
                                    <a href="{{ route('categories.show', $item->category->id) }}" class="text-sm font-bold text-navy dark:text-white hover:underline">{{ $item->category->name }}</a>
                                    <p class="text-[10px] text-gray-400 font-semibold mt-0.5">Budget: Rp{{ number_format($item->amount, 0, ',', '.') }}</p>
                                </div>
                            </div>
                            
                            <div class="flex items-center gap-2">
                                <span class="text-xs font-extrabold px-2.5 py-1 rounded-full border 
                                    @if($item->status === 'danger') bg-rose-50 text-rose-700 dark:bg-rose-950/20 dark:text-rose-300 border-rose-100/50 dark:border-rose-900/30
                                    @elseif($item->status === 'warning') bg-amber-50 text-amber-700 dark:bg-amber-950/20 dark:text-amber-300 border-amber-100/50 dark:border-amber-900/30
                                    @else bg-emerald-50 text-emerald-700 dark:bg-emerald-950/20 dark:text-emerald-300 border-emerald-100/50 dark:border-emerald-900/30 @endif">
                                    {{ $item->percentage }}%
                                </span>
                                
                                <form method="POST" action="{{ route('budgets.destroy', $item->budget->id) }}" onsubmit="return confirm('Hapus budget untuk kategori ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="p-2 rounded-xl bg-gray-50 hover:bg-red-50 hover:text-red-500 dark:bg-navy-light text-gray-400 dark:hover:text-red-400 border border-gray-100 dark:border-gray-800 transition-colors">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </form>
                            </div>
                        </div>

                        <!-- Progress bar tracker -->
                        <div class="w-full bg-gray-100 dark:bg-gray-800 rounded-full h-1.5 overflow-hidden">
                            <div class="h-1.5 rounded-full transition-all duration-500
                                @if($item->status === 'danger') bg-rose-500
                                @elseif($item->status === 'warning') bg-amber-500
                                @else bg-emerald-500 @endif"
                                style="width: {{ min($item->percentage, 100) }}%">
                            </div>
                        </div>

                        <!-- Spending details -->
                        <div class="flex justify-between items-center text-[10px] font-semibold text-gray-400 px-0.5">
                            <span>Terpakai: <strong class="text-navy dark:text-white">Rp{{ number_format($item->spent, 0, ',', '.') }}</strong></span>
                            <span>Sisa: <strong class="{{ $item->remaining > 0 ? 'text-emerald-600 dark:text-emerald-400' : 'text-rose-600 dark:text-rose-400' }}">Rp{{ number_format($item->remaining, 0, ',', '.') }}</strong></span>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</x-app-layout>
