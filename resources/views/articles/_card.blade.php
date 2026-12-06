{{-- Kartu satu berita; dipakai di beranda, daftar berita, dan berita lainnya --}}
<div class="card service-card article-card h-100 shadow-sm">
    @if ($article->image)
        <img src="{{ asset($article->image) }}" class="card-img-top" alt="{{ $article->title }}">
    @endif
    <div class="card-body d-flex flex-column">
        <div class="d-flex justify-content-between align-items-center mb-2">
            <span class="badge sector-badge">{{ $article->category }}</span>
            <small class="text-muted">{{ $article->published_at?->translatedFormat('d M Y') }}</small>
        </div>
        <h5 class="card-title">{{ $article->title }}</h5>
        <p class="card-text text-muted small flex-grow-1">{{ $article->excerpt }}</p>
        <a href="{{ route('articles.show', $article) }}" class="btn btn-sm btn-outline-primary align-self-start">Baca selengkapnya</a>
    </div>
</div>
