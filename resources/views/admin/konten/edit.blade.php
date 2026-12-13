@extends('admin.template')

@section('title', 'Edit Profile / About')

@section('styles')
<style>
    .edit-konten-pastel {
        background-color: #FFF8F5;
        border: 1.5px solid #B8F2E6;
        border-radius: 16px;
        padding: 20px;
    }
</style>
@endsection

@section('content')
<h4 class="fw-bold mb-3">Edit Data Profile / About</h4>

@if($errors->any())
    <div class="alert alert-danger rounded-3">
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="edit-konten-pastel">
    <form action="{{ route('konten.update', $konten->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="row g-3">
            <div class="col-md-4">
                <label class="form-label fw-semibold">Tipe Halaman</label>
                <select name="tipe" class="form-select" required>
                    <option value="profile" {{ old('tipe', $konten->tipe) == 'profile' ? 'selected' : '' }}>Profile</option>
                    <option value="about" {{ old('tipe', $konten->tipe) == 'about' ? 'selected' : '' }}>About</option>
                </select>
            </div>
            <div class="col-md-8">
                <label class="form-label fw-semibold">Judul</label>
                <input type="text" name="judul" class="form-control" value="{{ old('judul', $konten->judul) }}" required>
            </div>
            <div class="col-12">
                <label class="form-label fw-semibold">Subjudul (Opsional)</label>
                <input type="text" name="subjudul" class="form-control" value="{{ old('subjudul', $konten->subjudul) }}">
            </div>
            <div class="col-12">
                <label class="form-label fw-semibold">Deskripsi</label>
                <textarea name="deskripsi" rows="4" class="form-control" required>{{ old('deskripsi', $konten->deskripsi) }}</textarea>
            </div>
        </div>

        <div class="mt-4 d-flex gap-2">
            <button type="submit" class="btn btn-pastel-mint px-4">Update</button>
            <a href="{{ route('konten.index') }}" class="btn btn-pastel-peach px-4">Batal</a>
        </div>
    </form>
</div>
@endsection