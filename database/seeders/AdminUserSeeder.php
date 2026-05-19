<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('users')->insertOrIgnore([
            [
                'email' => 'admin@college.edu',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
                'first_name' => 'System',
                'last_name' => 'Administrator',
                'phone' => '9876543210',
                'department_id' => null,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'email' => 'faculty@college.edu',
                'password' => Hash::make('faculty123'),
                'role' => 'faculty',
                'first_name' => 'John',
                'last_name' => 'Doe',
                'phone' => '9876543211',
                'department_id' => 1,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'email' => 'student@college.edu',
                'password' => Hash::make('student123'),
                'role' => 'student',
                'first_name' => 'Jane',
                'last_name' => 'Smith',
                'phone' => '9876543212',
                'department_id' => 1,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}

