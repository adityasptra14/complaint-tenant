<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center space-x-2">
            <a href="{{ route('complaints.index') }}" class="text-slate-400 hover:text-slate-700">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            </a>
            <h2 class="font-bold text-base sm:text-lg text-slate-800 truncate">
                Tiket {{ $complaint->ticket_number }}
            </h2>
        </div>
    </x-slot>

    @php
        $steps = ['open' => 'Open', 'in_progress' => 'Diproses', 'resolved' => 'Selesai', 'closed' => 'Ditutup'];
        $stepOrder = array_keys($steps);
        $currentIndex = array_search($complaint->status, $stepOrder);
    @endphp

    <div class="space-y-6">
        <!-- Visual Progress Stepper -->
        <div class="bg-white p-4 sm:p-6 rounded-2xl border border-slate-200/80 shadow-xs">
            <div class="grid grid-cols-4 gap-2">
                @foreach ($steps as $key => $label)
                    @php
                        $idx = array_search($key, $stepOrder);
                        $isDone = $idx <= $currentIndex;
                        $isCurrent = $idx === $currentIndex;
                    @endphp
                    <div class="flex flex-col items-center text-center">
                        <div class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-bold border-2 transition
                            {{ $isCurrent ? 'bg-indigo-600 border-indigo-600 text-white ring-4 ring-indigo-100' : ($isDone ? 'bg-emerald-500 border-emerald-500 text-white' : 'bg-white border-slate-200 text-slate-400') }}">
                            @if($isDone && !$isCurrent)
                                ✓
                            @else
                                {{ $idx + 1 }}
                            @endif
                        </div>
                        <span class="mt-2 text-[11px] sm:text-xs font-semibold {{ $isDone ? 'text-slate-800' : 'text-slate-400' }}">
                            {{ $label }}
                        </span>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Kolom Kiri (Detail, Foto & Timeline) -->
            <div class="lg:col-span-2 space-y-6">
                <div class="bg-white p-5 sm:p-6 rounded-2xl border border-slate-200/80 shadow-xs space-y-5">
                    <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-3">
                        <div>
                            <h3 class="text-xl font-bold text-slate-900">{{ $complaint->title }}</h3>
                            <p class="text-xs sm:text-sm text-slate-500 mt-1">
                                Dilaporkan {{ $complaint->created_at->format('d M Y, H:i') }} oleh <strong class="text-slate-700">{{ $complaint->tenant->name }}</strong>
                            </p>
                        </div>
                        <span class="self-start inline-flex items-center gap-1.5 px-3 py-1 text-xs rounded-full font-semibold
                            @if($complaint->status === 'open') bg-rose-50 text-rose-700
                            @elseif($complaint->status === 'in_progress') bg-amber-50 text-amber-700
                            @elseif($complaint->status === 'resolved') bg-emerald-50 text-emerald-700
                            @else bg-slate-100 text-slate-700 @endif">
                            {{ strtoupper(str_replace('_', ' ', $complaint->status)) }}
                        </span>
                    </div>

                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 text-sm bg-slate-50 p-4 rounded-xl border border-slate-100">
                        <div>
                            <div class="text-slate-400 text-xs">Unit Properti</div>
                            <div class="font-semibold text-slate-800 mt-0.5">{{ $complaint->unit->unit_code }} ({{ $complaint->unit->block }})</div>
                        </div>
                        <div>
                            <div class="text-slate-400 text-xs">Kategori</div>
                            <div class="font-semibold text-slate-800 mt-0.5">{{ $complaint->category->name }}</div>
                        </div>
                        <div>
                            <div class="text-slate-400 text-xs">Prioritas</div>
                            <div class="font-semibold text-slate-800 uppercase mt-0.5">{{ $complaint->priority }}</div>
                        </div>
                        <div>
                            <div class="text-slate-400 text-xs">Teknisi</div>
                            <div class="font-semibold text-slate-800 mt-0.5">{{ $complaint->technician->name ?? 'Belum ditugaskan' }}</div>
                        </div>
                    </div>

                    <div>
                        <h4 class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-1.5">Deskripsi Keluhan</h4>
                        <p class="text-slate-700 text-sm leading-relaxed whitespace-pre-line">{{ $complaint->description }}</p>
                    </div>

                    <!-- Foto Sebelum & Sesudah -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2">
                        <div>
                            <h4 class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Foto Sebelum Perbaikan</h4>
                            @if($complaint->photo_before)
                                <a href="{{ asset('storage/' . $complaint->photo_before) }}" target="_blank" class="block overflow-hidden rounded-xl border border-slate-200 group">
                                    <img src="{{ asset('storage/' . $complaint->photo_before) }}" alt="Foto Kerusakan" class="w-full h-52 object-cover group-hover:scale-105 transition duration-300">
                                </a>
                            @else
                                <div class="h-40 flex items-center justify-center bg-slate-50 border border-dashed border-slate-200 rounded-xl text-xs text-slate-400">
                                    Tidak ada foto lampiran
                                </div>
                            @endif
                        </div>
                        <div>
                            <h4 class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Foto Bukti Selesai</h4>
                            @if($complaint->photo_after)
                                <a href="{{ asset('storage/' . $complaint->photo_after) }}" target="_blank" class="block overflow-hidden rounded-xl border border-slate-200 group">
                                    <img src="{{ asset('storage/' . $complaint->photo_after) }}" alt="Foto Selesai" class="w-full h-52 object-cover group-hover:scale-105 transition duration-300">
                                </a>
                            @else
                                <div class="h-40 flex items-center justify-center bg-slate-50 border border-dashed border-slate-200 rounded-xl text-xs text-slate-400">
                                    Belum ada bukti penyelesaian
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Timeline Riwayat Progres -->
                <div class="bg-white p-5 sm:p-6 rounded-2xl border border-slate-200/80 shadow-xs">
                    <h4 class="text-base font-bold text-slate-900 mb-4">Riwayat Progres Penanganan</h4>
                    <div class="space-y-4">
                        @foreach ($complaint->logs as $log)
                            <div class="relative pl-5 border-l-2 border-indigo-200 pb-1">
                                <span class="absolute -left-[7px] top-1 w-3 h-3 rounded-full bg-indigo-600 ring-4 ring-white"></span>
                                <div class="flex flex-wrap items-center justify-between gap-1 text-xs">
                                    <span class="font-bold text-slate-800">{{ $log->user->name }}</span>
                                    <span class="text-slate-400">{{ $log->created_at->format('d M Y, H:i') }}</span>
                                </div>
                                <div class="text-xs mt-1">
                                    <span class="inline-block px-2 py-0.5 rounded bg-indigo-50 text-indigo-700 font-mono font-semibold">
                                        {{ $log->status_from ? strtoupper(str_replace('_', ' ', $log->status_from)) . ' → ' : '' }}{{ strtoupper(str_replace('_', ' ', $log->status_to)) }}
                                    </span>
                                </div>
                                @if($log->notes)
                                    <p class="text-sm text-slate-600 mt-1.5">{{ $log->notes }}</p>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Kolom Kanan (Panel Aksi Berdasarkan State Machine) -->
            <div class="space-y-5">
                @if ($complaint->status === 'closed')
                    <div class="bg-slate-900 text-white p-6 rounded-2xl shadow-sm">
                        <div class="flex items-center space-x-2 font-bold mb-2">
                            <span class="w-2.5 h-2.5 rounded-full bg-emerald-400"></span>
                            <h4>Tiket Telah Ditutup (Final)</h4>
                        </div>
                        <p class="text-sm text-slate-300 leading-relaxed">
                            Keluhan ini telah selesai ditangani dan diverifikasi. Seluruh data, penugasan teknisi, serta status telah dikunci permanen sebagai arsip.
                        </p>
                        @if ($complaint->resolved_at)
                            <p class="text-xs text-slate-400 mt-4 pt-3 border-t border-slate-700">
                                Diselesaikan pada: {{ $complaint->resolved_at->format('d M Y, H:i') }}
                            </p>
                        @endif
                    </div>
                @else
                    @can('complaints.assign')
                        @if (in_array($complaint->status, ['open', 'in_progress']))
                            <div class="bg-white p-5 sm:p-6 rounded-2xl border border-slate-200/80 shadow-xs">
                                <h4 class="text-base font-bold text-slate-900 mb-3">
                                    {{ $complaint->technician_id ? 'Ganti Teknisi' : 'Tugaskan Teknisi' }}
                                </h4>
                                <form method="POST" action="{{ route('complaints.assign', $complaint) }}" class="space-y-3.5">
                                    @csrf
                                    <div>
                                        <label class="block text-xs font-semibold text-slate-600">Pilih Teknisi</label>
                                        <select name="technician_id" required class="mt-1 block w-full rounded-xl border-slate-200 text-sm shadow-xs focus:border-indigo-500 focus:ring-indigo-500">
                                            <option value="">-- Pilih Teknisi --</option>
                                            @foreach ($technicians as $tech)
                                                <option value="{{ $tech->id }}" {{ $complaint->technician_id == $tech->id ? 'selected' : '' }}>
                                                    {{ $tech->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-slate-600">Catatan Penugasan (Opsional)</label>
                                        <textarea name="notes" rows="2" class="mt-1 block w-full rounded-xl border-slate-200 text-sm shadow-xs focus:border-indigo-500 focus:ring-indigo-500" placeholder="Instruksi untuk teknisi..."></textarea>
                                    </div>
                                    <button type="submit" class="w-full px-4 py-2.5 bg-indigo-600 text-white text-sm font-semibold rounded-xl hover:bg-indigo-700 transition">
                                        Simpan Penugasan
                                    </button>
                                </form>
                            </div>
                        @endif
                    @endcan

                    @if (!empty($allowedStatuses))
                        <div class="bg-white p-5 sm:p-6 rounded-2xl border border-slate-200/80 shadow-xs">
                            <h4 class="text-base font-bold text-slate-900 mb-3">
                                {{ $complaint->status === 'resolved' ? 'Verifikasi & Penutupan Tiket' : 'Selesaikan Penanganan' }}
                            </h4>
                            <form method="POST" action="{{ route('complaints.update_status', $complaint) }}" enctype="multipart/form-data" class="space-y-3.5">
                                @csrf
                                <div>
                                    <label class="block text-xs font-semibold text-slate-600">Status Selanjutnya</label>
                                    <select name="status" required class="mt-1 block w-full rounded-xl border-slate-200 text-sm shadow-xs focus:border-indigo-500 focus:ring-indigo-500">
                                        @foreach ($allowedStatuses as $value => $label)
                                            <option value="{{ $value }}">{{ $label }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-slate-600">
                                        {{ $complaint->status === 'resolved' ? 'Catatan Verifikasi Admin' : 'Catatan Tindakan Perbaikan' }}
                                    </label>
                                    <textarea name="notes" rows="3" required class="mt-1 block w-full rounded-xl border-slate-200 text-sm shadow-xs focus:border-indigo-500 focus:ring-indigo-500" placeholder="Tuliskan keterangan..."></textarea>
                                </div>

                                @if (array_key_exists('resolved', $allowedStatuses))
                                    <div>
                                        <label class="block text-xs font-semibold text-slate-600">Foto Bukti Selesai (Opsional, maks. 2MB)</label>
                                        <input type="file" name="photo_after" accept="image/*" class="mt-1 block w-full text-xs text-slate-600">
                                    </div>
                                @endif

                                <button type="submit" class="w-full px-4 py-2.5 bg-emerald-600 text-white text-sm font-semibold rounded-xl hover:bg-emerald-700 transition">
                                    Simpan Status
                                </button>
                            </form>
                        </div>
                    @elseif ($complaint->status === 'resolved')
                        <div class="bg-emerald-50 p-5 rounded-2xl border border-emerald-200 text-sm text-emerald-800">
                            Perbaikan telah selesai dikerjakan teknisi dan sedang menunggu verifikasi penutupan oleh Admin Pengelola.
                        </div>
                    @elseif ($complaint->status === 'open')
                        <div class="bg-amber-50 p-5 rounded-2xl border border-amber-200 text-sm text-amber-800">
                            Tiket sedang menunggu penugasan teknisi oleh Admin Pengelola.
                        </div>
                    @endif
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
