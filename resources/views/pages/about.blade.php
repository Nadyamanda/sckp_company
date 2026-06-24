@extends('layouts.app')

@section('content')

<h1 class="mb-5 text-center fw-bold">Tentang Kami</h1>

<div class="row justify-content-center">
    <div class="col-md-8">

        <div class="card shadow-sm p-4 mb-4">
            <h5 class="fw-bold text-primary">🏢 Nama Perusahaan</h5>
            <p class="text-secondary mb-0">{{ $profile->name }}</p>
        </div>

        <div class="card shadow-sm p-4 mb-4">
            <h5 class="fw-bold text-primary">🎯 Visi</h5>
            <p class="text-secondary mb-0">{{ $profile->vision }}</p>
        </div>

        <div class="card shadow-sm p-4 mb-4">
            <h5 class="fw-bold text-primary">📋 Misi</h5>
            <p class="text-secondary mb-0">{{ $profile->mission }}</p>
        </div>

        <div class="card shadow-sm p-4 mb-4">
            <h5 class="fw-bold text-primary">📖 Sejarah</h5>
            <p class="text-secondary mb-0">{{ $profile->history }}</p>
        </div>

        <div class="card shadow-sm p-4 mb-4">
            <h5 class="fw-bold text-primary">📍 Alamat</h5>
            <p class="text-secondary mb-0">{{ $profile->address }}</p>
        </div>

    </div>
</div>

@endsection