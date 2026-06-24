@extends('layouts.app')

@section('content')

<h1 class="mb-5 text-center fw-bold">Berita & Artikel</h1>

<div class="row">

    <div class="col-md-6 mb-4">
        <div class="card shadow-sm p-4 h-100">
            <small class="text-muted">Konstruksi</small>

            <h4 class="mt-2 fw-bold">
                Pembangunan Jaringan Fiber Optik di Indonesia
            </h4>

            <p class="mt-3 text-secondary">
                PT. Sumber Cemerlang Kencana Permai (SCKP) terus berperan aktif dalam pembangunan jaringan fiber optik
                di berbagai wilayah Indonesia. Dengan pengalaman sejak tahun 1989, SCKP menghadirkan solusi konstruksi
                telekomunikasi yang handal dan berkualitas.
            </p>

            <a href="{{ url('/article/1') }}" class="btn btn-primary mt-3">
                Detail
            </a>
        </div>
    </div>

    <div class="col-md-6 mb-4">
        <div class="card shadow-sm p-4 h-100">
            <small class="text-muted">Teknologi</small>

            <h4 class="mt-2 fw-bold">
                Peran SCKP dalam Infrastruktur Telekomunikasi
            </h4>

            <p class="mt-3 text-secondary">
                SCKP berkontribusi dalam pengembangan infrastruktur telekomunikasi modern, khususnya pada pemasangan
                dan pengembangan jaringan Fiber Optik. Perusahaan ini didukung tenaga teknis profesional dalam menjalankan
                berbagai proyek.
            </p>

            <a href="{{ url('/article/2') }}" class="btn btn-primary mt-3">
                Detail
            </a>
        </div>
    </div>

    <div class="col-md-6 mb-4">
        <div class="card shadow-sm p-4 h-100">
            <small class="text-muted">Perusahaan</small>

            <h4 class="mt-2 fw-bold">
                Komitmen terhadap Kualitas dan Profesionalisme
            </h4>

            <p class="mt-3 text-secondary">
                Sebagai perusahaan yang telah berdiri lebih dari tiga dekade, SCKP berkomitmen memberikan pelayanan terbaik.
                Profesionalisme, pengalaman, dan inovasi menjadi nilai utama dalam setiap pekerjaan yang dilakukan.
            </p>

            <a href="{{ url('/article/3') }}" class="btn btn-primary mt-3">
                Detail
            </a>
        </div>
    </div>

</div>

@endsection