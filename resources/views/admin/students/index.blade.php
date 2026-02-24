@extends('layouts.admin')

@section('content')
<div class="row mb-4 align-items-center">
    <div class="col-md-8">
        <h2 class="fw-bold mb-1">Manage Students</h2>
        <p class="text-muted mb-0">View, edit, or remove student records.</p>
    </div>
    <div class="col-md-4 text-end">
        <a href="{{ route('students.create') }}" class="btn btn-primary">Add New Student</a>
    </div>
</div>

@if (session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="card shadow-sm">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Reg. No</th>
                        <th>Name</th>
                        <th>Level</th>
                        <th>Department</th>
                        <th>Email</th>
                        <th>CGPA</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($students as $student)
                    <tr>
                        <td>{{ $student->registration_number }}</td>
                        <td>{{ $student->full_name }}</td>
                        <td>{{ $student->level }}</td>
                        <td>{{ $student->department }}</td>
                        <td>{{ $student->user->email }}</td>
                        <td>
                            <strong>{{ number_format($student->cgpa, 2) }}</strong>
                            @if ($student->scholarship_eligible)
                            <span class="badge bg-success ms-1">Scholarship</span>
                            @endif
                        </td>
                        <td>
                            <div class="d-flex gap-1 flex-wrap">
                                <a href="{{ route('students.show', $student) }}" class="btn btn-sm btn-info text-white">View</a>
                                <a href="{{ route('students.edit', $student) }}" class="btn btn-sm btn-warning text-white">Edit</a>
                                <form action="{{ route('students.destroy', $student) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this student?');">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger" type="submit">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">No students found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $students->links() }}
        </div>
    </div>
</div>
@endsection