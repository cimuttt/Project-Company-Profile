@extends('admin.reports.layout')

@section('content')
<table class="data">
    <thead>
        <tr>
            <th class="center" style="width: 25px">No</th>
            <th style="width: 100px">Foto</th>
            <th style="width: 180px">Judul</th>
            <th style="width: 75px">Kategori</th>
            <th>Keterangan</th>
            <th style="width: 75px">Tanggal</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($galleries as $gallery)
            <tr>
                <td class="center">{{ $loop->iteration }}</td>
                <td>
                    @if (is_file(public_path($gallery->image)))
                        {{-- DomPDF membaca gambar langsung dari folder public --}}
                        <img src="{{ public_path($gallery->image) }}" style="width: 90px; height: 56px">
                    @endif
                </td>
                <td><strong>{{ $gallery->title }}</strong></td>
                <td>{{ $gallery->category }}</td>
                <td>{{ $gallery->description ?? '-' }}</td>
                <td>{{ $gallery->taken_at?->translatedFormat('d M Y') ?? '-' }}</td>
            </tr>
        @empty
            <tr><td colspan="6" class="center muted">Tidak ada data.</td></tr>
        @endforelse
    </tbody>
</table>

<p><strong>Total foto: {{ $galleries->count() }}</strong></p>
@endsection
