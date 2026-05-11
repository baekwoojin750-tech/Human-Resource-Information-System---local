<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DepartmentSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('departments')->insert([
            [
                'id'          => 1,
                'name'        => 'Administration',
                'description' => 'Handles administrative, secretarial, and quality management functions.',
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            [
                'id'          => 2,
                'name'        => 'Statistical Operations and Coordination Section',
                'description' => 'Manages statistical operations, data analysis, and coordination activities.',
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            [
                'id'          => 3,
                'name'        => 'Civil Registration and Administrative Support Section',
                'description' => 'Oversees civil registration processes and administrative support services.',
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            [
                'id'          => 4,
                'name'        => 'National ID Registration Unit',
                'description' => 'Handles PhilSys national ID registration and related services.',
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
        ]);
    }
}