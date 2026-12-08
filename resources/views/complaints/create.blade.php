<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Buat Tiket Keluhan Baru</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow sm:rounded-lg">
                @if($units->isEmpty())
                    <div class="p-4 bg-yellow-50 border border-yellow-200 text-yellow-800 rounded-md text-sm">
                        Akun Anda belum terhubung dengan unit properti mana pun. Hubungi Admin Pengelola untuk menetapkan unit Anda terlebih dahulu.
                    </div>
                @else
                    <form method="POST" action="{{ route('complaints.store') }}" enctype="multipart/form-data" class="space-y-4">
                        @csrf
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Pilih Unit</label>
                                <select name="unit_id" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                                    @foreach ($units as $unit)
                                        <option value="{{ $unit->id }}">{{ $unit->unit_code }} ({{ $unit->block }} - {{ $unit->floor }})</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Kategori Keluhan</label>
                                <select name="category_id" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->id }}">{{ $category->name }} (SLA {{ $category->sla_hours }} jam)</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Judul Keluhan</label>
                            <input type="text" name="title" value="{{ old('title') }}" placeholder="Contoh: AC Ruang Tamu Tidak Dingin" required
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                            @error('title') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Tingkat Prioritas</label>
                            <select name="priority" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                                <option value="low">Low (Ringan)</option>
                                <option value="medium" selected>Medium (Normal)</option>
                                <option value="high">High (Mendesak / Darurat)</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Deskripsi Detail Masalah</label>
                            <textarea name="description" rows="4" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">{{ old('description') }}</textarea>
                            @error('description') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Foto Bukti Kerusakan (Opsional, maks. 2MB)</label>
                            <input type="file" name="photo_before" accept="image/*" class="mt-1 block w-full text-sm text-gray-600">
                            @error('photo_before') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div class="flex space-x-3 pt-2">
                            <button type="submit" class="px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-md hover:bg-indigo-700">
                                Kirim Keluhan
                            </button>
                            <a href="{{ route('complaints.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 text-sm rounded-md">
                                Batal
                            </a>
                        </div>
                    </form>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
