{{-- Form profil perusahaan, dipakai di halaman Tambah & Ubah --}}
<div class="row g-4">
    <div class="col-lg-8">
        <div class="row">
            <div class="col-md-7 mb-3">
                <label for="company_name" class="form-label">Nama Perusahaan <span class="text-danger">*</span></label>
                <input type="text" name="company_name" id="company_name" value="{{ old('company_name', $profile->company_name) }}"
                       class="form-control @error('company_name') is-invalid @enderror">
                @error('company_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-5 mb-3">
                <label for="founded_year" class="form-label">Tahun Berdiri</label>
                <input type="number" name="founded_year" id="founded_year" min="1900" max="{{ date('Y') }}"
                       value="{{ old('founded_year', $profile->founded_year) }}"
                       class="form-control @error('founded_year') is-invalid @enderror">
                @error('founded_year') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="mb-3">
            <label for="tagline" class="form-label">Tagline</label>
            <input type="text" name="tagline" id="tagline" value="{{ old('tagline', $profile->tagline) }}"
                   class="form-control @error('tagline') is-invalid @enderror">
            @error('tagline') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Profil Singkat <span class="text-danger">*</span></label>
            <textarea name="description" id="description" rows="4"
                      class="form-control @error('description') is-invalid @enderror">{{ old('description', $profile->description) }}</textarea>
            @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="vision" class="form-label">Visi <span class="text-danger">*</span></label>
            <textarea name="vision" id="vision" rows="2"
                      class="form-control @error('vision') is-invalid @enderror">{{ old('vision', $profile->vision) }}</textarea>
            @error('vision') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="mission" class="form-label">Misi <span class="text-danger">*</span></label>
            <textarea name="mission" id="mission" rows="5"
                      class="form-control @error('mission') is-invalid @enderror">{{ old('mission', $profile->mission) }}</textarea>
            <div class="form-text">Tulis satu poin misi per baris.</div>
            @error('mission') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
    </div>

    <div class="col-lg-4">
        <div class="mb-3">
            <label for="address" class="form-label">Alamat <span class="text-danger">*</span></label>
            <textarea name="address" id="address" rows="2"
                      class="form-control @error('address') is-invalid @enderror">{{ old('address', $profile->address) }}</textarea>
            @error('address') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="phone" class="form-label">Telepon <span class="text-danger">*</span></label>
            <input type="text" name="phone" id="phone" value="{{ old('phone', $profile->phone) }}"
                   class="form-control @error('phone') is-invalid @enderror" placeholder="(021) 1234-5678">
            @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
            <input type="email" name="email" id="email" value="{{ old('email', $profile->email) }}"
                   class="form-control @error('email') is-invalid @enderror">
            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="logo" class="form-label">Logo</label>
            <img id="logoPreview" src="{{ $profile->logo ? asset($profile->logo) : '' }}" alt="Pratinjau logo"
                 class="img-fluid rounded mb-2 d-block {{ $profile->logo ? '' : 'd-none' }}" style="max-height: 100px">
            <input type="file" name="logo" id="logo" accept="image/jpeg,image/png,image/webp" data-preview="#logoPreview"
                   class="form-control @error('logo') is-invalid @enderror">
            <div class="form-text">Opsional. JPG/PNG/WEBP, maks. 1 MB.</div>
            @error('logo') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="form-check form-switch">
            <input type="hidden" name="is_active" value="0">
            <input class="form-check-input" type="checkbox" role="switch" name="is_active" id="is_active" value="1"
                   @checked(old('is_active', $profile->is_active))>
            <label class="form-check-label" for="is_active">Jadikan profil aktif (tampil di website)</label>
        </div>
    </div>
</div>
