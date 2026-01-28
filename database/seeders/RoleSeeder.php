<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = [
            [
                'name' => 'Admin',
                'permissions' => json_encode([
                    'manage_users',
                    'manage_courses',
                    'view_reports',
                    'manage_settings',
                ]),
            ],
            [
                'name' => 'Teacher',
                'permissions' => json_encode([
                    'create_courses',
                    'manage_own_courses',
                    'grade_assignments',
                    'view_student_progress',
                ]),
            ],
            [
                'name' => 'Student',
                'permissions' => json_encode([
                    'enroll_courses',
                    'submit_assignments',
                    'take_quizzes',
                    'view_own_progress',
                ]),
            ],
        ];

        foreach ($roles as $role) {
            Role::create($role);
        }
    }
}
