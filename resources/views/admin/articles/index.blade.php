@extends('admin.layouts.app')

@section('title', 'Kelola Artikel')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-0">Kelola Artikel</h4>
        <small class="text-muted">Daftar semua artikel</small>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ url('/admin/articles/pdf') }}" class="btn btn-danger" style="border-radius:30px; padding: 8px 20px;">
            🖨️ Cetak PDF
        </a>
        <a href="{{ url('/admin/articles/create') }}" class="btn btn-primary">+ Tambah Artikel</a>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th class="ps-4">No</th>
                    <th>Judul</th>
                    <th>Kategori</th>
                    <th>Gambar</th>
                    <th>Tanggal</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($articles as $index => $article)
                <tr>
                    <td class="ps-4">{{ $index + 1 }}</td>
                    <td>{{ $article->title }}</td>
                    <td><span class="badge bg-secondary">{{ $article->category }}</span></td>
                    <td>
                        @if($article->image)
                            <img src="{{ asset('storage/' . $article->image) }}" width="60" height="40" style="object-fit:cover; border-radius:5px;">
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                    <td>{{ $article->created_at->format('d M Y') }}</td>
                    <td class="text-center">
                        <a href="{{ url('/admin/articles/' . $article->id . '/edit') }}" class="btn btn-sm btn-warning me-1">Edit</a>
                        <form action="{{ url('/admin/articles/' . $article->id) }}" method="POST" class="d-inline"
                            onsubmit="return confirm('Yakin hapus artikel ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center text-muted py-4">Belum ada artikel.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection