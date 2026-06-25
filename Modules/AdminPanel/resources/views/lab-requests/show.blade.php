@extends('adminpanel::layouts.app')
@section('title', 'Lab Request Details')
@section('page-title', 'Lab Request Details')

@section('content')
<div class="card">
    <div class="card-body">
        <h5>{{ $labRequest->name }} ({{ $labRequest->email }})</h5>
        <p><strong>Phone:</strong> {{ $labRequest->phone }}</p>
        <p><strong>Package:</strong> {{ $labRequest->package ?? 'Custom' }}</p>
        <p><strong>Tests:</strong> {{ implode(', ', $labRequest->tests ?? []) }}</p>
        <p><strong>Notes:</strong> {{ $labRequest->notes ?? '--' }}</p>
        @if($labRequest->prescription_path)
        <p><strong>Prescription:</strong> <a href="{{ asset('storage/' . $labRequest->prescription_path) }}" target="_blank">Download</a></p>
        @endif
        <p><strong>Created:</strong> {{ $labRequest->created_at->format('Y-m-d H:i') }}</p>

        <form method="POST" action="{{ route('admin.lab-requests.update', $labRequest) }}" class="row g-2 align-items-end">
            @csrf @method('PUT')
            <div class="col-md-3">
                <select name="status" class="form-select form-select-sm">
                    @foreach(['pending','processing','completed','cancelled'] as $status)
                    <option value="{{ $status }}" {{ $labRequest->status === $status ? 'selected' : '' }}>{{ ucfirst($status) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-auto"><button class="btn btn-primary btn-sm">Update Status</button></div>
        </form>

        <a href="{{ route('admin.lab-requests.index') }}" class="btn btn-secondary btn-sm mt-3">Back to list</a>
    </div>
</div>
@endsection