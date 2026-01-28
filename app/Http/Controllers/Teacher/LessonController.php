<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Module;
use App\Models\Lesson;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class LessonController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Module $module)
    {
        // Redirect to module index as lessons are shown there
        return redirect()->route('teacher.courses.modules.index', $module->course_id);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Module $module)
    {
        $this->authorizeModuleAccess($module);
        return view('teacher.lessons.create', compact('module'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, Module $module)
    {
        $this->authorizeModuleAccess($module);

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'content_type' => 'required|in:video,pdf,text,link',
            'duration_minutes' => 'nullable|integer|min:0',
            'order' => 'required|integer|min:0',
            'content_text' => 'required_if:content_type,text,link|nullable|string',
            'content_file' => 'required_if:content_type,video,pdf|nullable|file|max:102400', // 100MB max
        ]);

        $lessonData = $request->only(['title', 'description', 'content_type', 'duration_minutes', 'order', 'content_text']);
        $lessonData['module_id'] = $module->id;

        if ($request->hasFile('content_file')) {
            $path = $request->file('content_file')->store('course-content', 'public');
            $lessonData['content_url'] = $path;
        } elseif ($request->content_type === 'link') {
            $lessonData['content_url'] = $request->content_text; // For links, store URL in content_url or content_text
        }

        Lesson::create($lessonData);

        return redirect()->route('teacher.courses.modules.index', $module->course_id)->with('success', 'Lesson created successfully.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Lesson $lesson)
    {
        $this->authorizeModuleAccess($lesson->module);
        return view('teacher.lessons.edit', compact('lesson'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Lesson $lesson)
    {
        $this->authorizeModuleAccess($lesson->module);

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'content_type' => 'required|in:video,pdf,text,link',
            'duration_minutes' => 'nullable|integer|min:0',
            'order' => 'required|integer|min:0',
            'content_text' => 'required_if:content_type,text,link|nullable|string',
            'content_file' => 'nullable|file|max:102400',
        ]);

        $lessonData = $request->only(['title', 'description', 'content_type', 'duration_minutes', 'order', 'content_text']);

        if ($request->hasFile('content_file')) {
            // Delete old file if exists
            if ($lesson->content_url && Storage::disk('public')->exists($lesson->content_url)) {
                Storage::disk('public')->delete($lesson->content_url);
            }

            $path = $request->file('content_file')->store('course-content', 'public');
            $lessonData['content_url'] = $path;
        } elseif ($request->content_type === 'link') {
            $lessonData['content_url'] = $request->content_text;
        }

        $lesson->update($lessonData);

        return redirect()->route('teacher.courses.modules.index', $lesson->module->course_id)->with('success', 'Lesson updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Lesson $lesson)
    {
        $this->authorizeModuleAccess($lesson->module);

        if ($lesson->content_url && Storage::disk('public')->exists($lesson->content_url)) {
            Storage::disk('public')->delete($lesson->content_url);
        }

        $courseId = $lesson->module->course_id;
        $lesson->delete();

        return redirect()->route('teacher.courses.modules.index', $courseId)->with('success', 'Lesson deleted successfully.');
    }

    /**
     * Helper to verify teacher owns the module
     */
    private function authorizeModuleAccess(Module $module)
    {
        if ($module->course->teacher_id !== auth()->id()) {
            abort(403, 'Unauthorized access to this module.');
        }
    }
}
