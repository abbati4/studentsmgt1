@extends('layouts.app')

@section('title', 'Departments')

@section('breadcrumb')
<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
        <li class="breadcrumb-item active">Departments</li>
    </ol>
</nav>
@endsection

@section('content')
<div class="row mb-3">
    <div class="col">
        <h1>Departments</h1>
    </div>
    <div class="col text-end">
        <a href="{{ route('departments.create') }}" class="btn btn-primary"><i class="bi bi-plus-circle"></i> Add Department</a>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <table class="table table-striped table-hover" id="departmentsTable">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Code</th>
                    <th>Faculty</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($departments as $dept)
                <tr>
                    <td>{{ $loop->iteration + ($departments->currentPage() - 1) * $departments->perPage() }}</td>
                    <td>{{ $dept->name }}</td>
                    <td>{{ $dept->code }}</td>
                    <td>{{ $dept->faculty->name ?? '' }}</td>
                    <td>
                        <span class="badge bg-{{ $dept->is_active ? 'success' : 'danger' }}">
                            {{ $dept->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </td>
                    <td>
                        <a href="{{ route('departments.show', $dept) }}" class="btn btn-sm btn-info"><i class="bi bi-eye"></i></a>
                        <a href="{{ route('departments.edit', $dept) }}" class="btn btn-sm btn-primary"><i class="bi bi-pencil"></i></a>
                        <form action="{{ route('departments.destroy', $dept) }}" method="POST" style="display:inline-block;">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Delete this department?')"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        {{ $departments->links() }}
    </div>
</div>
@endsection