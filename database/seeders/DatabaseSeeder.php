<?php

namespace Database\Seeders;

use App\Models\Complaint;
use App\Models\ComplaintCategory;
use App\Models\ComplaintLog;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        // 1. Daftar Permission RBAC
        $permissions = [
            'rbac.manage',
            'users.manage',
            'units.manage',
            'categories.manage',
            'complaints.create',
            'complaints.view_all',
            'complaints.view_assigned',
            'complaints.view_own',
            'complaints.assign',
            'complaints.update_status',
            'complaints.delete',
        ];

        foreach ($permissions as $perm) {
            Permission::firstOrCreate(['name' => $perm]);
        }

        // 2. 3 Role Utama & Hak Aksesnya
        $adminRole = Role::firstOrCreate(['name' => 'Admin Pengelola']);
        $adminRole->syncPermissions([
            'rbac.manage',
            'users.manage',
            'units.manage',
            'categories.manage',
            'complaints.create',
            'complaints.view_all',
            'complaints.assign',
            'complaints.update_status',
            'complaints.delete',
        ]);

        $teknisiRole = Role::firstOrCreate(['name' => 'Teknisi']);
        $teknisiRole->syncPermissions([
            'complaints.view_assigned',
            'complaints.update_status',
        ]);

        $tenantRole = Role::firstOrCreate(['name' => 'Tenant']);
        $tenantRole->syncPermissions([
            'complaints.create',
            'complaints.view_own',
            'complaints.delete',
        ]);

        // 3. 3 Akun Demo untuk Pengujian & Dokumentasi
        $admin = User::firstOrCreate(
            ['email' => 'admin@tenantcare.test'],
            [
                'name' => 'Admin Pengelola',
                'phone' => '081200000001',
                'password' => Hash::make('password123'),
            ]
        );
        $admin->syncRoles($adminRole);

        $teknisi = User::firstOrCreate(
            ['email' => 'teknisi@tenantcare.test'],
            [
                'name' => 'Budi Teknisi',
                'phone' => '081200000002',
                'password' => Hash::make('password123'),
            ]
        );
        $teknisi->syncRoles($teknisiRole);

        $tenant = User::firstOrCreate(
            ['email' => 'tenant@tenantcare.test'],
            [
                'name' => 'Siti Tenant',
                'phone' => '081200000003',
                'password' => Hash::make('password123'),
            ]
        );
        $tenant->syncRoles($tenantRole);

        // 4. Data Master Kategori Keluhan
        $catListrik = ComplaintCategory::firstOrCreate(
            ['name' => 'Instalasi Listrik'],
            ['sla_hours' => 12, 'description' => 'Gangguan MCB, stop kontak, lampu, atau korsleting.']
        );
        $catAir = ComplaintCategory::firstOrCreate(
            ['name' => 'Plumbing & Air'],
            ['sla_hours' => 24, 'description' => 'Kebocoran pipa, saluran mampet, pompa air.']
        );
        ComplaintCategory::firstOrCreate(
            ['name' => 'AC & Pendingin'],
            ['sla_hours' => 24, 'description' => 'AC tidak dingin, bocor freon, atau servis rutin.']
        );
        ComplaintCategory::firstOrCreate(
            ['name' => 'Keamanan & Fasilitas Umum'],
            ['sla_hours' => 48, 'description' => 'Kunci pintu, CCTV, parkir, dan kebersihan area.']
        );

        // 5. Data Master Unit Properti
        $unitA101 = Unit::firstOrCreate(
            ['unit_code' => 'A-101'],
            ['block' => 'Blok A', 'floor' => 'Lantai 1', 'tenant_id' => $tenant->id, 'status' => 'occupied']
        );
        Unit::firstOrCreate(
            ['unit_code' => 'A-102'],
            ['block' => 'Blok A', 'floor' => 'Lantai 1', 'tenant_id' => null, 'status' => 'vacant']
        );
        Unit::firstOrCreate(
            ['unit_code' => 'B-201'],
            ['block' => 'Blok B', 'floor' => 'Lantai 2', 'tenant_id' => null, 'status' => 'vacant']
        );

        // 6. Contoh 1 Tiket Keluhan Awal
        $complaint = Complaint::firstOrCreate(
            ['ticket_number' => 'TKT-20261201-001'],
            [
                'tenant_id' => $tenant->id,
                'unit_id' => $unitA101->id,
                'category_id' => $catAir->id,
                'technician_id' => $teknisi->id,
                'title' => 'Pipa Wastafel Dapur Bocor',
                'description' => 'Air merembes dari sambungan pipa bawah wastafel saat keran dibuka penuh.',
                'priority' => 'high',
                'status' => 'in_progress',
            ]
        );

        if ($complaint->logs()->count() === 0) {
            ComplaintLog::create([
                'complaint_id' => $complaint->id,
                'user_id' => $tenant->id,
                'status_from' => null,
                'status_to' => 'open',
                'notes' => 'Tiket keluhan dibuat oleh tenant.',
            ]);
            ComplaintLog::create([
                'complaint_id' => $complaint->id,
                'user_id' => $admin->id,
                'status_from' => 'open',
                'status_to' => 'in_progress',
                'notes' => 'Ditugaskan kepada Budi Teknisi untuk pengecekan.',
            ]);
        }
    }
}
