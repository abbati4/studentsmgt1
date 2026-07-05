@extends('layouts.app')

@section('title', 'Student Profile')

@section('breadcrumb')
<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('students.index') }}">Students</a></li>
        <li class="breadcrumb-item active">{{ $student->full_name }}</li>
    </ol>
</nav>
@endsection

@section('content')
<div class="card">
    <div class="card-body">
        <div class="row">
            <div class="col-md-3 text-center">
                <img src="{{ $student->passport_url }}" alt="Passport" class="profile-passport img-thumbnail mb-3">
                <h4>{{ $student->full_name }}</h4>
                <p class="text-muted">{{ $student->matric_number }}</p>
                <div class="d-grid gap-2">
                    <a href="{{ route('students.edit', $student) }}" class="btn btn-primary"><i class="bi bi-pencil"></i> Edit</a>
                    <a href="{{ route('students.print', $student) }}" class="btn btn-info" target="_blank"><i class="bi bi-printer"></i> Print</a>
                    <form method="POST" action="{{ route('students.destroy', $student) }}" onsubmit="return confirm('Delete this student?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-danger w-100"><i class="bi bi-trash"></i> Delete</button>
                    </form>
                </div>
            </div>
            <div class="col-md-9">
                <ul class="nav nav-tabs" id="profileTab" role="tablist">
                    <li class="nav-item"><a class="nav-link active" data-bs-toggle="tab" href="#personal">Personal</a></li>
                    <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#contact">Contact</a></li>
                    <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#academic">Academic</a></li>
                    <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#parent">Parent/Guardian</a></li>
                </ul>
                <div class="tab-content mt-3">
                    <div class="tab-pane fade show active" id="personal">
                        <table class="table table-borderless">
                            <tr><th>Matric Number</th><td>{{ $student->matric_number }}</td></tr>
                            <tr><th>Registration Number</th><td>{{ $student->registration_number }}</td></tr>
                            <tr><th>Surname</th><td>{{ $student->surname }}</td></tr>
                            <tr><th>First Name</th><td>{{ $student->first_name }}</td></tr>
                            <tr><th>Other Name</th><td>{{ $student->other_name ?? 'N/A' }}</td></tr>
                            <tr><th>Gender</th><td>{{ $student->gender }}</td></tr>
                            <tr><th>Date of Birth</th><td>{{ $student->date_of_birth->format('d M Y') }}</td></tr>
                            <tr><th>State of Origin</th><td>{{ $student->state_of_origin }}</td></tr>
                            <tr><th>Local Government</th><td>{{ $student->local_government }}</td></tr>
                            <tr><th>Nationality</th><td>{{ $student->nationality }}</td></tr>
                            <tr><th>Religion</th><td>{{ $student->religion ?? 'N/A' }}</td></tr>
                            <tr><th>Marital Status</th><td>{{ $student->marital_status ?? 'N/A' }}</td></tr>
                            <tr><th>Blood Group</th><td>{{ $student->blood_group ?? 'N/A' }}</td></tr>
                            <tr><th>Genotype</th><td>{{ $student->genotype ?? 'N/A' }}</td></tr>
                        </table>
                    </div>
                    <div class="tab-pane fade" id="contact">
                        <table class="table table-borderless">
                            <tr><th>Email</th><td>{{ $student->email }}</td></tr>
                            <tr><th>Phone</th><td>{{ $student->phone }}</td></tr>
                            <tr><th>Residential Address</th><td>{{ $student->residential_address }}</td></tr>
                            <tr><th>Emergency Contact</th><td>{{ $student->emergency_contact }}</td></tr>
                        </table>
                    </div>
                    <div class="tab-pane fade" id="academic">
                        <table class="table table-borderless">
                            <tr><th>Programme</th><td>{{ $student->programme->name ?? '' }}</td></tr>
                            <tr><th>Faculty</th><td>{{ $student->faculty->name ?? '' }}</td></tr>
                            <tr><th>Department</th><td>{{ $student->department->name ?? '' }}</td></tr>
                            <tr><th>Admission Year</th><td>{{ $student->admission_year }}</td></tr>
                            <tr><th>Entry Mode</th><td>{{ $student->entry_mode }}</td></tr>
                            <tr><th>Level</th><td>{{ $student->level }}</td></tr>
                            <tr><th>Semester</th><td>{{ $student->semester }}</td></tr>
                            <tr><th>Academic Session</th><td>{{ $student->academic_session }}</td></tr>
                            <tr><th>Status</th><td><span class="badge bg-{{ $student->student_status == 'Active' ? 'success' : 'warning' }}">{{ $student->student_status }}</span></td></tr>
                        </table>
                    </div>
                    <div class="tab-pane fade" id="parent">
                        <table class="table table-borderless">
                            <tr><th>Parent/Guardian Name</th><td>{{ $student->parent_guardian_name }}</td></tr>
                            <tr><th>Phone</th><td>{{ $student->parent_guardian_phone }}</td></tr>
                            <tr><th>Email</th><td>{{ $student->parent_guardian_email ?? 'N/A' }}</td></tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection