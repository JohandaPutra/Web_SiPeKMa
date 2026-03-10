<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed environment awal untuk SIPEKMA production
     * 
     * Seeder ini akan menjalankan:
     * 1. RoleSeeder - Definisi role sistem (6 roles)
     * 2. ProdiSeeder - Data prodi awal (IF, SI, TK)
     * 3. JenisKegiatanSeeder - Master jenis kegiatan
     * 4. JenisPendanaanSeeder - Master jenis pendanaan
     * 5. AdminUserSeeder - 3 user awal (Super Admin, Wadek III, Admin)
     * 
     * Data tambahan (Kaprodi, Pembina Hima, Hima, dll) akan
     * ditambahkan manual melalui web interface setelah deployment.
     * 
     * @return void
     */
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
            ProdiSeeder::class,
            JenisKegiatanSeeder::class,
            JenisPendanaanSeeder::class,
            AdminUserSeeder::class,
            // SistemInformasiTestSeeder dinonaktifkan - hanya untuk development testing
        ]);
    }
}
