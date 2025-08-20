<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class ConfigurationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Insert Classes
        $classes = [
            ['class_name' => '1A'],
            ['class_name' => '1B'],
            ['class_name' => '1C'],
            ['class_name' => '1D'],
            ['class_name' => '1E'],
            ['class_name' => '2A'],
            ['class_name' => '2B'],
            ['class_name' => '2C'],
            ['class_name' => '2D'],
            ['class_name' => '2E'],
            ['class_name' => '3A'],
            ['class_name' => '3B'],
            ['class_name' => '3C'],
            ['class_name' => '3D'],
            ['class_name' => '3E'],
            ['class_name' => '4A'],
            ['class_name' => '4B'],
            ['class_name' => '4C'],
            ['class_name' => '4D'],
            ['class_name' => '4E'],
        ];
        DB::table('classes')->insert($classes);

        // Insert Group Names
        $groups = [
            ['group_name' => 'SU20'],
            ['group_name' => 'SU4.13'],
            ['group_name' => 'SU5'],
            ['group_name' => 'SV20'],
            ['group_name' => 'ST10'],
            ['group_name' => 'SV5'],
            ['group_name' => 'SU10'],
            ['group_name' => 'SV1'],
        ];
        DB::table('group_name')->insert($groups);

        // Insert Subjects
        $subjects = [
            ['subject_name' => 'Web Project'],
            ['subject_name' => 'Python Programming'],
            ['subject_name' => 'System Analysis'],
            ['subject_name' => 'English'],
            ['subject_name' => 'Networking'],
            ['subject_name' => 'Linux'],
            ['subject_name' => 'History'],
            ['subject_name' => 'Mobile Development'],
            ['subject_name' => 'Java'],
            ['subject_name' => 'Database Analysis'],
        ];
        DB::table('subjects')->insert($subjects);

        // Insert Sessions
        $sessions = [
            ['session_name' => '7:30AM - 8:30AM'],
            ['session_name' => '8:45AM - 10:15AM'],
            ['session_name' => '10:15AM - 11:30AM'],
            ['session_name' => '1:00PM - 2:30PM'],
            ['session_name' => '2:45PM - 4:15PM'],
            ['session_name' => '4:15PM - 5:15PM'],
        ];
        DB::table('academic_sessions')->insert($sessions);
    }
}
