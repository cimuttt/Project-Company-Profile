@extends('admin.reports.layout')

@section('content')
<table class="data">
    <thead>
        <tr>
            <th class="center" style="width: 25px">No</th>
            <th style="width: 210px">Judul</th>
            <th style="width: 70px">Kategori</th>
            <th>Ringkasan</th>
            <th style="width: 75px">Tgl. Terbit</th>
            <th class="center" style="width: 50px">Status</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($articles as $article)
            <tr>
                <td class="center">{{ $loop->iteration }}</td>
                <td><strong>{{ $article->title }}</strong></td>
                <td>{{ $article->category }}</td>
                <td>{{ $article->excerpt }}</td>
                <td>{{ $article->published_at?->translatedFormat('d M Y') ?? '-' }}</td>
                <td class="center">
                    <span class="badge {{ $article->is_published ? 'bg-success' : 'bg-secondary' }}">
                        {{ $article->is_published ? 'Terbit' : 'Draft' }}
                    </span>
                </td>
            </tr>
        @empty
            <tr><td colspan="6" class="center muted">Tidak ada data.</td></tr>
        @endforelse
    </tbody>
</table>

<table class="summary">
    <tr><th colspan="2">Ringkasan</th></tr>
    <tr><td>Berita terbit</td><td class="center" style="width: 60px">{{ $articles->where('is_published', true)->count() }}</td></tr>
    <tr><td>Berita draft</td><td class="center">{{ $articles->where('is_published', false)->count() }}</td></tr>
    <tr><td><strong>Total Berita</strong></td><td class="center"><strong>{{ $articles->count() }}</strong></td></tr>
</table>
@endsection
