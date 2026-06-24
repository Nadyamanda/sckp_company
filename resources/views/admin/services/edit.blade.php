@extends('admin.layouts.app')

@section('title', 'Edit Layanan')

@section('content')

<div class="mb-4">
    <h4 class="fw-bold mb-0">Edit Layanan</h4>
    <small class="text-muted">Ubah data layanan di bawah</small>
</div>

<div class="card shadow-sm p-4" style="max-width: 700px;">
    <form action="{{ url('/admin/services/' . $service->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label fw-semibold">Nama Layanan</label>
            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                value="{{ old('name', $service->name) }}">
            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Deskripsi</label>
            <textarea name="description" rows="4" class="form-control @error('description') is-invalid @enderror">{{ old('description', $service->description) }}</textarea>
            @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-4">
            <label class="form-label fw-semibold">Foto</label>
            @if($service->image)
                <div class="mb-2">
                    <img src="{{ asset('storage/' . $service->image) }}" height="80" style="border-radius:8px;">
                    <small class="text-muted d-block mt-1">Foto saat ini. Upload baru untuk mengganti.</small>
                </div>
            @endif
            <input type="file" name="image" class="form-control @error('image') is-invalid @enderror" accept="image/*">
            @error('image') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary">Update</button>
            <a href="{{ url('/admin/services') }}" class="btn btn-outline-secondary" style="border-radius:30px; padding: 8px 20px;">Batal</a>
        </div>
    </form>
</div>

@endsection