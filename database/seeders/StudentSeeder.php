<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\UserProfile;
use App\Models\Address;
use App\Models\Phone;
use App\Models\UserType;
use App\Models\GroupModel;
use App\Models\ClassModel;

class StudentSeeder extends Seeder
{
    public function run()
    {
        // Fetch foreign keys
        $groups = GroupModel::all(); // or whatever source
        $userTypeStudent = UserType::where('user_type', 'student')->first();
        $userTypeTeacher = UserType::where('user_type', 'teacher')->first();
        $class = ClassModel::first();

        // Data for multiple users: 1 teacher + 5 students
        $usersData = [
            [
                'username' => 'krissna',
                'email' => 'krissna@gmail.com',
                'password' => 'password123',
                'gender' => 'male',
                'date_of_birth' => '1980-05-15',
                'user_type' => $userTypeTeacher,
                'group' => $groups->random(),
                'class' => $class,
                'address' => '100 Teacher Street',
                'phone' => '0987654321',
            ],
            [
                'username' => 'pavly',
                'email' => 'pavly@gmail.com',
                'password' => 'password123',
                'gender' => 'female',
                'date_of_birth' => '2005-01-01',
                'user_type' => $userTypeStudent,
                'group' => $groups->random(),
                'class' => $class,
                'address' => '123 Main St',
                'phone' => '0123234789',
            ],
            [
                'username' => 'kdey',
                'email' => 'kdey@gmail.com',
                'password' => 'password123',
                'gender' => 'male',
                'date_of_birth' => '2004-06-20',
                'user_type' => $userTypeStudent,
                'group' => $groups->random(),
                'class' => $class,
                'address' => '456 Elm St',
                'phone' => '01187645',
            ],
            [
                'username' => 'tara',
                'email' => 'tara@gmail.com',
                'password' => 'password123',
                'gender' => 'female',
                'date_of_birth' => '2006-03-30',
                'user_type' => $userTypeStudent,
                'group' => $groups->random(),
                'class' => $class,
                'address' => '789 Pine St',
                'phone' => '0234543556',
            ],
            [
                'username' => 'vid',
                'email' => 'vid@gmail.com',
                'password' => 'password123',
                'gender' => 'male',
                'date_of_birth' => '2005-12-11',
                'user_type' => $userTypeStudent,
                'group' => $groups->random(),
                'class' => $class,
                'address' => '321 Oak St',
                'phone' => '0334543667',
            ],
            [
                'username' => 'vitou',
                'email' => 'vitou@gmail.com',
                'password' => 'password123',
                'gender' => 'male',
                'date_of_birth' => '2007-07-21',
                'user_type' => $userTypeStudent,
                'group' => $groups->random(),
                'class' => $class,
                'address' => '654 Maple St',
                'phone' => '0443453778',
            ],
            [
                'username' => 'sophea',
                'email' => 'sophea@gmail.com',
                'password' => 'password123',
                'gender' => 'female',
                'date_of_birth' => '2006-03-15',
                'user_type' => $userTypeStudent,
                'group' => $groups->random(),
                'class' => $class,
                'address' => '123 Oak Ave',
                'phone' => '044365467',
            ],
            [
                'username' => 'rithy',
                'email' => 'rithy@gmail.com',
                'password' => 'password123',
                'gender' => 'male',
                'date_of_birth' => '2007-11-30',
                'user_type' => $userTypeStudent,
                'group' => $groups->random(),
                'class' => $class,
                'address' => '789 Pine Rd',
                'phone' => '0443543543',
            ],
            [
                'username' => 'chenda',
                'email' => 'chenda@gmail.com',
                'password' => 'password123',
                'gender' => 'female',
                'date_of_birth' => '2006-05-09',
                'user_type' => $userTypeStudent,
                'group' => $groups->random(),
                'class' => $class,
                'address' => '321 Birch Blvd',
                'phone' => '0444564122',
            ],
            [
                'username' => 'vicheka',
                'email' => 'vicheka@gmail.com',
                'password' => 'password123',
                'gender' => 'female',
                'date_of_birth' => '2007-02-18',
                'user_type' => $userTypeStudent,
                'group' => $groups->random(),
                'class' => $class,
                'address' => '987 Cedar Ln',
                'phone' => '042344889',
            ],
            [
                'username' => 'sreyneang',
                'email' => 'sreyneang@gmail.com',
                'password' => 'password123',
                'gender' => 'female',
                'date_of_birth' => '2007-04-12',
                'user_type' => $userTypeStudent,
                'group' => $groups->random(),
                'class' => $class,
                'address' => '102 Palm St',
                'phone' => '0448546110',
            ],
            [
                'username' => 'sokun',
                'email' => 'sokun@gmail.com',
                'password' => 'password123',
                'gender' => 'male',
                'date_of_birth' => '2006-12-20',
                'user_type' => $userTypeStudent,
                'group' => $groups->random(),
                'class' => $class,
                'address' => '215 Magnolia Dr',
                'phone' => '0442346776',
            ],
            [
                'username' => 'dara',
                'email' => 'dara@gmail.com',
                'password' => 'password123',
                'gender' => 'male',
                'date_of_birth' => '2007-09-07',
                'user_type' => $userTypeStudent,
                'group' => $groups->random(),
                'class' => $class,
                'address' => '410 Willow Way',
                'phone' => '0447345754',
            ],
            [
                'username' => 'channary',
                'email' => 'channary@gmail.com',
                'password' => 'password123',
                'gender' => 'female',
                'date_of_birth' => '2006-11-25',
                'user_type' => $userTypeStudent,
                'group' => $groups->random(),
                'class' => $class,
                'address' => '505 Spruce St',
                'phone' => '04955443452',
            ],
            [
                'username' => 'reth',
                'email' => 'reth@gmail.com',
                'password' => 'password123',
                'gender' => 'male',
                'date_of_birth' => '2007-01-18',
                'user_type' => $userTypeStudent,
                'group' => $groups->random(),
                'class' => $class,
                'address' => '120 Elm Ct',
                'phone' => '0648899001',
            ],
            [
                'username' => 'phalla',
                'email' => 'phalla@gmail.com',
                'password' => 'password123',
                'gender' => 'female',
                'date_of_birth' => '2007-06-29',
                'user_type' => $userTypeStudent,
                'group' => $groups->random(),
                'class' => $class,
                'address' => '230 Fir Ln',
                'phone' => '054435008',
            ],
            [
                'username' => 'vannak',
                'email' => 'vannak@gmail.com',
                'password' => 'password123',
                'gender' => 'male',
                'date_of_birth' => '2006-08-14',
                'user_type' => $userTypeStudent,
                'group' => $groups->random(),
                'class' => $class,
                'address' => '800 Redwood Rd',
                'phone' => '0142233445',
            ],
            [
                'username' => 'chhaya',
                'email' => 'chhaya@gmail.com',
                'password' => 'password123',
                'gender' => 'female',
                'date_of_birth' => '2007-10-03',
                'user_type' => $userTypeStudent,
                'group' => $groups->random(),
                'class' => $class,
                'address' => '900 Cypress Blvd',
                'phone' => '0443189756',
            ],
            [
                'username' => 'makara',
                'email' => 'makara@gmail.com',
                'password' => 'password123',
                'gender' => 'male',
                'date_of_birth' => '2006-05-22',
                'user_type' => $userTypeStudent,
                'group' => $groups->random(),
                'class' => $class,
                'address' => '111 Oakwood Dr',
                'phone' => '0412412367',
            ],
            [
                'username' => 'kanha',
                'email' => 'kanha@gmail.com',
                'password' => 'password123',
                'gender' => 'female',
                'date_of_birth' => '2007-03-10',
                'user_type' => $userTypeStudent,
                'group' => $groups->random(),
                'class' => $class,
                'address' => '222 Maple Cir',
                'phone' => '0445523778',
            ],
        ];

        foreach ($usersData as $data) {
            // Create User
            $user = User::create([
                'username' => $data['username'],
                'email' => $data['email'],
                'password' => Hash::make($data['password']),
                'gender' => $data['gender'],
                'date_of_birth' => $data['date_of_birth'],
            ]);

            // Create Address
            $address = Address::create([
                'street' => $data['address'],
            ]);

            // Create UserProfile with relationships
            UserProfile::create([
                'user_id' => $user->id,
                'class_id' => $data['class'] ? $data['class']->id : null,
                'group_id' => $data['group'] ? $data['group']->id : null,
                'address_id' => $address->id,
                'user_type_id' => $data['user_type'] ? $data['user_type']->id : null,
            ]);

            // Create Phone
            Phone::create([
                'user_id' => $user->id,
                'phone_number' => $data['phone'],
            ]);
        }
    }
}