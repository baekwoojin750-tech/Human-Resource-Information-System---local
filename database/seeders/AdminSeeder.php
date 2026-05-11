<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
class AdminSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('admins')->insert([
            [
                'full_name'         => 'Adeline G. Batucan',
                'gender'            => 'Female',
                'phone_number'      => '9275442250',
                'allergy'           => null,
                'tshirt_size'       => 'S',
                'department'        => 'Administration',
                'department_id'     => 1,
                'position'          => 'Chief Statistical Specialist',
                'contract_date'     => null,
                'salary_grade'      => 'SG-22',
                'employment_status' => 'Permanent',
                'profile_image'     => null,
                'username'          => 'a.batucan',
                'password'          => bcrypt('admin'),
                'email'             => 'a.batucan@psa.gov.ph',
                'status'            => 'active',
                'remember_token'    => null,
                'created_at'        => now(),
                'updated_at'        => now(),
            ],
            [
                'full_name'         => 'Charlene U. Cutillar',
                'gender'            => 'Female',
                'phone_number'      => '9276723008',
                'allergy'           => null,
                'tshirt_size'       => 'L',
                'department'        => 'Civil Registration and Administrative Support Section',
                'department_id'     => 3,
                'position'          => 'Administrative Officer IV',
                'contract_date'     => null,
                'salary_grade'      => 'SG-15',
                'employment_status' => 'Permanent',
                'profile_image'     => null,
                'username'          => 'c.cutillar',
                'password'          => bcrypt('admin'),
                'email'             => 'c.cutillar@psa.gov.ph',
                'status'            => 'active',
                'remember_token'    => null,
                'created_at'        => now(),
                'updated_at'        => now(),
            ],
            [
                'full_name'         => 'Lendon Prym R. Saavedra',
                'gender'            => 'Male',
                'phone_number'      => '9103191286',
                'allergy'           => null,
                'tshirt_size'       => 'L',
                'department'        => 'National ID Registration Unit',
                'department_id'     => 4,
                'position'          => 'Information Systems Analyst I',
                'contract_date'     => null,
                'salary_grade'      => 'SG-12',
                'employment_status' => 'Contractual',
                'profile_image'     => null,
                'username'          => 'lps.saavedra',
                'password'          => bcrypt('admin'),
                'email'             => 'lps.saavedra.psa@gmail.com',
                'status'            => 'active',
                'remember_token'    => null,
                'created_at'        => now(),
                'updated_at'        => now(),
            ],
        ]);
    }
}
