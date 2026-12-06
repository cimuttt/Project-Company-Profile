<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>{{ $title }}</title>
    {{-- CSS ditulis langsung karena DomPDF tidak memuat file Vite/Bootstrap --}}
    <style>
        @page { margin: 28px 32px 48px; }
        body { font-family: DejaVu Sans, sans-serif; font-size: 10px; color: #222; }
        .kop { border-bottom: 3px double #0b4f6c; padding-bottom: 8px; margin-bottom: 14px; }
        .kop table { width: 100%; }
        .kop .name { font-size: 17px; font-weight: bold; color: #0b4f6c; }
        .kop .meta { font-size: 9px; color: #555; }
        h1 { font-size: 14px; text-align: center; margin: 0 0 2px; text-transform: uppercase; }
        .subtitle { text-align: center; color: #555; margin-bottom: 12px; }
        table.data { width: 100%; border-collapse: collapse; }
        table.data th { background: #0b4f6c; color: #fff; padding: 6px 5px; text-align: left; font-size: 9.5px; }
        table.data td { border-bottom: 1px solid #ddd; padding: 5px; vertical-align: top; }
        table.data tr:nth-child(even) td { background: #f3f6f8; }
        .center { text-align: center; }
        .muted { color: #666; }
        .badge { padding: 1px 5px; border-radius: 3px; font-size: 8.5px; color: #fff; }
        .bg-success { background: #2e8b57; }
        .bg-secondary { background: #888; }
        .bg-warning { background: #f2a541; color: #222; }
        .summary { margin-top: 12px; width: 45%; border-collapse: collapse; }
        .summary td { border: 1px solid #ccc; padding: 4px 6px; }
        .summary th { background: #eef2f5; border: 1px solid #ccc; padding: 4px 6px; text-align: left; }
        .ttd { margin-top: 28px; width: 100%; }
        footer { position: fixed; bottom: -30px; left: 0; right: 0; font-size: 8.5px; color: #777; }
        .pagenum:before { content: counter(page); }
    </style>
</head>
<body>
    <footer>
        Dicetak oleh {{ $printedBy ?? 'Admin' }} pada {{ $printedAt->translatedFormat('d F Y H:i') }} WIB
        <span style="float: right">Halaman <span class="pagenum"></span></span>
    </footer>

    <div class="kop">
        <table>
            <tr>
                <td>
                    <div class="name">{{ $profile->company_name ?? 'PT Pundi Puri Sejahtera' }}</div>
                    <div class="meta">{{ $profile->tagline ?? '' }}</div>
                    <div class="meta">
                        {{ $profile->address ?? '' }}
                        @if ($profile?->phone) | Telp. {{ $profile->phone }} @endif
                        @if ($profile?->email) | {{ $profile->email }} @endif
                    </div>
                </td>
            </tr>
        </table>
    </div>

    <h1>{{ $title }}</h1>
    <div class="subtitle">{{ $subtitle }}</div>

    @yield('content')

    <table class="ttd">
        <tr>
            <td style="width: 65%"></td>
            <td class="center">
                Tangerang, {{ $printedAt->translatedFormat('d F Y') }}<br>
                Administrator
                <br><br><br><br>
                <strong>{{ $printedBy ?? '..............................' }}</strong>
            </td>
        </tr>
    </table>
</body>
</html>
