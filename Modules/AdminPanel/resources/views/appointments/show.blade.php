@extends('adminpanel::layouts.app')
@section('title', 'Appointment Details')
@section('page-title', 'Appointment Details')

@section('content')
<div class="card">
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-4"><strong>Patient Name:</strong><p>{{ $appointment->patient_name }}</p></div>
            <div class="col-md-4"><strong>Email:</strong><p>{{ $appointment->patient_email }}</p></div>
            <div class="col-md-4"><strong>Phone:</strong><p>{{ $appointment->patient_phone }}</p></div>
            <div class="col-md-3"><strong>Department:</strong><p>{{ $appointment->department?->name ?? 'N/A' }}</p></div>
            <div class="col-md-3"><strong>Doctor:</strong><p>{{ $appointment->doctor?->name ?? 'N/A' }}</p></div>
            <div class="col-md-3"><strong>Date:</strong><p>{{ $appointment->appointment_date->format('M d, Y h:i A') }}</p></div>
            <div class="col-md-3"><strong>Status:</strong>
                <p><span class="badge bg-{{ $appointment->status === 'confirmed' ? 'success' : ($appointment->status === 'pending' ? 'warning' : ($appointment->status === 'completed' ? 'info' : 'danger')) }}">
                    {{ ucfirst($appointment->status) }}
                </span></p>
            </div>
            <div class="col-md-4"><strong>Patient Type:</strong><p>{{ $appointment->patient_type }}</p></div>
            <div class="col-md-4"><strong>Created:</strong><p>{{ $appointment->created_at->format('M d, Y h:i A') }}</p></div>
            <div class="col-md-4"><strong>Updated:</strong><p>{{ $appointment->updated_at->format('M d, Y h:i A') }}</p></div>
            <div class="col-12"><strong>Message:</strong><p>{{ $appointment->message ?? 'N/A' }}</p></div>
        </div>
        <div class="mt-3">
            <a href="{{ route('admin.appointments.edit', $appointment) }}" class="btn btn-primary btn-sm"><i class="fas fa-edit me-1"></i>Edit</a>
            <a href="{{ route('admin.appointments.index') }}" class="btn btn-outline-secondary btn-sm ms-2">Back</a>
        </div>
    </div>
</div>
@endsection
