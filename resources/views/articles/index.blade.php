@extends('layouts.app')

@section('title', 'Berita')

@section('content')
<section class="hero py-5">
    <div class="container">
        <h1 class="fw-bold">Berita &amp; Kegiatan</h1>
        <p class="lead mb-0">Kabar terbaru seputar PUNDI Group.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="d-flex flex-wrap gap-2 mb-4">
            <a href="{{ route('articles.index') }}"
               class="btn btn-sm {{ $activeCategory ? 'btn-outline-primary' : 'btn-primary' }}">Semua</a>
            @foreach ($categories as $category)
                <a href="{{ route('articles.index', ['category' => $category]) }}"
                   class="btn btn-sm {{ $activeCategory === $category ? 'btn-primary' : 'btn-outline-primary' }}">{{ $category }}</a>
            @endforeach
        </div>

        <div class="row g-4">
            @forelse ($articles as $article)
                <div class="col-sm-6 col-lg-4">
                    @include('articles._card', ['article' => $article])
                </div>
            @empty
                <div class="col-12"><div class="alert alert-info">Belum ada berita.</div></div>
            @endforelse
        </div>

        <div class="mt-4">{{ $articles->links() }}</div>
    </div>
</section>
@endsection
