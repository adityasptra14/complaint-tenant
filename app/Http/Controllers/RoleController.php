<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RoleController extends Controller
{
    public function index()
    {
        $roles = Role::with('permissions')->withCount('users')->get();
        $permissionGroups = $this->getPermissionGroups();
        $permissionLabels = $this->getFlatPermissionLabels();

        return view('roles.index', compact('roles', 'permissionGroups', 'permissionLabels'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100|unique:roles,name',
            'permissions' => 'nullable|array',
            'permissions.*' => 'exists:permissions,name',
        ]);

        $role = Role::create(['name' => $validated['name']]);
        $role->syncPermissions($validated['permissions'] ?? []);
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        return redirect()->route('roles.index')->with('success', 'Role baru berhasil ditambahkan.');
    }

    public function edit(Role $role)
    {
        $permissionGroups = $this->getPermissionGroups();
        $rolePermissions = $role->permissions->pluck('name')->toArray();

        return view('roles.edit', compact('role', 'permissionGroups', 'rolePermissions'));
    }

    public function update(Request $request, Role $role)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100|unique:roles,name,' . $role->id,
            'permissions' => 'nullable|array',
            'permissions.*' => 'exists:permissions,name',
        ]);

        if ($role->name !== 'Admin Pengelola') {
            $role->update(['name' => $validated['name']]);
        }

        $role->syncPermissions($validated['permissions'] ?? []);
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        return redirect()->route('roles.index')->with('success', 'Matriks hak akses role berhasil diperbarui.');
    }

    public function destroy(Role $role)
    {
        if (in_array($role->name, ['Admin Pengelola', 'Teknisi', 'Tenant'])) {
            return back()->with('error', 'Role bawaan sistem tidak dapat dihapus.');
        }

        if ($role->users()->count() > 0) {
            return back()->with('error', 'Role masih digunakan oleh akun aktif.');
        }

        $role->delete();
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        return redirect()->route('roles.index')->with('success', 'Role berhasil dihapus.');
    }

    private function getPermissionGroups(): array
    {
        return [
            'Modul Tiket Keluhan' => [
                'complaints.create' => 'Buat Tiket Keluhan Baru',
                'complaints.view_own' => 'Lihat Tiket Milik Sendiri (Penyewa)',
                'complaints.view_assigned' => 'Lihat Tiket Tugas Lapangan (Teknisi)',
                'complaints.view_all' => 'Lihat Seluruh Tiket Masuk (Pengelola)',
                'complaints.assign' => 'Tugaskan & Ganti Teknisi',
                'complaints.update_status' => 'Perbarui Status & Unggah Bukti Perbaikan',
                'complaints.delete' => 'Hapus Tiket Keluhan',
            ],
            'Modul Data Master Properti' => [
                'units.manage' => 'Kelola Data Unit Properti',
                'categories.manage' => 'Kelola Kategori Keluhan & Target SLA',
            ],
            'Modul Pengaturan Akses' => [
                'users.manage' => 'Kelola Akun Pengguna',
                'rbac.manage' => 'Kelola Role & Matriks Hak Akses',
            ],
        ];
    }

    private function getFlatPermissionLabels(): array
    {
        $flat = [];
        foreach ($this->getPermissionGroups() as $items) {
            foreach ($items as $slug => $label) {
                $flat[$slug] = $label;
            }
        }
        return $flat;
    }
}
