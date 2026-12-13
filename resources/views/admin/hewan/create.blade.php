@extends('admin.template')

@section('title', 'Tambah Hewan Peliharaan')

@section('styles')
<style>
    .form-hewan-pastel {
        background-color: #FFF8F5;
        border: 2px solid #FFD6E0;
        border-radius: 18px;
        padding: 22px;
    }
    .form-hewan-pastel .form-control,
    .form-hewan-pastel .form-select {
        border-color: #FFD6E0;
        border-radius: 12px;
    }
    .form-hewan-pastel .form-control:focus,
    .form-hewan-pastel .form-select:focus {
        border-color: #FF9EBB;
        box-shadow: 0 0 0 0.2rem rgba(255, 158, 187, 0.25);
    }
</style>
@endsection

@section('content')
<h4 class="fw-bold mb-3">Tambah Data Hewan Peliharaan</h4>

@if($errors->any())
    <div class="alert alert-danger rounded-3">
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="form-hewan-pastel">
    <form action="{{ route('hewan.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label fw-semibold">ID Hewan</label>
                <input type="text" name="id_hewan" class="form-control" value="{{ old('id_hewan') }}" placeholder="Contoh: HWN-013" required>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Gambar</label>
                <input type="file" name="gambar" class="form-control" accept="image/*" required>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Nama Hewan</label>
                <input type="text" name="nama_hewan" class="form-control" value="{{ old('nama_hewan') }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Jenis</label>
                <input type="text" name="jenis" class="form-control" value="{{ old('jenis') }}" placeholder="Kucing / Anjing / Kelinci / Hamster" required>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold">Usia</label>
                <input type="text" name="usia" class="form-control" value="{{ old('usia') }}" placeholder="Contoh: 1 Tahun" required>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold">Pemilik</label>
                <input type="text" name="pemilik" class="form-control" value="{{ old('pemilik') }}" required>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold">Ras / Spesies</label>
                <input type="text" name="ras_spesies" class="form-control" value="{{ old('ras_spesies') }}" required>
            </div>
        </div>

        <div class="mt-4 d-flex gap-2">
            <button type="submit" class="btn btn-success px-4">Simpan</button>
            <a href="{{ route('hewan.index') }}" class="btn btn-warning px-4">Batal</a>
        </div>
    </form>
</div>
@endsection