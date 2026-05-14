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
            DepartmentSeeder::class,
            PositionSeeder::class,
            AdminSeeder::class,
            EmployeeSeeder::class,
            ElcDocumentSeeder::class,
            FileSeeder::class,
            LearningDevelopmentSeeder::class,
        ]);
    }
}
