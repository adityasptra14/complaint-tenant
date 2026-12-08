<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>Login — {{ config('app.name', 'TenantCare') }}</title>

        <!-- Font Plus Jakarta Sans -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <style>
            body { font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif; }
            [x-cloak] { display: none !important; }
        </style>
    </head>
    <body class="antialiased bg-slate-50 text-slate-800">
        <div class="min-h-screen flex">

            <!-- Panel Kiri: Minimalis & Ringkas (Desktop) -->
            <div class="hidden lg:flex lg:w-1/2 xl:w-[54%] relative overflow-hidden bg-slate-900 text-white flex-col justify-between p-12">
                <!-- Dekorasi Cahaya Halus -->
                <div class="pointer-events-none absolute -top-24 -left-24 w-96 h-96 rounded-full bg-indigo-600/25 blur-3xl"></div>
                <div class="pointer-events-none absolute -bottom-24 -right-24 w-96 h-96 rounded-full bg-sky-500/15 blur-3xl"></div>

                <!-- Brand -->
                <div class="relative z-10 flex items-center space-x-3">
                    <x-application-logo class="w-10 h-10 rounded-xl shadow-md" />
                    <div>
                        <div class="text-xl font-bold tracking-tight leading-none">TenantCare</div>
                        <div class="text-xs text-slate-400 mt-1">Complaint System</div>
                    </div>
                </div>

                <!-- Konten Tengah -->
                <div class="relative z-10 max-w-md space-y-6 my-auto">
                    <div class="space-y-3">
                        <h1 class="text-3xl xl:text-4xl font-bold leading-tight tracking-tight text-white">
                            Kelola keluhan properti lebih cepat & terukur.
                        </h1>
                        <p class="text-slate-400 text-sm leading-relaxed">
                            Platform terpadu untuk pelaporan unit, penugasan teknisi, dan pemantauan SLA.
                        </p>
                    </div>

                    <!-- 3 Poin Ringkas (1 Baris per Poin) -->
                    <ul class="space-y-3 pt-2 text-sm text-slate-200">
                        <li class="flex items-center space-x-3">
                            <span class="w-5 h-5 rounded-full bg-indigo-500/20 text-indigo-400 flex items-center justify-center shrink-0">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                            </span>
                            <span>Pelacakan status tiket secara real-time</span>
                        </li>
                        <li class="flex items-center space-x-3">
                            <span class="w-5 h-5 rounded-full bg-indigo-500/20 text-indigo-400 flex items-center justify-center shrink-0">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                            </span>
                            <span>Dokumentasi foto sebelum & sesudah perbaikan</span>
                        </li>
                        <li class="flex items-center space-x-3">
                            <span class="w-5 h-5 rounded-full bg-indigo-500/20 text-indigo-400 flex items-center justify-center shrink-0">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                            </span>
                            <span>Akses terpisah untuk Pengelola, Teknisi, & Tenant</span>
                        </li>
                    </ul>
                </div>

                <!-- Footer -->
                <div class="relative z-10 text-xs text-slate-500">
                    &copy; {{ date('Y') }} TenantCare
                </div>
            </div>

            <!-- Panel Kanan: Form Login -->
            <div class="w-full lg:w-1/2 xl:w-[46%] flex flex-col justify-center items-center px-5 py-10 sm:px-10 bg-slate-50 lg:bg-white">
                <!-- Header Brand khusus Smartphone -->
                <div class="lg:hidden flex items-center space-x-3 mb-7">
                    <x-application-logo class="w-10 h-10 rounded-xl shadow-sm" />
                    <div>
                        <div class="text-xl font-bold tracking-tight text-slate-900 leading-none">TenantCare</div>
                        <div class="text-xs text-slate-500 mt-1">Complaint System</div>
                    </div>
                </div>

                <!-- Wadah Form -->
                <div class="w-full max-w-md bg-white lg:bg-transparent p-7 sm:p-8 lg:p-0 rounded-2xl lg:rounded-none shadow-sm lg:shadow-none border border-slate-200/80 lg:border-0">
                    {{ $slot }}
                </div>

                <!-- Footer khusus Smartphone -->
                <p class="lg:hidden mt-8 text-xs text-slate-400">
                    &copy; {{ date('Y') }} TenantCare
                </p>
            </div>

        </div>
    </body>
</html>
