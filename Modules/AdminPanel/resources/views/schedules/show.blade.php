@extends('adminpanel::layouts.app')
@section('title', 'Schedule Details')
@section('page-title', 'Schedule Details')

@section('content')
<div class="card">
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-6"><strong>Doctor:</strong><p>{{ $schedule->doctor?->name ?? 'N/A' }}</p></div>
            <div class="col-md-6"><strong>Day:</strong><p>{{ $schedule->day_of_week }}</p></div>
            <div class="col-md-6"><strong>Start Time:</strong><p>{{ $schedule->start_time }}</p></div>
            <div class="col-md-6"><strong>End Time:</strong><p>{{ $schedule->end_time }}</p></div>
            <div class="col-md-6"><strong>Slot Duration:</strong><p>{{ $schedule->slot_duration }} Minutes</p></div>
        </div>
        <a href="{{ route('admin.schedules.edit', $schedule) }}" class="btn btn-primary btn-sm"><i class="fas fa-edit me-1"></i>Edit</a>
        <a href="{{ route('admin.schedules.index') }}" class="btn btn-outline-secondary btn-sm ms-2">Back</a>
    </div>
</div>
@endsection
