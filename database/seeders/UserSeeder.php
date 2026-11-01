<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Akun Direktur — akses penuh
        User::updateOrCreate(
            ['username' => env('INITIAL_ADMIN_USERNAME', 'direktur')],
            [
                'name' => 'Winardo Mardanus',
                'password' => Hash::make(env('INITIAL_ADMIN_PASSWORD', 'ChangeMe123!')),
                'role' => 'direktur',
            ]
        );

        // Akun Pegawai — CRUD transaksi, master read-only
        User::updateOrCreate(
            ['username' => env('INITIAL_STAFF_USERNAME', 'pegawai')],
            [
                'name' => 'Andi Pratama',
                'password' => Hash::make(env('INITIAL_STAFF_PASSWORD', 'ChangeMe123!')),
                'role' => 'pegawai',
            ]
        );
    }
}
