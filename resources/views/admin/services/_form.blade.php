{{-- Form layanan, dipakai di halaman Tambah & Ubah --}}
<div class="row g-4">
    <div class="col-lg-8">
        <div class="mb-3">
            <label for="name" class="form-label">Nama Layanan <span class="text-danger">*</span></label>
            <input type="text" name="name" id="name" value="{{ old('name', $service->name) }}"
                   class="form-control @error('name') is-invalid @enderror">
            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="short_description" class="form-label">Deskripsi Singkat <span class="text-danger">*</span></label>
            <input type="text" name="short_description" id="short_description" maxlength="255"
                   value="{{ old('short_description', $service->short_description) }}"
                   class="form-control @error('short_description') is-invalid @enderror">
            @error('short_description') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Deskripsi Lengkap <span class="text-danger">*</span></label>
            <textarea name="description" id="description" rows="8"
                      class="form-control @error('description') is-invalid @enderror">{{ old('description', $service->description) }}</textarea>
            @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
    </div>

    <div class="col-lg-4">
        <div class="mb-3">
            <label for="sector" class="form-label">Sektor <span class="text-danger">*</span></label>
            <select name="sector" id="sector" class="form-select @error('sector') is-invalid @enderror">
                <option value="">-- Pilih sektor --</option>
                @foreach ($sectors as $sector)
                    <option value="{{ $sector }}" @selected(old('sector', $service->sector) === $sector)>{{ $sector }}</option>
                @endforeach
            </select>
            @error('sector') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="location" class="form-label">Area Layanan <span class="text-danger">*</span></label>
            <input type="text" name="location" id="location" value="{{ old('location', $service->location) }}"
                   class="form-control @error('location') is-invalid @enderror" placeholder="mis. Jabodetabek">
            @error('location') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="form-check form-switch mb-3">
            <input type="hidden" name="is_featured" value="0">
            <input class="form-check-input" type="checkbox" role="switch" name="is_featured" id="is_featured" value="1"
                   @checked(old('is_featured', $service->is_featured))>
            <label class="form-check-label" for="is_featured">Tampilkan sebagai layanan unggulan di beranda</label>
        </div>

        <div class="mb-3">
            <label for="image" class="form-label">
                Gambar @if (! $service->exists)<span class="text-danger">*</span>@endif
            </label>
            <img id="imagePreview" src="{{ $service->image ? asset($service->image) : '' }}" alt="Pratinjau"
                 class="img-fluid rounded mb-2 w-100 form-preview {{ $service->image ? '' : 'd-none' }}">
            <input type="file" name="image" id="image" accept="image/jpeg,image/png,image/webp" data-preview="#imagePreview"
                   class="form-control @error('image') is-invalid @enderror">
            <div class="form-text">
                JPG/PNG/WEBP, maks. 2 MB.
                @if ($service->exists) Kosongkan jika tidak ingin mengganti gambar. @endif
            </div>
            @error('image') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
    </div>
</div>
