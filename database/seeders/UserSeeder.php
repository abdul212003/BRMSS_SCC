<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Carbon;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Example Admin Account
        User::create([
            'name' => 'Admin User',
            'department' => 'CCIS',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'email_verified_at' => Carbon::now(),
        ]);

        // Example Staff Account
        User::create([
            'name' => 'Staff Member',
            'department' => 'CTE',
            'email' => 'staff@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'staff',
            'email_verified_at' => Carbon::now(),
        ]);

        // Example Dean Account
        User::create([
            'name' => 'Dean User',
            'department' => 'CSW',
            'email' => 'dean@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'dean',
            'email_verified_at' => Carbon::now(),
        ]);

         // Example User Account
        User::create([
            'name' => 'User',
            'department' => 'CBA',
            'email' => 'user@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'user',
            'email_verified_at' => Carbon::now(),
        ]);
    }
}
