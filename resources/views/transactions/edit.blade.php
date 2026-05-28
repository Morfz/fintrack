<x-app-layout>
    @section('title', 'Edit Transaksi')

    <div x-data="{ 
        type: '{{ old('type', $transaction->type) }}',
        amount: '{{ old('amount', (int)$transaction->amount) }}',
        categoryId: '{{ old('category_id', $transaction->category_id) }}',
        description: '{{ old('description', $transaction->description) }}',
        note: '{{ old('note', $transaction->note) }}',
        date: '{{ old('date', $transaction->date->format('Y-m-d')) }}',
        press(val) {
            if (this.amount === '0' || this.amount === 0) {
                this.amount = val.toString();
            } else {
                this.amount = this.amount.toString() + val.toString();
            }
        },
        backspace() {
            this.amount = this.amount.toString().slice(0, -1);
            if (this.amount === '') this.amount = '0';
        },
        tripleZero() {
            if (this.amount === '0' || this.amount === '' || this.amount === 0) return;
            this.amount = this.amount.toString() + '000';
        }
    }" class="px-6 py-6 max-w-md mx-auto space-y-6 animate-fade-in">

        <!-- HEADER SECTION -->
        <div class="flex items-center justify-between">
            <a href="{{ route('transactions.show', $transaction) }}" class="p-2 bg-white dark:bg-navy border border-gray-100 dark:border-gray-800 rounded-2xl text-gray-500 hover:text-navy dark:hover:text-white transition-all shadow-sm">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
            </a>
            <h1 class="text-xl font-extrabold text-navy dark:text-white tracking-tight">
                Edit Transaction
            </h1>
            <div class="w-9 h-9"></div>
        </div>

        <form method="POST" action="{{ route('transactions.update', $transaction) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <input type="hidden" name="type" :value="type">
            <input type="hidden" name="category_id" :value="categoryId">

            <!-- TYPE TOGGLE (Expense, Income, Transfer) -->
            <div class="flex bg-white/50 dark:bg-navy/30 p-1 rounded-full border border-gray-100 dark:border-gray-800/30">
                <button type="button" @click="type = 'expense'" :class="type === 'expense' ? 'bg-navy text-white dark:bg-white dark:text-navy shadow-sm' : 'text-gray-400'" class="flex-1 text-center py-2.5 rounded-full text-xs font-bold transition-all duration-200">
                    Expense
                </button>
                <button type="button" @click="type = 'income'" :class="type === 'income' ? 'bg-navy text-white dark:bg-white dark:text-navy shadow-sm' : 'text-gray-400'" class="flex-1 text-center py-2.5 rounded-full text-xs font-bold transition-all duration-200">
                    Income
                </button>
                <!-- Transfer button (mocked toast or maps to expense) -->
                <button type="button" @click="type = 'expense'; alert('Transfer antardana segera hadir!')" class="flex-1 text-center py-2.5 rounded-full text-xs font-bold text-gray-400 hover:text-navy dark:hover:text-white transition-all">
                    Transfer
                </button>
            </div>

            <!-- CATEGORY HORIZONTAL SCROLLBAR -->
            <div class="space-y-2 mt-4">
                <div class="flex items-center justify-between text-xs font-bold text-gray-400 px-1">
                    <span>Kategori</span>
                    @error('category_id') <span class="text-red-500">{{ $message }}</span> @enderror
                </div>

                <div class="flex items-center gap-4 overflow-x-auto no-scrollbar py-2 -mx-6 px-6">
                    @foreach($categories as $cat)
                        <button type="button" 
                            x-show="type === '{{ $cat->type }}'" 
                            @click="categoryId = '{{ $cat->id }}'"
                            :class="categoryId == '{{ $cat->id }}' ? 'scale-105 border-navy dark:border-white ring-4 ring-amber-400/30' : 'border-gray-100 dark:border-gray-800'"
                            class="flex flex-col items-center gap-1.5 flex-shrink-0 focus:outline-none transition-all duration-200 group border bg-white dark:bg-navy p-2 rounded-2xl shadow-[0_4px_10px_rgba(0,0,0,0.015)]">
                            <div class="w-12 h-12 rounded-full flex items-center justify-center text-xl" style="background-color: {{ $cat->color }}15">
                                {{ $cat->icon }}
                            </div>
                            <span class="text-[10px] font-bold text-gray-500 truncate max-w-[70px]">{{ $cat->name }}</span>
                        </button>
                    @endforeach
                </div>
            </div>

            <!-- SUBCATEGORY PRESET PILLS (Dynamic tags helper) -->
            <div class="mt-4">
                <div class="flex items-center gap-2 overflow-x-auto no-scrollbar py-1 -mx-6 px-6">
                    <template x-if="type === 'expense'">
                        <div class="flex gap-2">
                            <button type="button" @click="description = 'Sarapan'" class="px-4 py-2 bg-white dark:bg-navy border border-gray-100 dark:border-gray-800 rounded-full text-xs font-bold text-gray-500 hover:text-navy dark:hover:text-white transition-all shadow-sm">Breakfast</button>
                            <button type="button" @click="description = 'Makan Siang'" class="px-4 py-2 bg-white dark:bg-navy border border-gray-100 dark:border-gray-800 rounded-full text-xs font-bold text-gray-500 hover:text-navy dark:hover:text-white transition-all shadow-sm">Lunch</button>
                            <button type="button" @click="description = 'Makan Malam'" class="px-4 py-2 bg-white dark:bg-navy border border-gray-100 dark:border-gray-800 rounded-full text-xs font-bold text-gray-500 hover:text-navy dark:hover:text-white transition-all shadow-sm">Dinner</button>
                            <button type="button" @click="description = 'Tiket Kendaraan'" class="px-4 py-2 bg-white dark:bg-navy border border-gray-100 dark:border-gray-800 rounded-full text-xs font-bold text-gray-500 hover:text-navy dark:hover:text-white transition-all shadow-sm">Transport</button>
                            <button type="button" @click="description = 'Belanja Bulanan'" class="px-4 py-2 bg-white dark:bg-navy border border-gray-100 dark:border-gray-800 rounded-full text-xs font-bold text-gray-500 hover:text-navy dark:hover:text-white transition-all shadow-sm">Shopping</button>
                        </div>
                    </template>
                    <template x-if="type === 'income'">
                        <div class="flex gap-2">
                            <button type="button" @click="description = 'Gaji Bulanan'" class="px-4 py-2 bg-white dark:bg-navy border border-gray-100 dark:border-gray-800 rounded-full text-xs font-bold text-gray-500 hover:text-navy dark:hover:text-white transition-all shadow-sm">Salary</button>
                            <button type="button" @click="description = 'Freelance Project'" class="px-4 py-2 bg-white dark:bg-navy border border-gray-100 dark:border-gray-800 rounded-full text-xs font-bold text-gray-500 hover:text-navy dark:hover:text-white transition-all shadow-sm">Freelance</button>
                            <button type="button" @click="description = 'Dividen Saham'" class="px-4 py-2 bg-white dark:bg-navy border border-gray-100 dark:border-gray-800 rounded-full text-xs font-bold text-gray-500 hover:text-navy dark:hover:text-white transition-all shadow-sm">Investment</button>
                        </div>
                    </template>
                </div>
            </div>

            <!-- AMOUNT AREA -->
            <div class="text-center py-6">
                <span class="block text-[10px] uppercase font-bold text-gray-400 tracking-wider">Amount</span>
                <div class="flex items-center justify-center mt-1">
                    <span class="text-xl font-extrabold text-navy dark:text-white mr-1.5">Rp</span>
                    <!-- Hidden field to submit amount -->
                    <input type="hidden" name="amount" :value="amount">
                    <!-- Display & manual override -->
                    <input type="text" :value="parseFloat(amount).toLocaleString('id-ID')" readonly class="text-4xl font-extrabold text-navy dark:text-white bg-transparent border-none text-center p-0 focus:ring-0 w-64 select-none pointer-events-none">
                </div>
                @error('amount') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <!-- CARD OF OTHER INPUTS -->
            <div class="bg-white dark:bg-navy p-5 rounded-[32px] border border-gray-100 dark:border-gray-800/40 shadow-[0_8px_30px_rgba(0,0,0,0.015)] space-y-4">
                
                <!-- Title / Description -->
                <div>
                    <div class="relative flex items-center bg-gray-50 dark:bg-navy-dark rounded-2xl px-4 py-2 border border-transparent focus-within:border-navy dark:focus-within:border-white transition-all">
                        <span class="text-lg mr-3 text-gray-400">📝</span>
                        <input type="text" name="description" x-model="description" required placeholder="Title" class="w-full text-xs font-semibold bg-transparent border-0 p-0 focus:ring-0 text-navy dark:text-white">
                    </div>
                    @error('description') <p class="text-red-500 text-[10px] mt-1 px-2">{{ $message }}</p> @enderror
                </div>

                <!-- Add a note and Wallet selector (Side by side) -->
                <div class="grid grid-cols-2 gap-3">
                    <div class="relative flex items-center bg-gray-50 dark:bg-navy-dark rounded-2xl px-4 py-2 border border-transparent focus-within:border-navy dark:focus-within:border-white transition-all">
                        <span class="text-sm mr-2 text-gray-400">✍️</span>
                        <input type="text" name="note" x-model="note" placeholder="Add a note..." class="w-full text-[11px] font-semibold bg-transparent border-0 p-0 focus:ring-0 text-navy dark:text-white">
                    </div>

                    <div class="relative flex items-center bg-gray-50 dark:bg-navy-dark rounded-2xl px-4 py-2 border border-transparent focus-within:border-navy dark:focus-within:border-white transition-all">
                        <span class="text-sm mr-2">💳</span>
                        <select name="wallet" class="w-full text-[11px] font-bold bg-transparent border-0 p-0 focus:ring-0 text-navy dark:text-white cursor-pointer select-none">
                            <option value="Cash" {{ old('wallet', $transaction->wallet) == 'Cash' ? 'selected' : '' }}>Cash</option>
                            <option value="Bank" {{ old('wallet', $transaction->wallet) == 'Bank' ? 'selected' : '' }}>Bank</option>
                            <option value="E-Wallet" {{ old('wallet', $transaction->wallet) == 'E-Wallet' ? 'selected' : '' }}>E-Wallet</option>
                        </select>
                    </div>
                </div>

                <!-- Date & Struk receipt upload -->
                <div class="grid grid-cols-2 gap-3">
                    <div class="relative flex items-center bg-gray-50 dark:bg-navy-dark rounded-2xl px-4 py-2 border border-transparent focus-within:border-navy dark:focus-within:border-white transition-all">
                        <span class="text-sm mr-2 text-gray-400">📅</span>
                        <input type="date" name="date" x-model="date" required class="w-full text-[10px] font-bold bg-transparent border-0 p-0 focus:ring-0 text-navy dark:text-white">
                    </div>

                    <label class="relative flex items-center justify-center bg-gray-50 dark:bg-navy-dark rounded-2xl px-4 py-2 border border-dashed border-gray-300 dark:border-gray-700 cursor-pointer hover:bg-gray-100 dark:hover:bg-gray-800 transition-all">
                        <span class="text-xs mr-2">📷</span>
                        <span class="text-[10px] font-bold text-gray-400">Ganti Struk</span>
                        <input type="file" name="receipt" accept=".jpg,.jpeg,.png,.pdf" class="hidden">
                    </label>
                </div>
            </div>

            <!-- NUMPAD CALCULATOR LAYOUT -->
            <div class="grid grid-cols-4 gap-3 mt-6">
                <button type="button" @click="press(1)" class="h-14 bg-white dark:bg-navy border border-gray-100 dark:border-gray-800/40 rounded-2xl text-xl font-extrabold text-navy dark:text-white hover:scale-105 active:scale-95 shadow-sm transition-all">1</button>
                <button type="button" @click="press(2)" class="h-14 bg-white dark:bg-navy border border-gray-100 dark:border-gray-800/40 rounded-2xl text-xl font-extrabold text-navy dark:text-white hover:scale-105 active:scale-95 shadow-sm transition-all">2</button>
                <button type="button" @click="press(3)" class="h-14 bg-white dark:bg-navy border border-gray-100 dark:border-gray-800/40 rounded-2xl text-xl font-extrabold text-navy dark:text-white hover:scale-105 active:scale-95 shadow-sm transition-all">3</button>
                <button type="button" @click="backspace()" class="h-14 bg-red-50 hover:bg-red-100 text-red-500 dark:bg-rose-950/20 dark:text-rose-400 rounded-2xl text-xl font-extrabold flex items-center justify-center hover:scale-105 active:scale-95 shadow-sm transition-all">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9.75L14.25 12m0 0l2.25 2.25M14.25 12l2.25-2.25M14.25 12L12 14.25m-2.58 4.92l-6.375-6.375a1.125 1.125 0 010-1.59L9.42 4.83c.211-.211.498-.33.796-.33H19.5a2.25 2.25 0 012.25 2.25v10.5a2.25 2.25 0 01-2.25 2.25h-9.284c-.298 0-.585-.119-.796-.33z"/></svg>
                </button>

                <button type="button" @click="press(4)" class="h-14 bg-white dark:bg-navy border border-gray-100 dark:border-gray-800/40 rounded-2xl text-xl font-extrabold text-navy dark:text-white hover:scale-105 active:scale-95 shadow-sm transition-all">4</button>
                <button type="button" @click="press(5)" class="h-14 bg-white dark:bg-navy border border-gray-100 dark:border-gray-800/40 rounded-2xl text-xl font-extrabold text-navy dark:text-white hover:scale-105 active:scale-95 shadow-sm transition-all">5</button>
                <button type="button" @click="press(6)" class="h-14 bg-white dark:bg-navy border border-gray-100 dark:border-gray-800/40 rounded-2xl text-xl font-extrabold text-navy dark:text-white hover:scale-105 active:scale-95 shadow-sm transition-all">6</button>
                <button type="button" @click="alert('Kalkulator mini segera hadir!')" class="h-14 bg-gray-50 dark:bg-navy-light text-gray-500 dark:text-gray-300 rounded-2xl text-sm font-bold flex flex-col items-center justify-center hover:scale-105 active:scale-95 shadow-sm transition-all">
                    <span>+ -</span>
                    <span class="text-[9px]">x =</span>
                </button>

                <button type="button" @click="press(7)" class="h-14 bg-white dark:bg-navy border border-gray-100 dark:border-gray-800/40 rounded-2xl text-xl font-extrabold text-navy dark:text-white hover:scale-105 active:scale-95 shadow-sm transition-all">7</button>
                <button type="button" @click="press(8)" class="h-14 bg-white dark:bg-navy border border-gray-100 dark:border-gray-800/40 rounded-2xl text-xl font-extrabold text-navy dark:text-white hover:scale-105 active:scale-95 shadow-sm transition-all">8</button>
                <button type="button" @click="press(9)" class="h-14 bg-white dark:bg-navy border border-gray-100 dark:border-gray-800/40 rounded-2xl text-xl font-extrabold text-navy dark:text-white hover:scale-105 active:scale-95 shadow-sm transition-all">9</button>
                <button type="button" @click="date = '{{ date('Y-m-d') }}'" class="h-14 bg-gray-50 dark:bg-navy-light text-navy dark:text-white rounded-2xl flex flex-col items-center justify-center hover:scale-105 active:scale-95 shadow-sm transition-all">
                    <span class="text-[9px] font-semibold text-gray-400">Hari ini</span>
                    <span class="text-[9px] font-extrabold">{{ date('d M') }}</span>
                </button>

                <button type="button" @click="press('.')" class="h-14 bg-white dark:bg-navy border border-gray-100 dark:border-gray-800/40 rounded-2xl text-xl font-extrabold text-navy dark:text-white hover:scale-105 active:scale-95 shadow-sm transition-all">.</button>
                <button type="button" @click="press(0)" class="h-14 bg-white dark:bg-navy border border-gray-100 dark:border-gray-800/40 rounded-2xl text-xl font-extrabold text-navy dark:text-white hover:scale-105 active:scale-95 shadow-sm transition-all">0</button>
                <button type="button" @click="tripleZero()" class="h-14 bg-white dark:bg-navy border border-gray-100 dark:border-gray-800/40 rounded-2xl text-base font-extrabold text-navy dark:text-white hover:scale-105 active:scale-95 shadow-sm transition-all">000</button>
                
                <!-- CHECKMARK SUBMIT BUTTON -->
                <button type="submit" class="h-14 bg-navy dark:bg-white text-white dark:text-navy rounded-2xl flex items-center justify-center hover:scale-105 active:scale-95 shadow-md shadow-navy/10 dark:shadow-white/5 transition-all">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                    </svg>
                </button>
            </div>

        </form>

    </div>
</x-app-layout>
