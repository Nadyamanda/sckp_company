@extends('admin.layouts.app')

@section('title', 'Tambah Artikel')

@section('content')

<div class="mb-4">
    <h4 class="fw-bold mb-0">Tambah Artikel</h4>
    <small class="text-muted">Isi form di bawah untuk menambah artikel baru</small>
</div>

<div class="card shadow-sm p-4" style="max-width: 700px;">
    <form action="{{ url('/admin/articles') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label class="form-label fw-semibold">Judul</label>
            <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
                value="{{ old('title') }}" placeholder="Judul artikel">
            @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Kategori</label>
            <input type="text" name="category" class="form-control @error('category') is-invalid @enderror"
                value="{{ old('category') }}" placeholder="Contoh: Konstruksi, Teknologi">
            @error('category') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Isi Artikel</label>
            <textarea name="content" rows="6" class="form-control @error('content') is-invalid @enderror"
                placeholder="Tulis isi artikel di sini...">{{ old('content') }}</textarea>
            @error('content') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-4">
            <label class="form-label fw-semibold">Gambar <span class="text-muted fw-normal">(opsional)</span></label>
            <input type="file" name="image" class="form-control @error('image') is-invalid @enderror" accept="image/*">
            @error('image') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ url('/admin/articles') }}" class="btn btn-outline-secondary" style="border-radius:30px; padding: 8px 20px;">Batal</a>
        </div>
    </form>
</div>

@endsection