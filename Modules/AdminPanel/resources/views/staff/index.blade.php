@extends('adminpanel::layouts.app')
@section('title', 'Staff')
@section('page-title', 'Staff Management')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div></div>
    <a href="{{ route('admin.staff.create') }}" class="btn btn-primary btn-sm"><i class="fas fa-plus me-1"></i>Add Staff</a>
</div>

<div class="card mb-3"><div class="card-body py-3">
    <form method="GET" class="row g-2 align-items-end">
        <div class="col-md-3">
            <input type="text" name="search" class="form-control form-control-sm" placeholder="Search..." value="{{ request('search') }}">
        </div>
        <div class="col-md-3">
            <select name="department_id" class="form-select form-select-sm">
                <option value="">All Departments</option>
                @foreach($departments as $d)
                    <option value="{{ $d->id }}" {{ request('department_id') == $d->id ? 'selected' : '' }}>{{ $d->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-auto">
            <button class="btn btn-primary btn-sm"><i class="fas fa-search me-1"></i>Filter</button>
            <a href="{{ route('admin.staff.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
        </div>
    </form>
</div></div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead><tr><th>#</th><th>Name</th><th>Position</th><th>Department</th><th>Email</th><th>Type</th><th>Status</th><th width="140">Actions</th></tr></thead>
            <tbody>
                @forelse($staff as $s)
                <tr>
                    <td>{{ $s->id }}</td>
                    <td>{{ $s->name }}</td>
                    <td>{{ $s->position }}</td>
                    <td>{{ $s->department?->name ?? 'N/A' }}</td>
                    <td>{{ $s->email }}</td>
                    <td><small>{{ $s->employment_type }}</small></td>
                    <td><span class="badge bg-{{ $s->is_active ? 'success' : 'secondary' }}">{{ $s->is_active ? 'Active' : 'Inactive' }}</span></td>
                    <td>
                        <a href="{{ route('admin.staff.show', $s) }}" class="btn btn-outline-info btn-sm"><i class="fas fa-eye"></i></a>
                        <a href="{{ route('admin.staff.edit', $s) }}" class="btn btn-outline-primary btn-sm"><i class="fas fa-edit"></i></a>
                        <form method="POST" action="{{ route('admin.staff.destroy', $s) }}" class="d-inline" onsubmit="return confirm('Delete?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-outline-danger btn-sm"><i class="fas fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" class="text-center text-muted py-4">No staff found</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($staff->hasPages())
    <div class="card-footer">{{ $staff->links() }}</div>
    @endif
</div>
@endsection
