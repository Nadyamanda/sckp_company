@extends('admin.layouts.app')

@section('title', 'Profil Perusahaan')

@section('content')

<div class="mb-4">
    <h4 class="fw-bold mb-0">Profil Perusahaan</h4>
    <small class="text-muted">Edit informasi perusahaan</small>
</div>

<div class="card shadow-sm p-4" style="max-width: 700px;">
    <form action="{{ url('/admin/profile') }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label fw-semibold">Nama Perusahaan</label>
            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                value="{{ old('name', $profile->name) }}">
            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Visi</label>
            <textarea name="vision" rows="3" class="form-control @error('vision') is-invalid @enderror">{{ old('vision', $profile->vision) }}</textarea>
            @error('vision') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Misi</label>
            <textarea name="mission" rows="3" class="form-control @error('mission') is-invalid @enderror">{{ old('mission', $profile->mission) }}</textarea>
            @error('mission') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Sejarah</label>
            <textarea name="history" rows="5" class="form-control @error('history') is-invalid @enderror">{{ old('history', $profile->history) }}</textarea>
            @error('history') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-4">
            <label class="form-label fw-semibold">Alamat</label>
            <input type="text" name="address" class="form-control @error('address') is-invalid @enderror"
                value="{{ old('address', $profile->address) }}">
            @error('address') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
    </form>
</div>

@endsection