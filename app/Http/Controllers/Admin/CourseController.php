<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Course;
use App\Models\Lecturer;

class CourseController extends Controller
{
    public function index()
    {
        $courses = Course::with('lecturer')->paginate(10);
        return view('admin.courses.index', compact('courses'));
    }

    public function create()
    {
        $lecturers = Lecturer::all();
        return view('admin.courses.create', compact('lecturers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|string|max:255|unique:courses',
            'title' => 'required|string|max:255',
            'credit_units' => 'required|integer|min:1|max:10',
            'lecturer_id' => 'nullable|exists:lecturers,id'
        ]);

        Course::create($validated);
        return redirect()->route('courses.index')->with('success', 'Course created successfully.');
    }

    public function show(Course $course)
    {
        return view('admin.courses.show', compact('course'));
    }

    public function edit(Course $course)
    {
        $lecturers = Lecturer::all();
        return view('admin.courses.edit', compact('course', 'lecturers'));
    }

    public function update(Request $request, Course $course)
    {
        $validated = $request->validate([
            'code' => 'required|string|max:255|unique:courses,code,' . $course->id,
            'title' => 'required|string|max:255',
            'credit_units' => 'required|integer|min:1|max:10',
            'lecturer_id' => 'nullable|exists:lecturers,id'
        ]);

        $course->update($validated);
        return redirect()->route('courses.index')->with('success', 'Course updated successfully.');
    }

    public function destroy(Course $course)
    {
        $course->delete();
        return redirect()->route('courses.index')->with('success', 'Course deleted successfully.');
    }
}
