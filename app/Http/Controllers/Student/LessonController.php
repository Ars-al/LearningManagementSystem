<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Lesson;
use App\Models\CourseProgress;
use App\Models\Enrollment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LessonController extends Controller
{
    /**
     * Display the lesson player.
     */
    public function show(Course $course, Lesson $lesson = null)
    {
        $studentId = Auth::id();

        // 1. Check Enrollment
        $enrollment = Enrollment::where('student_id', $studentId)
            ->where('course_id', $course->id)
            ->first();

        if (!$enrollment) {
            return redirect()->route('student.courses.show', $course)->with('error', 'You must enroll in this course to view lessons.');
        }

        // 2. Determine Current Lesson
        if (!$lesson) {
            // Find the first lesson of the course
            $firstModule = $course->modules()->orderBy('order')->first();
            if ($firstModule) {
                $lesson = $firstModule->lessons()->orderBy('order')->first();
            }
        }

        if (!$lesson) {
            return redirect()->route('student.courses.show', $course)->with('info', 'This course has no content yet.');
        }

        // Verify lesson belongs to course
        if ($lesson->module->course_id !== $course->id) {
            abort(404);
        }

        // 3. Mark as "In Progress" or "Completed" logic could go here, 
        // strictly speaking we just view it.

        // 4. Navigation (Next/Prev)
        // Get all lessons purely ordered by module order then lesson order
        $allLessons = $course->modules()->orderBy('order')->with([
            'lessons' => function ($q) {
                $q->orderBy('order');
            }
        ])->get()->pluck('lessons')->flatten();

        $currentIndex = $allLessons->search(function ($item) use ($lesson) {
            return $item->id === $lesson->id;
        });

        $previousLesson = $currentIndex > 0 ? $allLessons[$currentIndex - 1] : null;
        $nextLesson = $currentIndex < $allLessons->count() - 1 ? $allLessons[$currentIndex + 1] : null;

        // 5. Progress
        $isCompleted = CourseProgress::where('student_id', $studentId)
            ->where('lesson_id', $lesson->id)
            ->where('is_completed', true)
            ->exists();

        // Load full syllabus for sidebar
        $course->load([
            'modules.lessons' => function ($query) use ($studentId) {
                $query->orderBy('order')->with([
                    'progress' => function ($q) use ($studentId) {
                        $q->where('student_id', $studentId);
                    }
                ]);
            }
        ]);

        return view('student.courses.learn', compact(
            'course',
            'lesson',
            'previousLesson',
            'nextLesson',
            'isCompleted',
            'enrollment'
        ));
    }

    /**
     * Mark lesson as complete.
     */
    public function complete(Lesson $lesson)
    {
        $studentId = Auth::id();
        $course = $lesson->module->course;

        // Verify enrollment
        $enrollment = Enrollment::where('student_id', $studentId)
            ->where('course_id', $course->id)
            ->first();

        if (!$enrollment) {
            abort(403);
        }

        // Update Progress
        CourseProgress::updateOrCreate(
            ['student_id' => $studentId, 'course_id' => $course->id, 'lesson_id' => $lesson->id],
            ['is_completed' => true, 'completed_at' => now()]
        );

        // Update Overall Progress
        $totalLessons = $course->modules()->withCount('lessons')->get()->sum('lessons_count');
        $completedLessons = CourseProgress::where('student_id', $studentId)
            ->where('course_id', $course->id)
            ->where('is_completed', true)
            ->count();

        $percentage = $totalLessons > 0 ? round(($completedLessons / $totalLessons) * 100) : 0;

        $enrollment->update(['progress_percentage' => $percentage]);

        if ($percentage == 100 && !$enrollment->completed_at) {
            $enrollment->update(['completed_at' => now(), 'status' => 'completed']);
        }

        return back()->with('success', 'Lesson marked as complete.');
    }
}
