<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Student;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class StudentController extends Controller
{
    public function index()
    {
        $students = Student::with('user')->paginate(10);
        return view('admin.students.index', compact('students'));
    }

    public function create()
    {
        return view('admin.students.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'registration_number' => 'required|string|max:255|unique:students',
            'department' => 'required|string|max:255',
            'level' => 'required|string|max:255',
            'guardian_name' => 'required|string|max:255',
            'guardian_email' => 'required|string|email|max:255',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = User::create([
            'name' => $validated['full_name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'student',
        ]);

        Student::create([
            'user_id' => $user->id,
            'full_name' => $validated['full_name'],
            'registration_number' => $validated['registration_number'],
            'department' => $validated['department'],
            'level' => $validated['level'],
            'guardian_name' => $validated['guardian_name'],
            'guardian_email' => $validated['guardian_email'],
        ]);

        return redirect()->route('students.index')->with('success', 'Student created successfully.');
    }

    public function show(Student $student)
    {
        return view('admin.students.show', compact('student'));
    }

    public function edit(Student $student)
    {
        return view('admin.students.edit', compact('student'));
    }

    public function update(Request $request, Student $student)
    {
        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($student->user_id)],
            'registration_number' => ['required', 'string', 'max:255', Rule::unique('students')->ignore($student->id)],
            'department' => 'required|string|max:255',
            'level' => 'required|string|max:255',
            'guardian_name' => 'required|string|max:255',
            'guardian_email' => 'required|string|email|max:255',
        ]);

        $student->user->update([
            'name' => $validated['full_name'],
            'email' => $validated['email'],
        ]);

        if ($request->filled('password')) {
            $request->validate(['password' => 'string|min:8|confirmed']);
            $student->user->update(['password' => Hash::make($request->password)]);
        }

        $student->update([
            'full_name' => $validated['full_name'],
            'registration_number' => $validated['registration_number'],
            'department' => $validated['department'],
            'level' => $validated['level'],
            'guardian_name' => $validated['guardian_name'],
            'guardian_email' => $validated['guardian_email'],
        ]);

        return redirect()->route('students.index')->with('success', 'Student updated successfully.');
    }

    public function destroy(Student $student)
    {
        $student->user->delete();
        return redirect()->route('students.index')->with('success', 'Student deleted successfully.');
    }
}
