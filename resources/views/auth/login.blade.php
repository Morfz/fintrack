<x-guest-layout>
    @section('title', 'Masuk')

    <div class="mb-8">
        <h2 class="text-2xl font-extrabold text-navy dark:text-white tracking-tight">Selamat datang kembali! 👋</h2>
        <p class="mt-1.5 text-xs text-gray-400 font-semibold">Masuk ke akun FinTrack Anda</p>
    </div>

    {{-- Session Status --}}
    @if (session('status'))
        <div class="mb-4 p-4 bg-pastel-green dark:bg-emerald-950/40 border border-emerald-200 dark:border-emerald-900 text-pastel-green-text dark:text-emerald-300 rounded-2xl text-xs font-bold flex items-center gap-2">
            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        {{-- Email --}}
        <div>
            <label for="email" class="block text-[10px] uppercase font-bold text-gray-400 tracking-wider mb-2">
                Email
            </label>
            <div class="relative flex items-center bg-gray-50 dark:bg-navy rounded-2xl px-4 py-3 border border-transparent focus-within:border-navy dark:focus-within:border-white transition-all">
                <span class="text-gray-400 mr-3">📧</span>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" placeholder="nama@email.com" class="w-full text-xs font-semibold bg-transparent border-0 p-0 focus:ring-0 text-navy dark:text-white">
            </div>
            @error('email')
                <p class="mt-1.5 text-[10px] text-red-500 flex items-center gap-1">
                    {{ $message }}
                </p>
            @enderror
        </div>

        {{-- Password --}}
        <div x-data="{ show: false }">
            <div class="flex items-center justify-between mb-2">
                <label for="password" class="text-[10px] uppercase font-bold text-gray-400 tracking-wider">Password</label>
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="text-[10px] text-navy dark:text-white hover:underline font-bold">
                        Lupa password?
                    </a>
                @endif
            </div>
            <div class="relative flex items-center bg-gray-50 dark:bg-navy rounded-2xl px-4 py-3 border border-transparent focus-within:border-navy dark:focus-within:border-white transition-all">
                <span class="text-gray-400 mr-3">🔑</span>
                <input id="password" :type="show ? 'text' : 'password'" name="password" required autocomplete="current-password" placeholder="Masukkan password" class="w-full text-xs font-semibold bg-transparent border-0 p-0 focus:ring-0 text-navy dark:text-white">
                <button type="button" @click="show = !show" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-200 transition-colors">
                    <svg x-show="!show" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                    </svg>
                    <svg x-show="show" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                    </svg>
                </button>
            </div>
            @error('password')
                <p class="mt-1.5 text-[10px] text-red-500 flex items-center gap-1">
                    {{ $message }}
                </p>
            @enderror
        </div>

        {{-- Remember Me --}}
        <div class="flex items-center">
            <input id="remember_me" type="checkbox" name="remember" class="w-4 h-4 text-navy border-gray-300 dark:border-gray-700 rounded focus:ring-0 dark:bg-gray-800 cursor-pointer">
            <label for="remember_me" class="ml-2 text-xs text-gray-400 font-semibold cursor-pointer select-none">Ingat saya</label>
        </div>

        {{-- Submit --}}
        <button type="submit" id="btn-login" class="w-full py-4 bg-navy dark:bg-white text-white dark:text-navy rounded-2xl font-bold text-xs hover:scale-[1.01] transition-all flex items-center justify-center gap-2 shadow-md shadow-navy/10 dark:shadow-white/5">
            Masuk ke FinTrack
        </button>

        {{-- Divider --}}
        <div class="relative py-2">
            <div class="absolute inset-0 flex items-center">
                <div class="w-full border-t border-gray-100 dark:border-gray-800"></div>
            </div>
            <div class="relative flex justify-center text-xs">
                <span class="px-3 bg-white dark:bg-navy-dark text-gray-400 font-semibold">Belum punya akun?</span>
            </div>
        </div>

        {{-- Register link --}}
        <a href="{{ route('register') }}" id="link-register" class="w-full py-3.5 border border-navy/20 dark:border-white/20 text-navy dark:text-white rounded-2xl font-bold text-xs hover:bg-gray-50 dark:hover:bg-navy/40 transition-all flex items-center justify-center gap-2 shadow-sm">
            Daftar Sekarang — Gratis!
        </a>
    </form>
</x-guest-layout>
