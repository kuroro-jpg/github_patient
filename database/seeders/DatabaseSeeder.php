<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $password1 = Hash::make('password123');
        $password2 = Hash::make('password456');
        $password3 = Hash::make('password789');

        // Existing users
        User::create(['name' => 'Nurse Mary', 'email' => 'staff@pis.com', 'password' => $password1, 'role' => 'medical_staff']);
        User::create(['name' => 'Dr. House', 'email' => 'doc@pis.com', 'password' => $password1, 'role' => 'physician']);
        User::create(['name' => 'Admin Alex', 'email' => 'admin@pis.com', 'password' => $password1, 'role' => 'admin']);
        User::create(['name' => 'SysAdmin Root', 'email' => 'root@pis.com', 'password' => $password1, 'role' => 'sys_admin']);

        // Additional medical staff
        User::create(['name' => 'Nurse John', 'email' => 'nurse.john@pis.com', 'password' => $password2, 'role' => 'medical_staff']);
        User::create(['name' => 'Nurse Lisa', 'email' => 'nurse.lisa@pis.com', 'password' => $password3, 'role' => 'medical_staff']);

        // Additional physicians
        User::create(['name' => 'Dr. Wilson', 'email' => 'dr.wilson@pis.com', 'password' => $password2, 'role' => 'physician']);
        User::create(['name' => 'Dr. Cameron', 'email' => 'dr.cameron@pis.com', 'password' => $password3, 'role' => 'physician']);
    }
}