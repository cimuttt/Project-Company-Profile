@extends('admin.layouts.app')

@section('title', 'Dashboard')

@section('content')
<p class="text-muted">Halo, <strong>{{ $currentAdmin->name }}</strong>. Berikut ringkasan data website
    {{ $activeProfile->company_name ?? 'PUNDI Group' }}.</p>

{{-- Ringkasan jumlah data --}}
@php
    $cards = [
        ['label' => 'Berita', 'value' => $stats['articles'], 'note' => $stats['articles_published'].' terbit, '.$stats['articles_draft'].' draft', 'icon' => 'bi-newspaper', 'color' => 'primary', 'route' => 'admin.articles.index'],
        ['label' => 'Layanan', 'value' => $stats['services'], 'note' => $stats['services_featured'].' layanan unggulan', 'icon' => 'bi-briefcase', 'color' => 'success', 'route' => 'admin.services.index'],
        ['label' => 'Foto Galeri', 'value' => $stats['galleries'], 'note' => 'foto kegiatan & proyek', 'icon' => 'bi-images', 'color' => 'warning', 'route' => 'admin.galleries.index'],
        ['label' => 'Profil Perusahaan', 'value' => $stats['profiles'], 'note' => $stats['admins'].' akun administrator', 'icon' => 'bi-building', 'color' => 'secondary', 'route' => 'admin.profiles.index'],
    ];
@endphp

<div class="row g-3 mb-4">
    @foreach ($cards as $card)
        <div class="col-sm-6 col-xl-3">
            <a href="{{ route($card['route']) }}" class="text-decoration-none">
                <div class="card stat-card shadow-sm h-100 border-{{ $card['color'] }}">
                    <div class="card-body d-flex align-items-center gap-3">
                        <div class="stat-icon bg-{{ $card['color'] }} bg-opacity-10 text-{{ $card['color'] }}">
                            <i class="bi {{ $card['icon'] }}"></i>
                        </div>
                        <div>
                            <div class="text-muted small">{{ $card['label'] }}</div>
                            <div class="fs-3 fw-bold text-body lh-1">{{ $card['value'] }}</div>
                            <div class="small text-muted">{{ $card['note'] }}</div>
                        </div>
                    </div>
                </div>
            </a>
        </div>
    @endforeach
</div>

<div class="row g-4">
    {{-- Menu pengelolaan sistem --}}
    <div class="col-lg-5">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white fw-semibold">Menu Pengelolaan</div>
            <div class="list-group list-group-flush">
                <a href="{{ route('admin.profiles.index') }}" class="list-group-item list-group-item-action d-flex gap-3 align-items-center">
                    <i class="bi bi-building fs-5 text-primary"></i>
                    <div><div class="fw-semibold">Profil Perusahaan</div><small class="text-muted">Nama, visi, misi, alamat, dan kontak</small></div>
                </a>
                <a href="{{ route('admin.services.index') }}" class="list-group-item list-group-item-action d-flex gap-3 align-items-center">
                    <i class="bi bi-briefcase fs-5 text-primary"></i>
                    <div><div class="fw-semibold">Layanan</div><small class="text-muted">Layanan per sektor bisnis</small></div>
                </a>
                <a href="{{ route('admin.articles.index') }}" class="list-group-item list-group-item-action d-flex gap-3 align-items-center">
                    <i class="bi bi-newspaper fs-5 text-primary"></i>
                    <div><div class="fw-semibold">Berita</div><small class="text-muted">Tulis, terbitkan, atau simpan sebagai draft</small></div>
                </a>
                <a href="{{ route('admin.galleries.index') }}" class="list-group-item list-group-item-action d-flex gap-3 align-items-center">
                    <i class="bi bi-images fs-5 text-primary"></i>
                    <div><div class="fw-semibold">Galeri</div><small class="text-muted">Foto proyek, fasilitas, dan kegiatan</small></div>
                </a>
                <a href="{{ route('admin.reports.index') }}" class="list-group-item list-group-item-action d-flex gap-3 align-items-center">
                    <i class="bi bi-file-earmark-pdf fs-5 text-danger"></i>
                    <div><div class="fw-semibold">Report PDF</div><small class="text-muted">Cetak laporan layanan, berita, dan galeri</small></div>
                </a>
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        {{-- Layanan per sektor --}}
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white fw-semibold">Jumlah Layanan per Sektor</div>
            <div class="card-body">
                @php $max = max($servicesPerSector->max() ?? 1, 1); @endphp
                @forelse ($servicesPerSector as $sector => $total)
                    <div class="mb-2">
                        <div class="d-flex justify-content-between small">
                            <span>{{ $sector }}</span><span class="fw-semibold">{{ $total }}</span>
                        </div>
                        <div class="progress" role="progressbar" style="height: .5rem" aria-label="{{ $sector }}"
                             aria-valuenow="{{ $total }}" aria-valuemin="0" aria-valuemax="{{ $max }}">
                            <div class="progress-bar" style="width: {{ $total / $max * 100 }}%"></div>
                        </div>
                    </div>
                @empty
                    <p class="text-muted mb-0">Belum ada data layanan.</p>
                @endforelse
            </div>
        </div>

        {{-- Berita terbaru --}}
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <span class="fw-semibold">Berita Terbaru</span>
                <a href="{{ route('admin.articles.create') }}" class="btn btn-sm btn-primary"><i class="bi bi-plus-lg"></i> Tambah</a>
            </div>
            <ul class="list-group list-group-flush">
                @forelse ($latestArticles as $article)
                    <li class="list-group-item d-flex justify-content-between align-items-center gap-2">
                        <div class="text-truncate">
                            <a href="{{ route('admin.articles.edit', $article) }}" class="text-decoration-none">{{ $article->title }}</a>
                            <div class="small text-muted">{{ $article->category }} &middot; {{ $article->published_at?->translatedFormat('d M Y') ?? '-' }}</div>
                        </div>
                        <span class="badge {{ $article->is_published ? 'text-bg-success' : 'text-bg-secondary' }}">
                            {{ $article->is_published ? 'Terbit' : 'Draft' }}
                        </span>
                    </li>
                @empty
                    <li class="list-group-item text-muted">Belum ada berita.</li>
                @endforelse
            </ul>
        </div>
    </div>
</div>
@endsection
