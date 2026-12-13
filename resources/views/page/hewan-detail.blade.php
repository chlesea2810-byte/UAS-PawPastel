@extends('layouts.app')

@section('title', 'Detail Hewan - PawPastel')

@section('styles')
<style>
    .detail-photo {
        width: 100%;
        max-height: 320px;
        object-fit: cover;
        border-radius: 18px;
        border: 3px solid #FFE5EC;
    }
    .info-row {
        background-color: #FFF8F5;
        border-radius: 12px;
        padding: 10px 14px;
        margin-bottom: 8px;
    }
</style>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="pastel-box p-4">
            @php
                $pathGambar = ltrim((string) $hewan->gambar, '/');
                if (!\Illuminate\Support\Str::startsWith($pathGambar, 'images/')) {
                    $pathGambar = 'images/' . $pathGambar;
                }
            @endphp
            <img src="{{ asset($pathGambar) }}" 
            alt="{{ $hewan->nama_hewan }}" class="katalog-thumb mb-3">
            <h3 class="fw-bold mb-3">{{ $hewan->nama_hewan }}</h3>
            <div class="info-row"><strong>ID Hewan:</strong> {{ $hewan->id_hewan }}</div>
            <div class="info-row"><strong>Jenis:</strong> {{ $hewan->jenis }}</div>
            <div class="info-row"><strong>Ras / Spesies:</strong> {{ $hewan->ras_spesies }}</div>
            <div class="info-row"><strong>Usia:</strong> {{ $hewan->usia }}</div>
            <div class="info-row"><strong>Pemilik:</strong> {{ $hewan->pemilik }}</div>
            <div class="mt-3 d-flex gap-2">
                <a href="{{ route('hewan.katalog') }}" class="btn btn-pastel-sky px-4">Kembali</a>
                @auth
                    <a href="{{ route('hewan.edit', $hewan->id) }}" class="btn btn-pastel-mint px-4">Edit Data</a>
                @endauth
            </div>
        </div>
    </div>
</div>
@endsection