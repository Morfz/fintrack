<x-app-layout>
    @section('title', 'Dashboard')

    <!-- Dashboard Main Scroll View (Alpine state for modals and active filters) -->
    <div x-data="{ 
        activePeriod: 'Month',
        showChat: false,
        showScan: false,
        showVoice: false,
        showRecurring: false,
        showGoals: false,
        showCards: false,
        showDebts: false,
        chatText: '',
        chatMessages: [
            { sender: 'bot', text: 'Hi {{ explode(' ', auth()->user()->name)[0] }}! Saya FinBot. Ada yang bisa saya bantu catat hari ini? Contoh: \'Catat kopi 25rb\'' }
        ],
        sendChat() {
            if (this.chatText.trim() === '') return;
            this.chatMessages.push({ sender: 'user', text: this.chatText });
            let input = this.chatText.toLowerCase();
            this.chatText = '';
            
            setTimeout(() => {
                if (input.includes('kopi') || input.includes('makan')) {
                    this.chatMessages.push({ sender: 'bot', text: 'Sip! Transaksi berhasil dianalisis. Saya mendeteksi Pengeluaran Rp25.000 untuk Makanan. Klik tombol di bawah untuk menyimpannya.' });
                } else {
                    this.chatMessages.push({ sender: 'bot', text: 'Maaf, saya belum memahami format catatan tersebut. Coba gunakan kata kunci seperti \'catat\', \'pemasukan\', atau \'pengeluaran\'.' });
                }
            }, 1000);
        }
    }" class="px-6 py-6 max-w-2xl mx-auto space-y-6">

        <!-- HEADER SECTION (Greeting, Avatar, Lvl Badge) -->
        <div class="flex items-center justify-between">
            <div class="space-y-1">
                <h1 class="text-3xl font-extrabold text-navy dark:text-white tracking-tight leading-none">
                    Hi, {{ explode(' ', auth()->user()->name)[0] }}!
                </h1>
                <p class="text-xs text-gray-400 font-medium tracking-wide">
                    {{ \Carbon\Carbon::createFromDate($year, $month, 1)->translatedFormat('F Y') }}
                </p>
            </div>
            
            <!-- Avatar & Level badge (Desktop Sync) -->
            <div class="flex items-center gap-3">
                <div class="text-right hidden sm:block">
                    <p class="text-xs font-semibold text-gray-400">Poin Keuangan</p>
                    <span class="text-xs font-bold text-navy dark:text-white">1.750 XP</span>
                </div>
                <div class="relative w-12 h-12">
                    <img src="{{ auth()->user()->avatar_url }}" alt="{{ auth()->user()->name }}" class="w-12 h-12 rounded-full object-cover border-2 border-white dark:border-gray-800 shadow-md ring-4 ring-navy/5">
                    <span class="absolute -bottom-1 -right-1 bg-navy dark:bg-white text-white dark:text-navy text-[8px] font-extrabold px-1.5 py-0.5 rounded-full border border-white dark:border-navy shadow-sm">
                        Lvl {{ max(1, min(100, floor(auth()->user()->transactions()->withoutGlobalScopes()->count() / 10))) }}
                    </span>
                </div>
            </div>
        </div>

        <!-- FILTER PERIODE (Day, Week, Month, Year, All) -->
        <div class="flex items-center justify-between bg-white/50 dark:bg-navy/30 p-1.5 rounded-full shadow-[0_4px_20px_rgba(0,0,0,0.02)] border border-gray-100 dark:border-gray-800/30">
            <button @click="activePeriod = 'Day'" :class="activePeriod === 'Day' ? 'bg-navy text-white dark:bg-white dark:text-navy' : 'text-gray-400 hover:text-navy dark:hover:text-white'" class="flex-1 text-center py-2 px-3 rounded-full text-xs font-bold transition-all duration-200">Day</button>
            <button @click="activePeriod = 'Week'" :class="activePeriod === 'Week' ? 'bg-navy text-white dark:bg-white dark:text-navy' : 'text-gray-400 hover:text-navy dark:hover:text-white'" class="flex-1 text-center py-2 px-3 rounded-full text-xs font-bold transition-all duration-200">Week</button>
            <button @click="activePeriod = 'Month'" :class="activePeriod === 'Month' ? 'bg-navy text-white dark:bg-white dark:text-navy' : 'text-gray-400 hover:text-navy dark:hover:text-white'" class="flex-1 text-center py-2 px-3 rounded-full text-xs font-bold transition-all duration-200">Month</button>
            <button @click="activePeriod = 'Year'" :class="activePeriod === 'Year' ? 'bg-navy text-white dark:bg-white dark:text-navy' : 'text-gray-400 hover:text-navy dark:hover:text-white'" class="flex-1 text-center py-2 px-3 rounded-full text-xs font-bold transition-all duration-200">Year</button>
            <button @click="activePeriod = 'All'" :class="activePeriod === 'All' ? 'bg-navy text-white dark:bg-white dark:text-navy' : 'text-gray-400 hover:text-navy dark:hover:text-white'" class="flex-1 text-center py-2 px-3 rounded-full text-xs font-bold transition-all duration-200">All</button>
        </div>

        <!-- BALANCE CARD (Glassmorphism + Pastel Gradient) -->
        <div class="relative overflow-hidden rounded-[32px] bg-gradient-to-br from-[#c7d2fe] via-[#dbeafe] to-[#d1fae5] dark:from-[#2e2b5e] dark:via-[#1e2e4f] dark:to-[#1a3f38] p-7 shadow-xl shadow-indigo-500/10 dark:shadow-navy-dark/40 border border-white/20">
            <!-- Decorative soft glowing circles -->
            <div class="absolute -right-10 -top-10 w-40 h-40 bg-white/20 rounded-full blur-2xl pointer-events-none"></div>
            <div class="absolute -left-10 -bottom-10 w-40 h-40 bg-purple-300/20 dark:bg-purple-900/10 rounded-full blur-2xl pointer-events-none"></div>

            <!-- Glass overlay -->
            <div class="relative z-10 space-y-6">
                <div class="flex items-center justify-between">
                    <span class="text-xs uppercase font-bold text-navy/60 dark:text-white/60 tracking-wider">Total Balance (IDR)</span>
                    <button class="p-1.5 bg-white/30 dark:bg-black/10 rounded-xl backdrop-blur-sm text-navy/70 dark:text-white/70 hover:bg-white/40">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                    </button>
                </div>

                <div class="space-y-1">
                    <h2 class="text-4xl font-extrabold text-navy dark:text-white tracking-tight">
                        Rp{{ number_format($totals['balance'], 0, ',', '.') }}
                    </h2>
                </div>

                <!-- Income & Expense Mini Cards -->
                <div class="grid grid-cols-2 gap-4">
                    <!-- Income Mini Card -->
                    <div class="glass-card rounded-2xl p-4 flex items-center gap-3">
                        <div class="w-9 h-9 rounded-xl bg-emerald-500/15 dark:bg-emerald-400/10 flex items-center justify-center text-emerald-600 dark:text-emerald-300">
                            <!-- Downward arrow for incoming -->
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 13.5L12 21m0 0l-7.5-7.5M12 21V3"/></svg>
                        </div>
                        <div>
                            <span class="block text-[10px] uppercase font-bold text-navy/50 dark:text-white/50 tracking-wider">Income</span>
                            <span class="text-sm font-extrabold text-emerald-700 dark:text-emerald-300">Rp{{ number_format($totals['income'], 0, ',', '.') }}</span>
                        </div>
                    </div>

                    <!-- Expense Mini Card -->
                    <div class="glass-card rounded-2xl p-4 flex items-center gap-3">
                        <div class="w-9 h-9 rounded-xl bg-rose-500/15 dark:bg-rose-400/10 flex items-center justify-center text-rose-600 dark:text-rose-300">
                            <!-- Upward arrow for outgoing -->
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 10.5L12 3m0 0l7.5 7.5M12 3v18"/></svg>
                        </div>
                        <div>
                            <span class="block text-[10px] uppercase font-bold text-navy/50 dark:text-white/50 tracking-wider">Expense</span>
                            <span class="text-sm font-extrabold text-rose-700 dark:text-rose-300">Rp{{ number_format($totals['expense'], 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- SHORTCUT MENU ROW (Budget, Recurring, Goals, Cards, Debts) -->
        <div class="space-y-3">
            <h3 class="text-sm font-bold text-navy dark:text-white uppercase tracking-wider">Menu</h3>
            <div class="flex items-center gap-4 overflow-x-auto no-scrollbar py-2 -mx-6 px-6">
                <!-- Budget -->
                <a href="{{ route('budgets.index') }}" class="flex flex-col items-center gap-2 flex-shrink-0 group">
                    <div class="w-16 h-16 bg-pastel-green dark:bg-emerald-950/40 rounded-2xl flex items-center justify-center shadow-sm group-hover:scale-105 transition-all duration-200">
                        <span class="text-2xl text-pastel-green-text dark:text-emerald-300 font-bold">%</span>
                    </div>
                    <span class="text-[11px] font-semibold text-gray-500 group-hover:text-navy dark:group-hover:text-white">Budget</span>
                </a>

                <!-- Recurring -->
                <button @click="showRecurring = true" class="flex flex-col items-center gap-2 flex-shrink-0 group">
                    <div class="w-16 h-16 bg-pastel-yellow dark:bg-yellow-950/40 rounded-2xl flex items-center justify-center shadow-sm group-hover:scale-105 transition-all duration-200">
                        <svg class="w-6 h-6 text-pastel-yellow-text dark:text-yellow-300" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 1121.21 8H17m-4 6v-4m0 0l-2 2m2-2l2 2"/></svg>
                    </div>
                    <span class="text-[11px] font-semibold text-gray-500 group-hover:text-navy dark:group-hover:text-white">Recurring</span>
                </button>

                <!-- Goals -->
                <button @click="showGoals = true" class="flex flex-col items-center gap-2 flex-shrink-0 group">
                    <div class="w-16 h-16 bg-pastel-purple dark:bg-purple-950/40 rounded-2xl flex items-center justify-center shadow-sm group-hover:scale-105 transition-all duration-200">
                        <svg class="w-6 h-6 text-pastel-purple-text dark:text-purple-300" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <span class="text-[11px] font-semibold text-gray-500 group-hover:text-navy dark:group-hover:text-white">Goals</span>
                </button>

                <!-- Cards -->
                <button @click="showCards = true" class="flex flex-col items-center gap-2 flex-shrink-0 group">
                    <div class="w-16 h-16 bg-pastel-mint dark:bg-teal-950/40 rounded-2xl flex items-center justify-center shadow-sm group-hover:scale-105 transition-all duration-200">
                        <svg class="w-6 h-6 text-pastel-mint-text dark:text-teal-300" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                    </div>
                    <span class="text-[11px] font-semibold text-gray-500 group-hover:text-navy dark:group-hover:text-white">Cards</span>
                </button>

                <!-- Debts -->
                <button @click="showDebts = true" class="flex flex-col items-center gap-2 flex-shrink-0 group">
                    <div class="w-16 h-16 bg-pastel-pink dark:bg-rose-950/40 rounded-2xl flex items-center justify-center shadow-sm group-hover:scale-105 transition-all duration-200">
                        <svg class="w-6 h-6 text-pastel-pink-text dark:text-rose-300" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    </div>
                    <span class="text-[11px] font-semibold text-gray-500 group-hover:text-navy dark:group-hover:text-white">Debts</span>
                </button>
            </div>
        </div>

        <!-- MONTHLY BUDGET CARD -->
        <div class="bg-white dark:bg-navy p-6 rounded-[32px] border border-gray-100 dark:border-gray-800/40 shadow-[0_10px_30px_rgba(0,0,0,0.02)] space-y-4">
            <div class="flex items-center justify-between">
                <span class="text-sm font-bold text-navy dark:text-white">Monthly Budget</span>
                <span class="text-xs font-bold text-navy/60 dark:text-white/60 bg-gray-50 dark:bg-navy-light px-2.5 py-1 rounded-full border border-gray-100 dark:border-gray-800">
                    {{ $budgetPercentage }}%
                </span>
            </div>
            
            <!-- Progress Bar -->
            <div class="w-full bg-gray-100 dark:bg-gray-800 rounded-full h-1.5 overflow-hidden">
                <div class="bg-navy dark:bg-white h-1.5 rounded-full transition-all duration-500" style="width: {{ min($budgetPercentage, 100) }}%"></div>
            </div>

            <!-- Spending details -->
            <div class="flex justify-between items-center text-xs font-semibold text-gray-400">
                <span>Rp{{ number_format($totalBudgetSpent, 0, ',', '.') }}</span>
                <span>Rp{{ number_format($totalBudget, 0, ',', '.') }}</span>
            </div>
        </div>

        <!-- QUICK RECORDTombols (Chat, Scan, Voice with interactive modals) -->
        <div class="space-y-3">
            <h3 class="text-sm font-bold text-navy dark:text-white uppercase tracking-wider">Quick Record</h3>
            <div class="flex items-center justify-center gap-8">
                <!-- Chat button -->
                <div class="flex flex-col items-center gap-1.5">
                    <button @click="showChat = true" class="w-14 h-14 bg-white dark:bg-navy shadow-md border border-gray-50 dark:border-gray-800/40 rounded-full flex items-center justify-center relative hover:scale-105 active:scale-95 transition-all duration-200 group">
                        <svg class="w-6 h-6 text-gray-500 dark:text-gray-400 group-hover:text-navy dark:group-hover:text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                        <span class="absolute -bottom-1 -right-1 bg-navy dark:bg-white text-white dark:text-navy text-[8px] font-bold px-1.5 rounded-full border border-white">20</span>
                    </button>
                    <span class="text-[10px] text-gray-400 font-semibold">Chat</span>
                </div>

                <!-- Scan button -->
                <div class="flex flex-col items-center gap-1.5">
                    <button @click="showScan = true" class="w-14 h-14 bg-white dark:bg-navy shadow-md border border-gray-50 dark:border-gray-800/40 rounded-full flex items-center justify-center relative hover:scale-105 active:scale-95 transition-all duration-200 group">
                        <svg class="w-6 h-6 text-gray-500 dark:text-gray-400 group-hover:text-navy dark:group-hover:text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        <span class="absolute -bottom-1 -right-1 bg-navy dark:bg-white text-white dark:text-navy text-[8px] font-bold px-1.5 rounded-full border border-white">9</span>
                    </button>
                    <span class="text-[10px] text-gray-400 font-semibold">Scan</span>
                </div>

                <!-- Voice button -->
                <div class="flex flex-col items-center gap-1.5">
                    <button @click="showVoice = true" class="w-14 h-14 bg-white dark:bg-navy shadow-md border border-gray-50 dark:border-gray-800/40 rounded-full flex items-center justify-center relative hover:scale-105 active:scale-95 transition-all duration-200 group">
                        <svg class="w-6 h-6 text-gray-500 dark:text-gray-400 group-hover:text-navy dark:group-hover:text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 11a7 7 0 01-7 7m0 0a7 7 0 01-7-7m7 7v4m0 0H8m4 0h4m-4-8a3 3 0 01-3-3V5a3 3 0 116 0v6a3 3 0 01-3 3z"/></svg>
                        <span class="absolute -bottom-1 -right-1 bg-navy dark:bg-white text-white dark:text-navy text-[8px] font-bold px-1.5 rounded-full border border-white">9</span>
                    </button>
                    <span class="text-[10px] text-gray-400 font-semibold">Voice</span>
                </div>
            </div>
        </div>

        <!-- RECENT TRANSACTIONS (Redesigned as clean card list with slide/edit feel) -->
        <div class="space-y-3">
            <div class="flex items-center justify-between">
                <h3 class="text-sm font-bold text-navy dark:text-white uppercase tracking-wider">Recent Transactions</h3>
                <a href="{{ route('transactions.index') }}" class="text-xs font-bold text-gray-400 hover:text-navy dark:hover:text-white">View All</a>
            </div>

            @if($recentTransactions->isEmpty())
                <div class="bg-white dark:bg-navy p-8 rounded-[32px] text-center border border-gray-100 dark:border-gray-800/40 shadow-sm flex flex-col items-center justify-center text-gray-400">
                    <svg class="w-12 h-12 mb-3 opacity-30" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                    <p class="text-xs font-semibold">Belum ada transaksi</p>
                    <a href="{{ route('transactions.create') }}" class="mt-2 text-xs font-bold text-navy dark:text-white underline">Tambah sekarang</a>
                </div>
            @else
                <div class="space-y-3">
                    @foreach($recentTransactions as $tx)
                        <div x-data="{ swiped: false, startX: 0, currentX: 0, swipeThreshold: 40 }"
                             @touchstart="startX = $event.touches[0].clientX; currentX = startX"
                             @touchmove="currentX = $event.touches[0].clientX"
                             @touchend="
                                let diff = startX - currentX;
                                if (diff > swipeThreshold) { swiped = 'left'; }
                                else if (diff < -swipeThreshold) { swiped = 'right'; }
                                else if (Math.abs(diff) < 10) { /* tap */ }
                                else { swiped = false; }
                             "
                             class="relative overflow-hidden rounded-3xl bg-white dark:bg-navy border border-gray-100 dark:border-gray-800/40 shadow-[0_8px_30px_rgba(0,0,0,0.01)] h-[80px]">

                            <!-- Slide Left Actions (Edit) -->
                            <div class="absolute inset-y-0 left-0 w-20 flex items-center justify-center bg-indigo-600 text-white rounded-l-3xl z-0">
                                <a href="{{ route('transactions.edit', $tx) }}" class="w-full h-full flex flex-col items-center justify-center gap-1">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>
                                    </svg>
                                    <span class="text-[9px] font-extrabold uppercase">Edit</span>
                                </a>
                            </div>

                            <!-- Slide Right Actions (Delete) -->
                            <div class="absolute inset-y-0 right-0 w-20 flex items-center justify-center bg-rose-600 text-white rounded-r-3xl z-0">
                                <form method="POST" action="{{ route('transactions.destroy', $tx) }}" class="w-full h-full">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" onclick="return confirm('Hapus transaksi ini?')" class="w-full h-full flex flex-col items-center justify-center gap-1 focus:outline-none">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>
                                        <span class="text-[9px] font-extrabold uppercase">Hapus</span>
                                    </button>
                                </form>
                            </div>

                            <!-- Main Card Content -->
                            <div :class="swiped === 'left' ? '-translate-x-20' : (swiped === 'right' ? 'translate-x-20' : 'translate-x-0')"
                                 class="absolute inset-0 bg-white dark:bg-navy p-4 flex items-center justify-between transition-transform duration-300 ease-out z-10 cursor-pointer"
                                 @click="if(swiped) { swiped = false } else { window.location.href = '{{ route('transactions.show', $tx) }}' }">
                                
                                <div class="flex items-center gap-4">
                                    <!-- Category Icon -->
                                    <div class="w-12 h-12 rounded-2xl flex items-center justify-center text-xl flex-shrink-0" style="background-color: {{ ($tx->category->color ?? '#6366f1') . '15' }}">
                                        {{ $tx->category->icon ?? '💰' }}
                                    </div>
                                    <div class="text-left">
                                        <h4 class="text-sm font-bold text-navy dark:text-white truncate max-w-[140px] sm:max-w-[240px]">
                                            {{ $tx->description }}
                                        </h4>
                                        <div class="flex items-center gap-1.5 text-[10px] text-gray-400 font-semibold mt-0.5">
                                            <span class="text-indigo-500 dark:text-indigo-400">{{ $tx->wallet }}</span>
                                            <span>•</span>
                                            <span>{{ $tx->date->translatedFormat('d M Y') }}</span>
                                        </div>
                                    </div>
                                </div>

                                <div class="flex items-center gap-3">
                                    <span class="text-sm font-extrabold tracking-tight {{ $tx->type === 'income' ? 'text-emerald-600 dark:text-emerald-400' : 'text-navy dark:text-white' }}">
                                        {{ $tx->type === 'income' ? '+' : '-' }}Rp{{ number_format($tx->amount, 0, ',', '.') }}
                                    </span>
                                    <!-- Tip swipe icon on mobile -->
                                    <div class="text-gray-300 dark:text-gray-700 pointer-events-none sm:hidden">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 9l4-4 4 4m0 6l-4 4-4-4"/></svg>
                                    </div>
                                </div>

                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- MOCK MODALS (AI Chat Simulator, Scan Simulator, Voice Simulator) -->
        
        <!-- 1. AI Chat Simulator Modal -->
        <div x-show="showChat" x-transition.opacity class="fixed inset-0 bg-black/60 backdrop-blur-sm flex items-end sm:items-center justify-center p-0 sm:p-4 z-50">
            <div @click.away="showChat = false" class="bg-white dark:bg-navy w-full sm:max-w-md rounded-t-[32px] sm:rounded-[32px] shadow-2xl flex flex-col max-h-[85vh] sm:max-h-[70vh] border border-gray-100 dark:border-gray-800">
                <!-- Header -->
                <div class="flex items-center justify-between px-6 py-5 border-b border-gray-50 dark:border-gray-800/40">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-navy dark:bg-white text-white dark:text-navy rounded-full flex items-center justify-center">
                            🤖
                        </div>
                        <div>
                            <h3 class="text-sm font-bold text-navy dark:text-white">AI FinBot</h3>
                            <span class="text-[9px] text-emerald-500 font-bold uppercase tracking-wider block">Online</span>
                        </div>
                    </div>
                    <button @click="showChat = false" class="p-1.5 bg-gray-50 dark:bg-navy-light rounded-full text-gray-400 hover:text-navy dark:hover:text-white">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
                <!-- Message Body -->
                <div class="flex-1 p-6 overflow-y-auto space-y-4 min-h-[300px]">
                    <template x-for="msg in chatMessages">
                        <div :class="msg.sender === 'user' ? 'justify-end' : 'justify-start'" class="flex items-end gap-2.5">
                            <div :class="msg.sender === 'user' ? 'bg-navy text-white rounded-br-none dark:bg-white dark:text-navy' : 'bg-gray-100 text-navy dark:bg-navy-light dark:text-white rounded-bl-none'" class="max-w-[80%] rounded-2xl px-4 py-3 text-xs font-medium">
                                <p x-text="msg.text"></p>
                            </div>
                        </div>
                    </template>
                </div>
                <!-- Input Box -->
                <div class="p-4 border-t border-gray-50 dark:border-gray-800/40 flex items-center gap-2">
                    <input type="text" x-model="chatText" @keydown.enter="sendChat()" placeholder="Ketik catatan di sini..." class="text-xs bg-gray-50 dark:bg-navy-dark focus:ring-0 focus:border-navy dark:focus:border-white">
                    <button @click="sendChat()" class="p-3 bg-navy dark:bg-white text-white dark:text-navy rounded-xl">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- 2. Scan Simulator Modal -->
        <div x-show="showScan" x-transition.opacity class="fixed inset-0 bg-black/60 backdrop-blur-sm flex items-end sm:items-center justify-center p-0 sm:p-4 z-50">
            <div @click.away="showScan = false" class="bg-white dark:bg-navy w-full sm:max-w-md rounded-t-[32px] sm:rounded-[32px] p-6 shadow-2xl space-y-6 border border-gray-100 dark:border-gray-800">
                <div class="flex items-center justify-between">
                    <h3 class="text-sm font-bold text-navy dark:text-white uppercase tracking-wider">Scan Receipt</h3>
                    <button @click="showScan = false" class="p-1 rounded-full bg-gray-50 dark:bg-navy-light text-gray-400">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
                
                <!-- Mock Receipt Upload drag-n-drop -->
                <div class="border-2 border-dashed border-gray-200 dark:border-gray-700 rounded-3xl p-8 flex flex-col items-center justify-center text-center space-y-3 bg-gray-50/50 dark:bg-navy-dark/30">
                    <span class="text-4xl">📸</span>
                    <div>
                        <p class="text-xs font-bold text-navy dark:text-white">Ambil Foto atau Upload Struk</p>
                        <p class="text-[10px] text-gray-400 mt-1">Mendukung format JPG, PNG, atau PDF (Max 5MB)</p>
                    </div>
                    <a href="{{ route('transactions.create') }}" class="text-xs font-bold bg-navy dark:bg-white text-white dark:text-navy px-4 py-2.5 rounded-full inline-block">Pilih File</a>
                </div>
            </div>
        </div>

        <!-- 3. Voice Simulator Modal -->
        <div x-show="showVoice" x-transition.opacity class="fixed inset-0 bg-black/60 backdrop-blur-sm flex items-end sm:items-center justify-center p-0 sm:p-4 z-50">
            <div @click.away="showVoice = false" class="bg-white dark:bg-navy w-full sm:max-w-md rounded-t-[32px] sm:rounded-[32px] p-6 shadow-2xl space-y-6 border border-gray-100 dark:border-gray-800 text-center">
                <div class="flex items-center justify-between text-left">
                    <h3 class="text-sm font-bold text-navy dark:text-white uppercase tracking-wider">Voice Record</h3>
                    <button @click="showVoice = false" class="p-1 rounded-full bg-gray-50 dark:bg-navy-light text-gray-400">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <div class="py-6 flex flex-col items-center space-y-4">
                    <!-- Pulsing recording indicator -->
                    <div class="relative flex items-center justify-center">
                        <div class="absolute w-20 h-20 bg-rose-500/20 rounded-full animate-ping"></div>
                        <div class="w-16 h-16 bg-rose-500 rounded-full flex items-center justify-center shadow-lg text-white text-2xl relative z-10">
                            🎤
                        </div>
                    </div>
                    
                    <div class="space-y-1">
                        <p class="text-xs font-bold text-navy dark:text-white">Mendengarkan suara Anda...</p>
                        <p class="text-[10px] text-gray-400">Katakan pengeluaran Anda. Contoh: "Beli bakso dua puluh ribu rupiah"</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- 4. Other Shortcut Mockups (Goals, Recurring, Cards, Debts) -->
        <div x-show="showRecurring || showGoals || showCards || showDebts" x-transition.opacity class="fixed inset-0 bg-black/60 backdrop-blur-sm flex items-end sm:items-center justify-center p-0 sm:p-4 z-50">
            <div @click.away="showRecurring = false; showGoals = false; showCards = false; showDebts = false" class="bg-white dark:bg-navy w-full sm:max-w-md rounded-t-[32px] sm:rounded-[32px] p-6 shadow-2xl border border-gray-100 dark:border-gray-800 space-y-6">
                <div class="flex items-center justify-between">
                    <h3 class="text-sm font-bold text-navy dark:text-white uppercase tracking-wider" x-text="showRecurring ? 'Recurring Tracker' : (showGoals ? 'Financial Goals' : (showCards ? 'Connected Cards' : 'Debt Manager'))"></h3>
                    <button @click="showRecurring = false; showGoals = false; showCards = false; showDebts = false" class="p-1 rounded-full bg-gray-50 dark:bg-navy-light text-gray-400">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
                
                <div class="text-center py-6 space-y-3">
                    <span class="text-4xl" x-text="showRecurring ? '🔄' : (showGoals ? '🏆' : (showCards ? '💳' : '🤝'))"></span>
                    <div class="space-y-1">
                        <p class="text-xs font-bold text-navy dark:text-white">Fitur Premium Segera Hadir!</p>
                        <p class="text-[10px] text-gray-400">Kami sedang mengintegrasikan modul ini agar tersambung secara otomatis dengan bank Anda.</p>
                    </div>
                    <button @click="showRecurring = false; showGoals = false; showCards = false; showDebts = false" class="text-xs font-bold bg-navy dark:bg-white text-white dark:text-navy px-5 py-2.5 rounded-full inline-block">Tutup</button>
                </div>
            </div>
        </div>

    </div>
</x-app-layout>
