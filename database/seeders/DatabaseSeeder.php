<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            RolePermissionSeeder::class,
            KategoriSeeder::class,
            LokasiSeeder::class,
            BarangSeeder::class,
        ]);

        $admin = User::factory()->create([
            'name' => 'Administrator',
            'email' => 'Admin@mail.com',
        ]);
        $petugas = User::factory()->create([
            'name' => 'Petugas Inventaris',
            'email' => 'Petugas@mail.com',
        ]);
        $admin->assignRole('admin');
         $petugas->assignRole('petugas');
    }
}

