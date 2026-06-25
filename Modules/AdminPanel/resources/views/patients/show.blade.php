@extends('adminpanel::layouts.app')
@section('title', 'Patient Details')
@section('page-title', 'Patient Details')

@section('content')
<div class="card mb-4">
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-4"><strong>Name:</strong><p>{{ $patient->name }}</p></div>
            <div class="col-md-4"><strong>Email:</strong><p>{{ $patient->email ?? 'N/A' }}</p></div>
            <div class="col-md-4"><strong>Phone:</strong><p>{{ $patient->phone }}</p></div>
            <div class="col-md-3"><strong>Gender:</strong><p>{{ $patient->gender ?? 'N/A' }}</p></div>
            <div class="col-md-3"><strong>Date of Birth:</strong><p>{{ $patient->date_of_birth?->format('M d, Y') ?? 'N/A' }}</p></div>
            <div class="col-md-3"><strong>Blood Group:</strong><p>{{ $patient->blood_group ?? 'N/A' }}</p></div>
            <div class="col-md-3"><strong>Status:</strong><p><span class="badge bg-{{ $patient->is_active ? 'success' : 'secondary' }}">{{ $patient->is_active ? 'Active' : 'Inactive' }}</span></p></div>
            <div class="col-12"><strong>Address:</strong><p>{{ $patient->address ?? 'N/A' }}</p></div>
            <div class="col-md-6"><strong>Medical History:</strong><p>{{ $patient->medical_history ?? 'N/A' }}</p></div>
            <div class="col-md-6"><strong>Allergies:</strong><p>{{ $patient->allergies ?? 'N/A' }}</p></div>
            <div class="col-md-6"><strong>Emergency Contact:</strong><p>{{ $patient->emergency_contact_name ?? 'N/A' }}</p></div>
            <div class="col-md-6"><strong>Emergency Phone:</strong><p>{{ $patient->emergency_contact_phone ?? 'N/A' }}</p></div>
        </div>
        <a href="{{ route('admin.patients.edit', $patient) }}" class="btn btn-primary btn-sm"><i class="fas fa-edit me-1"></i>Edit</a>
        <a href="{{ route('admin.patients.index') }}" class="btn btn-outline-secondary btn-sm ms-2">Back</a>
    </div>
</div>

@if($patient->billings->count())
<div class="card">
    <div class="card-header"><i class="fas fa-file-invoice-dollar me-2"></i>Billing History</div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead><tr><th>Invoice</th><th>Amount</th><th>Status</th><th>Date</th></tr></thead>
            <tbody>
                @foreach($patient->billings as $bill)
                <tr>
                    <td><code>{{ $bill->invoice_number }}</code></td>
                    <td>${{ number_format($bill->total, 2) }}</td>
                    <td><span class="badge bg-{{ $bill->status === 'paid' ? 'success' : 'danger' }}">{{ ucfirst($bill->status) }}</span></td>
                    <td>{{ $bill->billing_date->format('M d, Y') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif
@endsection
