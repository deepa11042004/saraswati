@extends('adminpanel::layouts.app')
@section('title', 'Pharmacy Requests')
@section('page-title', 'Pharmacy Requests')

@section('content')
<div class="card mb-3">
    <div class="card-body py-3">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-3"><input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm" placeholder="Search name/email/items"></div>
            <div class="col-md-2">
                <select name="status" class="form-select form-select-sm">
                    <option value="">All Status</option>
                    @foreach(['pending','processing','completed','cancelled'] as $s)
                    <option value="{{ $s }}" {{ request('status') === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-auto">
                <button class="btn btn-primary btn-sm">Filter</button>
                <a href="{{ route('admin.pharmacy-requests.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Items</th>
                    <th>Status</th>
                    <th>Created</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pharmacyRequests as $request)
                <tr>
                    <td>{{ $request->id }}</td>
                    <td>{{ $request->name }}</td>
                    <td>{{ $request->email }}</td>
                    <td>{{ $request->phone }}</td>
                    <td>{{ \Illuminate\Support\Str::limit($request->items ?? '-', 40) }}</td>
                    <td><span class="badge bg-{{ $request->status === 'pending' ? 'warning' : ($request->status === 'processing' ? 'info' : ($request->status === 'completed' ? 'success' : 'danger')) }}">{{ ucfirst($request->status) }}</span></td>
                    <td>{{ $request->created_at->format('Y-m-d H:i') }}</td>
                    <td>
                        <a href="{{ route('admin.pharmacy-requests.show', $request) }}" class="btn btn-sm btn-outline-info"><i class="fas fa-eye"></i></a>
                        <form method="POST" action="{{ route('admin.pharmacy-requests.destroy', $request) }}" class="d-inline" onsubmit="return confirm('Delete this pharmacy request?');">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center text-muted">No pharmacy requests found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($pharmacyRequests->hasPages())<div class="card-footer">{{ $pharmacyRequests->links() }}</div>@endif
</div>
@endsection