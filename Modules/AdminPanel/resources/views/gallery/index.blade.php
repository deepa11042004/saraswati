@extends('adminpanel::layouts.app')
@section('title', 'Gallery')
@section('page-title', 'Gallery Management')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div></div>
    <a href="{{ route('admin.gallery.create') }}" class="btn btn-primary btn-sm"><i class="fas fa-plus me-1"></i>Add Image</a>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Image</th>
                    <th>Title</th>
                    <th>Status</th>
                    <th width="140">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($galleries as $gallery)
                <tr>
                    <td>{{ $gallery->id }}</td>
                    <td>
                        <img src="{{ asset($gallery->image_path) }}" alt="{{ $gallery->title }}" style="width: 80px; height: 80px; object-fit: cover;" class="rounded">
                    </td>
                    <td>{{ $gallery->title }}</td>
                    <td>
                        <span class="badge bg-{{ $gallery->is_active ? 'success' : 'secondary' }}">
                            {{ $gallery->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </td>
                    <td>
                        <form method="POST" action="{{ route('admin.gallery.destroy', $gallery) }}" class="d-inline" onsubmit="return confirm('Delete this image?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-outline-danger btn-sm"><i class="fas fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center text-muted py-4">No images found</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($galleries->hasPages())
    <div class="card-footer">{{ $galleries->links() }}</div>
    @endif
</div>
@endsection