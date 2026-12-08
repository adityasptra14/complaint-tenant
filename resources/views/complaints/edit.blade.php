<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Tiket: {{ $complaint->ticket_number }}</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow sm:rounded-lg">
                <form method="POST" action="{{ route('complaints.update', $complaint) }}" enctype="multipart/form-data" class="space-y-4">
                    @csrf @method('PUT')
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Unit</label>
                            <select name="unit_id" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                                @foreach ($units as $unit)
                                    <option value="{{ $unit->id }}" {{ $complaint->unit_id == $unit->id ? 'selected' : '' }}>
                                        {{ $unit->unit_code }} ({{ $unit->block }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Kategori</label>
                            <select name="category_id" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}" {{ $complaint->category_id == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Judul Keluhan</label>
                        <input type="text" name="title" value="{{ old('title', $complaint->title) }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Prioritas</label>
                        <select name="priority" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                            <option value="low" {{ $complaint->priority === 'low' ? 'selected' : '' }}>Low</option>
                            <option value="medium" {{ $complaint->priority === 'medium' ? 'selected' : '' }}>Medium</option>
                            <option value="high" {{ $complaint->priority === 'high' ? 'selected' : '' }}>High</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Deskripsi Detail</label>
                        <textarea name="description" rows="4" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">{{ old('description', $complaint->description) }}</textarea>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Ganti Foto Bukti (Opsional)</label>
                        @if($complaint->photo_before)
                            <img src="{{ asset('storage/' . $complaint->photo_before) }}" alt="Foto sebelumnya" class="w-40 h-28 object-cover rounded border my-2">
                        @endif
                        <input type="file" name="photo_before" accept="image/*" class="mt-1 block w-full text-sm text-gray-600">
                    </div>

                    <div class="flex space-x-3 pt-2">
                        <button type="submit" class="px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-md">Update Tiket</button>
                        <a href="{{ route('complaints.show', $complaint) }}" class="px-4 py-2 bg-gray-200 text-gray-700 text-sm rounded-md">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
