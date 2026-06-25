@extends('adminpanel::layouts.app')
@section('title', 'Doctors')
@section('page-title', 'Doctor Management')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div></div>
    <a href="{{ route('admin.doctors.create') }}" class="btn btn-primary btn-sm"><i class="fas fa-plus me-1"></i>Add Doctor</a>
</div>

<div class="card mb-3"><div class="card-body py-3">
    <form method="GET" class="row g-2 align-items-end">
        <div class="col-md-4">
            <input type="text" name="search" class="form-control form-control-sm" placeholder="Search by name, specialization..." value="{{ request('search') }}">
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
            <a href="{{ route('admin.doctors.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
        </div>
    </form>
</div></div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead><tr><th>#</th><th>Name</th><th>Specialization</th><th>Department</th><th>Email</th><th>Status</th><th width="140">Actions</th></tr></thead>
            <tbody>
                @forelse($doctors as $doc)
                <tr>
                    <td>{{ $doc->id }}</td>
                    <td>{{ $doc->name }} {{ $doc->title }}</td>
                    <td>{{ $doc->specialization }}</td>
                    <td>{{ $doc->department?->name ?? 'N/A' }}</td>
                    <td>{{ $doc->email }}</td>
                    <td><span class="badge bg-{{ $doc->is_active ? 'success' : 'secondary' }}">{{ $doc->is_active ? 'Active' : 'Inactive' }}</span></td>
                    <td>
                        <a href="{{ route('admin.doctors.slots', $doc) }}" class="btn btn-outline-success btn-sm" title="See Slots"><i class="fas fa-calendar-alt"></i></a>
                        <a href="{{ route('admin.doctors.show', $doc) }}" class="btn btn-outline-info btn-sm"><i class="fas fa-eye"></i></a>
                        <a href="{{ route('admin.doctors.edit', $doc) }}" class="btn btn-outline-primary btn-sm"><i class="fas fa-edit"></i></a>
                        <form method="POST" action="{{ route('admin.doctors.destroy', $doc) }}" class="d-inline" onsubmit="return confirm('Delete this doctor?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-outline-danger btn-sm"><i class="fas fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center text-muted py-4">No doctors found</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($doctors->hasPages())
    <div class="card-footer">{{ $doctors->links() }}</div>
    @endif
</div>
@endsection
