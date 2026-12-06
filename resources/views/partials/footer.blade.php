<footer class="pt-5 pb-4 mt-auto">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-5">
                <h5 class="text-white fw-bold">{{ $companyProfile->company_name ?? 'PT Pundi Puri Sejahtera' }}</h5>
                <p class="small mb-0">
                    {{ $companyProfile->tagline ?? 'Induk usaha PUNDI Group yang bergerak di bidang teknologi, energi, talenta, kontraktor, logistik, dan perdagangan.' }}
                </p>
            </div>
            <div class="col-6 col-md-3">
                <h6 class="text-white">Menu</h6>
                <ul class="list-unstyled small">
                    <li><a href="{{ route('home') }}">Beranda</a></li>
                    <li><a href="{{ route('about') }}">Tentang Kami</a></li>
                    <li><a href="{{ route('services.index') }}">Layanan</a></li>
                    <li><a href="{{ route('articles.index') }}">Berita</a></li>
                    <li><a href="{{ route('gallery') }}">Galeri</a></li>
                    <li><a href="{{ route('contact') }}">Kontak</a></li>
                </ul>
            </div>
            <div class="col-6 col-md-4">
                <h6 class="text-white">Kantor</h6>
                <p class="small mb-0">
                    {{ $companyProfile->address ?? 'Puri Beta, Ciledug, Kota Tangerang, Banten' }}
                    @if ($companyProfile?->phone)<br>Telp. {{ $companyProfile->phone }}@endif
                    @if ($companyProfile?->email)<br>{{ $companyProfile->email }}@endif
                </p>
            </div>
        </div>
        <hr class="border-secondary">
        <p class="small text-center mb-0">
            &copy; {{ date('Y') }} {{ $companyProfile->company_name ?? 'PT Pundi Puri Sejahtera' }}. All rights reserved.
            &middot; <a href="{{ route('admin.login') }}">Admin</a>
        </p>
    </div>
</footer>
