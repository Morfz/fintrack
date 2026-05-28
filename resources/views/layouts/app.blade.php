<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" x-data="{ darkMode: localStorage.getItem('darkMode') === 'true', mobileMenu: false }" :class="{ 'dark': darkMode }">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'FinTrack') }} - @yield('title', 'Dashboard')</title>
    <meta name="description" content="@yield('description', 'Kelola keuangan pribadi Anda dengan mudah.')">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="font-sans antialiased bg-gray-50 dark:bg-navy-dark text-navy dark:text-gray-100 min-h-screen transition-colors duration-300">

    <!-- Main Workspace Container -->
    <div class="flex h-screen overflow-hidden">

        <!-- Desktop Sidebar -->
        <aside class="hidden md:flex md:flex-col w-72 bg-white dark:bg-navy border-r border-gray-100 dark:border-gray-800 flex-shrink-0">
            <!-- Brand Logo -->
            <div class="flex items-center gap-3 px-8 py-6 border-b border-gray-50 dark:border-gray-800/50">
                <div class="w-10 h-10 bg-navy dark:bg-white rounded-2xl flex items-center justify-center shadow-md">
                    <svg class="w-6 h-6 text-white dark:text-navy" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <div>
                    <span class="text-xl font-bold tracking-tight text-navy dark:text-white">FinTrack</span>
                    <span class="block text-[10px] uppercase tracking-wider text-gray-400 font-semibold">Smart Finance</span>
                </div>
            </div>

            <!-- Navigation Links (Spacious and modern) -->
            <nav class="flex-1 px-4 py-6 space-y-2 overflow-y-auto">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-4 py-3.5 rounded-2xl text-sm font-medium transition-all duration-250 {{ request()->routeIs('dashboard') ? 'bg-navy text-white shadow-sm dark:bg-white dark:text-navy' : 'text-gray-500 hover:text-navy dark:hover:text-white hover:bg-gray-50 dark:hover:bg-gray-800/40' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                    <span>Dashboard</span>
                </a>
                <a href="{{ route('reports.index') }}" class="flex items-center gap-3 px-4 py-3.5 rounded-2xl text-sm font-medium transition-all duration-250 {{ request()->routeIs('reports.*') ? 'bg-navy text-white shadow-sm dark:bg-white dark:text-navy' : 'text-gray-500 hover:text-navy dark:hover:text-white hover:bg-gray-50 dark:hover:bg-gray-800/40' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                    <span>Statistik</span>
                </a>
                <a href="{{ route('transactions.index') }}" class="flex items-center gap-3 px-4 py-3.5 rounded-2xl text-sm font-medium transition-all duration-250 {{ request()->routeIs('transactions.*') ? 'bg-navy text-white shadow-sm dark:bg-white dark:text-navy' : 'text-gray-500 hover:text-navy dark:hover:text-white hover:bg-gray-50 dark:hover:bg-gray-800/40' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                    <span>Transaksi</span>
                </a>
                <a href="{{ route('budgets.index') }}" class="flex items-center gap-3 px-4 py-3.5 rounded-2xl text-sm font-medium transition-all duration-250 {{ request()->routeIs('budgets.*') ? 'bg-navy text-white shadow-sm dark:bg-white dark:text-navy' : 'text-gray-500 hover:text-navy dark:hover:text-white hover:bg-gray-50 dark:hover:bg-gray-800/40' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                    <span>Budget Bulanan</span>
                </a>
                <a href="{{ route('categories.index') }}" class="flex items-center gap-3 px-4 py-3.5 rounded-2xl text-sm font-medium transition-all duration-250 {{ request()->routeIs('categories.*') ? 'bg-navy text-white shadow-sm dark:bg-white dark:text-navy' : 'text-gray-500 hover:text-navy dark:hover:text-white hover:bg-gray-50 dark:hover:bg-gray-800/40' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                    <span>Kategori</span>
                </a>
                <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 px-4 py-3.5 rounded-2xl text-sm font-medium transition-all duration-250 {{ request()->routeIs('profile.*') ? 'bg-navy text-white shadow-sm dark:bg-white dark:text-navy' : 'text-gray-500 hover:text-navy dark:hover:text-white hover:bg-gray-50 dark:hover:bg-gray-800/40' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    <span>Profil Saya</span>
                </a>
            </nav>

            <!-- Bottom User Controls (Desktop) -->
            <div class="px-6 py-6 border-t border-gray-50 dark:border-gray-800/50">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <img src="{{ auth()->user()->avatar_url }}" alt="{{ auth()->user()->name }}" class="w-10 h-10 rounded-full object-cover border-2 border-gray-100 dark:border-gray-800">
                        <div class="max-w-[120px]">
                            <p class="text-xs font-semibold text-navy dark:text-white truncate">{{ auth()->user()->name }}</p>
                            <span class="text-[10px] text-gray-400 font-medium">Lvl {{ max(1, min(100, floor(auth()->user()->transactions()->withoutGlobalScopes()->count() / 10))) }}</span>
                        </div>
                    </div>
                    
                    <div class="flex items-center gap-1">
                        <!-- Dark Mode -->
                        <button @click="darkMode = !darkMode; localStorage.setItem('darkMode', darkMode)" class="p-2 rounded-xl hover:bg-gray-50 dark:hover:bg-gray-800 text-gray-500 transition-colors" title="Toggle Tema">
                            <svg x-show="!darkMode" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/></svg>
                            <svg x-show="darkMode" class="w-4 h-4 text-yellow-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                        </button>
                        <!-- Logout -->
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="p-2 rounded-xl hover:bg-red-50 dark:hover:bg-red-900/10 text-red-500 transition-colors" title="Keluar">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </aside>

        <!-- Main Content Area -->
        <div class="flex-1 flex flex-col overflow-hidden relative">

            <!-- Page Slots -->
            <main class="flex-1 overflow-y-auto pb-36 md:pb-6 bg-gray-50 dark:bg-navy-dark transition-colors duration-300">
                <!-- Flash Notification Banner -->
                @if (session('success'))
                    <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)" class="mx-6 mt-4 p-4 bg-pastel-green dark:bg-emerald-950/40 border border-emerald-200 dark:border-emerald-900 text-pastel-green-text dark:text-emerald-300 rounded-2xl flex items-center gap-3 animate-fade-in z-40 relative">
                        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span class="text-sm font-medium">{{ session('success') }}</span>
                    </div>
                @endif
                @if (session('error'))
                    <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)" class="mx-6 mt-4 p-4 bg-pastel-red dark:bg-red-950/40 border border-red-200 dark:border-red-900 text-pastel-red-text dark:text-red-300 rounded-2xl flex items-center gap-3 animate-fade-in z-40 relative">
                        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span class="text-sm font-medium">{{ session('error') }}</span>
                    </div>
                @endif

                {{ $slot }}
            </main>
        </div>
    </div>

    <!-- Mobile Bottom Navigation (Ultra modern curved edges and centered FAB) -->
    <nav class="md:hidden fixed bottom-0 left-0 right-0 bg-white/90 dark:bg-navy/90 backdrop-blur-xl border-t border-gray-100/50 dark:border-gray-800/40 px-2 py-3 rounded-t-[32px] shadow-[0_-8px_32px_rgba(0,0,0,0.04)] z-40 transition-colors duration-300">
        <div class="flex items-center justify-around relative">
            <!-- Home -->
            <a href="{{ route('dashboard') }}" class="flex flex-col items-center gap-1 px-3 py-1 text-gray-400 transition-colors {{ request()->routeIs('dashboard') ? 'text-navy dark:text-white font-semibold' : 'hover:text-gray-600' }}">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                </svg>
                <span class="text-[10px] tracking-wide">Home</span>
            </a>

            <!-- Statistics -->
            <a href="{{ route('reports.index') }}" class="flex flex-col items-center gap-1 px-3 py-1 text-gray-400 transition-colors {{ request()->routeIs('reports.*') ? 'text-navy dark:text-white font-semibold' : 'hover:text-gray-600' }}">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                </svg>
                <span class="text-[10px] tracking-wide">Statistics</span>
            </a>

            <!-- Center FAB -->
            <div class="relative -mt-8 flex flex-col items-center">
                <a href="{{ route('transactions.create') }}" class="w-14 h-14 bg-navy dark:bg-white text-white dark:text-navy rounded-full flex items-center justify-center shadow-lg shadow-navy/20 dark:shadow-white/10 hover:scale-105 active:scale-95 transition-all duration-200">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                    </svg>
                </a>
                <span class="text-[10px] text-gray-400 mt-2 font-medium">Record</span>
            </div>

            <!-- Wallet (Transactions list) -->
            <a href="{{ route('transactions.index') }}" class="flex flex-col items-center gap-1 px-3 py-1 text-gray-400 transition-colors {{ request()->routeIs('transactions.*') ? 'text-navy dark:text-white font-semibold' : 'hover:text-gray-600' }}">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                </svg>
                <span class="text-[10px] tracking-wide">Wallet</span>
            </a>

            <!-- Profile -->
            <a href="{{ route('profile.edit') }}" class="flex flex-col items-center gap-1 px-3 py-1 text-gray-400 transition-colors {{ request()->routeIs('profile.*') ? 'text-navy dark:text-white font-semibold' : 'hover:text-gray-600' }}">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
                <span class="text-[10px] tracking-wide">Profile</span>
            </a>
        </div>
    </nav>

    @stack('scripts')
</body>
</html>
