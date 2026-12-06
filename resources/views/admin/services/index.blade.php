@extends('admin.layouts.app')

@section('title', 'Kelola Layanan')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-body">
        <div class="d-flex flex-wrap gap-2 justify-content-between align-items-start mb-3">
            <form method="GET" class="d-flex gap-2">
                <input type="search" name="q" value="{{ request('q') }}" class="form-control" style="min-width: 220px" placeholder="Cari nama / lokasi...">
                <select name="sector" class="form-select w-auto">
                    <option value="">Semua sektor</option>
                    @foreach ($sectors as $sector)
                        <option value="{{ $sector }}" @selected(request('sector') === $sector)>{{ $sector }}</option>
                    @endforeach
                </select>
                <button class="btn btn-outline-primary"><i class="bi bi-search"></i></button>
            </form>
            <div class="d-flex gap-2">
                <a href="{{ route('admin.reports.services', array_filter(['sector' => request('sector')])) }}" target="_blank" class="btn btn-outline-danger">
                    <i class="bi bi-file-earmark-pdf"></i> PDF
                </a>
                <a href="{{ route('admin.services.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Tambah Layanan</a>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th style="width: 50px">No</th>
                        <th>Gambar</th>
                        <th>Nama Layanan</th>
                        <th>Sektor</th>
                        <th>Area</th>
                        <th>Unggulan</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($services as $service)
                        <tr>
                            <td>{{ $services->firstItem() + $loop->index }}</td>
                            <td><img src="{{ asset($service->image) }}" alt="" class="table-thumb"></td>
                            <td>
                                <div class="fw-semibold">{{ $service->name }}</div>
                                <small class="text-muted">{{ \Illuminate\Support\Str::limit($service->short_description, 70) }}</small>
                            </td>
                            <td><span class="badge sector-badge">{{ $service->sector }}</span></td>
                            <td>{{ $service->location }}</td>
                            <td>
                                @if ($service->is_featured)
                                    <span class="badge text-bg-warning"><i class="bi bi-star-fill"></i> Ya</span>
                                @else
                                    <span class="text-muted small">Tidak</span>
                                @endif
                            </td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('services.show', $service) }}" target="_blank" class="btn btn-sm btn-outline-secondary" title="Lihat di website"><i class="bi bi-eye"></i></a>
                                <a href="{{ route('admin.services.edit', $service) }}" class="btn btn-sm btn-warning" title="Ubah"><i class="bi bi-pencil"></i></a>
                                <form action="{{ route('admin.services.destroy', $service) }}" method="POST" class="d-inline"
                                      data-confirm="Hapus layanan &quot;{{ $service->name }}&quot;?">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger" title="Hapus"><i class="bi bi-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-muted py-4">Belum ada data layanan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $services->links() }}
    </div>
</div>
@endsection
