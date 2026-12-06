{{-- Form berita, dipakai di halaman Tambah & Ubah --}}
<div class="row g-4">
    <div class="col-lg-8">
        <div class="mb-3">
            <label for="title" class="form-label">Judul <span class="text-danger">*</span></label>
            <input type="text" name="title" id="title" value="{{ old('title', $article->title) }}"
                   class="form-control @error('title') is-invalid @enderror">
            @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="excerpt" class="form-label">Ringkasan <span class="text-danger">*</span></label>
            <textarea name="excerpt" id="excerpt" rows="2" maxlength="300"
                      class="form-control @error('excerpt') is-invalid @enderror">{{ old('excerpt', $article->excerpt) }}</textarea>
            <div class="form-text">Maksimal 300 karakter, tampil di kartu berita.</div>
            @error('excerpt') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="content" class="form-label">Isi Berita <span class="text-danger">*</span></label>
            <textarea name="content" id="content" rows="12"
                      class="form-control @error('content') is-invalid @enderror">{{ old('content', $article->content) }}</textarea>
            <div class="form-text">Pisahkan paragraf dengan baris kosong.</div>
            @error('content') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
    </div>

    <div class="col-lg-4">
        <div class="mb-3">
            <label for="category" class="form-label">Kategori <span class="text-danger">*</span></label>
            <select name="category" id="category" class="form-select @error('category') is-invalid @enderror">
                <option value="">-- Pilih kategori --</option>
                @foreach ($categories as $category)
                    <option value="{{ $category }}" @selected(old('category', $article->category) === $category)>{{ $category }}</option>
                @endforeach
            </select>
            @error('category') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="published_at" class="form-label">Tanggal Terbit</label>
            <input type="date" name="published_at" id="published_at"
                   value="{{ old('published_at', $article->published_at?->format('Y-m-d')) }}"
                   class="form-control @error('published_at') is-invalid @enderror">
            @error('published_at') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="form-check form-switch mb-3">
            <input type="hidden" name="is_published" value="0">
            <input class="form-check-input" type="checkbox" role="switch" name="is_published" id="is_published" value="1"
                   @checked(old('is_published', $article->is_published))>
            <label class="form-check-label" for="is_published">Terbitkan di website</label>
        </div>

        <div class="mb-3">
            <label for="image" class="form-label">
                Gambar @if (! $article->exists)<span class="text-danger">*</span>@endif
            </label>
            <img id="imagePreview" src="{{ $article->image ? asset($article->image) : '' }}" alt="Pratinjau"
                 class="img-fluid rounded mb-2 w-100 form-preview {{ $article->image ? '' : 'd-none' }}">
            <input type="file" name="image" id="image" accept="image/jpeg,image/png,image/webp" data-preview="#imagePreview"
                   class="form-control @error('image') is-invalid @enderror">
            <div class="form-text">
                JPG/PNG/WEBP, maks. 2 MB.
                @if ($article->exists) Kosongkan jika tidak ingin mengganti gambar. @endif
            </div>
            @error('image') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
    </div>
</div>
