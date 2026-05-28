<x-guest-layout>
    @section('title', 'Daftar Akun')

    <div class="mb-8">
        <h2 class="text-2xl font-extrabold text-navy dark:text-white tracking-tight">Buat akun baru ✨</h2>
        <p class="mt-1.5 text-xs text-gray-400 font-semibold">Mulai kelola keuangan Anda secara gratis</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf

        {{-- Nama --}}
        <div>
            <label for="name" class="block text-[10px] uppercase font-bold text-gray-400 tracking-wider mb-2">Nama Lengkap</label>
            <div class="relative flex items-center bg-gray-50 dark:bg-navy rounded-2xl px-4 py-3 border border-transparent focus-within:border-navy dark:focus-within:border-white transition-all">
                <span class="text-gray-400 mr-3">👤</span>
                <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name" placeholder="Nama Anda" class="w-full text-xs font-semibold bg-transparent border-0 p-0 focus:ring-0 text-navy dark:text-white">
            </div>
            @error('name')
                <p class="mt-1.5 text-[10px] text-red-500 flex items-center gap-1">
                    {{ $message }}
                </p>
            @enderror
        </div>

        {{-- Email --}}
        <div>
            <label for="email" class="block text-[10px] uppercase font-bold text-gray-400 tracking-wider mb-2">Email</label>
            <div class="relative flex items-center bg-gray-50 dark:bg-navy rounded-2xl px-4 py-3 border border-transparent focus-within:border-navy dark:focus-within:border-white transition-all">
                <span class="text-gray-400 mr-3">📧</span>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username" placeholder="nama@email.com" class="w-full text-xs font-semibold bg-transparent border-0 p-0 focus:ring-0 text-navy dark:text-white">
            </div>
            @error('email')
                <p class="mt-1.5 text-[10px] text-red-500 flex items-center gap-1">
                    {{ $message }}
                </p>
            @enderror
        </div>

        {{-- Password + Strength --}}
        <div x-data="{
                show: false,
                password: '',
                get strength() {
                    let s = 0;
                    if (this.password.length >= 8) s++;
                    if (/[A-Z]/.test(this.password)) s++;
                    if (/[0-9]/.test(this.password)) s++;
                    if (/[^A-Za-z0-9]/.test(this.password)) s++;
                    return s;
                },
                get label() {
                    return ['', 'Lemah', 'Cukup', 'Kuat', 'Sangat Kuat'][this.strength] || '';
                },
                get labelColor() {
                    return ['', 'text-red-500', 'text-amber-500', 'text-emerald-500', 'text-emerald-500'][this.strength] || '';
                }
             }">
            <label for="password" class="block text-[10px] uppercase font-bold text-gray-400 tracking-wider mb-2">Password</label>
            <div class="relative flex items-center bg-gray-50 dark:bg-navy rounded-2xl px-4 py-3 border border-transparent focus-within:border-navy dark:focus-within:border-white transition-all">
                <span class="text-gray-400 mr-3">🔑</span>
                <input id="password" :type="show ? 'text' : 'password'" name="password" x-model="password" required autocomplete="new-password" placeholder="Min. 8 karakter" class="w-full text-xs font-semibold bg-transparent border-0 p-0 focus:ring-0 text-navy dark:text-white">
                <button type="button" @click="show = !show" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-200 transition-colors">
                    <svg x-show="!show" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                    </svg>
                    <svg x-show="show" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                    </svg>
                </button>
            </div>

            {{-- Strength bars --}}
            <div x-show="password.length > 0" class="mt-2 space-y-1">
                <div class="flex gap-1">
                    <div class="h-1 flex-1 rounded-full transition-all duration-300"
                        :class="strength >= 1 ? (strength <= 1 ? 'bg-red-500' : strength == 2 ? 'bg-amber-500' : 'bg-emerald-500') : 'bg-gray-200 dark:bg-gray-700'"></div>
                    <div class="h-1 flex-1 rounded-full transition-all duration-300"
                        :class="strength >= 2 ? (strength == 2 ? 'bg-amber-500' : 'bg-emerald-500') : 'bg-gray-200 dark:bg-gray-700'"></div>
                    <div class="h-1 flex-1 rounded-full transition-all duration-300"
                        :class="strength >= 3 ? 'bg-emerald-500' : 'bg-gray-200 dark:bg-gray-700'"></div>
                    <div class="h-1 flex-1 rounded-full transition-all duration-300"
                        :class="strength >= 4 ? 'bg-emerald-500' : 'bg-gray-200 dark:bg-gray-700'"></div>
                </div>
                <p class="text-[9px] font-bold" :class="labelColor" x-text="label"></p>
            </div>

            @error('password')
                <p class="mt-1.5 text-[10px] text-red-500 flex items-center gap-1">
                    {{ $message }}
                </p>
            @enderror
        </div>

        {{-- Konfirmasi Password --}}
        <div x-data="{ show: false }">
            <label for="password_confirmation" class="block text-[10px] uppercase font-bold text-gray-400 tracking-wider mb-2">Konfirmasi Password</label>
            <div class="relative flex items-center bg-gray-50 dark:bg-navy rounded-2xl px-4 py-3 border border-transparent focus-within:border-navy dark:focus-within:border-white transition-all">
                <span class="text-gray-400 mr-3">🛡️</span>
                <input id="password_confirmation" :type="show ? 'text' : 'password'" name="password_confirmation" required autocomplete="new-password" placeholder="Ulangi password" class="w-full text-xs font-semibold bg-transparent border-0 p-0 focus:ring-0 text-navy dark:text-white">
                <button type="button" @click="show = !show" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-200 transition-colors">
                    <svg x-show="!show" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                    </svg>
                    <svg x-show="show" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                    </svg>
                </button>
            </div>
        </div>

        {{-- Info --}}
        <p class="text-[9px] text-gray-400 font-semibold leading-relaxed">
            Dengan mendaftar, 14 kategori keuangan default akan otomatis dibuat untuk Anda. 🎉
        </p>

        {{-- Submit --}}
        <button type="submit" id="btn-register" class="w-full py-4 bg-navy dark:bg-white text-white dark:text-navy rounded-2xl font-bold text-xs hover:scale-[1.01] transition-all flex items-center justify-center gap-2 shadow-md shadow-navy/10 dark:shadow-white/5">
            Buat Akun Gratis
        </button>

        {{-- Divider --}}
        <div class="relative py-2">
            <div class="absolute inset-0 flex items-center">
                <div class="w-full border-t border-gray-100 dark:border-gray-800"></div>
            </div>
            <div class="relative flex justify-center text-xs">
                <span class="px-3 bg-white dark:bg-navy-dark text-gray-400 font-semibold">Sudah punya akun?</span>
            </div>
        </div>

        <a href="{{ route('login') }}" id="link-login" class="w-full py-3.5 border border-navy/20 dark:border-white/20 text-navy dark:text-white rounded-2xl font-bold text-xs hover:bg-gray-50 dark:hover:bg-navy/40 transition-all flex items-center justify-center gap-2 shadow-sm">
            Masuk ke Akun Saya
        </a>
    </form>
</x-guest-layout>
