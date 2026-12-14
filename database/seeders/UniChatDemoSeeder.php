<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * Creates the demo accounts used in the test cases (TC01-TC14)
 * and in links.txt, so reviewers can log in immediately.
 *
 * Run manually with: php artisan db:seed --class=UniChatDemoSeeder
 *
 * ADJUST: if your users table stores the role differently
 * (e.g. is_admin boolean), change the 'role' values below.
 */
class UniChatDemoSeeder extends Seeder
{
    public function run(): void
    {
        // Administrator: uploads documents, registers students, answers pending questions
        User::updateOrCreate(
            ['email' => 'admin@unichat.test'],
            [
                'name' => 'Academic Office',
                'password' => Hash::make('Admin1234!'),
                'role' => 'admin',
            ]
        );

        // Demo student used in the test cases
        User::updateOrCreate(
            ['email' => 'student@unichat.test'],
            [
                'name' => 'Ana Machava',
                'password' => Hash::make('Test1234!'),
                'role' => 'student',
            ]
        );

        // Additional students with realistic names for demonstration
        $students = [
            ['name' => 'Carlos Nhantumbo', 'email' => 'carlos.nhantumbo@unichat.test'],
            ['name' => 'Fatima Sitoe', 'email' => 'fatima.sitoe@unichat.test'],
        ];

        foreach ($students as $student) {
            User::updateOrCreate(
                ['email' => $student['email']],
                [
                    'name' => $student['name'],
                    'password' => Hash::make('Test1234!'),
                    'role' => 'student',
                ]
            );
        }
    }
}
