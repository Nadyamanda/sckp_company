@extends('layouts.app')

@section('content')

<div class="hero text-center position-relative overflow-hidden">
    <div style="font-size: 55px;">🌐</div>
    <h1 class="display-4 fw-bold">PT. Sumber Cemerlang Kencana Permai</h1>
    <p class="lead">Perusahaan Jasa Konstruksi & Telekomunikasi Fiber Optik</p>
    <a href="/about" class="btn btn-primary mt-3">Learn More</a>
</div>

<div class="row text-center mt-5">
    <div class="col-md-4 mb-3">
        <div class="card shadow-sm p-4 h-100">
            <h2 class="fw-bold text-primary">1989</h2>
            <p class="mb-0 text-secondary">Berdiri sejak tahun</p>
        </div>
    </div>

    <div class="col-md-4 mb-3">
        <div class="card shadow-sm p-4 h-100">
            <h2 class="fw-bold text-primary">30+</h2>
            <p class="mb-0 text-secondary">Tahun pengalaman</p>
        </div>
    </div>

    <div class="col-md-4 mb-3">
        <div class="card shadow-sm p-4 h-100">
            <h2 class="fw-bold text-primary">FO</h2>
            <p class="mb-0 text-secondary">Fokus jaringan Fiber Optik</p>
        </div>
    </div>
</div>

<div class="mt-5 text-center">
    <h2 class="fw-bold">Tentang Kami</h2>
    <p class="text-secondary">
        Berdiri sejak tahun 1989, SCKP bergerak di bidang konstruksi, instalasi,
        dan pengembangan jaringan telekomunikasi khususnya Fiber Optik.
    </p>
</div>

<div class="mt-5">
    <h2 class="text-center fw-bold mb-4">Layanan Kami</h2>

    <div class="row text-center">
        <div class="col-md-3 mb-4">
            <div class="card shadow-sm p-4 h-100 service-card">
                <div class="fs-1 mb-3">🏗️</div>
                <h5 class="fw-bold">Konstruksi</h5>
                <p class="text-secondary">Pembangunan jaringan telekomunikasi</p>
            </div>
        </div>

        <div class="col-md-3 mb-4">
            <div class="card shadow-sm p-4 h-100 service-card">
                <div class="fs-1 mb-3">🔧</div>
                <h5 class="fw-bold">Instalasi</h5>
                <p class="text-secondary">Pemasangan Fiber Optik</p>
            </div>
        </div>

        <div class="col-md-3 mb-4">
            <div class="card shadow-sm p-4 h-100 service-card">
                <div class="fs-1 mb-3">👷</div>
                <h5 class="fw-bold">Teknis</h5>
                <p class="text-secondary">Penyedia tenaga ahli</p>
            </div>
        </div>

        <div class="col-md-3 mb-4">
            <div class="card shadow-sm p-4 h-100 service-card">
                <div class="fs-1 mb-3">📦</div>
                <h5 class="fw-bold">Material</h5>
                <p class="text-secondary">Pengadaan kebutuhan proyek</p>
            </div>
        </div>
    </div>
</div>

@endsection