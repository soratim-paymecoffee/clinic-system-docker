<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
public function run(): void
    {
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@clinic.test',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'Doctor User',
            'email' => 'doctor@clinic.test',
            'password' => Hash::make('password'),
            'role' => 'doctor',
        ]);

        User::create([
            'name' => 'Receptionist User',
            'email' => 'receptionist@clinic.test',
            'password' => Hash::make('password'),
            'role' => 'receptionist',
        ]);
    }
}
