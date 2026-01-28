<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Role;
use App\Models\Course;
use App\Models\Module;
use App\Models\Lesson;
use Illuminate\Database\Seeder;

class DemoDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $teacherRole = Role::where('name', 'Teacher')->first();
        $teacher = User::where('role_id', $teacherRole->id)->first();

        // Create a demo course
        $course = Course::create([
            'name' => 'Introduction to Laravel',
            'description' => 'Learn the basics of Laravel framework',
            'teacher_id' => $teacher->id,
            'duration' => '8 weeks',
            'status' => 'published',
            'max_students' => 50,
        ]);

        // Create modules for the course
        $module1 = Module::create([
            'course_id' => $course->id,
            'title' => 'Getting Started',
            'description' => 'Introduction to Laravel and setup',
            'order' => 1,
        ]);

        $module2 = Module::create([
            'course_id' => $course->id,
            'title' => 'Routing and Controllers',
            'description' => 'Learn about Laravel routing and controllers',
            'order' => 2,
        ]);

        // Create lessons for module 1
        Lesson::create([
            'module_id' => $module1->id,
            'title' => 'What is Laravel?',
            'description' => 'Introduction to Laravel framework',
            'content_type' => 'text',
            'content_text' => 'Laravel is a web application framework with expressive, elegant syntax.',
            'duration_minutes' => 15,
            'order' => 1,
        ]);

        Lesson::create([
            'module_id' => $module1->id,
            'title' => 'Installing Laravel',
            'description' => 'How to install Laravel on your system',
            'content_type' => 'text',
            'content_text' => 'You can install Laravel via Composer using: composer create-project laravel/laravel',
            'duration_minutes' => 20,
            'order' => 2,
        ]);

        // Create lessons for module 2
        Lesson::create([
            'module_id' => $module2->id,
            'title' => 'Basic Routing',
            'description' => 'Understanding Laravel routes',
            'content_type' => 'text',
            'content_text' => 'Routes are defined in the routes/web.php file.',
            'duration_minutes' => 25,
            'order' => 1,
        ]);
    }
}
