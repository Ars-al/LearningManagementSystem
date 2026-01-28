<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Role;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $adminRole = Role::where('name', 'Admin')->first();
        $teacherRole = Role::where('name', 'Teacher')->first();
        $studentRole = Role::where('name', 'Student')->first();

        // Create Admin User
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@lms.com',
            'password' => Hash::make('password'),
            'role_id' => $adminRole->id,
            'status' => 'active',
            'email_verified_at' => now(),
        ]);

        // Create Teacher User
        User::create([
            'name' => 'Teacher User',
            'email' => 'teacher@lms.com',
            'password' => Hash::make('password'),
            'role_id' => $teacherRole->id,
            'status' => 'active',
            'email_verified_at' => now(),
        ]);

        // Create Student User
        User::create([
            'name' => 'Student User',
            'email' => 'student@lms.com',
            'password' => Hash::make('password'),
            'role_id' => $studentRole->id,
            'status' => 'active',
            'email_verified_at' => now(),
        ]);
    }
}
