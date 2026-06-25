@extends('adminpanel::layouts.app')
@section('title', 'Billing Management')
@section('page-title', 'Billing Management')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <form method="GET" class="d-flex gap-2">
        <input type="text" name="search" class="form-control" placeholder="Search invoice or patient..." value="{{ request('search') }}">
        <select name="status" class="form-select" style="width:auto;" onchange="this.form.submit()">
            <option value="">All Status</option>
            @foreach(['unpaid','paid','partial','refunded'] as $s)
                <option value="{{ $s }}" {{ request('status') == $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
            @endforeach
        </select>
        <button class="btn btn-primary"><i class="fas fa-search"></i></button>
    </form>
    <a href="{{ route('admin.billings.create') }}" class="btn btn-success"><i class="fas fa-plus me-1"></i>New Invoice</a>
</div>
<div class="card">
    <div class="card-body table-responsive">
        <table class="table table-hover align-middle">
            <thead><tr><th>Invoice</th><th>Patient</th><th>Doctor</th><th>Total</th><th>Status</th><th>Date</th><th>Actions</th></tr></thead>
            <tbody>
                @forelse($billings as $b)
                <tr>
                    <td>{{ $b->invoice_number }}</td>
                    <td>{{ $b->patient?->name ?? 'N/A' }}</td>
                    <td>{{ $b->doctor?->name ?? 'N/A' }}</td>
                    <td>${{ number_format($b->total, 2) }}</td>
                    <td><span class="badge bg-{{ $b->status=='paid'?'success':($b->status=='unpaid'?'danger':($b->status=='partial'?'warning':'info')) }}">{{ ucfirst($b->status) }}</span></td>
                    <td>{{ $b->billing_date?->format('M d, Y') }}</td>
                    <td>
                        <a href="{{ route('admin.billings.show', $b) }}" class="btn btn-info btn-sm"><i class="fas fa-eye"></i></a>
                        <a href="{{ route('admin.billings.edit', $b) }}" class="btn btn-primary btn-sm"><i class="fas fa-edit"></i></a>
                        <form action="{{ route('admin.billings.destroy', $b) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this invoice?')">@csrf @method('DELETE')<button class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></button></form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center">No billing records found.</td></tr>
                @endforelse
            </tbody>
        </table>
        {{ $billings->withQueryString()->links() }}
    </div>
</div>
@endsection
