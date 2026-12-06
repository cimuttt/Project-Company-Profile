@extends('admin.layouts.app')

@section('title', 'Profil Perusahaan')

@section('content')
<div class="alert alert-info small">
    <i class="bi bi-info-circle"></i>
    Profil berstatus <strong>Aktif</strong> adalah yang tampil di halaman <em>Tentang Kami</em> dan <em>Kontak</em>.
    Anda bisa menyimpan beberapa versi profil dan memilih mana yang aktif.
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <div class="d-flex justify-content-end mb-3">
            <a href="{{ route('admin.profiles.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Tambah Profil</a>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th style="width: 50px">No</th>
                        <th>Nama Perusahaan</th>
                        <th>Kontak</th>
                        <th>Alamat</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($profiles as $profile)
                        <tr>
                            <td>{{ $profiles->firstItem() + $loop->index }}</td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    @if ($profile->logo)
                                        <img src="{{ asset($profile->logo) }}" alt="" class="table-thumb" style="width: 48px; object-fit: contain">
                                    @endif
                                    <div>
                                        <div class="fw-semibold">{{ $profile->company_name }}</div>
                                        <small class="text-muted">{{ $profile->tagline }}</small>
                                    </div>
                                </div>
                            </td>
                            <td class="small">{{ $profile->phone }}<br>{{ $profile->email }}</td>
                            <td class="small">{{ $profile->address }}</td>
                            <td>
                                @if ($profile->is_active)
                                    <span class="badge text-bg-success">Aktif</span>
                                @else
                                    <form action="{{ route('admin.profiles.activate', $profile) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button class="btn btn-sm btn-outline-success">Jadikan aktif</button>
                                    </form>
                                @endif
                            </td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('admin.profiles.edit', $profile) }}" class="btn btn-sm btn-warning" title="Ubah"><i class="bi bi-pencil"></i></a>
                                <form action="{{ route('admin.profiles.destroy', $profile) }}" method="POST" class="d-inline"
                                      data-confirm="Hapus profil &quot;{{ $profile->company_name }}&quot;?">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger" title="Hapus"><i class="bi bi-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted py-4">Belum ada profil perusahaan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $profiles->links() }}
    </div>
</div>
@endsection
