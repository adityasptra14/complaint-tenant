<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-lg text-slate-800 leading-tight">Kelola Akun</h2>
    </x-slot>

    <div class="space-y-5">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h3 class="text-base font-bold text-slate-900">Daftar Pengguna Sistem</h3>
                <p class="text-xs sm:text-sm text-slate-500">Tambah akun Admin, Teknisi, atau Tenant serta atur role masing-masing.</p>
            </div>
            <a href="{{ route('users.create') }}"
               class="inline-flex items-center justify-center space-x-1.5 px-4 py-2.5 bg-indigo-600 text-white text-sm font-semibold rounded-xl hover:bg-indigo-700 shadow-xs transition shrink-0">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                <span>Tambah Akun</span>
            </a>
        </div>

        <!-- Tampilan Kartu Smartphone -->
        <div class="space-y-3 md:hidden">
            @foreach ($users as $user)
                <div class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-xs space-y-2.5">
                    <div class="flex items-center justify-between gap-2">
                        <span class="font-bold text-slate-900">{{ $user->name }}</span>
                        <span class="px-2.5 py-0.5 text-xs rounded-full font-semibold bg-indigo-50 text-indigo-700">
                            {{ $user->getRoleNames()->first() ?? '-' }}
                        </span>
                    </div>
                    <div class="text-xs text-slate-500">
                        <div>{{ $user->email }}</div>
                        <div class="mt-0.5">HP: {{ $user->phone ?? '-' }}</div>
                    </div>
                    <div class="flex justify-end gap-3 pt-2 border-t border-slate-100 text-xs font-semibold">
                        <a href="{{ route('users.edit', $user) }}" class="text-indigo-600">Edit</a>
                        <form action="{{ route('users.destroy', $user) }}" method="POST" class="inline" onsubmit="return confirm('Hapus user ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-rose-600">Hapus</button>
                        </form>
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
                            <th class="px-5 py-3.5 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Nama</th>
                            <th class="px-5 py-3.5 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Email</th>
                            <th class="px-5 py-3.5 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">No. HP</th>
                            <th class="px-5 py-3.5 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Role</th>
                            <th class="px-5 py-3.5 text-right text-xs font-semibold uppercase tracking-wider text-slate-500">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($users as $user)
                            <tr class="hover:bg-slate-50/70 transition">
                                <td class="px-5 py-4 font-semibold text-slate-900">{{ $user->name }}</td>
                                <td class="px-5 py-4 text-slate-700">{{ $user->email }}</td>
                                <td class="px-5 py-4 text-slate-600">{{ $user->phone ?? '-' }}</td>
                                <td class="px-5 py-4">
                                    <span class="px-2.5 py-1 text-xs rounded-full font-semibold bg-indigo-50 text-indigo-700">
                                        {{ $user->getRoleNames()->first() ?? '-' }}
                                    </span>
                                </td>
                                <td class="px-5 py-4 text-right space-x-3 whitespace-nowrap text-xs font-semibold">
                                    <a href="{{ route('users.edit', $user) }}" class="text-indigo-600 hover:text-indigo-800">Edit</a>
                                    <form action="{{ route('users.destroy', $user) }}" method="POST" class="inline" onsubmit="return confirm('Hapus user ini?')">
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

        <div>{{ $users->links() }}</div>
    </div>
</x-app-layout>
