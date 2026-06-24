@extends('admin.layouts.app')

@section('title', 'Tambah Layanan')

@section('content')

<div class="mb-4">
    <h4 class="fw-bold mb-0">Tambah Layanan</h4>
    <small class="text-muted">Isi form di bawah untuk menambah layanan baru</small>
</div>

<div class="card shadow-sm p-4" style="max-width: 700px;">
    <form action="{{ url('/admin/services') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label class="form-label fw-semibold">Nama Layanan</label>
            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                value="{{ old('name') }}" placeholder="Nama layanan">
            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Deskripsi</label>
            <textarea name="description" rows="4" class="form-control @error('description') is-invalid @enderror"
                placeholder="Deskripsi layanan...">{{ old('description') }}</textarea>
            @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-4">
            <label class="form-label fw-semibold">Foto <span class="text-muted fw-normal">(opsional)</span></label>
            <input type="file" name="image" class="form-control @error('image') is-invalid @enderror" accept="image/*">
            @error('image') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ url('/admin/services') }}" class="btn btn-outline-secondary" style="border-radius:30px; padding: 8px 20px;">Batal</a>
        </div>
    </form>
</div>

@endsection