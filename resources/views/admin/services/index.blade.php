@extends('admin.layouts.app')

@section('title', 'Kelola Layanan')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-0">Kelola Layanan</h4>
        <small class="text-muted">Daftar semua layanan perusahaan</small>
    </div>
    <a href="{{ url('/admin/services/create') }}" class="btn btn-primary">+ Tambah Layanan</a>
</div>

<div class="card shadow-sm">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th class="ps-4">No</th>
                    <th>Foto</th>
                    <th>Nama Layanan</th>
                    <th>Deskripsi</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($services as $index => $service)
                <tr>
                    <td class="ps-4">{{ $index + 1 }}</td>
                    <td>
                        @if($service->image)
                            <img src="{{ asset('storage/' . $service->image) }}" width="70" height="50" style="object-fit:cover; border-radius:8px;">
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                    <td class="fw-semibold">{{ $service->name }}</td>
                    <td class="text-muted">{{ Str::limit($service->description, 60) }}</td>
                    <td class="text-center">
                        <a href="{{ url('/admin/services/' . $service->id . '/edit') }}" class="btn btn-sm btn-warning me-1">Edit</a>
                        <form action="{{ url('/admin/services/' . $service->id) }}" method="POST" class="d-inline"
                            onsubmit="return confirm('Yakin hapus layanan ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center text-muted py-4">Belum ada layanan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection