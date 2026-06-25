@extends('adminpanel::layouts.app')
@section('title', 'Doctor Details')
@section('page-title', 'Doctor Details')

@section('content')
<div class="card mb-4">
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-4"><strong>Name:</strong><p>{{ $doctor->name }} {{ $doctor->title }}</p></div>
            <div class="col-md-4"><strong>Specialization:</strong><p>{{ $doctor->specialization }}</p></div>
            <div class="col-md-4"><strong>Department:</strong><p>{{ $doctor->department?->name ?? 'N/A' }}</p></div>
            <div class="col-md-4"><strong>Email:</strong><p>{{ $doctor->email }}</p></div>
            <div class="col-md-4"><strong>Phone:</strong><p>{{ $doctor->phone }}</p></div>
            <div class="col-md-4"><strong>Status:</strong><p><span class="badge bg-{{ $doctor->is_active ? 'success' : 'secondary' }}">{{ $doctor->is_active ? 'Active' : 'Inactive' }}</span></p></div>
            <div class="col-md-4"><strong>Work Days:</strong><p>{{ is_array($doctor->work_days) ? implode(', ', $doctor->work_days) : 'N/A' }}</p></div>
            <div class="col-md-4"><strong>Languages:</strong><p>{{ is_array($doctor->languages) ? implode(', ', $doctor->languages) : 'N/A' }}</p></div>
            <div class="col-md-4"><strong>Degrees:</strong><p>{{ is_array($doctor->degrees) ? implode(', ', $doctor->degrees) : 'N/A' }}</p></div>
            
            <div class="col-12 mt-3">
                <strong>Profile Photo:</strong>
                @if($doctor->photo)
                    <div class="mt-2"><img src="{{ $doctor->photo }}" alt="Profile Photo" class="img-thumbnail" style="max-width: 150px; border-radius: 8px;"></div>
                @else
                    <p class="text-muted">N/A</p>
                @endif
            </div>

            <div class="col-12 mt-3">
                <strong>Certificates:</strong>
                @if($doctor->media()->where('collection_name', 'certificates')->count() > 0)
                    <div class="d-flex flex-wrap gap-2 mt-2">
                        @foreach($doctor->media()->where('collection_name', 'certificates')->get() as $media)
                            <a href="{{ $media->url }}" target="_blank" class="btn btn-outline-info btn-sm rounded-pill shadow-sm">
                                <i class="fas fa-file-alt me-1"></i> View Certificate
                            </a>
                        @endforeach
                    </div>
                @else
                    <p class="text-muted">N/A</p>
                @endif
            </div>

            <div class="col-12 mt-3"><strong>Bio:</strong><p>{{ $doctor->bio ?? 'N/A' }}</p></div>
        </div>
        <a href="{{ route('admin.doctors.edit', $doctor) }}" class="btn btn-primary btn-sm"><i class="fas fa-edit me-1"></i>Edit</a>
        <a href="{{ route('admin.doctors.index') }}" class="btn btn-outline-secondary btn-sm ms-2">Back</a>
    </div>
</div>

@if($doctor->appointments->count())
<div class="card">
    <div class="card-header"><i class="fas fa-calendar-check me-2"></i>Recent Appointments</div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead><tr><th>Patient</th><th>Date</th><th>Status</th></tr></thead>
            <tbody>
                @foreach($doctor->appointments as $apt)
                <tr>
                    <td>{{ $apt->patient_name }}</td>
                    <td>{{ $apt->appointment_date->format('M d, Y h:i A') }}</td>
                    <td><span class="badge bg-{{ $apt->status === 'confirmed' ? 'success' : ($apt->status === 'pending' ? 'warning' : 'info') }}">{{ ucfirst($apt->status) }}</span></td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif
@endsection
