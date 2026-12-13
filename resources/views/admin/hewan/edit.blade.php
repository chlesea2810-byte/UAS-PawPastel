@extends('admin.template')

@section('title', 'Edit Hewan Peliharaan')

@section('styles')
<style>
    .edit-hewan-pastel {
        background-color: #FFF8F5;
        border: 2px solid #B8F2E6;
        border-radius: 18px;
        padding: 22px;
    }
    .edit-hewan-pastel .form-control,
    .edit-hewan-pastel .form-select {
        border-color: #FFD6E0;
        border-radius: 12px;
    }
    .edit-preview-img {
        width: 100px;
        height: 100px;
        object-fit: cover;
        border-radius: 14px;
        border: 2px solid #FF9EBB;
    }
</style>
@endsection

@section('content')
<h4 class="fw-bold mb-3">Edit Data Hewan Peliharaan</h4>

@if($errors->any())
    <div class="alert alert-danger rounded-3">
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

@php
    $imgPath = ltrim((string) $hewan->gambar, '/');
    if ($imgPath !== '' && !\Illuminate\Support\Str::startsWith($imgPath, 'images/')) {
        $imgPath = 'images/' . $imgPath;
    }
@endphp

<div class="edit-hewan-pastel">
    <form action="{{ route('hewan.update', $hewan->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label fw-semibold">ID Hewan</label>
                <input type="text" name="id_hewan" class="form-control" value="{{ old('id_hewan', $hewan->id_hewan) }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Gambar (Kosongkan jika tidak diganti)</label>
                <input type="file" name="gambar" class="form-control" accept="image/*">
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Nama Hewan</label>
                <input type="text" name="nama_hewan" class="form-control" value="{{ old('nama_hewan', $hewan->nama_hewan) }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Jenis</label>
                <input type="text" name="jenis" class="form-control" value="{{ old('jenis', $hewan->jenis) }}" required>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold">Usia</label>
                <input type="text" name="usia" class="form-control" value="{{ old('usia', $hewan->usia) }}" required>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold">Pemilik</label>
                <input type="text" name="pemilik" class="form-control" value="{{ old('pemilik', $hewan->pemilik) }}" required>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold">Ras / Spesies</label>
                <input type="text" name="ras_spesies" class="form-control" value="{{ old('ras_spesies', $hewan->ras_spesies) }}" required>
            </div>

            @if($imgPath !== '' && file_exists(public_path($imgPath)))
                <div class="col-12">
                    <div class="small fw-semibold mb-1">Gambar Saat Ini:</div>
                    <img src="{{ asset($imgPath) }}" alt="{{ $hewan->nama_hewan }}" class="edit-preview-img">
                </div>
            @endif
        </div>

        <div class="mt-4 d-flex gap-2">
            <button type="submit" class="btn btn-success px-4">Update</button>
            <a href="{{ route('hewan.index') }}" class="btn btn-warning px-4">Batal</a>
        </div>
    </form>
</div>
@endsection