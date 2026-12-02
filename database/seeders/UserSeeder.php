<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@koskita.test',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'Penghuni Kos',
            'email' => 'penghuni@koskita.test',
            'password' => Hash::make('penghuni123'),
            'role' => 'penghuni',
        ]);

        User::create([
            'name' => 'Teknisi Kos',
            'email' => 'teknisi@koskita.test',
            'password' => Hash::make('teknisi123'),
            'role' => 'teknisi',
        ]);
    }
}