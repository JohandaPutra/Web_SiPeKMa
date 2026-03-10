<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Seed user awal untuk environment production SIPEKMA
     * 
     * Seeder ini membuat 3 user dasar yang diperlukan untuk:
     * 1. Super Administrator - Akses penuh ke seluruh sistem
     * 2. Wakil Dekan III - Approval tingkat fakultas
     * 3. Administrator - Pengelolaan operasional harian
     * 
     * User lain (Kaprodi, Pembina Hima, Hima) akan ditambahkan
     * manual melalui interface web setelah deployment.
     * 
     * Password default: 'password' (WAJIB DIGANTI saat production)
     * 
     * @return void
     */
    public function run(): void
    {
        // Ambil role yang diperlukan
        $superAdminRole = Role::where('name', 'super_admin')->first();
        $wadekRole = Role::where('name', 'wadek_iii')->first();
        $adminRole = Role::where('name', 'admin')->first();

        // 1. Super Administrator
        User::updateOrCreate(
            ['email' => 'admin@sipekma.com'],
            [
                'name' => 'Super Administrator',
                'username' => 'superadmin',
                'password' => Hash::make('password'),
                'role_id' => $superAdminRole?->id,
                'prodi_id' => null, // Tidak terikat prodi
                'email_verified_at' => now(),
            ]
        );

        // 2. Wakil Dekan III
        User::updateOrCreate(
            ['email' => 'wadek3@sipekma.com'],
            [
                'name' => 'Wakil Dekan III',
                'username' => 'wadek3',
                'password' => Hash::make('password'),
                'role_id' => $wadekRole?->id,
                'prodi_id' => null, // Tidak terikat prodi
                'email_verified_at' => now(),
            ]
        );

        // 3. Administrator
        User::updateOrCreate(
            ['email' => 'admin.sipekma@sipekma.com'],
            [
                'name' => 'Administrator',
                'username' => 'admin',
                'password' => Hash::make('password'),
                'role_id' => $adminRole?->id,
                'prodi_id' => null, // Tidak terikat prodi
                'email_verified_at' => now(),
            ]
        );
    }
}
