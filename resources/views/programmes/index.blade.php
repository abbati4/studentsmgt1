@extends('layouts.app')

@section('title', 'Programmes')

@section('breadcrumb')
<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
        <li class="breadcrumb-item active">Programmes</li>
    </ol>
</nav>
@endsection

@section('content')
<div class="row mb-3">
    <div class="col">
        <h1>Programmes</h1>
    </div>
    <div class="col text-end">
        <a href="{{ route('programmes.create') }}" class="btn btn-primary"><i class="bi bi-plus-circle"></i> Add Programme</a>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <table class="table table-striped table-hover" id="programmesTable">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Code</th>
                    <th>Department</th>
                    <th>Duration (yrs)</th>
                    <th>Degree Type</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($programmes as $prog)
                <tr>
                    <td>{{ $loop->iteration + ($programmes->currentPage() - 1) * $programmes->perPage() }}</td>
                    <td>{{ $prog->name }}</td>
                    <td>{{ $prog->code }}</td>
                    <td>{{ $prog->department->name ?? '' }}</td>
                    <td>{{ $prog->duration }}</td>
                    <td>{{ $prog->degree_type }}</td>
                    <td>
                        <span class="badge bg-{{ $prog->is_active ? 'success' : 'danger' }}">
                            {{ $prog->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </td>
                    <td>
                        <a href="{{ route('programmes.show', $prog) }}" class="btn btn-sm btn-info"><i class="bi bi-eye"></i></a>
                        <a href="{{ route('programmes.edit', $prog) }}" class="btn btn-sm btn-primary"><i class="bi bi-pencil"></i></a>
                        <form action="{{ route('programmes.destroy', $prog) }}" method="POST" style="display:inline-block;">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Delete this programme?')"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        {{ $programmes->links() }}
    </div>
</div>
@endsection