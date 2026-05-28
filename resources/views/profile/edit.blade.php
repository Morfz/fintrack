<x-app-layout>
    @section('title', 'Profil Saya')

    <div class="px-6 py-6 max-w-2xl mx-auto space-y-6 animate-fade-in">

        <!-- HEADER SECTION -->
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 bg-navy/5 rounded-2xl flex items-center justify-center border border-gray-100 dark:border-gray-800">
                <svg class="w-5 h-5 text-navy dark:text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
            </div>
            <div>
                <h1 class="text-xl font-extrabold text-navy dark:text-white tracking-tight">Profil Saya</h1>
                <p class="text-xs text-gray-400 font-medium">Kelola informasi akun Anda</p>
            </div>
        </div>

        <!-- AVATAR DETAILS CARD -->
        <div class="bg-white dark:bg-navy rounded-[32px] border border-gray-100 dark:border-gray-800/40 p-6 shadow-[0_8px_30px_rgba(0,0,0,0.01)] flex items-center gap-5">
            <div class="relative w-20 h-20 flex-shrink-0">
                <img src="{{ auth()->user()->avatar_url }}" alt="{{ auth()->user()->name }}" class="w-20 h-20 rounded-[24px] object-cover ring-4 ring-navy/5 shadow-md">
                <div class="absolute -bottom-1 -right-1 w-6 h-6 bg-emerald-500 rounded-full border-2 border-white dark:border-navy flex items-center justify-center shadow-sm">
                    <svg class="w-3.5 h-3.5 text-white" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                </div>
            </div>
            <div>
                <h2 class="text-base font-extrabold text-navy dark:text-white">{{ auth()->user()->name }}</h2>
                <p class="text-xs text-gray-400 font-semibold mt-0.5">{{ auth()->user()->email }}</p>
                <span class="inline-flex items-center gap-1 mt-2.5 px-3 py-1 bg-pastel-purple text-pastel-purple-text dark:bg-purple-950/20 dark:text-purple-300 text-[10px] font-bold rounded-full">
                    ✨ Anggota FinTrack Premium
                </span>
            </div>
        </div>

        <!-- NOTIFICATION STATUS FLAGS -->
        @if (session('status') === 'profile-updated')
            <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)"
                class="p-4 bg-pastel-green dark:bg-emerald-950/40 border border-emerald-200 dark:border-emerald-900 text-pastel-green-text dark:text-emerald-300 rounded-2xl text-xs font-bold flex items-center gap-3 animate-fade-in">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                Profil Anda berhasil diperbarui!
            </div>
        @endif

        @if (session('status') === 'password-updated')
            <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)"
                class="p-4 bg-pastel-green dark:bg-emerald-950/40 border border-emerald-200 dark:border-emerald-900 text-pastel-green-text dark:text-emerald-300 rounded-2xl text-xs font-bold flex items-center gap-3 animate-fade-in">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                Password Anda berhasil diubah!
            </div>
        @endif

        <!-- APP SETTINGS / DARK MODE TOGGLE (Standard premium settings block) -->
        <div class="bg-white dark:bg-navy p-6 rounded-[32px] border border-gray-100 dark:border-gray-800/40 shadow-[0_8px_30px_rgba(0,0,0,0.015)] flex items-center justify-between">
            <div class="flex items-center gap-3">
                <span class="text-lg">🌗</span>
                <div>
                    <h3 class="text-xs font-extrabold text-navy dark:text-white uppercase tracking-wider">Mode Gelap / Tema</h3>
                    <p class="text-[10px] text-gray-400 font-medium">Ubah tema tampilan aplikasi FinTrack</p>
                </div>
            </div>
            <!-- Custom Alpine-based Toggle Switch -->
            <button @click="darkMode = !darkMode; localStorage.setItem('darkMode', darkMode)" 
                    class="relative inline-flex h-6 w-11 flex-shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-205 ease-in-out focus:outline-none"
                    :class="darkMode ? 'bg-indigo-600' : 'bg-gray-200 dark:bg-gray-700'">
                <span class="pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow ring-0 transition duration-250 ease-in-out"
                      :class="darkMode ? 'translate-x-5' : 'translate-x-0'"></span>
            </button>
        </div>

        <!-- ACCOUNT INFO FORM -->
        <div class="bg-white dark:bg-navy p-6 rounded-[32px] border border-gray-100 dark:border-gray-800/40 shadow-[0_8px_30px_rgba(0,0,0,0.015)] space-y-4">
            <h3 class="text-sm font-bold text-navy dark:text-white uppercase tracking-wider flex items-center gap-2">
                📂 Informasi Akun
            </h3>

            <form method="POST" action="{{ route('profile.update') }}" class="space-y-4">
                @csrf @method('PATCH')

                <!-- Name -->
                <div>
                    <label for="name" class="block text-[10px] uppercase font-bold text-gray-400 tracking-wider mb-2">Nama Lengkap</label>
                    <input id="name" type="text" name="name" value="{{ old('name', auth()->user()->name) }}" required class="text-xs font-semibold bg-gray-50 dark:bg-navy-dark border-transparent focus:border-navy dark:focus:border-white">
                    @error('name') <p class="mt-1 text-[10px] text-red-500">{{ $message }}</p> @enderror
                </div>

                <!-- Email -->
                <div>
                    <label for="email" class="block text-[10px] uppercase font-bold text-gray-400 tracking-wider mb-2">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email', auth()->user()->email) }}" required class="text-xs font-semibold bg-gray-50 dark:bg-navy-dark border-transparent focus:border-navy dark:focus:border-white">
                    @error('email') <p class="mt-1 text-[10px] text-red-500">{{ $message }}</p> @enderror
                </div>

                <!-- Wallet Initial Balances (Grid layout) -->
                <div class="border-t border-gray-50 dark:border-gray-800/40 pt-4 mt-4 space-y-4">
                    <h4 class="text-xs font-bold text-navy dark:text-white uppercase tracking-wider flex items-center gap-1.5">
                        💳 Saldo Awal Akun (Wallet)
                    </h4>
                    <p class="text-[10px] text-gray-400 leading-normal font-semibold">Tentukan nominal uang awal yang Anda miliki sebelum transaksi dicatat.</p>
                    
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <!-- Initial Cash -->
                        <div>
                            <label for="initial_cash" class="block text-[10px] uppercase font-bold text-gray-400 tracking-wider mb-2">Cash (Tunai)</label>
                            <div class="relative flex items-center bg-gray-50 dark:bg-navy-dark rounded-2xl px-3 py-1.5 border border-transparent focus-within:border-navy dark:focus-within:border-white">
                                <span class="text-xs text-gray-400 mr-1.5 font-bold">Rp</span>
                                <input id="initial_cash" type="number" step="0.01" name="initial_cash" value="{{ old('initial_cash', (int)auth()->user()->initial_cash) }}" required class="w-full text-xs font-semibold bg-transparent border-0 p-0 focus:ring-0 text-navy dark:text-white">
                            </div>
                            @error('initial_cash') <p class="mt-1 text-[10px] text-red-500">{{ $message }}</p> @enderror
                        </div>

                        <!-- Initial Bank -->
                        <div>
                            <label for="initial_bank" class="block text-[10px] uppercase font-bold text-gray-400 tracking-wider mb-2">Bank Transfer</label>
                            <div class="relative flex items-center bg-gray-50 dark:bg-navy-dark rounded-2xl px-3 py-1.5 border border-transparent focus-within:border-navy dark:focus-within:border-white">
                                <span class="text-xs text-gray-400 mr-1.5 font-bold">Rp</span>
                                <input id="initial_bank" type="number" step="0.01" name="initial_bank" value="{{ old('initial_bank', (int)auth()->user()->initial_bank) }}" required class="w-full text-xs font-semibold bg-transparent border-0 p-0 focus:ring-0 text-navy dark:text-white">
                            </div>
                            @error('initial_bank') <p class="mt-1 text-[10px] text-red-500">{{ $message }}</p> @enderror
                        </div>

                        <!-- Initial E-Wallet -->
                        <div>
                            <label for="initial_ewallet" class="block text-[10px] uppercase font-bold text-gray-400 tracking-wider mb-2">E-Wallet</label>
                            <div class="relative flex items-center bg-gray-50 dark:bg-navy-dark rounded-2xl px-3 py-1.5 border border-transparent focus-within:border-navy dark:focus-within:border-white">
                                <span class="text-xs text-gray-400 mr-1.5 font-bold">Rp</span>
                                <input id="initial_ewallet" type="number" step="0.01" name="initial_ewallet" value="{{ old('initial_ewallet', (int)auth()->user()->initial_ewallet) }}" required class="w-full text-xs font-semibold bg-transparent border-0 p-0 focus:ring-0 text-navy dark:text-white">
                            </div>
                            @error('initial_ewallet') <p class="mt-1 text-[10px] text-red-500">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </div>

                <div class="flex justify-end pt-4">
                    <button type="submit" class="px-5 py-3 bg-navy dark:bg-white text-white dark:text-navy rounded-2xl font-bold text-xs hover:scale-[1.01] transition-all">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>

        <!-- CHANGE PASSWORD FORM -->
        <div class="bg-white dark:bg-navy p-6 rounded-[32px] border border-gray-100 dark:border-gray-800/40 shadow-[0_8px_30px_rgba(0,0,0,0.015)] space-y-4">
            <h3 class="text-sm font-bold text-navy dark:text-white uppercase tracking-wider flex items-center gap-2">
                🔑 Ganti Password
            </h3>

            <form method="POST" action="{{ route('password.update') }}" class="space-y-4">
                @csrf @method('PUT')

                <div>
                    <label class="block text-[10px] uppercase font-bold text-gray-400 tracking-wider mb-2">Password Saat Ini</label>
                    <input type="password" name="current_password" autocomplete="current-password" placeholder="••••••••" class="text-xs font-semibold bg-gray-50 dark:bg-navy-dark border-transparent focus:border-navy dark:focus:border-white">
                    @error('current_password', 'updatePassword') <p class="mt-1 text-[10px] text-red-500">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-[10px] uppercase font-bold text-gray-400 tracking-wider mb-2">Password Baru</label>
                    <input type="password" name="password" autocomplete="new-password" placeholder="Min. 8 karakter" class="text-xs font-semibold bg-gray-50 dark:bg-navy-dark border-transparent focus:border-navy dark:focus:border-white">
                    @error('password', 'updatePassword') <p class="mt-1 text-[10px] text-red-500">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-[10px] uppercase font-bold text-gray-400 tracking-wider mb-2">Konfirmasi Password Baru</label>
                    <input type="password" name="password_confirmation" autocomplete="new-password" placeholder="Ulangi password baru" class="text-xs font-semibold bg-gray-50 dark:bg-navy-dark border-transparent focus:border-navy dark:focus:border-white">
                </div>

                <div class="flex justify-end pt-2">
                    <button type="submit" class="px-5 py-3 bg-navy dark:bg-white text-white dark:text-navy rounded-2xl font-bold text-xs hover:scale-[1.01] transition-all">
                        Perbarui Password
                    </button>
                </div>
            </form>
        </div>

        <!-- DANGER ZONE: DELETE ACCOUNT -->
        <div class="bg-white dark:bg-navy p-6 rounded-[32px] border border-red-100 dark:border-rose-900/30 shadow-[0_8px_30px_rgba(0,0,0,0.015)] space-y-4" x-data="{ confirm: false }">
            <h3 class="text-sm font-bold text-rose-600 dark:text-rose-400 uppercase tracking-wider flex items-center gap-2">
                ⚠️ Hapus Akun
            </h3>
            <p class="text-xs text-gray-400 font-medium leading-relaxed">
                Setelah dihapus, seluruh data keuangan Anda (transaksi, kategori, budget) akan dihapus secara permanen dari server FinTrack dan tidak dapat dipulihkan kembali.
            </p>

            <button type="button" @click="confirm = !confirm" class="px-4 py-2.5 bg-red-50 hover:bg-red-100 text-red-700 dark:bg-rose-950/20 dark:text-rose-300 dark:hover:bg-rose-950/40 text-xs font-bold rounded-2xl border border-red-100/50 dark:border-rose-900/30 transition-all">
                Hapus Akun Saya
            </button>

            <!-- Confirm popup panel -->
            <div x-show="confirm" x-transition class="pt-4 border-t border-red-50 dark:border-rose-900/10 space-y-3">
                <p class="text-xs font-bold text-rose-700 dark:text-rose-300">Masukkan password Anda untuk mengonfirmasi penghapusan akun:</p>
                <form method="POST" action="{{ route('profile.destroy') }}">
                    @csrf @method('DELETE')
                    <input type="password" name="password" required placeholder="Masukkan password saat ini" class="text-xs font-semibold bg-gray-50 dark:bg-navy-dark border-transparent focus:border-navy dark:focus:border-white mb-3">
                    @error('password', 'userDeletion') <p class="mb-2 text-[10px] text-red-500">{{ $message }}</p> @enderror
                    
                    <div class="flex gap-2">
                        <button type="submit" class="px-4 py-2.5 bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold rounded-xl transition-all shadow-sm">
                            Ya, Hapus Akun
                        </button>
                        <button type="button" @click="confirm = false" class="px-4 py-2.5 bg-gray-50 dark:bg-navy-light text-gray-500 dark:text-gray-300 text-xs font-bold rounded-xl border border-gray-100 dark:border-gray-800/40 hover:bg-gray-100 transition-all">
                            Batal
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>
</x-app-layout>
