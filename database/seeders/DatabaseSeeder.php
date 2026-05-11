<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $this->call([
            DepartmentSeeder::class,          // 1st — departments must exist before positions
            PositionSeeder::class,            // 2nd — positions need department_id FK
            AdminSeeder::class,               // 3rd — admins need department_id FK
            EmployeeSeeder::class,            // 4th — employees need department_id FK
            FileSeeder::class,                // 5th — files for demo
            LearningDevelopmentSeeder::class, // 6th — L&D records (needs admin & employee IDs)
        ]);
    }
}