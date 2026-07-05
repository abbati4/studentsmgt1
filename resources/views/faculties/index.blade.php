@extends('layouts.app')

@section('title', 'Faculties')

@section('breadcrumb')
<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
        <li class="breadcrumb-item active">Faculties</li>
    </ol>
</nav>
@endsection

@section('content')
<div class="row mb-3">
    <div class="col">
        <h1>Faculties</h1>
    </div>
    <div class="col text-end">
        <a href="{{ route('faculties.create') }}" class="btn btn-primary"><i class="bi bi-plus-circle"></i> Add Faculty</a>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <table class="table table-striped table-hover" id="facultiesTable">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Code</th>
                    <th>Departments</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($faculties as $faculty)
                <tr>
                    <td>{{ $loop->iteration + ($faculties->currentPage() - 1) * $faculties->perPage() }}</td>
                    <td>{{ $faculty->name }}</td>
                    <td>{{ $faculty->code }}</td>
                    <td>{{ $faculty->departments_count }}</td>
                    <td>
                        <span class="badge bg-{{ $faculty->is_active ? 'success' : 'danger' }}">
                            {{ $faculty->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </td>
                    <td>
                        <a href="{{ route('faculties.show', $faculty) }}" class="btn btn-sm btn-info"><i class="bi bi-eye"></i></a>
                        <a href="{{ route('faculties.edit', $faculty) }}" class="btn btn-sm btn-primary"><i class="bi bi-pencil"></i></a>
                        <form action="{{ route('faculties.destroy', $faculty) }}" method="POST" style="display:inline-block;">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Delete this faculty?')"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        {{ $faculties->links() }}
    </div>
</div>
@endsection