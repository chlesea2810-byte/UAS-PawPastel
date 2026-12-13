@extends('admin.template')

@section('title', 'Tambah Profile / About')

@section('styles')
<style>
    .form-konten-pastel {
        background-color: #FFF8F5;
        border: 1.5px solid #FFD6E0;
        border-radius: 16px;
        padding: 20px;
    }
</style>
@endsection

@section('content')
<h4 class="fw-bold mb-3">Tambah Data Profile / About</h4>

@if($errors->any())
    <div class="alert alert-danger rounded-3">
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="form-konten-pastel">
    <form action="{{ route('konten.store') }}" method="POST">
        @csrf
        <div class="row g-3">
            <div class="col-md-4">
                <label class="form-label fw-semibold">Tipe Halaman</label>
                <select name="tipe" class="form-select" required>
                    <option value="">-- Pilih Tipe --</option>
                    <option value="profile" {{ old('tipe') == 'profile' ? 'selected' : '' }}>Profile</option>
                    <option value="about" {{ old('tipe') == 'about' ? 'selected' : '' }}>About</option>
                </select>
            </div>
            <div class="col-md-8">
                <label class="form-label fw-semibold">Judul</label>
                <input type="text" name="judul" class="form-control" value="{{ old('judul') }}" required>
            </div>
            <div class="col-12">
                <label class="form-label fw-semibold">Subjudul (Opsional)</label>
                <input type="text" name="subjudul" class="form-control" value="{{ old('subjudul') }}">
            </div>
            <div class="col-12">
                <label class="form-label fw-semibold">Deskripsi</label>
                <textarea name="deskripsi" rows="4" class="form-control" required>{{ old('deskripsi') }}</textarea>
            </div>
        </div>

        <div class="mt-4 d-flex gap-2">
            <button type="submit" class="btn btn-pastel-pink px-4">Simpan</button>
            <a href="{{ route('konten.index') }}" class="btn btn-pastel-sky px-4">Batal</a>
        </div>
    </form>
</div>
@endsection