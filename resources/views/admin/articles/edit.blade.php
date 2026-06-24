@extends('admin.layouts.app')

@section('title', 'Edit Artikel')

@section('content')

<div class="mb-4">
    <h4 class="fw-bold mb-0">Edit Artikel</h4>
    <small class="text-muted">Ubah data artikel di bawah</small>
</div>

<div class="card shadow-sm p-4" style="max-width: 700px;">
    <form action="{{ url('/admin/articles/' . $article->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label fw-semibold">Judul</label>
            <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
                value="{{ old('title', $article->title) }}">
            @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Kategori</label>
            <input type="text" name="category" class="form-control @error('category') is-invalid @enderror"
                value="{{ old('category', $article->category) }}">
            @error('category') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Isi Artikel</label>
            <textarea name="content" rows="6" class="form-control @error('content') is-invalid @enderror">{{ old('content', $article->content) }}</textarea>
            @error('content') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-4">
            <label class="form-label fw-semibold">Gambar</label>
            @if($article->image)
                <div class="mb-2">
                    <img src="{{ asset('storage/' . $article->image) }}" height="80" style="border-radius:8px;">
                    <small class="text-muted d-block mt-1">Gambar saat ini. Upload baru untuk mengganti.</small>
                </div>
            @endif
            <input type="file" name="image" class="form-control @error('image') is-invalid @enderror" accept="image/*">
            @error('image') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary">Update</button>
            <a href="{{ url('/admin/articles') }}" class="btn btn-outline-secondary" style="border-radius:30px; padding: 8px 20px;">Batal</a>
        </div>
    </form>
</div>

@endsection