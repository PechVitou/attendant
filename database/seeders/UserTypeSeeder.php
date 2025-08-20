<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class UserTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // You can add as many user types as you want here
        $userTypes = [
            ['user_type' => 'teacher'],
            ['user_type' => 'student'],
        ];

        DB::table('user_types')->insert($userTypes);
    }
}