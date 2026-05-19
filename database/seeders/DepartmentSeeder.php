<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DepartmentSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('departments')->insertOrIgnore([
            [
                'name' => 'Computer Engineering',
                'code' => 'COMP',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Information Technology',
                'code' => 'IT',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Civil Engineering',
                'code' => 'CIVIL',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Mechanical Engineering',
                'code' => 'ME',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Electronics Engineering',
                'code' => 'EC',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}

