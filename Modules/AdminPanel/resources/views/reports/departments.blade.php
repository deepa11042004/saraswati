@extends('adminpanel::layouts.app')
@section('title', 'Departments Report')
@section('page-title', 'Departments Report')

@section('content')
<div class="card">
    <div class="card-body table-responsive">
        <table class="table table-hover align-middle">
            <thead><tr><th>#</th><th>Department</th><th>Doctors</th><th>Appointments</th></tr></thead>
            <tbody>
                @forelse($departments as $i => $d)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $d->name }}</td>
                    <td><span class="badge bg-info">{{ $d->doctors_count }}</span></td>
                    <td><span class="badge bg-primary">{{ $d->appointments_count }}</span></td>
                </tr>
                @empty
                <tr><td colspan="4" class="text-center">No departments found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<a href="{{ route('admin.reports.index') }}" class="btn btn-outline-secondary mt-3">Back to Reports</a>
@endsection
