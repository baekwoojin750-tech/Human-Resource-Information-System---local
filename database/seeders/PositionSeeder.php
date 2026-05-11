<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PositionSeeder extends Seeder
{
    public function run(): void
    {
        $positions = [

            // ── Department 1: Administration ──────────────────────────────
            ['department_id' => 1, 'name' => 'Chief Statistical Analyst',                          'status' => 'active', 'created_at' => now(), 'updated_at' => now()],
            ['department_id' => 1, 'name' => 'Chief Statistical Specialist',                       'status' => 'active', 'created_at' => now(), 'updated_at' => now()],
            ['department_id' => 1, 'name' => 'Supervisor Statistical Specialist',                  'status' => 'active', 'created_at' => now(), 'updated_at' => now()],
            ['department_id' => 1, 'name' => 'Administrative/Secretary/Receipt and Control Clerk/QMS', 'status' => 'active', 'created_at' => now(), 'updated_at' => now()],

            // ── Department 2: Statistical Operations and Coordination Section ──
            ['department_id' => 2, 'name' => 'Senior Statistical Specialist',                      'status' => 'active', 'created_at' => now(), 'updated_at' => now()],
            ['department_id' => 2, 'name' => 'Statistical Specialist II',                          'status' => 'active', 'created_at' => now(), 'updated_at' => now()],
            ['department_id' => 2, 'name' => 'Contractual Information System Analyst I',           'status' => 'active', 'created_at' => now(), 'updated_at' => now()],
            ['department_id' => 2, 'name' => 'Contractual Statistical Specialist II',              'status' => 'active', 'created_at' => now(), 'updated_at' => now()],
            ['department_id' => 2, 'name' => 'Statistical Analyst',                                'status' => 'active', 'created_at' => now(), 'updated_at' => now()],
            ['department_id' => 2, 'name' => 'Assistant Statistician',                             'status' => 'active', 'created_at' => now(), 'updated_at' => now()],
            ['department_id' => 2, 'name' => 'COSW Information System Analyst I',                  'status' => 'active', 'created_at' => now(), 'updated_at' => now()],
            ['department_id' => 2, 'name' => 'COSW Statistical Analyst',                           'status' => 'active', 'created_at' => now(), 'updated_at' => now()],
            ['department_id' => 2, 'name' => 'COSW Assistant Statistician',                        'status' => 'active', 'created_at' => now(), 'updated_at' => now()],
            ['department_id' => 2, 'name' => 'COSW Statistical Clerk',                             'status' => 'active', 'created_at' => now(), 'updated_at' => now()],
            ['department_id' => 2, 'name' => 'Information Systems Analyst I',                      'status' => 'active', 'created_at' => now(), 'updated_at' => now()],
            ['department_id' => 2, 'name' => 'PPA Statistical Analyst',                            'status' => 'active', 'created_at' => now(), 'updated_at' => now()],
            ['department_id' => 2, 'name' => 'PLDS Statistical Analyst',                           'status' => 'active', 'created_at' => now(), 'updated_at' => now()],
            ['department_id' => 2, 'name' => 'Registration Officer II',                            'status' => 'active', 'created_at' => now(), 'updated_at' => now()],
            ['department_id' => 2, 'name' => 'Statistical Clerk',                                  'status' => 'active', 'created_at' => now(), 'updated_at' => now()],

            // ── Department 3: Civil Registration and Administrative Support Section ──
            ['department_id' => 3, 'name' => 'Administrative Officer IV',                          'status' => 'active', 'created_at' => now(), 'updated_at' => now()],
            ['department_id' => 3, 'name' => 'Registration Officer II',                            'status' => 'active', 'created_at' => now(), 'updated_at' => now()],
            ['department_id' => 3, 'name' => 'Registration Officer I',                             'status' => 'active', 'created_at' => now(), 'updated_at' => now()],
            ['department_id' => 3, 'name' => 'Administrative Officer I',                           'status' => 'active', 'created_at' => now(), 'updated_at' => now()],
            ['department_id' => 3, 'name' => 'COSW Civil Registration Clerk',                      'status' => 'active', 'created_at' => now(), 'updated_at' => now()],
            ['department_id' => 3, 'name' => 'Accountant I',                                       'status' => 'active', 'created_at' => now(), 'updated_at' => now()],
            ['department_id' => 3, 'name' => 'Administrative Aide VI',                             'status' => 'active', 'created_at' => now(), 'updated_at' => now()],
            ['department_id' => 3, 'name' => 'Administrative Clerk',                               'status' => 'active', 'created_at' => now(), 'updated_at' => now()],
            ['department_id' => 3, 'name' => 'CBMS Driver',                                        'status' => 'active', 'created_at' => now(), 'updated_at' => now()],
            ['department_id' => 3, 'name' => 'Driver',                                             'status' => 'active', 'created_at' => now(), 'updated_at' => now()],
            ['department_id' => 3, 'name' => 'BRAP Coordinator',                                   'status' => 'active', 'created_at' => now(), 'updated_at' => now()],
            ['department_id' => 3, 'name' => 'Assistant Birth Registration Coordinator',           'status' => 'active', 'created_at' => now(), 'updated_at' => now()],
            ['department_id' => 3, 'name' => 'UniSys Associate',                                   'status' => 'active', 'created_at' => now(), 'updated_at' => now()],

            // ── Department 4: National ID Registration Unit ───────────────
            ['department_id' => 4, 'name' => 'Registration Officer II',                            'status' => 'active', 'created_at' => now(), 'updated_at' => now()],
            ['department_id' => 4, 'name' => 'Contractual Information System Analyst I',           'status' => 'active', 'created_at' => now(), 'updated_at' => now()],
            ['department_id' => 4, 'name' => 'COSW Registration Officer II',                       'status' => 'active', 'created_at' => now(), 'updated_at' => now()],
            ['department_id' => 4, 'name' => 'Information Systems Analyst I',                      'status' => 'active', 'created_at' => now(), 'updated_at' => now()],
            ['department_id' => 4, 'name' => 'PhilSys Registration Officer II',                    'status' => 'active', 'created_at' => now(), 'updated_at' => now()],
        ];

        DB::table('positions')->insert($positions);
    }
}