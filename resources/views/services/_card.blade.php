{{-- Kartu satu layanan; dipakai di beranda, daftar layanan, dan layanan terkait --}}
<div class="card service-card h-100 shadow-sm">
    <img src="{{ asset($service->image) }}" class="card-img-top" alt="{{ $service->name }}">
    <div class="card-body d-flex flex-column">
        <span class="badge sector-badge align-self-start mb-2">{{ $service->sector }}</span>
        <h5 class="card-title">{{ $service->name }}</h5>
        <p class="card-text text-muted small flex-grow-1">{{ $service->short_description }}</p>
        <div class="d-flex justify-content-between align-items-center">
            <small class="text-muted">📍 {{ $service->location }}</small>
            <a href="{{ route('services.show', $service) }}" class="btn btn-sm btn-outline-primary">Detail</a>
        </div>
    </div>
</div>
