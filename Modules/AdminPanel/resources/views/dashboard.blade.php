@extends('adminpanel::layouts.app')
@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
{{-- Stats Cards --}}
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon bg-primary bg-opacity-10 text-primary"><i class="fas fa-calendar-check"></i></div>
                <div>
                    <div class="text-muted small">Total Appointments</div>
                    <div class="fs-4 fw-bold">{{ number_format($stats['total_appointments']) }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon bg-success bg-opacity-10 text-success"><i class="fas fa-user-md"></i></div>
                <div>
                    <div class="text-muted small">Total Doctors</div>
                    <div class="fs-4 fw-bold">{{ number_format($stats['total_doctors']) }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon bg-info bg-opacity-10 text-info"><i class="fas fa-procedures"></i></div>
                <div>
                    <div class="text-muted small">Total Patients</div>
                    <div class="fs-4 fw-bold">{{ number_format($stats['total_patients']) }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon bg-warning bg-opacity-10 text-warning"><i class="fas fa-file-invoice-dollar"></i></div>
                <div>
                    <div class="text-muted small">Total Revenue</div>
                    <div class="fs-4 fw-bold">${{ number_format($stats['total_revenue'], 2) }}</div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Second Row Stats --}}
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon bg-warning bg-opacity-10 text-warning"><i class="fas fa-hourglass-half"></i></div>
                <div>
                    <div class="text-muted small">Pending Appointments</div>
                    <div class="fs-4 fw-bold">{{ $stats['pending_appointments'] }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon bg-success bg-opacity-10 text-success"><i class="fas fa-check-circle"></i></div>
                <div>
                    <div class="text-muted small">Confirmed</div>
                    <div class="fs-4 fw-bold">{{ $stats['confirmed_appointments'] }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon bg-danger bg-opacity-10 text-danger"><i class="fas fa-envelope"></i></div>
                <div>
                    <div class="text-muted small">Unread Messages</div>
                    <div class="fs-4 fw-bold">{{ $stats['unread_messages'] }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon bg-info bg-opacity-10 text-info"><i class="fas fa-building"></i></div>
                <div>
                    <div class="text-muted small">Departments</div>
                    <div class="fs-4 fw-bold">{{ $stats['total_departments'] }}</div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    {{-- Recent Appointments --}}
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex align-items-center justify-content-between py-3">
                <span><i class="fas fa-calendar-check me-2"></i>Recent Appointments</span>
                <a href="{{ route('admin.appointments.index') }}" class="btn btn-sm btn-outline-primary">View All</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead><tr><th>Patient</th><th>Doctor</th><th>Date</th><th>Status</th></tr></thead>
                    <tbody>
                        @forelse($recentAppointments as $apt)
                        <tr>
                            <td>{{ $apt->patient_name }}</td>
                            <td>{{ $apt->doctor?->name ?? 'N/A' }}</td>
                            <td>{{ $apt->appointment_date->format('M d, Y h:i A') }}</td>
                            <td>
                                <span class="badge bg-{{ $apt->status === 'confirmed' ? 'success' : ($apt->status === 'pending' ? 'warning' : ($apt->status === 'completed' ? 'info' : 'danger')) }}">
                                    {{ ucfirst($apt->status) }}
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="text-center text-muted py-4">No appointments yet</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Recent Messages --}}
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header d-flex align-items-center justify-content-between py-3">
                <span><i class="fas fa-envelope me-2"></i>Recent Messages</span>
                <a href="{{ route('admin.messages.index') }}" class="btn btn-sm btn-outline-primary">View All</a>
            </div>
            <div class="card-body p-0">
                @forelse($recentMessages as $msg)
                <div class="p-3 border-bottom {{ $msg->status === 'unread' ? 'bg-light' : '' }}">
                    <div class="d-flex justify-content-between align-items-start">
                        <strong class="small">{{ $msg->name }}</strong>
                        <span class="badge bg-{{ $msg->status === 'unread' ? 'danger' : ($msg->status === 'read' ? 'secondary' : 'success') }} small">
                            {{ ucfirst($msg->status) }}
                        </span>
                    </div>
                    <div class="small text-muted">{{ $msg->subject }}</div>
                    <div class="text-muted small mt-1">{{ $msg->created_at->diffForHumans() }}</div>
                </div>
                @empty
                <div class="p-4 text-center text-muted">No messages yet</div>
                @endforelse
            </div>
        </div>
    </div>
</div>

{{-- Revenue Row --}}
<div class="row g-4 mt-1">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header d-flex align-items-center justify-content-between py-3">
                <span><i class="fas fa-file-invoice-dollar me-2"></i>Recent Billing</span>
                <a href="{{ route('admin.billings.index') }}" class="btn btn-sm btn-outline-primary">View All</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead><tr><th>Invoice</th><th>Patient</th><th>Doctor</th><th>Amount</th><th>Status</th><th>Date</th></tr></thead>
                    <tbody>
                        @forelse($recentBillings as $bill)
                        <tr>
                            <td><code>{{ $bill->invoice_number }}</code></td>
                            <td>{{ $bill->patient?->name ?? 'N/A' }}</td>
                            <td>{{ $bill->doctor?->name ?? 'N/A' }}</td>
                            <td>${{ number_format($bill->total, 2) }}</td>
                            <td>
                                <span class="badge bg-{{ $bill->status === 'paid' ? 'success' : ($bill->status === 'unpaid' ? 'danger' : 'warning') }}">
                                    {{ ucfirst($bill->status) }}
                                </span>
                            </td>
                            <td>{{ $bill->billing_date->format('M d, Y') }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="6" class="text-center text-muted py-4">No billing records yet</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
