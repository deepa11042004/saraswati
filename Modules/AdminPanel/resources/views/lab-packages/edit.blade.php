@extends('adminpanel::layouts.app')

@section('content')
<div class="container">
    <h4>Edit Lab Package</h4>
    <form method="POST" action="{{ route('admin.lab-packages.update', $labPackage) }}">
        @csrf
        @method('PUT')

        <div class="mb-3"><label>Code</label><input type="text" name="code" value="{{ $labPackage->code }}" class="form-control" readonly></div>
        <div class="mb-3"><label>Label</label><input type="text" name="label" value="{{ old('label', $labPackage->label) }}" class="form-control"></div>
        <div class="mb-3"><label>Price</label><input type="number" step="0.01" name="price" value="{{ old('price', $labPackage->price) }}" class="form-control"></div>
        <div class="mb-3"><label>Tests (comma-separated)</label><input type="text" name="tests_raw" value="{{ old('tests_raw', implode(', ', $labPackage->tests)) }}" class="form-control"></div>
        <button type="submit" class="btn btn-primary">Save</button>
    </form>
</div>
@endsection