@extends('layouts.app')

@section('title', $article->title)

@section('content')
<section class="section">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
                <li class="breadcrumb-item"><a href="{{ route('articles.index') }}">Berita</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ \Illuminate\Support\Str::limit($article->title, 40) }}</li>
            </ol>
        </nav>

        <div class="row g-5">
            <article class="col-lg-8">
                <span class="badge sector-badge mb-2">{{ $article->category }}</span>
                <h1 class="h2 fw-bold">{{ $article->title }}</h1>
                <p class="text-muted small">{{ $article->published_at?->translatedFormat('l, d F Y') }}</p>

                @if ($article->image)
                    <img src="{{ asset($article->image) }}" alt="{{ $article->title }}" class="detail-image rounded shadow-sm mb-4">
                @endif

                <p class="lead">{{ $article->excerpt }}</p>
                <div class="article-content">{{ $article->content }}</div>

                <a href="{{ route('articles.index') }}" class="btn btn-outline-secondary mt-4">Kembali ke daftar berita</a>
            </article>

            <aside class="col-lg-4">
                <h2 class="h5 fw-bold mb-3">Berita Lainnya</h2>
                <div class="list-group shadow-sm">
                    @forelse ($latest as $item)
                        <a href="{{ route('articles.show', $item) }}" class="list-group-item list-group-item-action">
                            <div class="fw-semibold">{{ $item->title }}</div>
                            <small class="text-muted">{{ $item->published_at?->translatedFormat('d M Y') }}</small>
                        </a>
                    @empty
                        <div class="list-group-item text-muted">Belum ada berita lain.</div>
                    @endforelse
                </div>
            </aside>
        </div>
    </div>
</section>
@endsection
