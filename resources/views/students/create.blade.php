@extends('layouts.app')

@section('title', 'Add Student')

@section('breadcrumb')
<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('students.index') }}">Students</a></li>
        <li class="breadcrumb-item active">Add</li>
    </ol>
</nav>
@endsection

@section('content')
<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ route('students.store') }}" enctype="multipart/form-data">
            @csrf
            <div class="row">
                <div class="col-md-6">
                    <h5>Personal Information</h5>
                    <div class="mb-3">
                        <label>Matric Number <span class="text-danger">*</span></label>
                        <input type="text" name="matric_number" class="form-control @error('matric_number') is-invalid @enderror" value="{{ old('matric_number') }}" required>
                        @error('matric_number')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label>Registration Number <span class="text-danger">*</span></label>
                        <input type="text" name="registration_number" class="form-control @error('registration_number') is-invalid @enderror" value="{{ old('registration_number') }}" required>
                        @error('registration_number')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="row">
                        <div class="col-md-4">
                            <label>Surname <span class="text-danger">*</span></label>
                            <input type="text" name="surname" class="form-control @error('surname') is-invalid @enderror" value="{{ old('surname') }}" required>
                            @error('surname')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label>First Name <span class="text-danger">*</span></label>
                            <input type="text" name="first_name" class="form-control @error('first_name') is-invalid @enderror" value="{{ old('first_name') }}" required>
                            @error('first_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label>Other Name</label>
                            <input type="text" name="other_name" class="form-control" value="{{ old('other_name') }}">
                        </div>
                    </div>
                    <div class="row mt-2">
                        <div class="col-md-6">
                            <label>Gender <span class="text-danger">*</span></label>
                            <select name="gender" class="form-select @error('gender') is-invalid @enderror" required>
                                <option value="">Select</option>
                                <option value="Male" {{ old('gender')=='Male'?'selected':'' }}>Male</option>
                                <option value="Female" {{ old('gender')=='Female'?'selected':'' }}>Female</option>
                                <option value="Other" {{ old('gender')=='Other'?'selected':'' }}>Other</option>
                            </select>
                            @error('gender')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label>Date of Birth <span class="text-danger">*</span></label>
                            <input type="date" name="date_of_birth" class="form-control @error('date_of_birth') is-invalid @enderror" value="{{ old('date_of_birth') }}" required>
                            @error('date_of_birth')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <!-- Continue with other fields: state, LGA, nationality, religion, marital, blood, genotype, passport -->
                    <div class="row mt-2">
                        <div class="col-md-6">
                            <label>State of Origin <span class="text-danger">*</span></label>
                            <input type="text" name="state_of_origin" class="form-control @error('state_of_origin') is-invalid @enderror" value="{{ old('state_of_origin') }}" required>
                            @error('state_of_origin')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label>Local Government <span class="text-danger">*</span></label>
                            <input type="text" name="local_government" class="form-control @error('local_government') is-invalid @enderror" value="{{ old('local_government') }}" required>
                            @error('local_government')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="row mt-2">
                        <div class="col-md-6">
                            <label>Nationality <span class="text-danger">*</span></label>
                            <input type="text" name="nationality" class="form-control @error('nationality') is-invalid @enderror" value="{{ old('nationality') }}" required>
                            @error('nationality')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label>Passport</label>
                            <input type="file" name="passport" class="form-control @error('passport') is-invalid @enderror" accept="image/*">
                            @error('passport')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <!-- Add more fields as per spec -->
                </div>
                <div class="col-md-6">
                    <h5>Academic Information</h5>
                    <div class="mb-3">
                        <label>Programme <span class="text-danger">*</span></label>
                        <select name="programme_id" id="programme_id" class="form-select @error('programme_id') is-invalid @enderror" required>
                            <option value="">Select Programme</option>
                            @foreach($programmes as $prog)
                                <option value="{{ $prog->id }}" {{ old('programme_id')==$prog->id?'selected':'' }}>{{ $prog->name }}</option>
                            @endforeach
                        </select>
                        @error('programme_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <label>Faculty (auto)</label>
                            <input type="text" id="faculty_name" class="form-control" readonly>
                            <input type="hidden" name="faculty_id" id="faculty_id">
                        </div>
                        <div class="col-md-6">
                            <label>Department (auto)</label>
                            <input type="text" id="department_name" class="form-control" readonly>
                            <input type="hidden" name="department_id" id="department_id">
                        </div>
                    </div>
                    <div class="row mt-2">
                        <div class="col-md-6">
                            <label>Admission Year <span class="text-danger">*</span></label>
                            <input type="number" name="admission_year" class="form-control @error('admission_year') is-invalid @enderror" value="{{ old('admission_year', date('Y')) }}" required>
                            @error('admission_year')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label>Entry Mode <span class="text-danger">*</span></label>
                            <select name="entry_mode" class="form-select @error('entry_mode') is-invalid @enderror" required>
                                <option value="">Select</option>
                                <option value="UTME" {{ old('entry_mode')=='UTME'?'selected':'' }}>UTME</option>
                                <option value="Direct Entry" {{ old('entry_mode')=='Direct Entry'?'selected':'' }}>Direct Entry</option>
                                <option value="Transfer" {{ old('entry_mode')=='Transfer'?'selected':'' }}>Transfer</option>
                            </select>
                            @error('entry_mode')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="row mt-2">
                        <div class="col-md-4">
                            <label>Level <span class="text-danger">*</span></label>
                            <input type="text" name="level" class="form-control @error('level') is-invalid @enderror" value="{{ old('level') }}" required>
                            @error('level')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label>Semester <span class="text-danger">*</span></label>
                            <select name="semester" class="form-select @error('semester') is-invalid @enderror" required>
                                <option value="">Select</option>
                                <option value="First" {{ old('semester')=='First'?'selected':'' }}>First</option>
                                <option value="Second" {{ old('semester')=='Second'?'selected':'' }}>Second</option>
                            </select>
                            @error('semester')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label>Academic Session <span class="text-danger">*</span></label>
                            <input type="text" name="academic_session" class="form-control @error('academic_session') is-invalid @enderror" value="{{ old('academic_session') }}" placeholder="e.g. 2024/2025" required>
                            @error('academic_session')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="mt-3">
                        <label>Student Status <span class="text-danger">*</span></label>
                        <select name="student_status" class="form-select @error('student_status') is-invalid @enderror" required>
                            <option value="Active" {{ old('student_status')=='Active'?'selected':'' }}>Active</option>
                            <option value="Inactive" {{ old('student_status')=='Inactive'?'selected':'' }}>Inactive</option>
                            <option value="Graduated" {{ old('student_status')=='Graduated'?'selected':'' }}>Graduated</option>
                            <option value="Suspended" {{ old('student_status')=='Suspended'?'selected':'' }}>Suspended</option>
                            <option value="Withdrawn" {{ old('student_status')=='Withdrawn'?'selected':'' }}>Withdrawn</option>
                        </select>
                        @error('student_status')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <!-- Contact and Parent fields -->
                    <h5 class="mt-4">Contact Information</h5>
                    <div class="mb-3">
                        <label>Email <span class="text-danger">*</span></label>
                        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" required>
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label>Phone <span class="text-danger">*</span></label>
                        <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone') }}" required>
                        @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label>Residential Address <span class="text-danger">*</span></label>
                        <textarea name="residential_address" class="form-control @error('residential_address') is-invalid @enderror" rows="2" required>{{ old('residential_address') }}</textarea>
                        @error('residential_address')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="row">
                        <div class="col-md-4">
                            <label>Parent/Guardian Name <span class="text-danger">*</span></label>
                            <input type="text" name="parent_guardian_name" class="form-control @error('parent_guardian_name') is-invalid @enderror" value="{{ old('parent_guardian_name') }}" required>
                            @error('parent_guardian_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label>Parent/Guardian Phone <span class="text-danger">*</span></label>
                            <input type="text" name="parent_guardian_phone" class="form-control @error('parent_guardian_phone') is-invalid @enderror" value="{{ old('parent_guardian_phone') }}" required>
                            @error('parent_guardian_phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label>Parent/Guardian Email</label>
                            <input type="email" name="parent_guardian_email" class="form-control @error('parent_guardian_email') is-invalid @enderror" value="{{ old('parent_guardian_email') }}">
                            @error('parent_guardian_email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="mb-3 mt-2">
                        <label>Emergency Contact <span class="text-danger">*</span></label>
                        <input type="text" name="emergency_contact" class="form-control @error('emergency_contact') is-invalid @enderror" value="{{ old('emergency_contact') }}" required>
                        @error('emergency_contact')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>
            <div class="text-center mt-4">
                <button type="submit" class="btn btn-primary">Save Student</button>
                <a href="{{ route('students.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    $('#programme_id').change(function() {
        let programmeId = $(this).val();
        if (programmeId) {
            $.ajax({
                url: '/api/programme-details/' + programmeId,
                success: function(data) {
                    $('#faculty_name').val(data.faculty.name);
                    $('#faculty_id').val(data.faculty.id);
                    $('#department_name').val(data.department.name);
                    $('#department_id').val(data.department.id);
                }
            });
        } else {
            $('#faculty_name').val('');
            $('#faculty_id').val('');
            $('#department_name').val('');
            $('#department_id').val('');
        }
    });
});
</script>
@endpush