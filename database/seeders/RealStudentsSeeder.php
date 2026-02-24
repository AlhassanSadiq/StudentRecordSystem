<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Student;

class RealStudentsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $students = [
            ['reg_no' => '23261404003', 'name' => 'YAHUZA AMIRA', 'email' => 'yahuzaamira@gmail.com'],
            ['reg_no' => '23261404006', 'name' => 'SAIFULLAHI ISMAIL', 'email' => 'Ismailsaifullahi8702@gmail.com'],
            ['reg_no' => '23261404007', 'name' => 'MARIYA ZAKARIYA', 'email' => 'mariyazakariyau@gmail.com'],
            ['reg_no' => '23261404027', 'name' => 'USMAN SHAFAATU', 'email' => 'Shafaatusman90@gmail.com'],
            ['reg_no' => '23261404032', 'name' => 'ABDULLAHI HAFSAT  TANIMU', 'email' => 'Abdullahitanimuhafsat@gmail.com'],
            ['reg_no' => '23261404037', 'name' => 'ABDULLAHI ABDLRAHMAN MUSA', 'email' => 'Ammah3811@gmail.com'],
            ['reg_no' => '23261404070', 'name' => 'ADELEKE SAMUEL', 'email' => 'dlklilsam@gmail.com'],
            ['reg_no' => '23261404112', 'name' => 'FIDELIS PHILIP', 'email' => 'Fidelisphilip2015@gmail.com'],
        ];

        foreach ($students as $studentData) {
            // Check if user already exists
            $user = User::where('email', $studentData['email'])->first();

            if (!$user) {
                // Create user profile for the student
                $user = User::create([
                    'name' => $studentData['name'],
                    'email' => $studentData['email'],
                    'password' => Hash::make('password'),
                    'role' => 'student',
                ]);
            }

            // Create student profile
            if (!Student::where('registration_number', $studentData['reg_no'])->exists()) {
                Student::create([
                    'user_id' => $user->id,
                    'full_name' => $studentData['name'],
                    'registration_number' => $studentData['reg_no'],
                    'department' => 'Computer Science', // default
                    'level' => '100', // default
                    'guardian_email' => 'guardian_' . explode('@', $studentData['email'])[0] . '@example.com',
                ]);
            }
        }
    }
}
