<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Conta de administrador
        User::firstOrCreate(
            ['email' => 'admin@unichat.com'],
            [
                'name' => 'Administrator',
                'password' => Hash::make('password123'),
                'role' => 'admin',
                'verified' => true
            ]
        );

        // Conta de estudante de demonstração
        User::firstOrCreate(
            ['email' => 'estudante@unichat.com'],
            [
                'name' => 'Demo Student',
                'password' => Hash::make('password123'),
                'role' => 'student',
                'institutional_email' => 'estudante@unichat.com',
                'verified' => true
            ]
        );
    }
}
