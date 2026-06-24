@extends('layouts.app')

@section('content')

<div class="container py-5">

    @if($id == 1)

        <h2 class="fw-bold mb-4">Pembangunan Jaringan Fiber Optik di Indonesia</h2>

        <p class="fs-5">
            PT. Sumber Cemerlang Kencana Permai (SCKP) terus berperan aktif dalam pembangunan jaringan fiber optik
            di berbagai wilayah Indonesia. Dengan pengalaman sejak tahun 1989, perusahaan telah menangani berbagai
            proyek telekomunikasi berskala nasional.
        </p>

    @elseif($id == 2)

        <h2 class="fw-bold mb-4">Peran SCKP dalam Infrastruktur Telekomunikasi</h2>

        <p class="fs-5">
            SCKP berkontribusi dalam pembangunan infrastruktur telekomunikasi modern melalui pemasangan jaringan
            Fiber Optik yang berkualitas dan didukung tenaga profesional. Berbagai proyek telah berhasil diselesaikan
            dengan standar mutu tinggi.
        </p>

    @elseif($id == 3)

        <h2 class="fw-bold mb-4">Komitmen terhadap Kualitas dan Profesionalisme</h2>

        <p class="fs-5">
            Sejak berdiri pada tahun 1989, SCKP selalu mengedepankan kualitas, profesionalisme, dan inovasi
            dalam setiap proyek yang dikerjakan demi memberikan hasil terbaik bagi seluruh pelanggan.
        </p>

    @else

        <h2>Artikel tidak ditemukan.</h2>

    @endif

    <a href="{{ url('/articles') }}" class="btn btn-secondary mt-4">
        ← Kembali
    </a>

</div>

@endsection