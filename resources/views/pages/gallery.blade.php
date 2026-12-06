@extends('layouts.app')

@section('title', 'Galeri')

@section('content')
<section class="hero py-5">
    <div class="container">
        <h1 class="fw-bold">Galeri</h1>
        <p class="lead mb-0">Dokumentasi proyek, fasilitas, dan kegiatan PUNDI Group.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="d-flex flex-wrap gap-2 mb-4">
            <a href="{{ route('gallery') }}"
               class="btn btn-sm {{ $activeCategory ? 'btn-outline-primary' : 'btn-primary' }}">Semua</a>
            @foreach ($categories as $category)
                <a href="{{ route('gallery', ['category' => $category]) }}"
                   class="btn btn-sm {{ $activeCategory === $category ? 'btn-primary' : 'btn-outline-primary' }}">{{ $category }}</a>
            @endforeach
        </div>

        <div class="row g-4">
            @forelse ($galleries as $gallery)
                <div class="col-sm-6 col-lg-4">
                    <figure class="card service-card shadow-sm h-100 mb-0">
                        <img src="{{ asset($gallery->image) }}" alt="{{ $gallery->title }}" class="card-img-top gallery-thumb">
                        <figcaption class="card-body">
                            <span class="badge sector-badge mb-1">{{ $gallery->category }}</span>
                            <h2 class="h6 fw-semibold mb-1">{{ $gallery->title }}</h2>
                            @if ($gallery->description)
                                <p class="small text-muted mb-1">{{ $gallery->description }}</p>
                            @endif
                            <small class="text-muted">{{ $gallery->taken_at?->translatedFormat('d F Y') }}</small>
                        </figcaption>
                    </figure>
                </div>
            @empty
                <div class="col-12"><div class="alert alert-info">Belum ada foto.</div></div>
            @endforelse
        </div>

        <div class="mt-4">{{ $galleries->links() }}</div>
    </div>
</section>
@endsection
