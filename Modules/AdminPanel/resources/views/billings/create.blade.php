@extends('adminpanel::layouts.app')
@section('title', 'Create Invoice')
@section('page-title', 'Create Invoice')

@section('content')
<div class="card">
    <div class="card-body">
        <form action="{{ route('admin.billings.store') }}" method="POST">
            @csrf
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Patient <span class="text-danger">*</span></label>
                    <select name="patient_id" class="form-select @error('patient_id') is-invalid @enderror" required>
                        <option value="">Select Patient</option>
                        @foreach($patients as $p)<option value="{{ $p->id }}" {{ old('patient_id') == $p->id ? 'selected' : '' }}>{{ $p->name }}</option>@endforeach
                    </select>
                    @error('patient_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label">Doctor</label>
                    <select name="doctor_id" class="form-select">
                        <option value="">Select Doctor</option>
                        @foreach($doctors as $d)<option value="{{ $d->id }}" {{ old('doctor_id') == $d->id ? 'selected' : '' }}>{{ $d->name }}</option>@endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Appointment</label>
                    <select name="appointment_id" class="form-select">
                        <option value="">Select Appointment</option>
                        @foreach($appointments as $a)<option value="{{ $a->id }}" {{ old('appointment_id') == $a->id ? 'selected' : '' }}>#{{ $a->id }} - {{ $a->patient_name ?? '' }}</option>@endforeach
                    </select>
                </div>
                <div class="col-12">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="2">{{ old('description') }}</textarea>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Amount <span class="text-danger">*</span></label>
                    <input type="number" step="0.01" name="amount" class="form-control @error('amount') is-invalid @enderror" value="{{ old('amount') }}" required>
                    @error('amount')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-3">
                    <label class="form-label">Discount</label>
                    <input type="number" step="0.01" name="discount" class="form-control" value="{{ old('discount', 0) }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Tax</label>
                    <input type="number" step="0.01" name="tax" class="form-control" value="{{ old('tax', 0) }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Payment Method <span class="text-danger">*</span></label>
                    <select name="payment_method" class="form-select" required>
                        @foreach(['Cash','Card','Insurance','Online','Other'] as $m)
                            <option value="{{ $m }}" {{ old('payment_method') == $m ? 'selected' : '' }}>{{ $m }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        @foreach(['unpaid','paid','partial','refunded'] as $s)
                            <option value="{{ $s }}" {{ old('status', 'unpaid') == $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Billing Date <span class="text-danger">*</span></label>
                    <input type="date" name="billing_date" class="form-control" value="{{ old('billing_date', date('Y-m-d')) }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Due Date</label>
                    <input type="date" name="due_date" class="form-control" value="{{ old('due_date') }}">
                </div>
                <div class="col-12">
                    <label class="form-label">Notes</label>
                    <textarea name="notes" class="form-control" rows="2">{{ old('notes') }}</textarea>
                </div>
            </div>
            <div class="mt-3">
                <button type="submit" class="btn btn-success"><i class="fas fa-save me-1"></i>Create Invoice</button>
                <a href="{{ route('admin.billings.index') }}" class="btn btn-outline-secondary ms-2">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
