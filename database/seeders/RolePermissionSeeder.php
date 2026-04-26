<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cache permission
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // 1. BUAT PERMISSIONS
        Permission::updateOrCreate(['name' => 'view-users']); // Baru: Hanya melihat
        Permission::updateOrCreate(['name' => 'manage-users']); // CRUD Akun
        Permission::updateOrCreate(['name' => 'manage-items']); // CRUD Barang
        Permission::updateOrCreate(['name' => 'view-all-loans']);
        Permission::updateOrCreate(['name' => 'delete-loan']);
        Permission::updateOrCreate(['name' => 'request-loan']);
        Permission::updateOrCreate(['name' => 'request-return']);
        Permission::updateOrCreate(['name' => 'confirm-return']);
        Permission::updateOrCreate(['name' => 'view-reports']);

        // 2. BUAT ROLES

        // SUPER ADMIN: Kendali Penuh
        $roleSuperAdmin = Role::updateOrCreate(['name' => 'super-admin']);
        $roleSuperAdmin->syncPermissions([
            'view-users', 'manage-users', 'view-all-loans', 'delete-loan', 'view-reports', 'confirm-return', 'manage-items'
        ]);

        // ADMIN: Pengawas Inventaris (Bisa lihat akun tapi tidak bisa kelola)
        $roleAdmin = Role::updateOrCreate(['name' => 'admin']);
        $roleAdmin->syncPermissions([
            'view-users', 'manage-items', 'view-all-loans', 'view-reports', 'confirm-return'
        ]);

        // STAFF: Operasional (Tambah Barang & Konfirmasi Kembali)
        $roleStaff = Role::updateOrCreate(['name' => 'staff']);
        $roleStaff->syncPermissions([
            'manage-items', 'confirm-return', 'view-all-loans'
        ]);

        // PEMINJAM: Transaksi Pinjam
        $rolePeminjam = Role::updateOrCreate(['name' => 'peminjam']);
        $rolePeminjam->syncPermissions([
            'request-loan', 'request-return'
        ]);

        // 3. BUAT USER CONTOH
        
        User::updateOrCreate(['email' => 'superadmin@example.com'], [
            'name' => 'Super Admin',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
        ])->syncRoles([$roleSuperAdmin]);

        User::updateOrCreate(['email' => 'admin@example.com'], [
            'name' => 'Admin Utama',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
        ])->syncRoles([$roleAdmin]);

        User::updateOrCreate(['email' => 'staff@example.com'], [
            'name' => 'Staff Gudang',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
        ])->syncRoles([$roleStaff]);

        User::updateOrCreate(['email' => 'user@example.com'], [
            'name' => 'Budi Peminjam',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
        ])->syncRoles([$rolePeminjam]);
    }
}
