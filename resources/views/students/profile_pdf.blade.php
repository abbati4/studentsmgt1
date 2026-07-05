<!DOCTYPE html>
<html>
<head>
    <title>Student Profile</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; padding: 20px; }
        .header { text-align: center; border-bottom: 2px solid #333; padding-bottom: 10px; }
        .passport { width: 120px; height: 120px; border-radius: 50%; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 8px; border: 1px solid #ddd; }
        th { background: #f2f2f2; }
        .section-title { background: #e9ecef; font-weight: bold; }
    </style>
</head>
<body>
    <div class="header">
        <h2>Student Profile</h2>
        <p>{{ $student->full_name }} ({{ $student->matric_number }})</p>
    </div>
    <div style="text-align:center; margin:10px 0;">
        <img src="{{ public_path('storage/'.$student->passport) }}" alt="Passport" class="passport" onerror="this.style.display='none'">
    </div>
    <table>
        <tr><td colspan="2" class="section-title">Personal Information</td></tr>
        <tr><th>Matric Number</th><td>{{ $student->matric_number }}</td></tr>
        <tr><th>Registration Number</th><td>{{ $student->registration_number }}</td></tr>
        <tr><th>Full Name</th><td>{{ $student->full_name }}</td></tr>
        <tr><th>Gender</th><td>{{ $student->gender }}</td></tr>
        <tr><th>Date of Birth</th><td>{{ $student->date_of_birth->format('d M Y') }}</td></tr>
        <tr><th>State of Origin</th><td>{{ $student->state_of_origin }}</td></tr>
        <tr><th>Local Government</th><td>{{ $student->local_government }}</td></tr>
        <tr><th>Nationality</th><td>{{ $student->nationality }}</td></tr>
        <tr><th>Blood Group</th><td>{{ $student->blood_group ?? 'N/A' }}</td></tr>
        <tr><th>Genotype</th><td>{{ $student->genotype ?? 'N/A' }}</td></tr>
        <tr><td colspan="2" class="section-title">Contact Information</td></tr>
        <tr><th>Email</th><td>{{ $student->email }}</td></tr>
        <tr><th>Phone</th><td>{{ $student->phone }}</td></tr>
        <tr><th>Residential Address</th><td>{{ $student->residential_address }}</td></tr>
        <tr><th>Emergency Contact</th><td>{{ $student->emergency_contact }}</td></tr>
        <tr><td colspan="2" class="section-title">Academic Information</td></tr>
        <tr><th>Programme</th><td>{{ $student->programme->name ?? '' }}</td></tr>
        <tr><th>Faculty</th><td>{{ $student->faculty->name ?? '' }}</td></tr>
        <tr><th>Department</th><td>{{ $student->department->name ?? '' }}</td></tr>
        <tr><th>Admission Year</th><td>{{ $student->admission_year }}</td></tr>
        <tr><th>Entry Mode</th><td>{{ $student->entry_mode }}</td></tr>
        <tr><th>Level</th><td>{{ $student->level }}</td></tr>
        <tr><th>Semester</th><td>{{ $student->semester }}</td></tr>
        <tr><th>Academic Session</th><td>{{ $student->academic_session }}</td></tr>
        <tr><th>Status</th><td>{{ $student->student_status }}</td></tr>
        <tr><td colspan="2" class="section-title">Parent/Guardian</td></tr>
        <tr><th>Name</th><td>{{ $student->parent_guardian_name }}</td></tr>
        <tr><th>Phone</th><td>{{ $student->parent_guardian_phone }}</td></tr>
        <tr><th>Email</th><td>{{ $student->parent_guardian_email ?? 'N/A' }}</td></tr>
    </table>
</body>
</html>