<x-guest-layout>
    @section('title', 'Lupa Password')

    <div class="mb-8">
        <a href="{{ route('login') }}" class="inline-flex items-center gap-1.5 text-xs text-gray-400 hover:text-navy dark:hover:text-white transition-colors mb-5 font-bold">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
            </svg>
            Kembali ke Login
        </a>
        <h2 class="text-2xl font-extrabold text-navy dark:text-white tracking-tight">Lupa password? 🔐</h2>
        <p class="mt-1.5 text-xs text-gray-400 font-semibold leading-relaxed">
            Masukkan email Anda dan kami akan mengirimkan link untuk mereset password.
        </p>
    </div>

    @if (session('status'))
        <div class="mb-6 p-4 bg-pastel-green dark:bg-emerald-950/40 border border-emerald-200 dark:border-emerald-900 text-pastel-green-text dark:text-emerald-300 rounded-2xl text-xs font-bold flex items-start gap-3">
            <svg class="w-5 h-5 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <div>
                <p class="font-bold">Email terkirim!</p>
                <p class="mt-0.5 text-emerald-600 dark:text-emerald-400 text-[10px] font-semibold">{{ session('status') }}</p>
            </div>
        </div>
    @endif

    <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
        @csrf

        <div>
            <label for="email" class="block text-[10px] uppercase font-bold text-gray-400 tracking-wider mb-2">Alamat Email</label>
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

        <button type="submit" class="w-full py-4 bg-navy dark:bg-white text-white dark:text-navy rounded-2xl font-bold text-xs hover:scale-[1.01] transition-all flex items-center justify-center gap-2 shadow-md shadow-navy/10 dark:shadow-white/5">
            Kirim Link Reset Password
        </button>
    </form>
</x-guest-layout>
