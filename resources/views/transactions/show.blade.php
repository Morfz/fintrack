<x-app-layout>
    @section('title', 'Detail Transaksi')

    <div class="px-6 py-6 max-w-md mx-auto space-y-6 animate-fade-in">
        
        <!-- HEADER SECTION -->
        <div class="flex items-center justify-between">
            <a href="{{ route('transactions.index') }}" class="p-2 bg-white dark:bg-navy border border-gray-100 dark:border-gray-800 rounded-2xl text-gray-500 hover:text-navy dark:hover:text-white transition-all shadow-sm">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
            </a>
            <h1 class="text-xl font-extrabold text-navy dark:text-white tracking-tight">
                Transaction Details
            </h1>
            
            <div class="flex gap-1.5">
                <a href="{{ route('transactions.edit', $transaction) }}" class="p-2 bg-white dark:bg-navy border border-gray-100 dark:border-gray-800 rounded-2xl text-gray-500 hover:text-navy dark:hover:text-white transition-all shadow-sm">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                </a>
                <form method="POST" action="{{ route('transactions.destroy', $transaction) }}" onsubmit="return confirm('Hapus transaksi ini?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="p-2 bg-red-50 dark:bg-rose-950/20 text-red-500 hover:text-red-700 dark:text-rose-400 border border-red-100/50 dark:border-rose-900/30 rounded-2xl transition-colors shadow-sm">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                    </button>
                </form>
            </div>
        </div>

        <!-- AMOUNT CARD (Navy / Teal Gradient) -->
        <div class="relative overflow-hidden rounded-[32px] bg-gradient-to-br from-navy to-navy-light text-white p-6 shadow-lg border border-gray-800/40">
            <div class="absolute -right-8 -top-8 w-24 h-24 bg-white/5 rounded-full blur-xl pointer-events-none"></div>
            
            <div class="space-y-4">
                <div class="flex items-center justify-between">
                    <span class="text-[10px] uppercase font-bold tracking-wider text-gray-300">
                        {{ $transaction->type === 'income' ? 'Pemasukan' : 'Pengeluaran' }}
                    </span>
                    <span class="w-3.5 h-3.5 rounded-full" style="background-color: {{ $transaction->category->color ?? '#6366f1' }}"></span>
                </div>
                
                <div>
                    <h2 class="text-3xl font-extrabold tracking-tight">
                        Rp{{ number_format($transaction->amount, 2, ',', '.') }}
                    </h2>
                    <p class="text-[10px] text-gray-400 font-semibold mt-1">
                        {{ $transaction->date->translatedFormat('d F Y') }}
                    </p>
                </div>
            </div>
        </div>

        <!-- DATA DETAILS ROW CONTAINER -->
        <div class="bg-white dark:bg-navy p-6 rounded-[32px] border border-gray-100 dark:border-gray-800/40 shadow-[0_8px_30px_rgba(0,0,0,0.015)] space-y-4">
            
            <div class="flex items-center justify-between text-xs font-semibold">
                <span class="text-gray-400">Deskripsi</span>
                <span class="text-navy dark:text-white font-extrabold">{{ $transaction->description }}</span>
            </div>

            <div class="flex items-center justify-between text-xs font-semibold">
                <span class="text-gray-400">Kategori</span>
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-xl font-bold" style="background-color: {{ ($transaction->category->color ?? '#6366f1') . '15' }}; color: {{ $transaction->category->color ?? '#6366f1' }}">
                    {{ $transaction->category->icon ?? '' }} {{ $transaction->category->name ?? '-' }}
                </span>
            </div>

            <div class="flex items-center justify-between text-xs font-semibold">
                <span class="text-gray-400">Metode Pembayaran</span>
                <span class="text-navy dark:text-white font-bold">Cash</span>
            </div>

            @if($transaction->note)
                <div class="pt-3 border-t border-gray-50 dark:border-gray-800/40 space-y-1">
                    <span class="text-[10px] uppercase font-bold text-gray-400 tracking-wider block">Catatan Tambahan</span>
                    <p class="text-xs text-navy dark:text-white font-semibold leading-relaxed">{{ $transaction->note }}</p>
                </div>
            @endif

            @if($transaction->receipt_path)
                <div class="pt-4 border-t border-gray-50 dark:border-gray-800/40 space-y-3">
                    <span class="text-[10px] uppercase font-bold text-gray-400 tracking-wider block">Bukti Transaksi</span>
                    
                    <a href="{{ route('transactions.receipt', $transaction) }}" target="_blank" class="w-full py-3 bg-pastel-green dark:bg-emerald-950/20 text-pastel-green-text dark:text-emerald-300 rounded-2xl font-bold text-xs flex items-center justify-center gap-2 border border-emerald-100/50 dark:border-emerald-900/30 hover:scale-[1.01] transition-all">
                        🔍 Lihat Struk Pembayaran
                    </a>
                </div>
            @endif
        </div>

    </div>
</x-app-layout>
