<!DOCTYPE html>
<html lang="id" x-data="{ darkMode: localStorage.getItem('darkMode') === 'true' }" :class="{ 'dark': darkMode }">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'FinTrack') }} — @yield('title', 'Masuk')</title>
    <meta name="description" content="FinTrack — Aplikasi pencatatan keuangan pribadi yang modern dan mudah digunakan.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&family=Inter:wght@400;500&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased min-h-screen bg-gray-50 dark:bg-navy-dark transition-colors duration-300">

    <div class="min-h-screen grid grid-cols-1 md:grid-cols-2">

        <!-- Left Panel — Branding (Navy Gradient) -->
        <div class="hidden md:flex flex-col justify-between bg-gradient-to-br from-navy via-navy-light to-navy-dark p-12 relative overflow-hidden">
            <!-- Decorations -->
            <div class="absolute inset-0 overflow-hidden pointer-events-none">
                <div class="absolute -top-24 -left-24 w-96 h-96 bg-white/5 rounded-full blur-3xl"></div>
                <div class="absolute top-1/2 -right-32 w-80 h-80 bg-blue-400/10 rounded-full blur-3xl"></div>
                <div class="absolute -bottom-20 left-1/3 w-64 h-64 bg-indigo-500/10 rounded-full blur-3xl"></div>
            </div>

            <!-- Logo -->
            <div class="relative z-10">
                <div class="flex items-center gap-3">
                    <div class="w-12 h-12 bg-white/10 backdrop-blur rounded-2xl flex items-center justify-center shadow-xl border border-white/10">
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <span class="text-2xl font-bold text-white tracking-tight">FinTrack</span>
                </div>
            </div>

            <!-- Hero text -->
            <div class="relative z-10 space-y-8">
                <div>
                    <h1 class="text-4xl font-extrabold text-white leading-tight tracking-tight">
                        Kelola keuangan<br>
                        <span class="text-gray-300">lebih cerdas</span> 💡
                    </h1>
                    <p class="mt-4 text-gray-300 text-sm font-semibold leading-relaxed">
                        Catat pemasukan & pengeluaran, atur budget, dan lihat laporan keuangan — semuanya dalam satu aplikasi.
                    </p>
                </div>
                <div class="space-y-4">
                    @foreach([
                        ['📊', 'Dashboard analitik real-time'],
                        ['💸', 'Tracking pengeluaran harian'],
                        ['🎯', 'Budget & notifikasi batas'],
                        ['📄', 'Ekspor laporan PDF & Excel'],
                    ] as [$icon, $text])
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-white/10 border border-white/5 rounded-xl flex items-center justify-center text-lg flex-shrink-0">
                            {{ $icon }}
                        </div>
                        <span class="text-white text-sm font-bold">{{ $text }}</span>
                    </div>
                    @endforeach
                </div>
            </div>

            <div class="relative z-10">
                <p class="text-gray-400 text-xs italic">"Keuangan yang tertata adalah fondasi hidup yang sejahtera."</p>
            </div>
        </div>

        <!-- Right Panel — Form -->
        <div class="flex flex-col justify-center items-center px-6 py-12 bg-white dark:bg-navy-dark transition-colors duration-350">
            <!-- Mobile logo -->
            <div class="md:hidden flex items-center gap-3 mb-8">
                <div class="w-10 h-10 bg-navy dark:bg-white rounded-2xl flex items-center justify-center shadow-lg">
                    <svg class="w-5 h-5 text-white dark:text-navy" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <span class="text-xl font-extrabold text-navy dark:text-white tracking-tight">FinTrack</span>
            </div>

            <!-- Form slot -->
            <div class="w-full max-w-md">
                {{ $slot }}
            </div>

            <!-- Dark mode toggle -->
            <button @click="darkMode = !darkMode; localStorage.setItem('darkMode', darkMode)"
                class="mt-8 flex items-center gap-2 text-sm text-gray-400 hover:text-gray-600 dark:hover:text-gray-200 transition-colors">
                <svg x-show="!darkMode" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>
                </svg>
                <svg x-show="darkMode" class="w-4 h-4 text-yellow-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/>
                </svg>
                <span x-text="darkMode ? 'Mode Terang' : 'Mode Gelap'"></span>
            </button>
        </div>
    </div>

</body>
</html>
