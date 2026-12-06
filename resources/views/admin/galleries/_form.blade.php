{{-- Form galeri, dipakai di halaman Tambah & Ubah --}}
<div class="row g-4">
    <div class="col-lg-7">
        <div class="mb-3">
            <label for="title" class="form-label">Judul Foto <span class="text-danger">*</span></label>
            <input type="text" name="title" id="title" value="{{ old('title', $gallery->title) }}"
                   class="form-control @error('title') is-invalid @enderror">
            @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="category" class="form-label">Kategori <span class="text-danger">*</span></label>
                <select name="category" id="category" class="form-select @error('category') is-invalid @enderror">
                    <option value="">-- Pilih kategori --</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category }}" @selected(old('category', $gallery->category) === $category)>{{ $category }}</option>
                    @endforeach
                </select>
                @error('category') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6 mb-3">
                <label for="taken_at" class="form-label">Tanggal Foto</label>
                <input type="date" name="taken_at" id="taken_at" max="{{ now()->format('Y-m-d') }}"
                       value="{{ old('taken_at', $gallery->taken_at?->format('Y-m-d')) }}"
                       class="form-control @error('taken_at') is-invalid @enderror">
                @error('taken_at') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Keterangan</label>
            <textarea name="description" id="description" rows="4"
                      class="form-control @error('description') is-invalid @enderror">{{ old('description', $gallery->description) }}</textarea>
            @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
    </div>

    <div class="col-lg-5">
        <label for="image" class="form-label">
            Foto @if (! $gallery->exists)<span class="text-danger">*</span>@endif
        </label>
        <img id="imagePreview" src="{{ $gallery->image ? asset($gallery->image) : '' }}" alt="Pratinjau"
             class="img-fluid rounded mb-2 w-100 {{ $gallery->image ? '' : 'd-none' }}">
        <input type="file" name="image" id="image" accept="image/jpeg,image/png,image/webp" data-preview="#imagePreview"
               class="form-control @error('image') is-invalid @enderror">
        <div class="form-text">
            JPG/PNG/WEBP, maks. 2 MB.
            @if ($gallery->exists) Kosongkan jika tidak ingin mengganti foto. @endif
        </div>
        @error('image') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>
