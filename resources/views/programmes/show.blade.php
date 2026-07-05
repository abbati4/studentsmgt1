@extends('layouts.app')

@section('title', 'Programme Details')

@section('breadcrumb')
<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('programmes.index') }}">Programmes</a></li>
        <li class="breadcrumb-item active">{{ $programme->name }}</li>
    </ol>
</nav>
@endsection

@section('content')
<div class="card">
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <h5>Programme Information</h5>
                <table class="table table-borderless">
                    <tr><th>Name</th><td>{{ $programme->name }}</td></tr>
                    <tr><th>Code</th><td>{{ $programme->code }}</td></tr>
                    <tr><th>Department</th><td>{{ $programme->department->name ?? '' }}</td></tr>
                    <tr><th>Faculty</th><td>{{ $programme->department->faculty->name ?? '' }}</td></tr>
                    <tr><th>Duration</th><td>{{ $programme->duration }} year(s)</td></tr>
                    <tr><th>Degree Type</th><td>{{ $programme->degree_type }}</td></tr>
                    <tr><th>Status</th><td><span class="badge bg-{{ $programme->is_active ? 'success' : 'danger' }}">{{ $programme->is_active ? 'Active' : 'Inactive' }}</span></td></tr>
                    <tr><th>Created</th><td>{{ $programme->created_at->format('d M Y H:i') }}</td></tr>
                </table>
            </div>
            <div class="col-md-6">
                <h5>Students enrolled in this Programme</h5>
                @if($programme->students->count())
                    <ul class="list-group">
                        @foreach($programme->students->take(10) as $student)
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                {{ $student->full_name }}
                                <span class="badge bg-secondary rounded-pill">{{ $student->matric_number }}</span>
                            </li>
                        @endforeach
                        @if($programme->students->count() > 10)
                            <li class="list-group-item text-muted">... and {{ $programme->students->count() - 10 }} more</li>
                        @endif
                    </ul>
                @else
                    <p class="text-muted">No students yet.</p>
                @endif
            </div>
        </div>
        <div class="mt-3">
            <a href="{{ route('programmes.edit', $programme) }}" class="btn btn-primary"><i class="bi bi-pencil"></i> Edit</a>
            <a href="{{ route('programmes.index') }}" class="btn btn-secondary">Back</a>
        </div>
    </div>
</div>
@endsection