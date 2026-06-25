@extends('adminpanel::layouts.app')

@section('content')
<div class="container">
    <h4>Lab Packages</h4>
    <a href="{{ route('admin.lab-packages.create') }}" class="btn btn-primary mb-3">Add Package</a>
    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Code</th>
                <th>Label</th>
                <th>Price</th>
                <th>Tests</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($packages as $package)
            <tr>
                <td>{{ $package->id }}</td>
                <td>{{ $package->code }}</td>
                <td>{{ $package->label }}</td>
                <td>{{ $package->price }}</td>
                <td>{{ implode(', ', $package->tests) }}</td>
                <td>
                    <a href="{{ route('admin.lab-packages.edit', $package) }}" class="btn btn-sm btn-warning">Edit</a>
                    <form method="POST" action="{{ route('admin.lab-packages.destroy', $package) }}" style="display:inline-block;" onsubmit="return confirm('Delete?');">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection