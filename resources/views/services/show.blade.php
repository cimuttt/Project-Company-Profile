@extends('layouts.app')

@section('title', $service->name)

@section('content')
<section class="section">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
                <li class="breadcrumb-item"><a href="{{ route('services.index') }}">Layanan</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ $service->name }}</li>
            </ol>
        </nav>

        <div class="row g-5 align-items-start">
            <div class="col-lg-7">
                <img src="{{ asset($service->image) }}" alt="{{ $service->name }}" class="detail-image rounded shadow-sm">
            </div>
            <div class="col-lg-5">
                <span class="badge sector-badge mb-2">{{ $service->sector }}</span>
                <h1 class="h2 fw-bold">{{ $service->name }}</h1>
                <p class="lead">{{ $service->short_description }}</p>
                <p>{{ $service->description }}</p>

                <ul class="list-group list-group-flush mb-4">
                    <li class="list-group-item px-0"><strong>Sektor:</strong> {{ $service->sector }}</li>
                    <li class="list-group-item px-0"><strong>Area layanan:</strong> {{ $service->location }}</li>
                </ul>

                <a href="{{ route('contact') }}" class="btn btn-primary">Konsultasi Layanan Ini</a>
                <a href="{{ route('services.index') }}" class="btn btn-outline-secondary">Kembali</a>
            </div>
        </div>

        @if ($related->isNotEmpty())
            <h2 class="h4 fw-bold mt-5 mb-3">Layanan lain di {{ $service->sector }}</h2>
            <div class="row g-4">
                @foreach ($related as $item)
                    <div class="col-sm-6 col-lg-4">
                        @include('services._card', ['service' => $item])
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</section>
@endsection
