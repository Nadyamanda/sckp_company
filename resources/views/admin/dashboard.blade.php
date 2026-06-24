@extends('admin.layouts.app')

@section('title', 'Dashboard')

@section('content')

<div class="mb-4">
    <h4 class="fw-bold mb-1">Dashboard</h4>
    <p class="text-muted mb-4">Selamat datang, {{ session('admin_name') }}!</p>
</div>

<div class="row">
    <div class="col-md-3 mb-4">
        <div class="card p-4 shadow-sm" style="background: linear-gradient(135deg, #1e3c72, #2a5298); color:white;">
            <h2 class="fw-bold">{{ $totalArticles }}</h2>
            <p class="mb-0">Total Artikel</p>
        </div>
    </div>
    <div class="col-md-3 mb-4">
        <div class="card p-4 shadow-sm" style="background: linear-gradient(135deg, #134e5e, #71b280); color:white;">
            <h2 class="fw-bold">{{ $totalServices }}</h2>
            <p class="mb-0">Total Layanan</p>
        </div>
    </div>
</div>

@endsection