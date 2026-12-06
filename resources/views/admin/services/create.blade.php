@extends('admin.layouts.app')

@section('title', 'Tambah Layanan')

@section('content')
<form action="{{ route('admin.services.store') }}" method="POST" enctype="multipart/form-data" novalidate>
    @csrf
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            @include('admin.services._form')
        </div>
        <div class="card-footer bg-white d-flex gap-2 justify-content-end">
            <a href="{{ route('admin.services.index') }}" class="btn btn-outline-secondary">Batal</a>
            <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Simpan</button>
        </div>
    </div>
</form>
@endsection
