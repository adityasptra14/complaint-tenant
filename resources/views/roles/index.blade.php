<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Pengaturan Role & Hak Akses
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <!-- Form Tambah Role Baru -->
            <div class="bg-white p-6 shadow sm:rounded-lg">
                <div class="mb-4">
                    <h3 class="text-lg font-medium text-gray-900">Tambah Role Baru</h3>
                    <p class="text-sm text-gray-500">Buat jabatan baru dan tentukan modul apa saja yang boleh diakses.</p>
                </div>

                <form method="POST" action="{{ route('roles.store') }}" class="space-y-5">
                    @csrf
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Nama Role / Jabatan</label>
                        <input type="text" name="name" placeholder="Contoh: Supervisor Lapangan" required
                               class="mt-1 block w-full md:w-1/2 rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        @error('name') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        @foreach ($permissionGroups as $groupName => $items)
                            <div class="border rounded-lg p-4 bg-gray-50/60">
                                <h4 class="text-xs font-bold uppercase tracking-wider text-indigo-700 mb-3">
                                    {{ $groupName }}
                                </h4>
                                <div class="space-y-2.5">
                                    @foreach ($items as $slug => $label)
                                        <label class="flex items-start space-x-2.5 text-sm text-gray-700 cursor-pointer">
                                            <input type="checkbox" name="permissions[]" value="{{ $slug }}"
                                                   class="mt-0.5 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                                            <div>
                                                <div class="font-medium text-gray-800 leading-snug">{{ $label }}</div>
                                                <div class="text-[11px] font-mono text-gray-400">{{ $slug }}</div>
                                            </div>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <button type="submit" class="px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-md hover:bg-indigo-700">
                        Simpan Role
                    </button>
                </form>
            </div>

            <!-- Tabel Daftar Role & Matriks Permission -->
            <div class="bg-white p-6 shadow sm:rounded-lg overflow-x-auto">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Daftar Role & Matriks Hak Akses</h3>
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left font-medium text-gray-600">Nama Role</th>
                            <th class="px-4 py-3 text-left font-medium text-gray-600 whitespace-nowrap">Jumlah Akun</th>
                            <th class="px-4 py-3 text-left font-medium text-gray-600">Hak Akses Aktif</th>
                            <th class="px-4 py-3 text-right font-medium text-gray-600">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach ($roles as $role)
                            <tr>
                                <td class="px-4 py-3 font-semibold text-gray-900 whitespace-nowrap">{{ $role->name }}</td>
                                <td class="px-4 py-3 text-gray-700 whitespace-nowrap">{{ $role->users_count }} akun</td>
                                <td class="px-4 py-3">
                                    <div class="flex flex-wrap gap-1.5">
                                        @forelse ($role->permissions as $perm)
                                            <span title="{{ $perm->name }}" class="px-2.5 py-0.5 text-xs rounded-md bg-indigo-50 text-indigo-700 border border-indigo-200">
                                                {{ $permissionLabels[$perm->name] ?? $perm->name }}
                                            </span>
                                        @empty
                                            <span class="text-gray-400 italic">Belum ada hak akses</span>
                                        @endforelse
                                    </div>
                                </td>
                                <td class="px-4 py-3 text-right space-x-2 whitespace-nowrap">
                                    <a href="{{ route('roles.edit', $role) }}" class="text-indigo-600 hover:underline font-medium">
                                        Atur Akses
                                    </a>
                                    @if (!in_array($role->name, ['Admin Pengelola', 'Teknisi', 'Tenant']))
                                        <form action="{{ route('roles.destroy', $role) }}" method="POST" class="inline"
                                              onsubmit="return confirm('Hapus role ini?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:underline">Hapus</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
