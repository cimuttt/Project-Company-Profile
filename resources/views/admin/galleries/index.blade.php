@extends('admin.layouts.app')

@section('title', 'Kelola Galeri')

@section('content')
<div class="d-flex flex-wrap gap-2 justify-content-between align-items-start mb-3">
    <form method="GET" class="d-flex gap-2">
        <input type="search" name="q" value="{{ request('q') }}" class="form-control" style="min-width: 220px" placeholder="Cari judul foto...">
        <select name="category" class="form-select w-auto">
            <option value="">Semua kategori</option>
            @foreach ($categories as $category)
                <option value="{{ $category }}" @selected(request('category') === $category)>{{ $category }}</option>
            @endforeach
        </select>
        <button class="btn btn-outline-primary"><i class="bi bi-search"></i></button>
    </form>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.reports.galleries') }}" target="_blank" class="btn btn-outline-danger">
            <i class="bi bi-file-earmark-pdf"></i> PDF
        </a>
        <a href="{{ route('admin.galleries.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Tambah Foto</a>
    </div>
</div>

<div class="row g-3">
    @forelse ($galleries as $gallery)
        <div class="col-sm-6 col-lg-4 col-xxl-3">
            <div class="card border-0 shadow-sm h-100">
                <img src="{{ asset($gallery->image) }}" alt="{{ $gallery->title }}" class="card-img-top gallery-thumb">
                <div class="card-body">
                    <span class="badge sector-badge mb-1">{{ $gallery->category }}</span>
                    <h2 class="h6 fw-semibold mb-1">{{ $gallery->title }}</h2>
                    <small class="text-muted">{{ $gallery->taken_at?->translatedFormat('d M Y') ?? '-' }}</small>
                </div>
                <div class="card-footer bg-white border-0 d-flex gap-2 pt-0">
                    <a href="{{ route('admin.galleries.edit', $gallery) }}" class="btn btn-sm btn-warning flex-grow-1"><i class="bi bi-pencil"></i> Ubah</a>
                    <form action="{{ route('admin.galleries.destroy', $gallery) }}" method="POST" class="flex-grow-1"
                          data-confirm="Hapus foto &quot;{{ $gallery->title }}&quot;?">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger w-100"><i class="bi bi-trash"></i> Hapus</button>
                    </form>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12"><div class="alert alert-info">Belum ada foto galeri.</div></div>
    @endforelse
</div>

<div class="mt-3">{{ $galleries->links() }}</div>
@endsection
