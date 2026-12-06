@extends('layouts.app')

@section('title', 'Layanan')

@section('content')
<section class="hero py-5">
    <div class="container">
        <h1 class="fw-bold">Layanan Kami</h1>
        <p class="lead mb-0">{{ $services->count() }} layanan dari enam sektor bisnis PUNDI Group.</p>
    </div>
</section>

<section class="section">
    <div class="container">

        {{-- Filter sektor --}}
        <div class="d-flex flex-wrap gap-2 mb-4">
            <a href="{{ route('services.index') }}"
               class="btn btn-sm {{ $activeSector ? 'btn-outline-primary' : 'btn-primary' }}">Semua</a>
            @foreach ($sectors as $sector)
                <a href="{{ route('services.index', ['sector' => $sector]) }}"
                   class="btn btn-sm {{ $activeSector === $sector ? 'btn-primary' : 'btn-outline-primary' }}">
                    {{ $sector }}
                </a>
            @endforeach
        </div>

        <div class="row g-4">
            @forelse ($services as $service)
                <div class="col-sm-6 col-lg-4">
                    @include('services._card', ['service' => $service])
                </div>
            @empty
                <div class="col-12">
                    <div class="alert alert-info">Belum ada data layanan. Jalankan <code>php artisan db:seed</code>.</div>
                </div>
            @endforelse
        </div>
    </div>
</section>
@endsection
