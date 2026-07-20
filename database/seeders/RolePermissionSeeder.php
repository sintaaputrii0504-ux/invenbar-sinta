<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        // Permissions
        Permission::firstOrCreate([
            'name' => 'manage barang',
            'guard_name' => 'web'
        ]);

        Permission::firstOrCreate([
            'name' => 'delete barang',
            'guard_name' => 'web'
        ]);

        Permission::firstOrCreate([
            'name' => 'view kategori',
            'guard_name' => 'web'
        ]);

        Permission::firstOrCreate([
            'name' => 'manage kategori',
            'guard_name' => 'web'
        ]);

        Permission::firstOrCreate([
            'name' => 'view lokasi',
            'guard_name' => 'web'
        ]);

        Permission::firstOrCreate([
            'name' => 'manage lokasi',
            'guard_name' => 'web'
        ]);

        // Roles
        $petugasRole = Role::firstOrCreate([
            'name' => 'petugas',
            'guard_name' => 'web'
        ]);

        $adminRole = Role::firstOrCreate([
            'name' => 'admin',
            'guard_name' => 'web'
        ]);

        // Assign permissions ke Petugas
        $petugasRole->syncPermissions([
            'manage barang',
            'view kategori',
            'view lokasi',
        ]);

        // Assign semua permission ke Admin
        $adminRole->syncPermissions(Permission::all());
    }
}
