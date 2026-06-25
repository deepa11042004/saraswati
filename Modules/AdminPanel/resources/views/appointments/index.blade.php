@extends('adminpanel::layouts.app')
@section('title', 'Appointments')
@section('page-title', 'Appointment Management')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div></div>
    <a href="{{ route('admin.appointments.create') }}" class="btn btn-primary btn-sm"><i class="fas fa-plus me-1"></i>New Appointment</a>
</div>

<div class="card mb-3"><div class="card-body py-3">
    <form method="GET" class="row g-2 align-items-end">
        <div class="col-md-3">
            <input type="text" name="search" class="form-control form-control-sm" placeholder="Search patient..." value="{{ request('search') }}">
        </div>
        <div class="col-md-2">
            <select name="status" class="form-select form-select-sm">
                <option value="">All Status</option>
                @foreach(['pending','confirmed','completed','cancelled'] as $s)
                    <option value="{{ $s }}" {{ request('status') === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                @endforeach
            </select>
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
            <a href="{{ route('admin.appointments.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
        </div>
    </form>
</div></div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead><tr><th>#</th><th>Patient</th><th>Doctor</th><th>Department</th><th>Date</th><th>Type</th><th>Status</th><th width="140">Actions</th></tr></thead>
            <tbody>
                @forelse($appointments as $apt)
                <tr>
                    <td>{{ $apt->id }}</td>
                    <td>
                        <div>{{ $apt->patient_name }}</div>
                        <small class="text-muted">{{ $apt->patient_email }}</small>
                    </td>
                    <td>{{ $apt->doctor?->name ?? 'N/A' }}</td>
                    <td>{{ $apt->department?->name ?? 'N/A' }}</td>
                    <td>{{ $apt->appointment_date->format('M d, Y h:i A') }}</td>
                    <td><small>{{ $apt->patient_type }}</small></td>
                    <td>
                        <span class="badge bg-{{ $apt->status === 'confirmed' ? 'success' : ($apt->status === 'pending' ? 'warning' : ($apt->status === 'completed' ? 'info' : 'danger')) }}">
                            {{ ucfirst($apt->status) }}
                        </span>
                    </td>
                    <td>
                        <a href="{{ route('admin.appointments.show', $apt) }}" class="btn btn-outline-info btn-sm"><i class="fas fa-eye"></i></a>
                        <a href="{{ route('admin.appointments.edit', $apt) }}" class="btn btn-outline-primary btn-sm"><i class="fas fa-edit"></i></a>
                        <form method="POST" action="{{ route('admin.appointments.destroy', $apt) }}" class="d-inline" onsubmit="return confirm('Delete this appointment?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-outline-danger btn-sm"><i class="fas fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" class="text-center text-muted py-4">No appointments found</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($appointments->hasPages())
    <div class="card-footer">{{ $appointments->links() }}</div>
    @endif
</div>
@endsection
