@extends('admin.reports.layout')

@section('content')
<table class="data">
    <thead>
        <tr>
            <th class="center" style="width: 25px">No</th>
            <th style="width: 170px">Nama Layanan</th>
            <th style="width: 95px">Sektor</th>
            <th>Deskripsi Singkat</th>
            <th style="width: 110px">Area Layanan</th>
            <th class="center" style="width: 55px">Unggulan</th>
            <th style="width: 65px">Diperbarui</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($services as $service)
            <tr>
                <td class="center">{{ $loop->iteration }}</td>
                <td><strong>{{ $service->name }}</strong></td>
                <td>{{ $service->sector }}</td>
                <td>{{ $service->short_description }}</td>
                <td>{{ $service->location }}</td>
                <td class="center">
                    @if ($service->is_featured)
                        <span class="badge bg-warning">Ya</span>
                    @else
                        <span class="muted">-</span>
                    @endif
                </td>
                <td>{{ $service->updated_at?->format('d/m/Y') }}</td>
            </tr>
        @empty
            <tr><td colspan="7" class="center muted">Tidak ada data.</td></tr>
        @endforelse
    </tbody>
</table>

<table class="summary">
    <tr><th colspan="2">Rekap per Sektor</th></tr>
    @foreach ($perSector as $sector => $total)
        <tr><td>{{ $sector }}</td><td class="center" style="width: 60px">{{ $total }}</td></tr>
    @endforeach
    <tr><td><strong>Total Layanan</strong></td><td class="center"><strong>{{ $services->count() }}</strong></td></tr>
</table>
@endsection
