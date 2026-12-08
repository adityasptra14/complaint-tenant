<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-lg text-slate-800 leading-tight">Kategori Keluhan & SLA</h2>
    </x-slot>

    <div class="space-y-5">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h3 class="text-base font-bold text-slate-900">Daftar Kategori Masalah</h3>
                <p class="text-xs sm:text-sm text-slate-500">Atur pengelompokan jenis keluhan beserta batas waktu penanganan (SLA).</p>
            </div>
            <a href="{{ route('categories.create') }}"
               class="inline-flex items-center justify-center space-x-1.5 px-4 py-2.5 bg-indigo-600 text-white text-sm font-semibold rounded-xl hover:bg-indigo-700 shadow-xs transition shrink-0">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                <span>Tambah Kategori</span>
            </a>
        </div>

        <!-- Tampilan Kartu Smartphone -->
        <div class="space-y-3 md:hidden">
            @foreach ($categories as $category)
                <div class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-xs space-y-2.5">
                    <div class="flex items-center justify-between gap-2">
                        <span class="font-bold text-slate-900">{{ $category->name }}</span>
                        <span class="px-2.5 py-0.5 text-xs rounded-full font-semibold bg-indigo-50 text-indigo-700">
                            SLA {{ $category->sla_hours }} jam
                        </span>
                    </div>
                    <p class="text-xs text-slate-500">{{ $category->description ?? '-' }}</p>
                    <div class="flex items-center justify-between pt-2 border-t border-slate-100 text-xs">
                        <span class="text-slate-500">{{ $category->complaints_count }} tiket</span>
                        <div class="space-x-3 font-semibold">
                            <a href="{{ route('categories.edit', $category) }}" class="text-indigo-600">Edit</a>
                            <form action="{{ route('categories.destroy', $category) }}" method="POST" class="inline" onsubmit="return confirm('Hapus kategori ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-rose-600">Hapus</button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Tampilan Tabel Desktop -->
        <div class="hidden md:block bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-100 text-sm">
                    <thead class="bg-slate-50/80">
                        <tr>
                            <th class="px-5 py-3.5 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Nama Kategori</th>
                            <th class="px-5 py-3.5 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Target SLA</th>
                            <th class="px-5 py-3.5 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Deskripsi</th>
                            <th class="px-5 py-3.5 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Jumlah Tiket</th>
                            <th class="px-5 py-3.5 text-right text-xs font-semibold uppercase tracking-wider text-slate-500">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($categories as $category)
                            <tr class="hover:bg-slate-50/70 transition">
                                <td class="px-5 py-4 font-semibold text-slate-900 whitespace-nowrap">{{ $category->name }}</td>
                                <td class="px-5 py-4 whitespace-nowrap">
                                    <span class="px-2.5 py-1 text-xs rounded-full font-semibold bg-indigo-50 text-indigo-700">
                                        {{ $category->sla_hours }} jam
                                    </span>
                                </td>
                                <td class="px-5 py-4 text-slate-600">{{ $category->description ?? '-' }}</td>
                                <td class="px-5 py-4 text-slate-700">{{ $category->complaints_count }}</td>
                                <td class="px-5 py-4 text-right space-x-3 whitespace-nowrap text-xs font-semibold">
                                    <a href="{{ route('categories.edit', $category) }}" class="text-indigo-600 hover:text-indigo-800">Edit</a>
                                    <form action="{{ route('categories.destroy', $category) }}" method="POST" class="inline" onsubmit="return confirm('Hapus kategori ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-rose-600 hover:text-rose-800">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div>{{ $categories->links() }}</div>
    </div>
</x-app-layout>
