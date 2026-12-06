@extends('layouts.app')

@section('title', 'Tentang Kami')

@section('content')
<section class="hero py-5">
    <div class="container">
        <h1 class="fw-bold">Tentang Kami</h1>
        <p class="lead mb-0">Mengenal {{ $companyProfile->company_name ?? 'PT Pundi Puri Sejahtera' }} dan PUNDI Group.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-6">
                <h2 class="section-title">Profil Perusahaan</h2>
                @if ($companyProfile?->logo)
                    <img src="{{ asset($companyProfile->logo) }}" alt="Logo {{ $companyProfile->company_name }}" class="mb-3" style="max-height: 70px">
                @endif
                {{-- Data dari menu admin "Profil Perusahaan" (profil yang aktif) --}}
                <p>{{ $companyProfile->description ?? '' }}</p>
                @if ($companyProfile?->founded_year)
                    <p class="text-muted small">Berdiri sejak {{ $companyProfile->founded_year }}</p>
                @endif
                <h3 class="h5 fw-bold mt-4">Visi</h3>
                <p>{{ $companyProfile->vision ?? '' }}</p>
                <h3 class="h5 fw-bold">Misi</h3>
                <ul>
                    @foreach ($companyProfile?->missionList() ?? [] as $mission)
                        <li>{{ $mission }}</li>
                    @endforeach
                </ul>
            </div>
            <div class="col-lg-6">
                <h2 class="section-title">Enam Sektor Bisnis</h2>
                @php
                    $sectors = [
                        'PUNDI Technology' => 'IoT, digital twin PUNDI.IO, dan RFID traceability.',
                        'PUNDI Energy'     => 'SPBU, panel surya, EV charging, dan energi terbarukan.',
                        'PUNDI Talenta'    => 'Layanan SDM dan solusi talenta terintegrasi.',
                        'PUNDI Contractor' => 'Green building, mechanical engineering, dan renovasi.',
                        'PUNDI Logistic'   => 'Freight forwarding dan fulfillment center.',
                        'PUNDI Trading'    => 'Marketplace, aplikasi mobile, dan SME blockchain.',
                    ];
                @endphp
                <div class="list-group shadow-sm">
                    @foreach ($sectors as $name => $desc)
                        <a href="{{ route('services.index', ['sector' => $name]) }}" class="list-group-item list-group-item-action">
                            <div class="fw-semibold text-primary">{{ $name }}</div>
                            <small class="text-muted">{{ $desc }}</small>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
