<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-lg text-slate-800 leading-tight">Dashboard</h2>
    </x-slot>

    <div class="space-y-6">
        <!-- Welcome Hero Banner -->
        <div class="rounded-2xl bg-gradient-to-r from-indigo-600 via-indigo-700 to-slate-900 p-6 sm:p-7 text-white shadow-md flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <p class="text-indigo-200 text-xs font-semibold uppercase tracking-wider">
                    {{ Auth::user()->getRoleNames()->first() }}
                </p>
                <h1 class="text-xl sm:text-2xl font-bold mt-1">
                    Halo, {{ Auth::user()->name }}
                </h1>
                <p class="text-indigo-100/90 text-sm mt-1">
                    @if(auth()->user()->can('complaints.view_all'))
                        Pantau seluruh tiket keluhan penyewa, penugasan teknisi, dan status properti dalam satu panel.
                    @elseif(auth()->user()->can('complaints.view_assigned'))
                        Cek daftar perbaikan yang ditugaskan kepada Anda dan perbarui bukti penyelesaian di lapangan.
                    @else
                        Laporkan kendala pada unit Anda dan pantau progres penanganannya secara real-time.
                    @endif
                </p>
            </div>
            @can('complaints.create')
                <a href="{{ route('complaints.create') }}"
                   class="inline-flex items-center justify-center space-x-2 px-5 py-2.5 bg-white text-indigo-700 font-semibold text-sm rounded-xl shadow-sm hover:bg-indigo-50 transition shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
                    </svg>
                    <span>Buat Tiket Keluhan</span>
                </a>
            @endcan
        </div>

        <!-- KPI Statistik (2x2 di Smartphone, 4 Kolom di Desktop) -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-5">
            <div class="bg-white p-4 sm:p-5 rounded-2xl border border-slate-200/80 shadow-xs">
                <div class="flex items-center justify-between">
                    <span class="text-xs sm:text-sm font-medium text-slate-500">Total Tiket</span>
                    <span class="w-8 h-8 rounded-lg bg-indigo-50 text-indigo-600 flex items-center justify-center">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2"/></svg>
                    </span>
                </div>
                <div class="text-2xl sm:text-3xl font-bold text-slate-900 mt-3">{{ $stats['total'] }}</div>
            </div>

            <div class="bg-white p-4 sm:p-5 rounded-2xl border border-slate-200/80 shadow-xs">
                <div class="flex items-center justify-between">
                    <span class="text-xs sm:text-sm font-medium text-slate-500">Menunggu</span>
                    <span class="w-8 h-8 rounded-lg bg-rose-50 text-rose-600 flex items-center justify-center">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </span>
                </div>
                <div class="text-2xl sm:text-3xl font-bold text-rose-600 mt-3">{{ $stats['open'] }}</div>
            </div>

            <div class="bg-white p-4 sm:p-5 rounded-2xl border border-slate-200/80 shadow-xs">
                <div class="flex items-center justify-between">
                    <span class="text-xs sm:text-sm font-medium text-slate-500">Diproses</span>
                    <span class="w-8 h-8 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35"/></svg>
                    </span>
                </div>
                <div class="text-2xl sm:text-3xl font-bold text-amber-600 mt-3">{{ $stats['in_progress'] }}</div>
            </div>

            <div class="bg-white p-4 sm:p-5 rounded-2xl border border-slate-200/80 shadow-xs">
                <div class="flex items-center justify-between">
                    <span class="text-xs sm:text-sm font-medium text-slate-500">Selesai</span>
                    <span class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    </span>
                </div>
                <div class="text-2xl sm:text-3xl font-bold text-emerald-600 mt-3">{{ $stats['resolved'] }}</div>
            </div>
        </div>

        @can('units.manage')
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <a href="{{ route('units.index') }}" class="group bg-white p-5 rounded-2xl border border-slate-200/80 shadow-xs hover:border-indigo-300 transition flex items-center justify-between">
                    <div>
                        <div class="text-xs font-medium text-slate-500 uppercase tracking-wider">Unit Properti</div>
                        <div class="text-2xl font-bold text-slate-900 mt-1">{{ $masterStats['units'] }} Unit</div>
                    </div>
                    <span class="text-sm font-semibold text-indigo-600 group-hover:translate-x-1 transition">Kelola →</span>
                </a>
                <a href="{{ route('users.index') }}" class="group bg-white p-5 rounded-2xl border border-slate-200/80 shadow-xs hover:border-indigo-300 transition flex items-center justify-between">
                    <div>
                        <div class="text-xs font-medium text-slate-500 uppercase tracking-wider">Akun Terdaftar</div>
                        <div class="text-2xl font-bold text-slate-900 mt-1">{{ $masterStats['users'] }} Akun</div>
                    </div>
                    <span class="text-sm font-semibold text-indigo-600 group-hover:translate-x-1 transition">Kelola →</span>
                </a>
            </div>
        @endcan

        <!-- Tiket Keluhan Terbaru -->
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
                <h3 class="text-base font-bold text-slate-800">Tiket Keluhan Terbaru</h3>
                <a href="{{ route('complaints.index') }}" class="text-xs sm:text-sm font-semibold text-indigo-600 hover:text-indigo-800">
                    Lihat Semua →
                </a>
            </div>

            <!-- Tampilan Kartu untuk Smartphone -->
            <div class="divide-y divide-slate-100 md:hidden">
                @forelse ($recentComplaints as $item)
                    <a href="{{ route('complaints.show', $item) }}" class="block p-4 hover:bg-slate-50 transition">
                        <div class="flex items-center justify-between gap-2">
                            <span class="font-mono text-xs text-slate-500">{{ $item->ticket_number }}</span>
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 text-[11px] rounded-full font-semibold
                                @if($item->status === 'open') bg-rose-50 text-rose-700
                                @elseif($item->status === 'in_progress') bg-amber-50 text-amber-700
                                @elseif($item->status === 'resolved') bg-emerald-50 text-emerald-700
                                @else bg-slate-100 text-slate-700 @endif">
                                <span class="w-1.5 h-1.5 rounded-full
                                    @if($item->status === 'open') bg-rose-500
                                    @elseif($item->status === 'in_progress') bg-amber-500
                                    @elseif($item->status === 'resolved') bg-emerald-500
                                    @else bg-slate-500 @endif"></span>
                                {{ strtoupper(str_replace('_', ' ', $item->status)) }}
                            </span>
                        </div>
                        <div class="font-semibold text-slate-900 mt-1.5">{{ $item->title }}</div>
                        <div class="flex items-center justify-between text-xs text-slate-500 mt-2">
                            <span>Unit {{ $item->unit->unit_code }}</span>
                            <span>Teknisi: {{ $item->technician->name ?? 'Belum ada' }}</span>
                        </div>
                    </a>
                @empty
                    <div class="p-8 text-center text-sm text-slate-400">Belum ada tiket keluhan.</div>
                @endforelse
            </div>

            <!-- Tampilan Tabel untuk Tablet & Desktop -->
            <div class="hidden md:block overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-100 text-sm">
                    <thead class="bg-slate-50/70">
                        <tr>
                            <th class="px-5 py-3.5 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">No. Tiket</th>
                            <th class="px-5 py-3.5 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Judul Keluhan</th>
                            <th class="px-5 py-3.5 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Unit</th>
                            <th class="px-5 py-3.5 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Teknisi</th>
                            <th class="px-5 py-3.5 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Status</th>
                            <th class="px-5 py-3.5 text-right text-xs font-semibold uppercase tracking-wider text-slate-500">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($recentComplaints as $item)
                            <tr class="hover:bg-slate-50/70 transition">
                                <td class="px-5 py-3.5 font-mono text-xs text-slate-500">{{ $item->ticket_number }}</td>
                                <td class="px-5 py-3.5 font-semibold text-slate-900">{{ $item->title }}</td>
                                <td class="px-5 py-3.5 text-slate-700">{{ $item->unit->unit_code }}</td>
                                <td class="px-5 py-3.5 text-slate-600">{{ $item->technician->name ?? 'Belum ditugaskan' }}</td>
                                <td class="px-5 py-3.5">
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 text-xs rounded-full font-semibold
                                        @if($item->status === 'open') bg-rose-50 text-rose-700
                                        @elseif($item->status === 'in_progress') bg-amber-50 text-amber-700
                                        @elseif($item->status === 'resolved') bg-emerald-50 text-emerald-700
                                        @else bg-slate-100 text-slate-700 @endif">
                                        <span class="w-1.5 h-1.5 rounded-full
                                            @if($item->status === 'open') bg-rose-500
                                            @elseif($item->status === 'in_progress') bg-amber-500
                                            @elseif($item->status === 'resolved') bg-emerald-500
                                            @else bg-slate-500 @endif"></span>
                                        {{ strtoupper(str_replace('_', ' ', $item->status)) }}
                                    </span>
                                </td>
                                <td class="px-5 py-3.5 text-right">
                                    <a href="{{ route('complaints.show', $item) }}" class="text-indigo-600 hover:text-indigo-800 font-semibold">Detail →</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-5 py-8 text-center text-slate-400">Belum ada tiket keluhan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
