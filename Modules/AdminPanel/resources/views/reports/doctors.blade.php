@extends('adminpanel::layouts.app')
@section('title', 'Doctors Report')
@section('page-title', 'Doctors Report')

@section('content')
<div class="card">
    <div class="card-body table-responsive">
        <table class="table table-hover align-middle">
            <thead><tr><th>#</th><th>Doctor</th><th>Specialization</th><th>Department</th><th>Appointments</th></tr></thead>
            <tbody>
                @forelse($doctors as $i => $d)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $d->name }}</td>
                    <td>{{ $d->specialization ?? 'N/A' }}</td>
                    <td>{{ $d->department?->name ?? 'N/A' }}</td>
                    <td><span class="badge bg-primary">{{ $d->appointments_count }}</span></td>
                </tr>
                @empty
                <tr><td colspan="5" class="text-center">No doctors found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<a href="{{ route('admin.reports.index') }}" class="btn btn-outline-secondary mt-3">Back to Reports</a>
@endsection
