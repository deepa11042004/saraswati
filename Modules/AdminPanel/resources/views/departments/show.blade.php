@extends('adminpanel::layouts.app')
@section('title', 'Department Details')
@section('page-title', 'Department Details')

@section('content')
<div class="card mb-4">
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-6"><strong>Name:</strong><p>{{ $department->name }}</p></div>
            <div class="col-md-3"><strong>Slug:</strong><p><code>{{ $department->slug }}</code></p></div>
            <div class="col-md-3"><strong>Status:</strong><p><span class="badge bg-{{ $department->is_active ? 'success' : 'secondary' }}">{{ $department->is_active ? 'Active' : 'Inactive' }}</span></p></div>
            <div class="col-md-6"><strong>Icon:</strong><p>{{ $department->icon ?? 'N/A' }}</p></div>
            <div class="col-12"><strong>Description:</strong><p>{{ $department->description ?? 'N/A' }}</p></div>
        </div>
        <a href="{{ route('admin.departments.edit', $department) }}" class="btn btn-primary btn-sm"><i class="fas fa-edit me-1"></i>Edit</a>
        <a href="{{ route('admin.departments.index') }}" class="btn btn-outline-secondary btn-sm ms-2">Back</a>
    </div>
</div>

@if($department->doctors->count())
<div class="card">
    <div class="card-header"><i class="fas fa-user-md me-2"></i>Doctors in this Department</div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead><tr><th>Name</th><th>Specialization</th><th>Email</th><th>Status</th></tr></thead>
            <tbody>
                @foreach($department->doctors as $doc)
                <tr>
                    <td>{{ $doc->name }} {{ $doc->title }}</td>
                    <td>{{ $doc->specialization }}</td>
                    <td>{{ $doc->email }}</td>
                    <td><span class="badge bg-{{ $doc->is_active ? 'success' : 'secondary' }}">{{ $doc->is_active ? 'Active' : 'Inactive' }}</span></td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif
@endsection
