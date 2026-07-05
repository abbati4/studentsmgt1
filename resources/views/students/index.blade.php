@extends('layouts.app')

@section('title', 'Students')

@section('breadcrumb')
<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
        <li class="breadcrumb-item active">Students</li>
    </ol>
</nav>
@endsection

@section('content')
<div class="row mb-3">
    <div class="col">
        <h1>Students</h1>
    </div>
    <div class="col text-end">
        <a href="{{ route('students.create') }}" class="btn btn-primary"><i class="bi bi-plus-circle"></i> Add Student</a>
        <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#importModal"><i class="bi bi-upload"></i> Import</button>
        <div class="btn-group">
            <button type="button" class="btn btn-info dropdown-toggle" data-bs-toggle="dropdown">Export</button>
            <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="{{ route('students.export', ['format' => 'excel']) }}">Excel</a></li>
                <li><a class="dropdown-item" href="{{ route('students.export', ['format' => 'csv']) }}">CSV</a></li>
                <li><a class="dropdown-item" href="{{ route('students.export', ['format' => 'pdf']) }}">PDF</a></li>
            </ul>
        </div>
        <button class="btn btn-danger" id="bulkDelete"><i class="bi bi-trash"></i> Bulk Delete</button>
    </div>
</div>

<!-- Filters -->
<div class="card mb-3">
    <div class="card-body">
        <form id="filterForm" class="row g-3">
            <div class="col-md-2">
                <select name="faculty_id" class="form-select filter-select">
                    <option value="">All Faculties</option>
                    @foreach($faculties as $faculty)
                        <option value="{{ $faculty->id }}">{{ $faculty->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <select name="department_id" class="form-select filter-select">
                    <option value="">All Departments</option>
                </select>
            </div>
            <div class="col-md-2">
                <select name="programme_id" class="form-select filter-select">
                    <option value="">All Programmes</option>
                </select>
            </div>
            <div class="col-md-2">
                <select name="level" class="form-select filter-select">
                    <option value="">All Levels</option>
                    <option value="100">100</option>
                    <option value="200">200</option>
                    <option value="300">300</option>
                    <option value="400">400</option>
                    <option value="500">500</option>
                </select>
            </div>
            <div class="col-md-2">
                <select name="gender" class="form-select filter-select">
                    <option value="">All Genders</option>
                    <option value="Male">Male</option>
                    <option value="Female">Female</option>
                </select>
            </div>
            <div class="col-md-2">
                <select name="student_status" class="form-select filter-select">
                    <option value="">All Status</option>
                    <option value="Active">Active</option>
                    <option value="Inactive">Inactive</option>
                    <option value="Graduated">Graduated</option>
                    <option value="Suspended">Suspended</option>
                    <option value="Withdrawn">Withdrawn</option>
                </select>
            </div>
            <div class="col-12">
                <button type="button" id="applyFilters" class="btn btn-primary">Apply Filters</button>
                <button type="button" id="resetFilters" class="btn btn-secondary">Reset</button>
            </div>
        </form>
    </div>
</div>

<!-- Table -->
<table id="studentsTable" class="table table-striped table-hover">
    <thead>
        <tr>
            <th><input type="checkbox" id="selectAll"></th>
            <th>Passport</th>
            <th>Matric</th>
            <th>Name</th>
            <th>Faculty</th>
            <th>Dept</th>
            <th>Programme</th>
            <th>Level</th>
            <th>Gender</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
    </thead>
</table>

<!-- Import Modal -->
<div class="modal fade" id="importModal" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Import Students</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p><a href="{{ route('students.template') }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-download"></i> Download Template</a></p>
                <form id="importForm" enctype="multipart/form-data">
                    @csrf
                    <input type="file" name="file" class="form-control" accept=".xlsx,.xls,.csv" required>
                    <button type="submit" class="btn btn-primary mt-2">Upload & Preview</button>
                </form>
                <div id="previewContainer" style="display:none; margin-top:20px;">
                    <h6>Preview</h6>
                    <div class="table-responsive">
                        <table class="table table-bordered" id="previewTable">
                            <thead><tr></tr></thead>
                            <tbody></tbody>
                        </table>
                    </div>
                    <div id="importErrors" class="text-danger"></div>
                    <form id="importStoreForm" method="POST" action="{{ route('students.import.store') }}">
                        @csrf
                        <input type="hidden" name="data" id="importData">
                        <button type="submit" class="btn btn-success">Confirm Import</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // Load departments and programmes dynamically for filters
    $('select[name="faculty_id"]').change(function() {
        let facultyId = $(this).val();
        let deptSelect = $('select[name="department_id"]');
        deptSelect.html('<option value="">Loading...</option>');
        if (facultyId) {
            $.ajax({
                url: '/api/departments-by-faculty/' + facultyId,
                success: function(data) {
                    deptSelect.html('<option value="">All Departments</option>');
                    data.forEach(function(dept) {
                        deptSelect.append('<option value="'+dept.id+'">'+dept.name+'</option>');
                    });
                }
            });
        } else {
            deptSelect.html('<option value="">All Departments</option>');
        }
    });

    $('select[name="department_id"]').change(function() {
        let deptId = $(this).val();
        let progSelect = $('select[name="programme_id"]');
        progSelect.html('<option value="">Loading...</option>');
        if (deptId) {
            $.ajax({
                url: '/api/programmes-by-department/' + deptId,
                success: function(data) {
                    progSelect.html('<option value="">All Programmes</option>');
                    data.forEach(function(prog) {
                        progSelect.append('<option value="'+prog.id+'">'+prog.name+'</option>');
                    });
                }
            });
        } else {
            progSelect.html('<option value="">All Programmes</option>');
        }
    });

    // DataTable
    let table = $('#studentsTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: '{{ route("students.index") }}',
            data: function(d) {
                d.faculty_id = $('select[name="faculty_id"]').val();
                d.department_id = $('select[name="department_id"]').val();
                d.programme_id = $('select[name="programme_id"]').val();
                d.level = $('select[name="level"]').val();
                d.gender = $('select[name="gender"]').val();
                d.student_status = $('select[name="student_status"]').val();
            }
        },
        columns: [
            { data: 'checkbox', orderable: false, searchable: false },
            { data: 'passport', orderable: false, searchable: false },
            { data: 'matric_number' },
            { data: 'full_name' },
            { data: 'faculty_name' },
            { data: 'department_name' },
            { data: 'programme_name' },
            { data: 'level' },
            { data: 'gender' },
            { data: 'student_status' },
            { data: 'actions', orderable: false, searchable: false }
        ],
        order: [[2, 'asc']]
    });

    $('#applyFilters').click(function() { table.draw(); });
    $('#resetFilters').click(function() {
        $('#filterForm')[0].reset();
        $('select[name="department_id"]').html('<option value="">All Departments</option>');
        $('select[name="programme_id"]').html('<option value="">All Programmes</option>');
        table.draw();
    });

    // Select All
    $('#selectAll').on('change', function() {
        $('.student-checkbox').prop('checked', this.checked);
    });

    // Bulk Delete - using event delegation
    $(document).on('click', '#bulkDelete', function() {
        let ids = [];
        $('.student-checkbox:checked').each(function() {
            ids.push($(this).val());
        });
        if (ids.length === 0) {
            alert('Please select at least one student.');
            return;
        }
        if (confirm('Delete selected students?')) {
            $.ajax({
                url: '{{ route("students.bulk-delete") }}',
                method: 'DELETE',
                data: { ids: ids },
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                success: function(response) {
                    if (response.success) {
                        alert(response.message);
                        table.draw();
                    } else {
                        alert(response.message || 'Error deleting students.');
                    }
                },
                error: function(xhr) {
                    alert('An error occurred. Please try again.');
                }
            });
        }
    });

    // Import preview (unchanged)
    $('#importForm').on('submit', function(e) {
        e.preventDefault();
        let formData = new FormData(this);
        $.ajax({
            url: '{{ route("students.import.preview") }}',
            method: 'POST',
            data: formData,
            contentType: false,
            processData: false,
            success: function(res) {
                $('#previewContainer').show();
                let thead = $('#previewTable thead tr');
                thead.empty();
                if (res.data.length > 0) {
                    let headers = Object.keys(res.data[0]);
                    headers.forEach(function(h) {
                        thead.append('<th>'+h.replace(/_/g,' ').toUpperCase()+'</th>');
                    });
                    let tbody = $('#previewTable tbody');
                    tbody.empty();
                    res.data.forEach(function(row) {
                        let tr = '<tr>';
                        headers.forEach(function(h) {
                            tr += '<td>'+ (row[h] ?? '') +'</td>';
                        });
                        tr += '</tr>';
                        tbody.append(tr);
                    });
                    $('#importData').val(JSON.stringify(res.data));
                }
                if (res.errors && res.errors.length) {
                    let errorHtml = '<ul>';
                    res.errors.forEach(function(err) {
                        errorHtml += '<li>'+err+'</li>';
                    });
                    errorHtml += '</ul>';
                    $('#importErrors').html(errorHtml);
                } else {
                    $('#importErrors').html('');
                }
            },
            error: function(xhr) {
                alert('Error uploading file.');
            }
        });
    });
});
</script>
@endpush