@extends('adminpanel::layouts.app')
@section('title', 'Schedule Management')
@section('page-title', 'Schedule Management')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <form method="GET" class="d-flex gap-2">
        <select name="day_of_week" class="form-select" style="width:auto;" onchange="this.form.submit()">
            <option value="">All Days</option>
            @foreach(['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'] as $d)
                <option value="{{ $d }}" {{ request('day_of_week') == $d ? 'selected' : '' }}>{{ $d }}</option>
            @endforeach
        </select>
        <select name="doctor_id" class="form-select" style="width:auto;" onchange="this.form.submit()">
            <option value="">All Doctors</option>
            @foreach($doctors as $d)
                <option value="{{ $d->id }}" {{ request('doctor_id') == $d->id ? 'selected' : '' }}>{{ $d->name }}</option>
            @endforeach
        </select>
    </form>
    <a href="{{ route('admin.schedules.create') }}" class="btn btn-success"><i class="fas fa-plus me-1"></i>Add Schedule</a>
</div>
<div class="card">
    <div class="card-body table-responsive">
        <table class="table table-hover align-middle">
            <thead><tr><th>Doctor</th><th>Day</th><th>Start Time</th><th>End Time</th><th>Slot</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody>
                @forelse($schedules as $s)
                <tr>
                    <td>{{ $s->doctor?->name ?? 'N/A' }}</td>
                    <td>{{ $s->day_of_week }}</td>
                    <td>{{ $s->start_time }}</td>
                    <td>{{ $s->end_time }}</td>
                    <td>{{ $s->slot_duration }}m</td>
                    <td><span class="badge bg-{{ $s->is_active ? 'success' : 'secondary' }}">{{ $s->is_active ? 'Active' : 'Inactive' }}</span></td>
                    <td>
                        <a href="{{ route('admin.schedules.show', $s) }}" class="btn btn-info btn-sm"><i class="fas fa-eye"></i></a>
                        <a href="{{ route('admin.schedules.edit', $s) }}" class="btn btn-primary btn-sm"><i class="fas fa-edit"></i></a>
                        <form action="{{ route('admin.schedules.destroy', $s) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete?')">@csrf @method('DELETE')<button class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></button></form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center">No schedules found.</td></tr>
                @endforelse
            </tbody>
        </table>
        {{ $schedules->withQueryString()->links() }}
    </div>
</div>
@endsection
