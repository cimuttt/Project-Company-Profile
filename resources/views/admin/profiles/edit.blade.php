@extends('admin.layouts.app')

@section('title', 'Ubah Profil Perusahaan')

@section('content')
<form action="{{ route('admin.profiles.update', $profile) }}" method="POST" enctype="multipart/form-data" novalidate>
    @csrf
    @method('PUT')
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            @include('admin.profiles._form')
        </div>
        <div class="card-footer bg-white d-flex gap-2 justify-content-end">
            <a href="{{ route('admin.profiles.index') }}" class="btn btn-outline-secondary">Batal</a>
            <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Simpan Perubahan</button>
        </div>
    </div>
</form>
@endsection
