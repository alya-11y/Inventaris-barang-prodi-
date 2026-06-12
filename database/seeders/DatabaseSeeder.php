<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Barang;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Buat Akun Admin
        User::updateOrCreate([
            'email' => 'admin@gmail.com',
        ], [
            'name' => 'Administrator',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // 2. Buat Akun User Biasa
        User::updateOrCreate([
            'email' => 'user@gmail.com',
        ], [
            'name' => 'User',
            'password' => Hash::make('password'),
            'role' => 'user',
        ]);

    }
}
