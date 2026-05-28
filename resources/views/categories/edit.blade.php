<x-app-layout>
    @section('title', 'Edit Kategori: ' . $category->name)

    <div x-data="{ 
        icon: '{{ old('icon', $category->icon) }}', 
        color: '{{ old('color', $category->color) }}',
        type: '{{ old('type', $category->type) }}'
    }" class="px-6 py-6 max-w-md mx-auto space-y-6 animate-fade-in">

        <!-- HEADER SECTION -->
        <div class="flex items-center justify-between">
            <a href="{{ route('categories.index') }}" class="p-2 bg-white dark:bg-navy border border-gray-100 dark:border-gray-800 rounded-2xl text-gray-500 hover:text-navy dark:hover:text-white transition-all shadow-sm">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
            </a>
            <h1 class="text-xl font-extrabold text-navy dark:text-white tracking-tight">
                Edit Category
            </h1>
            <div class="w-9 h-9"></div>
        </div>

        <form method="POST" action="{{ route('categories.update', $category) }}" class="space-y-4">
            @csrf
            @method('PUT')
            
            <!-- REAL-TIME PREVIEW CONTAINER -->
            <div class="flex flex-col items-center justify-center py-6 bg-white dark:bg-navy rounded-[32px] border border-gray-100 dark:border-gray-800/40 shadow-[0_8px_30px_rgba(0,0,0,0.01)]">
                <div class="w-20 h-20 rounded-[28px] flex items-center justify-center text-4xl shadow-inner transition-all duration-300" :style="'background-color: ' + color + '15'">
                    <span x-text="icon"></span>
                </div>
                <span class="text-[10px] uppercase font-bold text-gray-400 mt-3 tracking-wider">Preview Ikon</span>
            </div>

            <!-- CARD OF FORM FIELDS -->
            <div class="bg-white dark:bg-navy p-6 rounded-[32px] border border-gray-100 dark:border-gray-800/40 shadow-[0_8px_30px_rgba(0,0,0,0.015)] space-y-5">
                
                <!-- Category Name -->
                <div>
                    <label class="block text-[10px] uppercase font-bold text-gray-400 tracking-wider mb-2">Nama Kategori</label>
                    <input type="text" name="name" required maxlength="50" value="{{ old('name', $category->name) }}" placeholder="Contoh: Transportasi" class="text-xs font-semibold bg-gray-50 dark:bg-navy-dark border-transparent focus:border-navy dark:focus:border-white">
                    @error('name') <p class="text-red-500 text-[10px] mt-1">{{ $message }}</p> @enderror
                </div>

                <!-- Type Radio Toggle (Spacious Pills) -->
                <div>
                    <label class="block text-[10px] uppercase font-bold text-gray-400 tracking-wider mb-2">Tipe Kategori</label>
                    <div class="grid grid-cols-2 gap-3">
                        <label @click="type = 'expense'" :class="type === 'expense' ? 'border-navy dark:border-white ring-4 ring-amber-400/20' : 'border-gray-100 dark:border-gray-800'" class="flex items-center justify-center gap-2 p-3 bg-gray-50 dark:bg-navy-dark border-2 rounded-2xl cursor-pointer transition-all duration-200">
                            <input type="radio" name="type" value="expense" :checked="type === 'expense'" class="hidden">
                            <span class="text-xs font-bold text-navy dark:text-white">💸 Pengeluaran</span>
                        </label>
                        <label @click="type = 'income'" :class="type === 'income' ? 'border-navy dark:border-white ring-4 ring-amber-400/20' : 'border-gray-100 dark:border-gray-800'" class="flex items-center justify-center gap-2 p-3 bg-gray-50 dark:bg-navy-dark border-2 rounded-2xl cursor-pointer transition-all duration-200">
                            <input type="radio" name="type" value="income" :checked="type === 'income'" class="hidden">
                            <span class="text-xs font-bold text-navy dark:text-white">💰 Pemasukan</span>
                        </label>
                    </div>
                </div>

                <!-- Emoji Selector -->
                <div>
                    <label class="block text-[10px] uppercase font-bold text-gray-400 tracking-wider mb-2">Ikon Emoji</label>
                    <input type="text" name="icon" x-model="icon" maxlength="10" placeholder="🍕" class="w-full text-center text-2xl font-bold bg-gray-50 dark:bg-navy-dark border-transparent focus:border-navy dark:focus:border-white">
                    <span class="block text-[9px] text-gray-400 mt-1 font-medium">Buka keyboard emoji sistem Anda (Win + .) untuk memilih ikon.</span>
                    @error('icon') <p class="text-red-500 text-[10px] mt-1">{{ $message }}</p> @enderror
                </div>

                <!-- Color Palette Picker -->
                <div>
                    <label class="block text-[10px] uppercase font-bold text-gray-400 tracking-wider mb-2">Pilihan Warna</label>
                    <div class="flex items-center gap-4">
                        <input type="color" name="color" x-model="color" class="w-12 h-12 rounded-xl border-none cursor-pointer p-0 bg-transparent flex-shrink-0">
                        <div class="flex-1 grid grid-cols-6 gap-2">
                            @foreach(['#ef4444','#f97316','#f59e0b','#10b981','#06b6d4','#3b82f6','#8b5cf6','#ec4899','#6366f1','#14b8a6','#6b7280','#1f2937'] as $c)
                                <button type="button" @click="color = '{{ $c }}'" class="w-7 h-7 rounded-lg border border-white dark:border-navy transition-transform hover:scale-110 flex-shrink-0" style="background-color: {{ $c }}"></button>
                            @endforeach
                        </div>
                    </div>
                    @error('color') <p class="text-red-500 text-[10px] mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <!-- Submit Button -->
            <button type="submit" class="w-full mt-4 py-4 bg-navy dark:bg-white text-white dark:text-navy rounded-2xl font-bold text-sm hover:scale-[1.01] transition-all shadow-md shadow-navy/10 dark:shadow-white/5">
                Perbarui Kategori
            </button>
        </form>
    </div>
</x-app-layout>
