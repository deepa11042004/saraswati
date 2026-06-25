@extends('adminpanel::layouts.app')
@section('title', 'Revenue Report')
@section('page-title', 'Revenue Report')

@section('content')
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" class="row g-3 align-items-end">
            <div class="col-md-4">
                <label class="form-label">From Date</label>
                <input type="date" name="from_date" class="form-control" value="{{ request('from_date') }}">
            </div>
            <div class="col-md-4">
                <label class="form-label">To Date</label>
                <input type="date" name="to_date" class="form-control" value="{{ request('to_date') }}">
            </div>
            <div class="col-md-4">
                <button class="btn btn-primary"><i class="fas fa-filter me-1"></i>Filter</button>
                <a href="{{ route('admin.reports.revenue') }}" class="btn btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-3"><div class="card text-center"><div class="card-body"><h3>${{ number_format($summary['total_billed'], 2) }}</h3><small class="text-muted">Total Billed</small></div></div></div>
    <div class="col-md-3"><div class="card text-center"><div class="card-body"><h3 class="text-success">${{ number_format($summary['total_paid'], 2) }}</h3><small class="text-muted">Paid</small></div></div></div>
    <div class="col-md-3"><div class="card text-center"><div class="card-body"><h3 class="text-danger">${{ number_format($summary['total_unpaid'], 2) }}</h3><small class="text-muted">Unpaid</small></div></div></div>
    <div class="col-md-3"><div class="card text-center"><div class="card-body"><h3 class="text-warning">${{ number_format($summary['total_partial'], 2) }}</h3><small class="text-muted">Partial</small></div></div></div>
</div>

<div class="card">
    <div class="card-body table-responsive">
        <table class="table table-hover align-middle">
            <thead><tr><th>Invoice</th><th>Patient</th><th>Doctor</th><th>Amount</th><th>Total</th><th>Status</th><th>Date</th></tr></thead>
            <tbody>
                @forelse($billings as $b)
                <tr>
                    <td>{{ $b->invoice_number }}</td>
                    <td>{{ $b->patient?->name ?? 'N/A' }}</td>
                    <td>{{ $b->doctor?->name ?? 'N/A' }}</td>
                    <td>${{ number_format($b->amount, 2) }}</td>
                    <td>${{ number_format($b->total, 2) }}</td>
                    <td><span class="badge bg-{{ $b->status=='paid'?'success':($b->status=='unpaid'?'danger':($b->status=='partial'?'warning':'info')) }}">{{ ucfirst($b->status) }}</span></td>
                    <td>{{ $b->billing_date?->format('M d, Y') }}</td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center">No billing records found.</td></tr>
                @endforelse
            </tbody>
        </table>
        {{ $billings->withQueryString()->links() }}
    </div>
</div>
<a href="{{ route('admin.reports.index') }}" class="btn btn-outline-secondary mt-3">Back to Reports</a>
@endsection
