@extends('adminpanel::layouts.app')
@section('title', 'Reports')
@section('page-title', 'Reports')

@section('content')
<div class="row g-4">
    <div class="col-md-6 col-lg-3">
        <div class="card text-center h-100">
            <div class="card-body">
                <i class="fas fa-calendar-check fa-3x text-primary mb-3"></i>
                <h5>Appointments Report</h5>
                <p class="text-muted">View appointment statistics with date range filtering</p>
                <a href="{{ route('admin.reports.appointments') }}" class="btn btn-primary">View Report</a>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-lg-3">
        <div class="card text-center h-100">
            <div class="card-body">
                <i class="fas fa-dollar-sign fa-3x text-success mb-3"></i>
                <h5>Revenue Report</h5>
                <p class="text-muted">Financial summary and billing breakdown</p>
                <a href="{{ route('admin.reports.revenue') }}" class="btn btn-success">View Report</a>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-lg-3">
        <div class="card text-center h-100">
            <div class="card-body">
                <i class="fas fa-user-md fa-3x text-info mb-3"></i>
                <h5>Doctors Report</h5>
                <p class="text-muted">Doctor performance and appointment counts</p>
                <a href="{{ route('admin.reports.doctors') }}" class="btn btn-info">View Report</a>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-lg-3">
        <div class="card text-center h-100">
            <div class="card-body">
                <i class="fas fa-building fa-3x text-warning mb-3"></i>
                <h5>Departments Report</h5>
                <p class="text-muted">Department statistics and doctor distribution</p>
                <a href="{{ route('admin.reports.departments') }}" class="btn btn-warning">View Report</a>
            </div>
        </div>
    </div>
</div>
@endsection
