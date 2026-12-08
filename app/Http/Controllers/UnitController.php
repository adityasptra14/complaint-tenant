<?php

namespace App\Http\Controllers;

use App\Models\Unit;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UnitController extends Controller
{
    public function index()
    {
        $units = Unit::with('tenant')->orderBy('unit_code')->paginate(10);

        return view('units.index', compact('units'));
    }

    public function create()
    {
        $tenants = User::permission('complaints.view_own')->orderBy('name')->get();

        return view('units.create', compact('tenants'));
    }


    public function store(Request $request)
    {
        $validated = $request->validate([
            'unit_code' => 'required|string|max:30|unique:units,unit_code',
            'block' => 'required|string|max:50',
            'floor' => 'required|string|max:20',
            'tenant_id' => 'nullable|exists:users,id',
            'status' => 'required|in:occupied,vacant',
        ]);

        if (!empty($validated['tenant_id'])) {
            $validated['status'] = 'occupied';
        }

        Unit::create($validated);

        return redirect()->route('units.index')->with('success', 'Data unit berhasil ditambahkan.');
    }

    public function edit(Unit $unit)
    {
        $tenants = User::permission('complaints.view_own')->orderBy('name')->get();

        return view('units.edit', compact('unit', 'tenants'));
    }


    public function update(Request $request, Unit $unit)
    {
        $validated = $request->validate([
            'unit_code' => ['required', 'string', 'max:30', Rule::unique('units')->ignore($unit->id)],
            'block' => 'required|string|max:50',
            'floor' => 'required|string|max:20',
            'tenant_id' => 'nullable|exists:users,id',
            'status' => 'required|in:occupied,vacant',
        ]);

        if (!empty($validated['tenant_id'])) {
            $validated['status'] = 'occupied';
        }

        $unit->update($validated);

        return redirect()->route('units.index')->with('success', 'Data unit berhasil diperbarui.');
    }

    public function destroy(Unit $unit)
    {
        $unit->delete();

        return redirect()->route('units.index')->with('success', 'Data unit berhasil dihapus.');
    }
}
