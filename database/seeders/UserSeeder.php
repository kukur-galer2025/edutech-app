<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Buat Akun Super Admin
        User::create([
            'name' => 'Administrator EMS',
            'email' => 'admin@edutech.com',
            'password' => Hash::make('password'), 
            'role' => 'admin', 
        ]);

        // 2. Buat Akun User Biasa (Peserta)
        User::create([
            'name' => 'Budi Santoso',
            'email' => 'budi@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'user',
        ]);

        User::create([
            'name' => 'Siti Aminah',
            'email' => 'siti@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'user',
        ]);
        
        // 3. Generate 10 user acak tambahan
        User::factory(10)->create(['role' => 'user']);
    }
}