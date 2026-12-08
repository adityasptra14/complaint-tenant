<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Unit: {{ $unit->unit_code }}</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow sm:rounded-lg">
                <form method="POST" action="{{ route('units.update', $unit) }}" class="space-y-4">
                    @csrf @method('PUT')
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Kode Unit</label>
                        <input type="text" name="unit_code" value="{{ old('unit_code', $unit->unit_code) }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Blok / Gedung</label>
                            <input type="text" name="block" value="{{ old('block', $unit->block) }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Lantai</label>
                            <input type="text" name="floor" value="{{ old('floor', $unit->floor) }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Penyewa (Tenant)</label>
                        <select name="tenant_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                            <option value="">-- Belum Ada Penyewa --</option>
                            @foreach ($tenants as $tenant)
                                <option value="{{ $tenant->id }}" {{ $unit->tenant_id == $tenant->id ? 'selected' : '' }}>
                                    {{ $tenant->name }} ({{ $tenant->email }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Status Hunian</label>
                        <select name="status" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                            <option value="vacant" {{ $unit->status === 'vacant' ? 'selected' : '' }}>Kosong (Vacant)</option>
                            <option value="occupied" {{ $unit->status === 'occupied' ? 'selected' : '' }}>Terisi (Occupied)</option>
                        </select>
                    </div>
                    <div class="flex space-x-3 pt-2">
                        <button type="submit" class="px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-md">Update</button>
                        <a href="{{ route('units.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 text-sm rounded-md">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
