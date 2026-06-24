@extends('layouts.app')

@section('content')

<h1 class="mb-5 text-center fw-bold">Layanan Kami</h1>

<div class="row">
    @foreach($services as $service)
    <div class="col-md-3 mb-4">
        <div class="card shadow-sm h-100 service-card">
            @if($service->image)
                <img src="{{ asset('storage/' . $service->image) }}"
                    class="card-img-top" style="height:180px; object-fit:cover;">
            @endif
            <div class="card-body text-center">
                <h5 class="fw-bold">{{ $service->name }}</h5>
                <p class="text-secondary">{{ $service->description }}</p>
            </div>
        </div>
    </div>
    @endforeach
</div>

@endsection