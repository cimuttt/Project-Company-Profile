@extends('admin.layouts.app')

@section('title', 'Tambah Profil Perusahaan')

@section('content')
<form action="{{ route('admin.profiles.store') }}" method="POST" enctype="multipart/form-data" novalidate>
    @csrf
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            @include('admin.profiles._form')
        </div>
        <div class="card-footer bg-white d-flex gap-2 justify-content-end">
            <a href="{{ route('admin.profiles.index') }}" class="btn btn-outline-secondary">Batal</a>
            <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Simpan</button>
        </div>
    </div>
</form>
@endsection
