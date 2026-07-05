@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="row">
    <div class="col-md-3 mb-3">
        <div class="card card-dashboard text-white bg-primary">
            <div class="card-body">
                <h5 class="card-title">Faculties</h5>
                <h2 class="display-6">{{ $totalFaculties }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card card-dashboard text-white bg-success">
            <div class="card-body">
                <h5 class="card-title">Departments</h5>
                <h2 class="display-6">{{ $totalDepartments }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card card-dashboard text-white bg-info">
            <div class="card-body">
                <h5 class="card-title">Programmes</h5>
                <h2 class="display-6">{{ $totalProgrammes }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card card-dashboard text-white bg-warning">
            <div class="card-body">
                <h5 class="card-title">Total Students</h5>
                <h2 class="display-6">{{ $totalStudents }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card card-dashboard text-white bg-secondary">
            <div class="card-body">
                <h5 class="card-title">Active Students</h5>
                <h2 class="display-6">{{ $activeStudents }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card card-dashboard text-white bg-danger">
            <div class="card-body">
                <h5 class="card-title">Male</h5>
                <h2 class="display-6">{{ $maleStudents }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card card-dashboard text-white bg-purple" style="background:#6f42c1;">
            <div class="card-body">
                <h5 class="card-title">Female</h5>
                <h2 class="display-6">{{ $femaleStudents }}</h2>
            </div>
        </div>
    </div>
</div>

<!-- Charts -->
<div class="row mt-4">
    <div class="col-md-6 mb-3">
        <div class="card">
            <div class="card-header">Students per Faculty</div>
            <div class="card-body">
                <canvas id="facultyChart" height="200"></canvas>
            </div>
        </div>
    </div>
    <div class="col-md-6 mb-3">
        <div class="card">
            <div class="card-header">Gender Distribution</div>
            <div class="card-body">
                <canvas id="genderChart" height="200"></canvas>
            </div>
        </div>
    </div>
    <div class="col-md-6 mb-3">
        <div class="card">
            <div class="card-header">Admission Trend</div>
            <div class="card-body">
                <canvas id="admissionChart" height="200"></canvas>
            </div>
        </div>
    </div>
    <div class="col-md-6 mb-3">
        <div class="card">
            <div class="card-header">Recently Added Students</div>
            <div class="card-body">
                <ul class="list-group">
                    @foreach($recentStudents as $student)
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <span>{{ $student->full_name }} ({{ $student->matric_number }})</span>
                            <span class="badge bg-primary rounded-pill">{{ $student->programme->name ?? '' }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Faculty chart
    const facultyCtx = document.getElementById('facultyChart').getContext('2d');
    new Chart(facultyCtx, {
        type: 'bar',
        data: {
            labels: {!! json_encode($studentsPerFaculty->keys()) !!},
            datasets: [{
                label: 'Students',
                data: {!! json_encode($studentsPerFaculty->values()) !!},
                backgroundColor: 'rgba(54, 162, 235, 0.5)',
                borderColor: 'rgba(54, 162, 235, 1)',
                borderWidth: 1
            }]
        },
        options: { responsive: true, maintainAspectRatio: false }
    });

    // Gender chart
    const genderCtx = document.getElementById('genderChart').getContext('2d');
    new Chart(genderCtx, {
        type: 'pie',
        data: {
            labels: {!! json_encode($genderDistribution->keys()) !!},
            datasets: [{
                data: {!! json_encode($genderDistribution->values()) !!},
                backgroundColor: ['#007bff', '#dc3545', '#ffc107']
            }]
        },
        options: { responsive: true, maintainAspectRatio: false }
    });

    // Admission trend
    const admissionCtx = document.getElementById('admissionChart').getContext('2d');
    new Chart(admissionCtx, {
        type: 'line',
        data: {
            labels: {!! json_encode($admissionTrend->keys()) !!},
            datasets: [{
                label: 'Admissions',
                data: {!! json_encode($admissionTrend->values()) !!},
                fill: false,
                borderColor: 'rgba(75, 192, 192, 1)',
                tension: 0.1
            }]
        },
        options: { responsive: true, maintainAspectRatio: false }
    });
});
</script>
@endpush