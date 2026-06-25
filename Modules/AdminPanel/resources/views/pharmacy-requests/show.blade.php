@extends('adminpanel::layouts.app')
@section('title', 'Pharmacy Request Details')
@section('page-title', 'Pharmacy Request Details')

@section('content')
<div class="card">
    <div class="card-body">
        <h5>{{ $pharmacyRequest->name }} ({{ $pharmacyRequest->email }})</h5>
        <p><strong>Phone:</strong> {{ $pharmacyRequest->phone }}</p>
        <p><strong>Items:</strong> {{ $pharmacyRequest->items ?? '--' }}</p>
        <p><strong>Notes:</strong> {{ $pharmacyRequest->notes ?? '--' }}</p>
        @if($pharmacyRequest->prescription_path)
        <p><strong>Prescription:</strong> <a href="{{ asset('storage/' . $pharmacyRequest->prescription_path) }}" target="_blank">Download</a></p>
        @endif
        <p><strong>Created:</strong> {{ $pharmacyRequest->created_at->format('Y-m-d H:i') }}</p>

        <form method="POST" action="{{ route('admin.pharmacy-requests.update', $pharmacyRequest) }}" class="row g-2 align-items-end">
            @csrf @method('PUT')
            <div class="col-md-3">
                <select name="status" class="form-select form-select-sm">
                    @foreach(['pending','processing','completed','cancelled'] as $status)
                    <option value="{{ $status }}" {{ $pharmacyRequest->status === $status ? 'selected' : '' }}>{{ ucfirst($status) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-auto"><button class="btn btn-primary btn-sm">Update Status</button></div>
        </form>

        <a href="{{ route('admin.pharmacy-requests.index') }}" class="btn btn-secondary btn-sm mt-3">Back to list</a>
    </div>
</div>
@endsection