@extends('layouts.admin')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <h2 class="fw-bold mb-1">Dashboard Overview</h2>
        <p class="text-muted">Welcome back! Here's what's happening today.</p>
    </div>
</div>

<div class="row">
    <!-- Stat Cards -->
    <div class="col-lg-4 col-md-6 mb-4">
        <div class="card stat-card bg-gradient-primary h-100">
            <div class="card-body">
                <div class="inner">
                    <h3>{{ $totalStudents }}</h3>
                    <p>Total Students</p>
                </div>
                <div class="icon">
                    <i class="bi bi-people-fill"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4 col-md-6 mb-4">
        <div class="card stat-card bg-gradient-success h-100">
            <div class="card-body">
                <div class="inner">
                    <h3>{{ $totalCourses }}</h3>
                    <p>Total Courses</p>
                </div>
                <div class="icon">
                    <i class="bi bi-book-half"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4 col-md-12 mb-4">
        <div class="card stat-card bg-gradient-warning h-100">
            <div class="card-body">
                <div class="inner">
                    <h3>{{ $eligibleStudents }}</h3>
                    <p>Scholarship Eligible</p>
                </div>
                <div class="icon">
                    <i class="bi bi-award-fill"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row mt-2">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Student GPA Distribution</h5>
            </div>
            <div class="card-body">
                <canvas id="gpaChart" height="100"></canvas>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('gpaChart').getContext('2d');
        const labels = {
            !!json_encode(array_keys($gpaData)) !!
        };
        const data = {
            !!json_encode(array_values($gpaData)) !!
        };

        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Number of Students',
                    data: data,
                    backgroundColor: [
                        'rgba(40, 167, 69, 0.7)',
                        'rgba(23, 162, 184, 0.7)',
                        'rgba(255, 193, 7, 0.7)',
                        'rgba(253, 126, 20, 0.7)',
                        'rgba(220, 53, 69, 0.7)'
                    ],
                    borderColor: [
                        'rgba(40, 167, 69, 1)',
                        'rgba(23, 162, 184, 1)',
                        'rgba(255, 193, 7, 1)',
                        'rgba(253, 126, 20, 1)',
                        'rgba(220, 53, 69, 1)'
                    ],
                    borderWidth: 1,
                    borderRadius: 4
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1
                        }
                    }
                },
                plugins: {
                    legend: {
                        display: false
                    }
                }
            }
        });
    });
</script>
@endpush
@endsection