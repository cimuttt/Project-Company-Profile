@extends('layouts.app')

@section('title', 'Kontak')

@section('content')
<section class="hero py-5">
    <div class="container">
        <h1 class="fw-bold">Hubungi Kami</h1>
        <p class="lead mb-0">Diskusikan kebutuhan bisnis Anda bersama tim PUNDI Group.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-5">
                <h2 class="h4 fw-bold">Informasi Kontak</h2>
                <ul class="list-unstyled">
                    <li class="mb-3"><strong>Alamat</strong><br>{{ $companyProfile->address ?? 'Puri Beta, Ciledug, Kota Tangerang, Banten' }}</li>
                    @if ($companyProfile?->phone)
                        <li class="mb-3"><strong>Telepon</strong><br>{{ $companyProfile->phone }}</li>
                    @endif
                    @if ($companyProfile?->email)
                        <li class="mb-3"><strong>Email</strong><br><a href="mailto:{{ $companyProfile->email }}">{{ $companyProfile->email }}</a></li>
                    @endif
                    <li class="mb-3"><strong>Website</strong><br>pundi.group</li>
                    <li class="mb-3"><strong>Jam Operasional</strong><br>Senin–Jumat, 08.00–17.00 WIB</li>
                </ul>
            </div>
            <div class="col-lg-7">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4">
                        <h2 class="h4 fw-bold mb-3">Kirim Pesan</h2>
                        {{-- Form tampilan saja (belum disimpan ke database) --}}
                        <form onsubmit="event.preventDefault(); alert('Terima kasih, pesan Anda sudah kami terima.');">
                            <div class="mb-3">
                                <label for="name" class="form-label">Nama</label>
                                <input type="text" id="name" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" id="email" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label for="message" class="form-label">Pesan</label>
                                <textarea id="message" rows="4" class="form-control" required></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary">Kirim</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
