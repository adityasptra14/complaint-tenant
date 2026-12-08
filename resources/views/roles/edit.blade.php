<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Atur Hak Akses Role: {{ $role->name }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow sm:rounded-lg">
                <form method="POST" action="{{ route('roles.update', $role) }}" class="space-y-5">
                    @csrf
                    @method('PUT')

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Nama Role / Jabatan</label>
                        <input type="text" name="name" value="{{ old('name', $role->name) }}"
                               {{ $role->name === 'Admin Pengelola' ? 'readonly' : 'required' }}
                               class="mt-1 block w-full md:w-1/2 rounded-md border-gray-300 shadow-sm {{ $role->name === 'Admin Pengelola' ? 'bg-gray-100 text-gray-500' : '' }}">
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
                                                   {{ in_array($slug, $rolePermissions) ? 'checked' : '' }}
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

                    <div class="flex items-center space-x-3 pt-2">
                        <button type="submit" class="px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-md hover:bg-indigo-700">
                            Simpan Perubahan
                        </button>
                        <a href="{{ route('roles.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 text-sm rounded-md">
                            Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
