@extends('admin.layouts.app')

@section('title', 'Kelola Berita')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-body">
        <div class="d-flex flex-wrap gap-2 justify-content-between align-items-start mb-3">
            <form method="GET" class="d-flex gap-2">
                <input type="search" name="q" value="{{ request('q') }}" class="form-control" style="min-width: 220px" placeholder="Cari judul / kategori...">
                <select name="status" class="form-select w-auto">
                    <option value="">Semua status</option>
                    <option value="published" @selected(request('status') === 'published')>Terbit</option>
                    <option value="draft" @selected(request('status') === 'draft')>Draft</option>
                </select>
                <button class="btn btn-outline-primary"><i class="bi bi-search"></i></button>
            </form>
            <div class="d-flex gap-2">
                <a href="{{ route('admin.reports.articles', array_filter(['status' => request('status')])) }}" target="_blank" class="btn btn-outline-danger">
                    <i class="bi bi-file-earmark-pdf"></i> PDF
                </a>
                <a href="{{ route('admin.articles.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Tambah Berita</a>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th style="width: 50px">No</th>
                        <th>Gambar</th>
                        <th>Judul</th>
                        <th>Kategori</th>
                        <th>Tgl. Terbit</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($articles as $article)
                        <tr>
                            <td>{{ $articles->firstItem() + $loop->index }}</td>
                            <td>
                                @if ($article->image)
                                    <img src="{{ asset($article->image) }}" alt="" class="table-thumb">
                                @endif
                            </td>
                            <td>
                                <div class="fw-semibold">{{ $article->title }}</div>
                                <small class="text-muted">{{ \Illuminate\Support\Str::limit($article->excerpt, 70) }}</small>
                            </td>
                            <td>{{ $article->category }}</td>
                            <td class="text-nowrap">{{ $article->published_at?->translatedFormat('d M Y') ?? '-' }}</td>
                            <td>
                                <span class="badge {{ $article->is_published ? 'text-bg-success' : 'text-bg-secondary' }}">
                                    {{ $article->is_published ? 'Terbit' : 'Draft' }}
                                </span>
                            </td>
                            <td class="text-end text-nowrap">
                                @if ($article->is_published)
                                    <a href="{{ route('articles.show', $article) }}" target="_blank" class="btn btn-sm btn-outline-secondary" title="Lihat di website"><i class="bi bi-eye"></i></a>
                                @endif
                                <a href="{{ route('admin.articles.edit', $article) }}" class="btn btn-sm btn-warning" title="Ubah"><i class="bi bi-pencil"></i></a>
                                <form action="{{ route('admin.articles.destroy', $article) }}" method="POST" class="d-inline"
                                      data-confirm="Hapus berita &quot;{{ $article->title }}&quot;?">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger" title="Hapus"><i class="bi bi-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-muted py-4">Belum ada data berita.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $articles->links() }}
    </div>
</div>
@endsection
