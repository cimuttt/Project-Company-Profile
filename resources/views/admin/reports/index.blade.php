@extends('admin.layouts.app')

@section('title', 'Report PDF')

@section('content')
<p class="text-muted">Pilih filter, lalu klik <strong>Lihat / Cetak</strong> untuk membuka PDF di tab baru,
    atau <strong>Unduh</strong> untuk menyimpan file PDF.</p>

<div class="row g-4">
    {{-- Laporan layanan --}}
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <h2 class="h5 fw-bold"><i class="bi bi-briefcase text-primary"></i> Laporan Layanan</h2>
                <p class="small text-muted">Daftar layanan beserta sektor, area, dan status unggulan.</p>
                <form action="{{ route('admin.reports.services') }}" method="GET" target="_blank">
                    <label for="sector" class="form-label">Sektor</label>
                    <select name="sector" id="sector" class="form-select mb-3">
                        <option value="">Semua sektor</option>
                        @foreach ($sectors as $sector)
                            <option value="{{ $sector }}">{{ $sector }}</option>
                        @endforeach
                    </select>
                    <div class="d-flex gap-2">
                        <button class="btn btn-danger flex-grow-1"><i class="bi bi-printer"></i> Lihat / Cetak</button>
                        <button class="btn btn-outline-danger" name="download" value="1" title="Unduh PDF"><i class="bi bi-download"></i></button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Laporan berita --}}
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <h2 class="h5 fw-bold"><i class="bi bi-newspaper text-primary"></i> Laporan Berita</h2>
                <p class="small text-muted">Daftar berita berdasarkan status dan periode terbit.</p>
                <form action="{{ route('admin.reports.articles') }}" method="GET" target="_blank">
                    <label for="status" class="form-label">Status</label>
                    <select name="status" id="status" class="form-select mb-2">
                        <option value="">Semua status</option>
                        <option value="published">Terbit</option>
                        <option value="draft">Draft</option>
                    </select>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label for="from" class="form-label small">Dari tanggal</label>
                            <input type="date" name="from" id="from" class="form-control">
                        </div>
                        <div class="col-6">
                            <label for="to" class="form-label small">Sampai tanggal</label>
                            <input type="date" name="to" id="to" class="form-control">
                        </div>
                    </div>
                    <div class="d-flex gap-2">
                        <button class="btn btn-danger flex-grow-1"><i class="bi bi-printer"></i> Lihat / Cetak</button>
                        <button class="btn btn-outline-danger" name="download" value="1" title="Unduh PDF"><i class="bi bi-download"></i></button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Laporan galeri --}}
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <h2 class="h5 fw-bold"><i class="bi bi-images text-primary"></i> Laporan Galeri</h2>
                <p class="small text-muted">Daftar foto galeri lengkap dengan thumbnail.</p>
                <form action="{{ route('admin.reports.galleries') }}" method="GET" target="_blank">
                    <div class="d-flex gap-2">
                        <button class="btn btn-danger flex-grow-1"><i class="bi bi-printer"></i> Lihat / Cetak</button>
                        <button class="btn btn-outline-danger" name="download" value="1" title="Unduh PDF"><i class="bi bi-download"></i></button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
