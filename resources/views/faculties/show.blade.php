@extends('layouts.app')

@section('title', 'Faculty Details')

@section('breadcrumb')
<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('faculties.index') }}">Faculties</a></li>
        <li class="breadcrumb-item active">{{ $faculty->name }}</li>
    </ol>
</nav>
@endsection

@section('content')
<div class="card">
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <h5>Faculty Information</h5>
                <table class="table table-borderless">
                    <tr><th>Name</th><td>{{ $faculty->name }}</td></tr>
                    <tr><th>Code</th><td>{{ $faculty->code }}</td></tr>
                    <tr><th>Description</th><td>{{ $faculty->description ?? 'N/A' }}</td></tr>
                    <tr><th>Status</th><td><span class="badge bg-{{ $faculty->is_active ? 'success' : 'danger' }}">{{ $faculty->is_active ? 'Active' : 'Inactive' }}</span></td></tr>
                    <tr><th>Created</th><td>{{ $faculty->created_at->format('d M Y H:i') }}</td></tr>
                </table>
            </div>
            <div class="col-md-6">
                <h5>Departments under this Faculty</h5>
                @if($faculty->departments->count())
                    <ul class="list-group">
                        @foreach($faculty->departments as $dept)
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                {{ $dept->name }}
                                <span class="badge bg-primary rounded-pill">{{ $dept->code }}</span>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <p class="text-muted">No departments yet.</p>
                @endif
            </div>
        </div>
        <div class="mt-3">
            <a href="{{ route('faculties.edit', $faculty) }}" class="btn btn-primary"><i class="bi bi-pencil"></i> Edit</a>
            <a href="{{ route('faculties.index') }}" class="btn btn-secondary">Back</a>
        </div>
    </div>
</div>
@endsection