@extends('adminpanel::layouts.app')
@section('title', 'Doctor Slots - ' . $doctor->name)
@section('page-title', 'Slot Management: ' . $doctor->name)

@section('content')
<div class="mb-3">
    <a href="{{ route('admin.doctors.index') }}" class="btn btn-outline-secondary btn-sm"><i class="fas fa-arrow-left me-1"></i>Back to Doctors</a>
</div>

<div class="card mb-3"><div class="card-body py-3">
    <form method="GET" class="row g-2 align-items-end">
        <div class="col-md-3">
            <label class="form-label small mb-1">Filter by Date</label>
            <input type="date" name="date" class="form-control form-control-sm" value="{{ request('date') }}">
        </div>
        <div class="col-md-3">
            <label class="form-label small mb-1">Status</label>
            <select name="status" class="form-select form-select-sm">
                <option value="">All Statuses</option>
                <option value="free" {{ request('status') == 'free' ? 'selected' : '' }}>Free</option>
                <option value="booked" {{ request('status') == 'booked' ? 'selected' : '' }}>Booked</option>
                <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                <option value="blocked" {{ request('status') == 'blocked' ? 'selected' : '' }}>Blocked</option>
            </select>
        </div>
        <div class="col-auto">
            <button class="btn btn-primary btn-sm"><i class="fas fa-search me-1"></i>Filter</button>
            <a href="{{ route('admin.doctors.slots', $doctor) }}" class="btn btn-outline-secondary btn-sm">Reset</a>
        </div>
    </form>
</div></div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>Slot Date & Time</th>
                    <th>Status</th>
                    <th>Booked By</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($slots as $slot)
                <tr>
                    <td>
                        <div class="fw-bold">{{ $slot->slot_datetime->format('Y-m-d') }}</div>
                        <div class="small text-muted">{{ $slot->slot_datetime->format('h:i A') }}</div>
                    </td>
                    <td>
                        @php
                            $badgeClass = [
                                'free' => 'success',
                                'booked' => 'primary',
                                'cancelled' => 'danger',
                                'blocked' => 'secondary'
                            ][$slot->status] ?? 'info';
                        @endphp
                        <span class="badge bg-{{ $badgeClass }}">{{ ucfirst($slot->status) }}</span>
                    </td>
                    <td>
                        @if($slot->patient)
                            <div>{{ $slot->patient->name }}</div>
                            <div class="small text-muted">{{ $slot->patient->phone }}</div>
                        @elseif($slot->status === 'booked')
                            <span class="text-danger italic">Patient info missing</span>
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                    <td>
                        {{-- Here we can add individual slot actions like block/cancel if needed --}}
                        @if($slot->status === 'free')
                            <form action="#" method="POST" class="d-inline">
                                @csrf
                                <button class="btn btn-outline-secondary btn-sm" title="Block Slot" disabled><i class="fas fa-ban"></i></button>
                            </form>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="4" class="text-center text-muted py-4">No slots found for the selected criteria.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($slots->hasPages())
    <div class="card-footer">{{ $slots->links() }}</div>
    @endif
</div>
@endsection
