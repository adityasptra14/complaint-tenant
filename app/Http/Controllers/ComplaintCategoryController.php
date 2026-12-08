<?php

namespace App\Http\Controllers;

use App\Models\ComplaintCategory;
use Illuminate\Http\Request;

class ComplaintCategoryController extends Controller
{
    public function index()
    {
        $categories = ComplaintCategory::withCount('complaints')->latest()->paginate(10);

        return view('categories.index', compact('categories'));
    }

    public function create()
    {
        return view('categories.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'sla_hours' => 'required|integer|min:1|max:720',
            'description' => 'nullable|string',
        ]);

        ComplaintCategory::create($validated);

        return redirect()->route('categories.index')->with('success', 'Kategori keluhan berhasil ditambahkan.');
    }

    public function edit(ComplaintCategory $category)
    {
        return view('categories.edit', compact('category'));
    }

    public function update(Request $request, ComplaintCategory $category)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'sla_hours' => 'required|integer|min:1|max:720',
            'description' => 'nullable|string',
        ]);

        $category->update($validated);

        return redirect()->route('categories.index')->with('success', 'Kategori keluhan berhasil diperbarui.');
    }

    public function destroy(ComplaintCategory $category)
    {
        if ($category->complaints()->exists()) {
            return back()->with('error', 'Kategori tidak dapat dihapus karena masih memiliki tiket keluhan.');
        }

        $category->delete();

        return redirect()->route('categories.index')->with('success', 'Kategori keluhan berhasil dihapus.');
    }
}
