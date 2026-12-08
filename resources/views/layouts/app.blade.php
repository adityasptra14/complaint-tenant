<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'TenantCare') }}</title>

        <!-- Font Plus Jakarta Sans -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <style>
            body { font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif; }
            [x-cloak] { display: none !important; }
        </style>
    </head>
    <body class="bg-slate-50 text-slate-800 antialiased" x-data="{ mobileMenuOpen: false, desktopSidebarOpen: true }">
        <div class="min-h-screen flex">

            <!-- Backdrop Gelap untuk Mobile Drawer -->
            <div x-show="mobileMenuOpen" x-cloak
                 x-transition:enter="transition-opacity ease-linear duration-200"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="transition-opacity ease-linear duration-200"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 @click="mobileMenuOpen = false"
                 class="fixed inset-0 z-40 bg-slate-900/60 backdrop-blur-xs lg:hidden">
            </div>

            <!-- Sidebar (Collapsible di Desktop & Slide-over di Smartphone) -->
            <aside :class="[
                       mobileMenuOpen ? 'translate-x-0' : '-translate-x-full',
                       desktopSidebarOpen ? 'lg:w-64 lg:translate-x-0' : 'lg:w-0 lg:-translate-x-full'
                   ]"
                   class="fixed inset-y-0 left-0 z-50 w-64 bg-slate-900 text-slate-300 overflow-hidden transition-all duration-200 ease-in-out lg:static lg:inset-auto shrink-0 shadow-xl lg:shadow-none">

                <div class="w-64 h-full flex flex-col">
                    <!-- Brand Header -->
                    <div class="flex items-center justify-between h-16 px-5 border-b border-slate-800 shrink-0">
                        <a href="{{ route('dashboard') }}" class="flex items-center space-x-3">
                            <x-application-logo class="w-9 h-9 rounded-xl shadow-sm" />
                            <div>
                                <div class="text-base font-bold text-white tracking-tight leading-none">TenantCare</div>
                                <div class="text-[11px] text-slate-400 mt-1">Complaint System</div>
                            </div>
                        </a>
                        <button @click="mobileMenuOpen = false" class="lg:hidden text-slate-400 hover:text-white p-1">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>

                    <!-- Daftar Menu Navigasi -->
                    <nav class="flex-1 px-3 py-5 space-y-1.5 overflow-y-auto text-sm font-medium">
                        <div class="px-3 mb-2 text-[11px] font-semibold uppercase tracking-wider text-slate-500">
                            Menu Utama
                        </div>

                        <a href="{{ route('dashboard') }}"
                           class="flex items-center space-x-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('dashboard') ? 'bg-indigo-600 text-white shadow-sm' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                            </svg>
                            <span>Dashboard</span>
                        </a>

                        <a href="{{ route('complaints.index') }}"
                           class="flex items-center space-x-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('complaints.*') ? 'bg-indigo-600 text-white shadow-sm' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/>
                            </svg>
                            <span>Tiket Keluhan</span>
                        </a>

                        @canany(['units.manage', 'categories.manage'])
                            <div class="pt-4 px-3 mb-2 text-[11px] font-semibold uppercase tracking-wider text-slate-500">
                                Data Master
                            </div>

                            @can('units.manage')
                                <a href="{{ route('units.index') }}"
                                   class="flex items-center space-x-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('units.*') ? 'bg-indigo-600 text-white shadow-sm' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                    </svg>
                                    <span>Data Unit</span>
                                </a>
                            @endcan

                            @can('categories.manage')
                                <a href="{{ route('categories.index') }}"
                                   class="flex items-center space-x-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('categories.*') ? 'bg-indigo-600 text-white shadow-sm' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                                    </svg>
                                    <span>Kategori & SLA</span>
                                </a>
                            @endcan
                        @endcanany

                        @canany(['users.manage', 'rbac.manage'])
                            <div class="pt-4 px-3 mb-2 text-[11px] font-semibold uppercase tracking-wider text-slate-500">
                                Pengaturan Akses
                            </div>

                            @can('users.manage')
                                <a href="{{ route('users.index') }}"
                                   class="flex items-center space-x-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('users.*') ? 'bg-indigo-600 text-white shadow-sm' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                                    </svg>
                                    <span>Kelola Akun</span>
                                </a>
                            @endcan

                            @can('rbac.manage')
                                <a href="{{ route('roles.index') }}"
                                   class="flex items-center space-x-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('roles.*') ? 'bg-indigo-600 text-white shadow-sm' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                                    </svg>
                                    <span>Role & Hak Akses</span>
                                </a>
                            @endcan
                        @endcanany
                    </nav>

                    <!-- Footer Profil User di Sidebar -->
                    <div class="p-4 border-t border-slate-800 bg-slate-950/40 shrink-0">
                        <div class="flex items-center space-x-3">
                            <div class="w-9 h-9 rounded-full bg-indigo-500/20 border border-indigo-400/30 flex items-center justify-center text-indigo-300 font-bold text-sm shrink-0">
                                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                            </div>
                            <div class="min-w-0 flex-1">
                                <div class="text-sm font-semibold text-white truncate">{{ Auth::user()->name }}</div>
                                <div class="text-xs text-indigo-300 truncate">{{ Auth::user()->getRoleNames()->first() ?? 'User' }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </aside>

            <!-- Area Konten Utama -->
            <div class="flex-1 flex flex-col min-w-0">
                <!-- Sticky Topbar -->
                <header class="sticky top-0 z-30 h-16 bg-white/90 backdrop-blur-md border-b border-slate-200/80 flex items-center justify-between gap-4 px-4 sm:px-6 lg:px-8">
                    <div class="flex items-center space-x-3 min-w-0">
                        <!-- Tombol Toggle Smartphone -->
                        <button @click="mobileMenuOpen = !mobileMenuOpen" title="Buka Menu"
                                class="lg:hidden p-2 -ml-2 rounded-lg text-slate-600 hover:bg-slate-100 focus:outline-none">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                            </svg>
                        </button>

                        <!-- Tombol Buka/Tutup Sidebar Desktop -->
                        <button @click="desktopSidebarOpen = !desktopSidebarOpen" title="Buka / Tutup Sidebar"
                                class="hidden lg:inline-flex p-2 -ml-2 rounded-lg text-slate-500 hover:text-slate-800 hover:bg-slate-100 focus:outline-none transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h10M4 18h16"/>
                            </svg>
                        </button>

                        <!-- Judul Halaman dari Slot Header -->
                        <div class="truncate">
                            @isset($header)
                                {{ $header }}
                            @else
                                <span class="font-semibold text-slate-800">TenantCare</span>
                            @endisset
                        </div>
                    </div>

                    <!-- Dropdown Akun Kanan Atas -->
                    <div class="flex items-center space-x-3 shrink-0">
                        <span class="hidden sm:inline-flex items-center rounded-full bg-indigo-50 px-3 py-1 text-xs font-semibold text-indigo-700 border border-indigo-200/80">
                            {{ Auth::user()->getRoleNames()->first() ?? 'User' }}
                        </span>

                        <x-dropdown align="right" width="48">
                            <x-slot name="trigger">
                                <button class="inline-flex items-center space-x-2 px-2.5 py-1.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-sm font-medium text-slate-700 transition">
                                    <span class="w-6 h-6 rounded-full bg-indigo-600 text-white text-xs font-bold flex items-center justify-center">
                                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                    </span>
                                    <span class="hidden md:inline max-w-[120px] truncate">{{ Auth::user()->name }}</span>
                                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                    </svg>
                                </button>
                            </x-slot>

                            <x-slot name="content">
                                <div class="px-4 py-2 border-b border-slate-100 sm:hidden">
                                    <div class="text-xs font-semibold text-slate-800">{{ Auth::user()->name }}</div>
                                    <div class="text-[11px] text-indigo-600">{{ Auth::user()->getRoleNames()->first() }}</div>
                                </div>
                                <x-dropdown-link :href="route('profile.edit')">
                                    Profil Saya
                                </x-dropdown-link>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <x-dropdown-link :href="route('logout')"
                                            onclick="event.preventDefault(); this.closest('form').submit();">
                                        Keluar (Log Out)
                                    </x-dropdown-link>
                                </form>
                            </x-slot>
                        </x-dropdown>
                    </div>
                </header>

                <!-- Isi Halaman -->
                <main class="flex-1 p-4 sm:p-6 lg:p-8">
                    <div class="max-w-7xl mx-auto">
                        @if (session('success'))
                            <div x-data="{ show: true }" x-show="show" class="mb-5 flex items-center justify-between rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-800 shadow-xs">
                                <div class="flex items-center space-x-2.5">
                                    <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    <span>{{ session('success') }}</span>
                                </div>
                                <button @click="show = false" class="text-emerald-600 hover:text-emerald-800 ms-3">&times;</button>
                            </div>
                        @endif

                        @if (session('error'))
                            <div x-data="{ show: true }" x-show="show" class="mb-5 flex items-center justify-between rounded-xl bg-rose-50 border border-rose-200 px-4 py-3 text-sm text-rose-800 shadow-xs">
                                <div class="flex items-center space-x-2.5">
                                    <svg class="w-5 h-5 text-rose-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    <span>{{ session('error') }}</span>
                                </div>
                                <button @click="show = false" class="text-rose-600 hover:text-rose-800 ms-3">&times;</button>
                            </div>
                        @endif

                        {{ $slot }}
                    </div>
                </main>
            </div>
        </div>
    </body>
</html>
