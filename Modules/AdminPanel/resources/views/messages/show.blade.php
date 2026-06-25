@extends('adminpanel::layouts.app')
@section('title', 'Message Details')
@section('page-title', 'Message from ' . $message->name)

@section('content')
<div class="card">
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-4"><strong>Name:</strong><p>{{ $message->name }}</p></div>
            <div class="col-md-4"><strong>Email:</strong><p>{{ $message->email }}</p></div>
            <div class="col-md-4"><strong>Phone:</strong><p>{{ $message->phone ?? 'N/A' }}</p></div>
            @if($message->subject)
            <div class="col-12"><strong>Subject:</strong><p>{{ $message->subject }}</p></div>
            @endif
            <div class="col-12"><strong>Message:</strong><p class="bg-light p-3 rounded">{{ $message->message }}</p></div>
            <div class="col-md-4"><strong>Status:</strong><p><span class="badge bg-{{ $message->status=='unread'?'warning':($message->status=='replied'?'success':'secondary') }}">{{ ucfirst($message->status ?? 'unread') }}</span></p></div>
            <div class="col-md-4"><strong>Received:</strong><p>{{ $message->created_at->format('M d, Y h:i A') }}</p></div>
        </div>
        <hr>
        <form action="{{ route('admin.messages.update', $message) }}" method="POST" class="d-inline">
            @csrf @method('PUT')
            <label class="form-label fw-bold">Update Status:</label>
            <div class="d-flex gap-2 align-items-center">
                <select name="status" class="form-select" style="width:auto;">
                    @foreach(['unread','read','replied'] as $s)
                        <option value="{{ $s }}" {{ ($message->status ?? 'unread') == $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-save me-1"></i>Update</button>
            </div>
        </form>
        <a href="{{ route('admin.messages.index') }}" class="btn btn-outline-secondary btn-sm mt-3">Back</a>
    </div>
</div>
@endsection
