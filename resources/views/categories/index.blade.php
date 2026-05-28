<x-app-layout>
    @section('title', 'Kategori')

    <div class="px-6 py-6 max-w-2xl mx-auto space-y-6 animate-fade-in">
        
        <!-- HEADER -->
        <div class="flex items-center justify-between">
            <h1 class="text-2xl font-extrabold text-navy dark:text-white tracking-tight">
                Kategori Keuangan
            </h1>
            <a href="{{ route('categories.create') }}" class="flex items-center gap-1.5 px-4 py-2.5 bg-navy dark:bg-white text-white dark:text-navy rounded-2xl hover:scale-[1.02] transition-all font-bold text-xs shadow-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                </svg>
                Tambah
            </a>
        </div>

        <!-- INCOME CATEGORIES -->
        <div class="space-y-3">
            <h2 class="text-xs font-bold text-gray-400 uppercase tracking-widest px-1">Pemasukan</h2>
            <div class="grid grid-cols-2 gap-4">
                @foreach($categories->where('type', 'income') as $cat)
                    <div class="bg-white dark:bg-navy rounded-[24px] p-5 border border-gray-100 dark:border-gray-800/40 shadow-[0_8px_30px_rgba(0,0,0,0.01)] hover:shadow-[0_8px_30px_rgba(0,0,0,0.025)] transition-all flex flex-col justify-between space-y-4">
                        <div class="flex items-start justify-between">
                            <!-- Icon and stats -->
                            <a href="{{ route('categories.show', $cat) }}" class="w-11 h-11 rounded-2xl flex items-center justify-center text-xl" style="background-color: {{ $cat->color }}15">
                                {{ $cat->icon }}
                            </a>
                            
                            <div class="flex items-center gap-1">
                                <a href="{{ route('categories.edit', $cat) }}" class="p-1.5 rounded-xl bg-gray-50 dark:bg-navy-light text-gray-400 hover:text-navy dark:hover:text-white border border-gray-100 dark:border-gray-800 transition-colors">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                </a>
                                @if(!$cat->is_default || $cat->transactions_count === 0)
                                    <form method="POST" action="{{ route('categories.destroy', $cat) }}" onsubmit="return confirm('Hapus kategori ini beserta budget-nya?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="p-1.5 rounded-xl bg-red-50 dark:bg-rose-950/20 text-red-500 hover:text-red-700 dark:text-rose-400 border border-red-100/50 dark:border-rose-900/30 transition-colors">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>

                        <div>
                            <a href="{{ route('categories.show', $cat) }}" class="text-sm font-bold text-navy dark:text-white hover:underline block truncate">{{ $cat->name }}</a>
                            <span class="text-[10px] text-gray-400 font-semibold mt-0.5 block">{{ $cat->transactions_count }} Transaksi</span>
                        </div>
                        
                        <div class="h-1 w-full rounded-full bg-gray-50 dark:bg-gray-800 overflow-hidden">
                            <div class="h-full rounded-full transition-all" style="width: 100%; background-color: {{ $cat->color }}"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- EXPENSE CATEGORIES -->
        <div class="space-y-3">
            <h2 class="text-xs font-bold text-gray-400 uppercase tracking-widest px-1">Pengeluaran</h2>
            <div class="grid grid-cols-2 gap-4">
                @foreach($categories->where('type', 'expense') as $cat)
                    <div class="bg-white dark:bg-navy rounded-[24px] p-5 border border-gray-100 dark:border-gray-800/40 shadow-[0_8px_30px_rgba(0,0,0,0.01)] hover:shadow-[0_8px_30px_rgba(0,0,0,0.025)] transition-all flex flex-col justify-between space-y-4">
                        <div class="flex items-start justify-between">
                            <!-- Icon and stats -->
                            <a href="{{ route('categories.show', $cat) }}" class="w-11 h-11 rounded-2xl flex items-center justify-center text-xl" style="background-color: {{ $cat->color }}15">
                                {{ $cat->icon }}
                            </a>
                            
                            <div class="flex items-center gap-1">
                                <a href="{{ route('categories.edit', $cat) }}" class="p-1.5 rounded-xl bg-gray-50 dark:bg-navy-light text-gray-400 hover:text-navy dark:hover:text-white border border-gray-100 dark:border-gray-800 transition-colors">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                </a>
                                @if(!$cat->is_default || $cat->transactions_count === 0)
                                    <form method="POST" action="{{ route('categories.destroy', $cat) }}" onsubmit="return confirm('Hapus kategori ini beserta budget-nya?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="p-1.5 rounded-xl bg-red-50 dark:bg-rose-950/20 text-red-500 hover:text-red-700 dark:text-rose-400 border border-red-100/50 dark:border-rose-900/30 transition-colors">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>

                        <div>
                            <a href="{{ route('categories.show', $cat) }}" class="text-sm font-bold text-navy dark:text-white hover:underline block truncate">{{ $cat->name }}</a>
                            <span class="text-[10px] text-gray-400 font-semibold mt-0.5 block">{{ $cat->transactions_count }} Transaksi</span>
                        </div>
                        
                        <div class="h-1 w-full rounded-full bg-gray-50 dark:bg-gray-800 overflow-hidden">
                            <div class="h-full rounded-full transition-all" style="width: 100%; background-color: {{ $cat->color }}"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</x-app-layout>
