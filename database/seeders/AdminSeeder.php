<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@gmail.com'], // cari user berdasarkan email ini
            [
                'nama' => 'Admin',
                'password' => Hash::make('admin123'), // password admin di-hash
                'role' => 'admin', // role admin untuk akses penuh
            ]
        ); // kalau email sudah ada: update, kalau belum: buat baru
    }
}
