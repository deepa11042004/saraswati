@extends('adminpanel::layouts.app')
@section('title', 'Create Appointment')
@section('page-title', 'Create Appointment')

@section('content')
<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.appointments.store') }}">
            @csrf
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Patient Name <span class="text-danger">*</span></label>
                    <input type="text" name="patient_name" class="form-control" value="{{ old('patient_name') }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Patient Email <span class="text-danger">*</span></label>
                    <input type="email" name="patient_email" class="form-control" value="{{ old('patient_email') }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Patient Phone <span class="text-danger">*</span></label>
                    <input type="text" name="patient_phone" class="form-control" value="{{ old('patient_phone') }}" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Department</label>
                    <select name="department_id" class="form-select">
                        <option value="">Select</option>
                        @foreach($departments as $d)
                            <option value="{{ $d->id }}" {{ old('department_id') == $d->id ? 'selected' : '' }}>{{ $d->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Doctor</label>
                    <select name="doctor_id" class="form-select">
                        <option value="">Select</option>
                        @foreach($doctors as $doc)
                            <option value="{{ $doc->id }}" {{ old('doctor_id') == $doc->id ? 'selected' : '' }}>{{ $doc->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Date & Time <span class="text-danger">*</span></label>
                    <input type="datetime-local" name="appointment_date" class="form-control" value="{{ old('appointment_date') }}" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Patient Type <span class="text-danger">*</span></label>
                    <select name="patient_type" class="form-select" required>
                        @foreach(['New Patient','Returning Patient','Other'] as $t)
                            <option value="{{ $t }}" {{ old('patient_type') === $t ? 'selected' : '' }}>{{ $t }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Status <span class="text-danger">*</span></label>
                    <select name="status" class="form-select" required>
                        @foreach(['pending','confirmed','completed','cancelled'] as $s)
                            <option value="{{ $s }}" {{ old('status', 'pending') === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-9">
                    <label class="form-label">Message</label>
                    <textarea name="message" class="form-control" rows="2">{{ old('message') }}</textarea>
                </div>
            </div>
            <div class="mt-4">
                <button class="btn btn-primary"><i class="fas fa-save me-1"></i>Create Appointment</button>
                <a href="{{ route('admin.appointments.index') }}" class="btn btn-outline-secondary ms-2">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
