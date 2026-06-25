@extends('adminpanel::layouts.app')
@section('title', 'Lab Requests')
@section('page-title', 'Lab Requests')

@section('content')
<div class="card mb-3">
    <div class="card-body py-3">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-3"><input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm" placeholder="Search name/email"></div>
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
                <a href="{{ route('admin.lab-requests.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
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
                    <th>Package/Test count</th>
                    <th>Status</th>
                    <th>Created</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($labRequests as $request)
                <tr>
                    <td>{{ $request->id }}</td>
                    <td>{{ $request->name }}</td>
                    <td>{{ $request->email }}</td>
                    <td>{{ $request->phone }}</td>
                    <td>{{ $request->package ?? 'Custom' }} / {{ count($request->tests ?? []) }}</td>
                    <td><span class="badge bg-{{ $request->status === 'pending' ? 'warning' : ($request->status === 'processing' ? 'info' : ($request->status === 'completed' ? 'success' : 'danger')) }}">{{ ucfirst($request->status) }}</span></td>
                    <td>{{ $request->created_at->format('Y-m-d H:i') }}</td>
                    <td>
                        <a href="{{ route('admin.lab-requests.show', $request) }}" class="btn btn-sm btn-outline-info"><i class="fas fa-eye"></i></a>
                        <form method="POST" action="{{ route('admin.lab-requests.destroy', $request) }}" class="d-inline" onsubmit="return confirm('Delete this lab request?');">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center text-muted">No lab requests found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($labRequests->hasPages())<div class="card-footer">{{ $labRequests->links() }}</div>@endif
</div>
@endsection