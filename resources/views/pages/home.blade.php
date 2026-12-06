@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
<section class="hero">
    <div class="container">
        <div class="row align-items-center g-4">
            <div class="col-lg-7">
                <p class="text-uppercase small fw-semibold text-warning mb-2">PT Pundi Puri Sejahtera</p>
                <h1 class="display-5 fw-bold">Solusi Terintegrasi untuk Indonesia yang Berkelanjutan</h1>
                <p class="lead my-4">
                    Teknologi, energi, talenta, konstruksi, logistik, dan perdagangan
                    dalam satu grup usaha: PUNDI Group.
                </p>
                <a href="{{ route('services.index') }}" class="btn btn-warning btn-lg me-2">Lihat Layanan</a>
                <a href="{{ route('contact') }}" class="btn btn-outline-light btn-lg">Hubungi Kami</a>
            </div>
            <div class="col-lg-5">
                <div class="row text-center g-3">
                    <div class="col-6">
                        <div class="stat">{{ $totalSectors }}</div>
                        <div class="small">Sektor Bisnis</div>
                    </div>
                    <div class="col-6">
                        <div class="stat">{{ $totalServices }}</div>
                        <div class="small">Layanan</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">Layanan Unggulan</h2>
            <p class="text-muted">Beberapa layanan yang paling banyak dipercaya mitra kami.</p>
        </div>

        <div class="row g-4">
            @foreach ($featured as $service)
                <div class="col-md-4">
                    @include('services._card', ['service' => $service])
                </div>
            @endforeach
        </div>

        <div class="text-center mt-5">
            <a href="{{ route('services.index') }}" class="btn btn-primary">Semua Layanan</a>
        </div>
    </div>
</section>

@if ($latestArticles->isNotEmpty())
<section class="section bg-white">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-4">
            <div>
                <h2 class="section-title">Berita Terbaru</h2>
                <p class="text-muted mb-0">Kabar dan kegiatan terkini dari PUNDI Group.</p>
            </div>
            <a href="{{ route('articles.index') }}" class="btn btn-outline-primary">Semua Berita</a>
        </div>
        <div class="row g-4">
            @foreach ($latestArticles as $article)
                <div class="col-md-4">
                    @include('articles._card', ['article' => $article])
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif
@endsection
