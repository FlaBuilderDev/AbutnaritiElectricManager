<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // --- USUARIO DE PRUEBA 1 ---
        User::create([
            'name' => 'Juan Pérez',
            'email' => 'juan@test.com',
            'password' => Hash::make('12345'),
            'email_verified_at' => now(),
        ]);

        // --- USUARIO DE PRUEBA 2 ---
        User::create([
            'name' => 'Ana García',
            'email' => 'ana@test.com',
            'password' => Hash::make('12345'),
            'email_verified_at' => now(),
        ]);

        // --- USUARIO DE PRUEBA 3 ---
        User::create([
            'name' => 'Carlos López',
            'email' => 'carlos@test.com',
            'password' => Hash::make('12345'),
            'email_verified_at' => now(),
        ]);
    }
}