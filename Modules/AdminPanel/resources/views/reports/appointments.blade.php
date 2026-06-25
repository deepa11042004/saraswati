@extends('adminpanel::layouts.app')
@section('title', 'Appointments Report')
@section('page-title', 'Appointments Report')

@section('content')
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" class="row g-3 align-items-end">
            <div class="col-md-3">
                <label class="form-label">From Date</label>
                <input type="date" name="from_date" class="form-control" value="{{ request('from_date') }}">
            </div>
            <div class="col-md-3">
                <label class="form-label">To Date</label>
                <input type="date" name="to_date" class="form-control" value="{{ request('to_date') }}">
            </div>
            <div class="col-md-3">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option value="">All</option>
                    @foreach(['pending','confirmed','completed','cancelled'] as $s)
                        <option value="{{ $s }}" {{ request('status') == $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <button class="btn btn-primary"><i class="fas fa-filter me-1"></i>Filter</button>
                <a href="{{ route('admin.reports.appointments') }}" class="btn btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md"><div class="card text-center"><div class="card-body"><h3>{{ $summary['total'] }}</h3><small class="text-muted">Total</small></div></div></div>
    <div class="col-md"><div class="card text-center"><div class="card-body"><h3 class="text-warning">{{ $summary['pending'] }}</h3><small class="text-muted">Pending</small></div></div></div>
    <div class="col-md"><div class="card text-center"><div class="card-body"><h3 class="text-primary">{{ $summary['confirmed'] }}</h3><small class="text-muted">Confirmed</small></div></div></div>
    <div class="col-md"><div class="card text-center"><div class="card-body"><h3 class="text-success">{{ $summary['completed'] }}</h3><small class="text-muted">Completed</small></div></div></div>
    <div class="col-md"><div class="card text-center"><div class="card-body"><h3 class="text-danger">{{ $summary['cancelled'] }}</h3><small class="text-muted">Cancelled</small></div></div></div>
</div>

<div class="card">
    <div class="card-body table-responsive">
        <table class="table table-hover align-middle">
            <thead><tr><th>#</th><th>Patient</th><th>Doctor</th><th>Department</th><th>Date</th><th>Status</th></tr></thead>
            <tbody>
                @forelse($appointments as $a)
                <tr>
                    <td>{{ $a->id }}</td>
                    <td>{{ $a->patient_name }}</td>
                    <td>{{ $a->doctor?->name ?? 'N/A' }}</td>
                    <td>{{ $a->department?->name ?? 'N/A' }}</td>
                    <td>{{ $a->appointment_date }}</td>
                    <td><span class="badge bg-{{ $a->status=='completed'?'success':($a->status=='pending'?'warning':($a->status=='confirmed'?'primary':'danger')) }}">{{ ucfirst($a->status) }}</span></td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center">No appointments found.</td></tr>
                @endforelse
            </tbody>
        </table>
        {{ $appointments->withQueryString()->links() }}
    </div>
</div>
<a href="{{ route('admin.reports.index') }}" class="btn btn-outline-secondary mt-3">Back to Reports</a>
@endsection
