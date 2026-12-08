<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-lg text-slate-800 leading-tight">Tiket Keluhan</h2>
    </x-slot>

    <div class="space-y-5">
        <!-- Toolbar Atas: Filter + Tombol Tambah -->
        <div class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-xs flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3">
            <form method="GET" action="{{ route('complaints.index') }}" class="flex flex-col sm:flex-row gap-2.5 flex-1">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari no. tiket atau judul keluhan..."
                       class="rounded-xl border-slate-200 text-sm shadow-xs focus:border-indigo-500 focus:ring-indigo-500 w-full sm:max-w-xs">
                <select name="status" class="rounded-xl border-slate-200 text-sm shadow-xs focus:border-indigo-500 focus:ring-indigo-500 w-full sm:w-44">
                    <option value="">Semua Status</option>
                    <option value="open" {{ request('status') === 'open' ? 'selected' : '' }}>Open</option>
                    <option value="in_progress" {{ request('status') === 'in_progress' ? 'selected' : '' }}>In Progress</option>
                    <option value="resolved" {{ request('status') === 'resolved' ? 'selected' : '' }}>Resolved</option>
                    <option value="closed" {{ request('status') === 'closed' ? 'selected' : '' }}>Closed</option>
                </select>
                <div class="flex items-center gap-2">
                    <button type="submit" class="flex-1 sm:flex-none px-4 py-2 bg-slate-900 text-white text-sm font-medium rounded-xl hover:bg-slate-800 transition">
                        Filter
                    </button>
                    @if(request()->hasAny(['search', 'status']))
                        <a href="{{ route('complaints.index') }}" class="px-3 py-2 text-sm text-slate-600 hover:text-slate-900">Reset</a>
                    @endif
                </div>
            </form>

            @can('complaints.create')
                <a href="{{ route('complaints.create') }}"
                   class="inline-flex items-center justify-center space-x-1.5 px-4 py-2.5 bg-indigo-600 text-white text-sm font-semibold rounded-xl hover:bg-indigo-700 shadow-xs transition shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                    <span>Buat Tiket Baru</span>
                </a>
            @endcan
        </div>

        <!-- Tampilan Kartu untuk Smartphone -->
        <div class="space-y-3 md:hidden">
            @forelse ($complaints as $complaint)
                <div class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-xs space-y-3">
                    <div class="flex items-center justify-between gap-2">
                        <span class="font-mono text-xs text-slate-500">{{ $complaint->ticket_number }}</span>
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 text-[11px] rounded-full font-semibold
                            @if($complaint->status === 'open') bg-rose-50 text-rose-700
                            @elseif($complaint->status === 'in_progress') bg-amber-50 text-amber-700
                            @elseif($complaint->status === 'resolved') bg-emerald-50 text-emerald-700
                            @else bg-slate-100 text-slate-700 @endif">
                            <span class="w-1.5 h-1.5 rounded-full
                                @if($complaint->status === 'open') bg-rose-500
                                @elseif($complaint->status === 'in_progress') bg-amber-500
                                @elseif($complaint->status === 'resolved') bg-emerald-500
                                @else bg-slate-500 @endif"></span>
                            {{ strtoupper(str_replace('_', ' ', $complaint->status)) }}
                        </span>
                    </div>

                    <div>
                        <a href="{{ route('complaints.show', $complaint) }}" class="font-bold text-slate-900 hover:text-indigo-600">
                            {{ $complaint->title }}
                        </a>
                        <div class="text-xs text-slate-500 mt-0.5">
                            {{ $complaint->category->name }} • SLA {{ $complaint->category->sla_hours }} jam
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-2 text-xs bg-slate-50 p-2.5 rounded-xl">
                        <div>
                            <span class="text-slate-400 block">Unit / Penyewa</span>
                            <span class="font-semibold text-slate-700">{{ $complaint->unit->unit_code }} ({{ $complaint->tenant->name }})</span>
                        </div>
                        <div>
                            <span class="text-slate-400 block">Prioritas / Teknisi</span>
                            <span class="font-semibold text-slate-700 uppercase">{{ $complaint->priority }}</span>
                            <span class="text-slate-500">• {{ $complaint->technician->name ?? 'Belum ada' }}</span>
                        </div>
                    </div>

                    <div class="flex items-center justify-end gap-3 pt-1 border-t border-slate-100 text-xs font-semibold">
                        <a href="{{ route('complaints.show', $complaint) }}" class="text-indigo-600">Detail</a>
                        @if($complaint->status !== 'closed' && (auth()->user()->can('complaints.view_all') || ($complaint->tenant_id === auth()->id() && $complaint->status === 'open')))
                            <a href="{{ route('complaints.edit', $complaint) }}" class="text-amber-600">Edit</a>
                        @endif
                        @can('complaints.delete')
                            @if(auth()->user()->can('complaints.view_all') || ($complaint->tenant_id === auth()->id() && $complaint->status === 'open'))
                                <form action="{{ route('complaints.destroy', $complaint) }}" method="POST" class="inline" onsubmit="return confirm('Hapus tiket keluhan ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-rose-600">Hapus</button>
                                </form>
                            @endif
                        @endcan
                    </div>
                </div>
            @empty
                <div class="bg-white p-8 rounded-2xl border border-slate-200/80 text-center text-sm text-slate-400">
                    Tidak ada data tiket keluhan.
                </div>
            @endforelse
        </div>

        <!-- Tampilan Tabel untuk Tablet & Desktop -->
        <div class="hidden md:block bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-100 text-sm">
                    <thead class="bg-slate-50/80">
                        <tr>
                            <th class="px-5 py-3.5 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">No. Tiket</th>
                            <th class="px-5 py-3.5 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Keluhan & Kategori</th>
                            <th class="px-5 py-3.5 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Unit / Tenant</th>
                            <th class="px-5 py-3.5 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Prioritas</th>
                            <th class="px-5 py-3.5 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Teknisi</th>
                            <th class="px-5 py-3.5 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Status</th>
                            <th class="px-5 py-3.5 text-right text-xs font-semibold uppercase tracking-wider text-slate-500">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($complaints as $complaint)
                            <tr class="hover:bg-slate-50/70 transition">
                                <td class="px-5 py-4 font-mono text-xs text-slate-500 whitespace-nowrap">{{ $complaint->ticket_number }}</td>
                                <td class="px-5 py-4">
                                    <div class="font-semibold text-slate-900">{{ $complaint->title }}</div>
                                    <div class="text-xs text-slate-500">{{ $complaint->category->name }} (SLA {{ $complaint->category->sla_hours }} jam)</div>
                                </td>
                                <td class="px-5 py-4">
                                    <div class="font-medium text-slate-800">{{ $complaint->unit->unit_code }}</div>
                                    <div class="text-xs text-slate-500">{{ $complaint->tenant->name }}</div>
                                </td>
                                <td class="px-5 py-4">
                                    <span class="px-2.5 py-0.5 text-xs rounded-md font-semibold
                                        @if($complaint->priority === 'high') bg-rose-50 text-rose-700 border border-rose-200/70
                                        @elseif($complaint->priority === 'medium') bg-amber-50 text-amber-700 border border-amber-200/70
                                        @else bg-sky-50 text-sky-700 border border-sky-200/70 @endif">
                                        {{ ucfirst($complaint->priority) }}
                                    </span>
                                </td>
                                <td class="px-5 py-4 text-slate-600">{{ $complaint->technician->name ?? '-' }}</td>
                                <td class="px-5 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 text-xs rounded-full font-semibold
                                        @if($complaint->status === 'open') bg-rose-50 text-rose-700
                                        @elseif($complaint->status === 'in_progress') bg-amber-50 text-amber-700
                                        @elseif($complaint->status === 'resolved') bg-emerald-50 text-emerald-700
                                        @else bg-slate-100 text-slate-700 @endif">
                                        <span class="w-1.5 h-1.5 rounded-full
                                            @if($complaint->status === 'open') bg-rose-500
                                            @elseif($complaint->status === 'in_progress') bg-amber-500
                                            @elseif($complaint->status === 'resolved') bg-emerald-500
                                            @else bg-slate-500 @endif"></span>
                                        {{ strtoupper(str_replace('_', ' ', $complaint->status)) }}
                                    </span>
                                </td>
                                <td class="px-5 py-4 text-right space-x-3 whitespace-nowrap text-xs font-semibold">
                                    <a href="{{ route('complaints.show', $complaint) }}" class="text-indigo-600 hover:text-indigo-800">Detail</a>

                                    @if($complaint->status !== 'closed' && (auth()->user()->can('complaints.view_all') || ($complaint->tenant_id === auth()->id() && $complaint->status === 'open')))
                                        <a href="{{ route('complaints.edit', $complaint) }}" class="text-amber-600 hover:text-amber-800">Edit</a>
                                    @endif

                                    @can('complaints.delete')
                                        @if(auth()->user()->can('complaints.view_all') || ($complaint->tenant_id === auth()->id() && $complaint->status === 'open'))
                                            <form action="{{ route('complaints.destroy', $complaint) }}" method="POST" class="inline"
                                                  onsubmit="return confirm('Hapus tiket keluhan ini?')">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="text-rose-600 hover:text-rose-800">Hapus</button>
                                            </form>
                                        @endif
                                    @endcan
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-5 py-8 text-center text-slate-400">Tidak ada data tiket keluhan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div>{{ $complaints->links() }}</div>
    </div>
</x-app-layout>
