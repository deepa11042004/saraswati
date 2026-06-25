@extends('adminpanel::layouts.app')
@section('title', 'Invoice Details')
@section('page-title', 'Invoice ' . $billing->invoice_number)

@section('content')
<div class="card">
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-4"><strong>Invoice Number:</strong><p>{{ $billing->invoice_number }}</p></div>
            <div class="col-md-4"><strong>Patient:</strong><p>{{ $billing->patient?->name ?? 'N/A' }}</p></div>
            <div class="col-md-4"><strong>Doctor:</strong><p>{{ $billing->doctor?->name ?? 'N/A' }}</p></div>
            <div class="col-12"><strong>Description:</strong><p>{{ $billing->description ?? 'N/A' }}</p></div>
            <div class="col-md-3"><strong>Amount:</strong><p>${{ number_format($billing->amount, 2) }}</p></div>
            <div class="col-md-3"><strong>Discount:</strong><p>${{ number_format($billing->discount, 2) }}</p></div>
            <div class="col-md-3"><strong>Tax:</strong><p>${{ number_format($billing->tax, 2) }}</p></div>
            <div class="col-md-3"><strong>Total:</strong><p class="fw-bold text-success">${{ number_format($billing->total, 2) }}</p></div>
            <div class="col-md-4"><strong>Payment Method:</strong><p>{{ $billing->payment_method }}</p></div>
            <div class="col-md-4"><strong>Status:</strong><p><span class="badge bg-{{ $billing->status=='paid'?'success':($billing->status=='unpaid'?'danger':($billing->status=='partial'?'warning':'info')) }}">{{ ucfirst($billing->status) }}</span></p></div>
            <div class="col-md-4"><strong>Billing Date:</strong><p>{{ $billing->billing_date?->format('M d, Y') }}</p></div>
            <div class="col-md-4"><strong>Due Date:</strong><p>{{ $billing->due_date?->format('M d, Y') ?? 'N/A' }}</p></div>
            <div class="col-md-4"><strong>Paid Date:</strong><p>{{ $billing->paid_date?->format('M d, Y') ?? 'N/A' }}</p></div>
            @if($billing->notes)
            <div class="col-12"><strong>Notes:</strong><p>{{ $billing->notes }}</p></div>
            @endif
        </div>
        <a href="{{ route('admin.billings.edit', $billing) }}" class="btn btn-primary btn-sm"><i class="fas fa-edit me-1"></i>Edit</a>
        <a href="{{ route('admin.billings.index') }}" class="btn btn-outline-secondary btn-sm ms-2">Back</a>
    </div>
</div>
@endsection
