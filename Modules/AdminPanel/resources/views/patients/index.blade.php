@extends('adminpanel::layouts.app')
@section('title', 'Patients')
@section('page-title', 'Patient Management')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div></div>
    <a href="{{ route('admin.patients.create') }}" class="btn btn-primary btn-sm"><i class="fas fa-plus me-1"></i>Add Patient</a>
</div>

<div class="card mb-3"><div class="card-body py-3">
    <form method="GET" class="row g-2 align-items-end">
        <div class="col-md-4">
            <input type="text" name="search" class="form-control form-control-sm" placeholder="Search by name, email, phone..." value="{{ request('search') }}">
        </div>
        <div class="col-auto">
            <button class="btn btn-primary btn-sm"><i class="fas fa-search me-1"></i>Search</button>
            <a href="{{ route('admin.patients.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
        </div>
    </form>
</div></div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead><tr><th>#</th><th>Name</th><th>Email</th><th>Phone</th><th>Gender</th><th>Blood Group</th><th>Status</th><th width="140">Actions</th></tr></thead>
            <tbody>
                @forelse($patients as $patient)
                <tr>
                    <td>{{ $patient->id }}</td>
                    <td>{{ $patient->name }}</td>
                    <td>{{ $patient->email ?? 'N/A' }}</td>
                    <td>{{ $patient->phone }}</td>
                    <td>{{ $patient->gender ?? 'N/A' }}</td>
                    <td>{{ $patient->blood_group ?? 'N/A' }}</td>
                    <td><span class="badge bg-{{ $patient->is_active ? 'success' : 'secondary' }}">{{ $patient->is_active ? 'Active' : 'Inactive' }}</span></td>
                    <td>
                        <a href="{{ route('admin.patients.show', $patient) }}" class="btn btn-outline-info btn-sm"><i class="fas fa-eye"></i></a>
                        <a href="{{ route('admin.patients.edit', $patient) }}" class="btn btn-outline-primary btn-sm"><i class="fas fa-edit"></i></a>
                        <form method="POST" action="{{ route('admin.patients.destroy', $patient) }}" class="d-inline" onsubmit="return confirm('Delete this patient?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-outline-danger btn-sm"><i class="fas fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" class="text-center text-muted py-4">No patients found</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($patients->hasPages())
    <div class="card-footer">{{ $patients->links() }}</div>
    @endif
</div>
@endsection
