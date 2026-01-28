<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', [\App\Http\Controllers\WelcomeController::class, 'index'])->name('welcome');

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Teacher\DashboardController as TeacherDashboardController;
use App\Http\Controllers\Student\DashboardController as StudentDashboardController;

Route::get('/dashboard', function () {
    $user = auth()->user();
    if ($user->isAdmin())
        return redirect()->route('admin.dashboard');
    if ($user->isTeacher())
        return redirect()->route('teacher.dashboard');
    if ($user->isStudent())
        return redirect()->route('student.dashboard');
    abort(403);
})->middleware(['auth', 'verified'])->name('dashboard');

// Admin Routes
Route::middleware(['auth', 'verified', 'role:Admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::resource('users', \App\Http\Controllers\Admin\UserController::class);
    Route::resource('courses', \App\Http\Controllers\Admin\CourseController::class);
    Route::get('/reports', [\App\Http\Controllers\Admin\ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/export', [\App\Http\Controllers\Admin\ReportController::class, 'exportHelper'])->name('reports.export');
    Route::get('/settings', [\App\Http\Controllers\Admin\SettingController::class, 'index'])->name('settings.index');
    Route::post('/settings', [\App\Http\Controllers\Admin\SettingController::class, 'update'])->name('settings.update');
});

// Teacher Routes
Route::middleware(['auth', 'verified', 'role:Teacher'])->prefix('teacher')->name('teacher.')->group(function () {
    Route::get('/dashboard', [TeacherDashboardController::class, 'index'])->name('dashboard');
    Route::resource('courses.modules', \App\Http\Controllers\Teacher\ModuleController::class)->shallow();
    Route::resource('modules.lessons', \App\Http\Controllers\Teacher\LessonController::class)->shallow();
    Route::resource('courses.assignments', \App\Http\Controllers\Teacher\AssignmentController::class)->shallow();
    Route::resource('courses.quizzes', \App\Http\Controllers\Teacher\QuizController::class)->shallow();
    Route::resource('quizzes.questions', \App\Http\Controllers\Teacher\QuestionController::class)->shallow();
    Route::post('/submissions/{submission}/grade', [\App\Http\Controllers\Teacher\AssignmentController::class, 'gradeSubmission'])->name('submissions.grade');
    Route::get('/courses', [\App\Http\Controllers\Teacher\CourseController::class, 'index'])->name('courses.index');
    Route::get('/courses/{course}', [\App\Http\Controllers\Teacher\CourseController::class, 'show'])->name('courses.show');
    Route::get('/students', [\App\Http\Controllers\Teacher\StudentProgressController::class, 'indexAll'])->name('students.index');
    Route::get('/courses/{course}/students', [\App\Http\Controllers\Teacher\StudentProgressController::class, 'index'])->name('courses.students.index');
});

// Student Routes
Route::middleware(['auth', 'verified', 'role:Student'])->prefix('student')->name('student.')->group(function () {
    Route::get('/dashboard', [StudentDashboardController::class, 'index'])->name('dashboard');
    Route::get('/courses', [\App\Http\Controllers\Student\CourseController::class, 'index'])->name('courses.index');
    Route::get('/courses/{course}', [\App\Http\Controllers\Student\CourseController::class, 'show'])->name('courses.show');
    Route::post('/courses/{course}/enroll', [\App\Http\Controllers\Student\CourseController::class, 'enroll'])->name('courses.enroll');
    Route::get('/courses/{course}/certificate', [\App\Http\Controllers\Student\CourseController::class, 'certificate'])->name('courses.certificate');

    // Learning Routes
    Route::get('/courses/{course}/learn/{lesson?}', [\App\Http\Controllers\Student\LessonController::class, 'show'])->name('courses.learn');
    Route::post('/lessons/{lesson}/complete', [\App\Http\Controllers\Student\LessonController::class, 'complete'])->name('lessons.complete');

    // Assignment Routes
    Route::get('/courses/{course}/assignments', [\App\Http\Controllers\Student\AssignmentController::class, 'index'])->name('courses.assignments.index');
    Route::get('/assignments/{assignment}', [\App\Http\Controllers\Student\AssignmentController::class, 'show'])->name('assignments.show');
    Route::post('/assignments/{assignment}/submit', [\App\Http\Controllers\Student\AssignmentController::class, 'submit'])->name('assignments.submit');

    // Quiz Routes
    Route::get('/courses/{course}/quizzes', [\App\Http\Controllers\Student\QuizController::class, 'index'])->name('courses.quizzes.index');
    Route::get('/quizzes/{quiz}', [\App\Http\Controllers\Student\QuizController::class, 'show'])->name('quizzes.show');
    Route::post('/quizzes/{quiz}/start', [\App\Http\Controllers\Student\QuizController::class, 'start'])->name('quizzes.start');
    Route::get('/quizzes/{attempt}/take', [\App\Http\Controllers\Student\QuizController::class, 'take'])->name('quizzes.take');
    Route::post('/quizzes/{attempt}/submit', [\App\Http\Controllers\Student\QuizController::class, 'submit'])->name('quizzes.submit');
    Route::get('/quizzes/{attempt}/result', [\App\Http\Controllers\Student\QuizController::class, 'result'])->name('quizzes.result');

    // My Learning Route
    Route::get('/my-learning', [\App\Http\Controllers\Student\LearningController::class, 'index'])->name('learning.index');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
