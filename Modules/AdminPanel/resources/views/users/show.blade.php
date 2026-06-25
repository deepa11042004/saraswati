@extends('adminpanel::layouts.app')
@section('title', 'User Details')
@section('page-title', 'User Details')

@section('content')
<div class="card">
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-6"><strong>Name:</strong><p>{{ $user->name }}</p></div>
            <div class="col-md-6"><strong>Email:</strong><p>{{ $user->email }}</p></div>
            <div class="col-md-4"><strong>Role:</strong><p><span class="badge bg-primary">{{ ucfirst($user->role) }}</span></p></div>
            <div class="col-md-4"><strong>Phone:</strong><p>{{ $user->phone ?? 'N/A' }}</p></div>
            <div class="col-md-4"><strong>Status:</strong><p><span class="badge bg-{{ $user->is_active ? 'success' : 'secondary' }}">{{ $user->is_active ? 'Active' : 'Inactive' }}</span></p></div>
            <div class="col-md-6"><strong>Created:</strong><p>{{ $user->created_at->format('M d, Y h:i A') }}</p></div>
            <div class="col-md-6"><strong>Updated:</strong><p>{{ $user->updated_at->format('M d, Y h:i A') }}</p></div>
        </div>
        <div class="mt-3">
            <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-primary btn-sm"><i class="fas fa-edit me-1"></i>Edit</a>
            <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary btn-sm ms-2">Back</a>
        </div>
    </div>
</div>
@endsection
