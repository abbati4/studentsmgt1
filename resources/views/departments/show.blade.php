@extends('layouts.app')

@section('title', 'Department Details')

@section('breadcrumb')
<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('departments.index') }}">Departments</a></li>
        <li class="breadcrumb-item active">{{ $department->name }}</li>
    </ol>
</nav>
@endsection

@section('content')
<div class="card">
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <h5>Department Information</h5>
                <table class="table table-borderless">
                    <tr><th>Name</th><td>{{ $department->name }}</td></tr>
                    <tr><th>Code</th><td>{{ $department->code }}</td></tr>
                    <tr><th>Faculty</th><td>{{ $department->faculty->name ?? '' }}</td></tr>
                    <tr><th>Description</th><td>{{ $department->description ?? 'N/A' }}</td></tr>
                    <tr><th>Status</th><td><span class="badge bg-{{ $department->is_active ? 'success' : 'danger' }}">{{ $department->is_active ? 'Active' : 'Inactive' }}</span></td></tr>
                    <tr><th>Created</th><td>{{ $department->created_at->format('d M Y H:i') }}</td></tr>
                </table>
            </div>
            <div class="col-md-6">
                <h5>Programmes under this Department</h5>
                @if($department->programmes->count())
                    <ul class="list-group">
                        @foreach($department->programmes as $prog)
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                {{ $prog->name }}
                                <span class="badge bg-primary rounded-pill">{{ $prog->code }}</span>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <p class="text-muted">No programmes yet.</p>
                @endif
            </div>
        </div>
        <div class="mt-3">
            <a href="{{ route('departments.edit', $department) }}" class="btn btn-primary"><i class="bi bi-pencil"></i> Edit</a>
            <a href="{{ route('departments.index') }}" class="btn btn-secondary">Back</a>
        </div>
    </div>
</div>
@endsection