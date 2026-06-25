@extends('adminpanel::layouts.app')
@section('title', 'Staff Details')
@section('page-title', 'Staff Details')

@section('content')
<div class="card">
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-4"><strong>Name:</strong><p>{{ $staff->name }}</p></div>
            <div class="col-md-4"><strong>Email:</strong><p>{{ $staff->email }}</p></div>
            <div class="col-md-4"><strong>Phone:</strong><p>{{ $staff->phone }}</p></div>
            <div class="col-md-4"><strong>Position:</strong><p>{{ $staff->position }}</p></div>
            <div class="col-md-4"><strong>Department:</strong><p>{{ $staff->department?->name ?? 'N/A' }}</p></div>
            <div class="col-md-4"><strong>Employment Type:</strong><p>{{ $staff->employment_type }}</p></div>
            <div class="col-md-4"><strong>Hire Date:</strong><p>{{ $staff->hire_date?->format('M d, Y') ?? 'N/A' }}</p></div>
            <div class="col-md-4"><strong>Salary:</strong><p>{{ $staff->salary ? '$'.number_format($staff->salary, 2) : 'N/A' }}</p></div>
            <div class="col-md-4"><strong>Status:</strong><p><span class="badge bg-{{ $staff->is_active ? 'success' : 'secondary' }}">{{ $staff->is_active ? 'Active' : 'Inactive' }}</span></p></div>
            <div class="col-12"><strong>Address:</strong><p>{{ $staff->address ?? 'N/A' }}</p></div>
        </div>
        <a href="{{ route('admin.staff.edit', $staff) }}" class="btn btn-primary btn-sm"><i class="fas fa-edit me-1"></i>Edit</a>
        <a href="{{ route('admin.staff.index') }}" class="btn btn-outline-secondary btn-sm ms-2">Back</a>
    </div>
</div>
@endsection
