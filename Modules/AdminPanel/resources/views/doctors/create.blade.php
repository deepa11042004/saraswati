@extends('adminpanel::layouts.app')
@section('title', 'Add Doctor')
@section('page-title', 'Add Doctor')

@section('content')
<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.doctors.store') }}" enctype="multipart/form-data">
            @csrf
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Name <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Title</label>
                    <input type="text" name="title" class="form-control" value="{{ old('title') }}" placeholder="D.M.">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Specialization <span class="text-danger">*</span></label>
                    <input type="text" name="specialization" class="form-control" value="{{ old('specialization') }}" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Department <span class="text-danger">*</span></label>
                    <select name="department_id" class="form-select" required>
                        <option value="">Select</option>
                        @foreach($departments as $d)
                            <option value="{{ $d->id }}" {{ old('department_id') == $d->id ? 'selected' : '' }}>{{ $d->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Email <span class="text-danger">*</span></label>
                    <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Phone <span class="text-danger">*</span></label>
                    <input type="text" name="phone" class="form-control" value="{{ old('phone') }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Profile Photo <small class="text-muted">(Image only)</small></label>
                    <input type="file" name="photo" class="form-control" accept="image/*">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Certificates <small class="text-muted">(Images/PDFs, multiple allowed)</small></label>
                    <input type="file" name="certificates[]" class="form-control" multiple accept="image/*,application/pdf">
                </div>
                <div class="col-12">
                    <label class="form-label">Bio</label>
                    <textarea name="bio" class="form-control" rows="3">{{ old('bio') }}</textarea>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Work Days</label>
                    <div>
                        @foreach(['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'] as $day)
                        <div class="form-check form-check-inline">
                            <input type="checkbox" name="work_days[]" value="{{ $day }}" class="form-check-input" {{ in_array($day, old('work_days', [])) ? 'checked' : '' }}>
                            <label class="form-check-label small">{{ substr($day,0,3) }}</label>
                        </div>
                        @endforeach
                    </div>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Languages <small class="text-muted">(comma separated)</small></label>
                    <input type="text" name="languages" class="form-control" value="{{ old('languages') }}" placeholder="English, Spanish">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Degrees <small class="text-muted">(comma separated)</small></label>
                    <input type="text" name="degrees" class="form-control" value="{{ old('degrees') }}" placeholder="M.D., Ph.D.">
                </div>
                <div class="col-12">
                    <div class="form-check">
                        <input type="checkbox" name="is_active" class="form-check-input" id="is_active" checked>
                        <label class="form-check-label" for="is_active">Active</label>
                    </div>
                </div>
            </div>
            <div class="mt-4">
                <button class="btn btn-primary"><i class="fas fa-save me-1"></i>Create Doctor</button>
                <a href="{{ route('admin.doctors.index') }}" class="btn btn-outline-secondary ms-2">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
