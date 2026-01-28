<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Module;
use Illuminate\Http\Request;

class ModuleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Course $course)
    {
        $this->authorizeCourseAccess($course);

        $modules = $course->modules()->orderBy('order')->get();
        return view('teacher.modules.index', compact('course', 'modules'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Course $course)
    {
        $this->authorizeCourseAccess($course);
        return view('teacher.modules.create', compact('course'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, Course $course)
    {
        $this->authorizeCourseAccess($course);

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'order' => 'required|integer|min:0',
        ]);

        $course->modules()->create($request->all());

        return redirect()->route('teacher.courses.modules.index', $course)->with('success', 'Module created successfully.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Module $module)
    {
        $this->authorizeCourseAccess($module->course);
        return view('teacher.modules.edit', compact('module'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Module $module)
    {
        $this->authorizeCourseAccess($module->course);

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'order' => 'required|integer|min:0',
        ]);

        $module->update($request->all());

        return redirect()->route('teacher.courses.modules.index', $module->course)->with('success', 'Module updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Module $module)
    {
        $this->authorizeCourseAccess($module->course);
        $courseId = $module->course_id;

        $module->delete();

        return redirect()->route('teacher.courses.modules.index', $courseId)->with('success', 'Module deleted successfully.');
    }

    /**
     * Helper to verify teacher owns the course
     */
    private function authorizeCourseAccess(Course $course)
    {
        if ($course->teacher_id !== auth()->id()) {
            abort(403, 'Unauthorized access to this course.');
        }
    }
}
