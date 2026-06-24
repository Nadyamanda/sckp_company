@extends('layouts.app')

@section('content')

<h1 class="mb-3 text-center fw-bold">Kontak Kami</h1>
<p class="text-center text-muted mb-5">Informasi alamat dan kontak PT. Sumber Cemerlang Kencana Permai</p>

<div class="row">

    <div class="col-md-6 mb-4">
        <div class="card shadow-sm p-4 h-100">
            <div class="mb-3 fs-1">📍</div>
            <h4 class="fw-bold">Address</h4>

            <h6 class="fw-bold mt-4 mb-1">OPERATIONAL OFFICE</h6>
            <p class="mb-1">Taman Kebon Jeruk Intercon,</p>
            <p class="mb-1 text-secondary">Blok AA1 No. 19 – 20 Meruya Selatan,</p>
            <p class="text-secondary">Jakarta Barat 11610</p>

            <h6 class="fw-bold mt-4 mb-1">LEGAL OFFICE</h6>
            <p class="mb-1">Jl. Hidup Baru No. 273</p>
            <p class="text-secondary">Pademangan Barat, Jakarta Utara 14420</p>
        </div>
    </div>

    <div class="col-md-6 mb-4">
        <div class="card shadow-sm p-4 h-100">
            <div class="mb-3 fs-1">💬</div>
            <h4 class="fw-bold">Contact</h4>

            <p class="mt-4 mb-2">
                <strong>Tel:</strong> (021) 5873314 / 5846803
            </p>

            <p class="mb-2">
                <strong>Fax:</strong> (021) 5873313
            </p>

            <p class="mb-0">
                <strong>Email:</strong> project@sckp.co.id
            </p>
        </div>
    </div>

</div>

@endsection