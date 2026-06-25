@extends('adminpanel::layouts.app')
@section('title', 'Contact Messages')
@section('page-title', 'Contact Messages')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <form method="GET" class="d-flex gap-2">
        <input type="text" name="search" class="form-control" placeholder="Search name or email..." value="{{ request('search') }}">
        <select name="status" class="form-select" style="width:auto;" onchange="this.form.submit()">
            <option value="">All Status</option>
            <option value="unread" {{ request('status') == 'unread' ? 'selected' : '' }}>Unread</option>
            <option value="read" {{ request('status') == 'read' ? 'selected' : '' }}>Read</option>
            <option value="replied" {{ request('status') == 'replied' ? 'selected' : '' }}>Replied</option>
        </select>
        <button class="btn btn-primary"><i class="fas fa-search"></i></button>
    </form>
</div>
<div class="card">
    <div class="card-body table-responsive">
        <table class="table table-hover align-middle">
            <thead><tr><th>Name</th><th>Email</th><th>Subject</th><th>Status</th><th>Date</th><th>Actions</th></tr></thead>
            <tbody>
                @forelse($messages as $msg)
                <tr class="{{ $msg->status == 'unread' ? 'fw-bold' : '' }}">
                    <td>{{ $msg->name }}</td>
                    <td>{{ $msg->email }}</td>
                    <td>{{ Str::limit($msg->subject ?? $msg->message, 40) }}</td>
                    <td><span class="badge bg-{{ $msg->status=='unread'?'warning':($msg->status=='replied'?'success':'secondary') }}">{{ ucfirst($msg->status ?? 'unread') }}</span></td>
                    <td>{{ $msg->created_at->format('M d, Y') }}</td>
                    <td>
                        <a href="{{ route('admin.messages.show', $msg) }}" class="btn btn-info btn-sm"><i class="fas fa-eye"></i></a>
                        <form action="{{ route('admin.messages.destroy', $msg) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this message?')">@csrf @method('DELETE')<button class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></button></form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center">No messages found.</td></tr>
                @endforelse
            </tbody>
        </table>
        {{ $messages->withQueryString()->links() }}
    </div>
</div>
@endsection
