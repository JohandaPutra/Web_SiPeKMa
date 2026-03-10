<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Seed user awal untuk sistem (Super Admin dan Wadek III)
     * 
     * User yang dibuat:
     * 1. Super Admin - akses penuh ke seluruh sistem
     * 2. Wadek III - approval usulan kegiatan tingkat fakultas
     */
    public function run(): void
    {
        // Ambil role yang diperlukan
        $superAdminRole = Role::where('name', 'super_admin')->first();
        $wadekRole = Role::where('name', 'wadek_iii')->first();

        // 1. Super Administrator
        if ($superAdminRole) {
            User::updateOrCreate(
                ['email' => 'admin@sipekma.com'],
                [
                    'name' => 'Super Administrator',
                    'username' => 'superadmin',
                    'email' => 'admin@sipekma.com',
                    'password' => Hash::make('SuperAdmin@2026'),
                    'role_id' => $superAdminRole->id,
                    'prodi_id' => null, // Super Admin tidak terikat prodi
                    'email_verified_at' => now(),
                ]
            );
        }

        // 2. Wakil Dekan III
        if ($wadekRole) {
            User::updateOrCreate(
                ['email' => 'wadek3@sipekma.com'],
                [
                    'name' => 'Wakil Dekan III',
                    'username' => 'wadek3',
                    'email' => 'wadek3@sipekma.com',
                    'password' => Hash::make('Wadek3@2026'),
                    'role_id' => $wadekRole->id,
                    'prodi_id' => null, // Wadek III tidak terikat prodi spesifik
                    'email_verified_at' => now(),
                ]
            );
        }
    }
}
