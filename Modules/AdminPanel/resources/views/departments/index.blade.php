@extends('adminpanel::layouts.app')
@section('title', 'Departments')
@section('page-title', 'Department Management')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div></div>
    <a href="{{ route('admin.departments.create') }}" class="btn btn-primary btn-sm"><i class="fas fa-plus me-1"></i>Add Department</a>
</div>

<div class="card mb-3"><div class="card-body py-3">
    <form method="GET" class="row g-2 align-items-end">
        <div class="col-md-4">
            <input type="text" name="search" class="form-control form-control-sm" placeholder="Search departments..." value="{{ request('search') }}">
        </div>
        <div class="col-auto">
            <button class="btn btn-primary btn-sm"><i class="fas fa-search me-1"></i>Search</button>
            <a href="{{ route('admin.departments.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
        </div>
    </form>
</div></div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead><tr><th>#</th><th>Name</th><th>Icon</th><th>Doctors</th><th>Status</th><th width="140">Actions</th></tr></thead>
            <tbody>
                @forelse($departments as $dept)
                <tr>
                    <td>{{ $dept->id }}</td>
                    <td>{{ $dept->name }}</td>
                    <td><span class="{{ $dept->icon }}"></span> <small class="text-muted">{{ $dept->icon }}</small></td>
                    <td><span class="badge bg-info">{{ $dept->doctors_count }}</span></td>
                    <td><span class="badge bg-{{ $dept->is_active ? 'success' : 'secondary' }}">{{ $dept->is_active ? 'Active' : 'Inactive' }}</span></td>
                    <td>
                        <a href="{{ route('admin.departments.show', $dept) }}" class="btn btn-outline-info btn-sm"><i class="fas fa-eye"></i></a>
                        <a href="{{ route('admin.departments.edit', $dept) }}" class="btn btn-outline-primary btn-sm"><i class="fas fa-edit"></i></a>
                        <form method="POST" action="{{ route('admin.departments.destroy', $dept) }}" class="d-inline" onsubmit="return confirm('Delete this department?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-outline-danger btn-sm"><i class="fas fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted py-4">No departments found</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($departments->hasPages())
    <div class="card-footer">{{ $departments->links() }}</div>
    @endif
</div>
@endsection
