<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // --- 1. AKUN ADMIN (Sesuai kodingan lama) ---
        User::create([
            'nama'         => 'Administrator',
            'username'     => 'admin',
            'password'     => Hash::make('admin123'),
            'role'         => 'admin',
            'status_aktif' => true,
        ]);

        // --- 2. AKUN LAINNYA UNTUK DEMO ---
        $users = [
            // --- 12 KETUA TIM ---
            [
                'nama'     => 'Kurnia Prima Ramadhana, SST',
                'username' => 'ketuatim1',
                'role'     => 'ketua_tim',
            ],
            [
                'nama'     => 'Sherly Aktivani, SST, M.Sc.',
                'username' => 'ketuatim2',
                'role'     => 'ketua_tim',
            ],
            [
                'nama'     => 'Eka Nurul Fitri, S.Kom, M.CIO',
                'username' => 'ketuatim3',
                'role'     => 'ketua_tim',
            ],
            [
                'nama'     => 'Vantri Eka Syuryani, SST',
                'username' => 'ketuatim4',
                'role'     => 'ketua_tim',
            ],
            [
                'nama'     => 'Edy, SE',
                'username' => 'ketuatim5',
                'role'     => 'ketua_tim',
            ],
            [
                'nama'     => 'Cardinal Zulkarnain, S.M',
                'username' => 'ketuatim6',
                'role'     => 'ketua_tim',
            ],
            [
                'nama'     => 'Yori Akmal, S.P.',
                'username' => 'ketuatim7',
                'role'     => 'ketua_tim',
            ],
            [
                'nama'     => 'Riska Febrina, SST, M.E.K.K',
                'username' => 'ketuatim8',
                'role'     => 'ketua_tim',
            ],
            [
                'nama'     => 'Ahmad Nur, SE.',
                'username' => 'ketuatim9',
                'role'     => 'ketua_tim',
            ],
            [
                'nama'     => 'Winda Dwi Putri, SST',
                'username' => 'ketuatim10',
                'role'     => 'ketua_tim',
            ],
            [
                'nama'     => 'Armalia Desiyanti, SSi., M.Stat',
                'username' => 'ketuatim11',
                'role'     => 'ketua_tim',
            ],
            [
                'nama'     => 'Firlan, S.Si, M.Si.',
                'username' => 'ketuatim12',
                'role'     => 'ketua_tim',
            ],

            // --- TIM KEUANGAN ---
            [
                'nama'     => 'Alfid Junaidy, S.E',
                'username' => 'keuangan',
                'role'     => 'tim_keuangan',
            ],

            // --- SUPERVISOR / KEPALA BPS ---
            [
                'nama'     => 'Dessi Febriyanti, M.A',
                'username' => 'supervisor',
                'role'     => 'supervisor',
            ],
        ];

        // Looping untuk memasukkan semua akun demo dengan password seragam
        foreach ($users as $user) {
            User::create([
                'nama'         => $user['nama'],
                'username'     => $user['username'],
                'password'     => Hash::make('password123'), // Password seragam untuk semua Ketua Tim/Supervisor
                'role'         => $user['role'],
                'status_aktif' => true,
            ]);
        }
    }
}