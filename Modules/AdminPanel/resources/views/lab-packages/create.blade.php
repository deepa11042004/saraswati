@extends('adminpanel::layouts.app')

@section('content')
<div class="container">
    <h4>Add Lab Package</h4>
    <form method="POST" action="{{ route('admin.lab-packages.store') }}">
        @csrf

        <div class="mb-3"><label>Code</label><input type="text" name="code" value="{{ old('code') }}" class="form-control"></div>
        <div class="mb-3"><label>Label</label><input type="text" name="label" value="{{ old('label') }}" class="form-control"></div>
        <div class="mb-3"><label>Price</label><input type="number" step="0.01" name="price" value="{{ old('price') }}" class="form-control"></div>
        <div class="mb-3"><label>Tests (comma-separated)</label><input type="text" name="tests_raw" value="{{ old('tests_raw') }}" class="form-control"></div>
        <button type="submit" class="btn btn-primary">Add</button>
    </form>
</div>
@endsection