@extends('layouts.app')

@section('title', 'Daftar Hewan Peliharaan - PawPastel')

@section('styles')
<style>
    .katalog-thumb {
        height: 180px;
        width: 100%;
        object-fit: cover;
        border-radius: 14px;
    }
    .tag-ras {
        background-color: #E2ECE9;
        color: #2F4858;
        border-radius: 999px;
        padding: 3px 10px;
        font-size: 0.78rem;
        font-weight: 600;
    }
</style>
@endsection

@section('content')
<div class="pastel-box p-4 mb-4">
    <h3 class="fw-bold mb-1">Data Hewan Peliharaan</h3>
    <p class="text-muted mb-0">Halaman informasi hewan peliharaan</p>
</div>

<div class="row g-4">
    @forelse($hewans as $hewan)
        <div class="col-sm-6 col-lg-4">
            <div class="pastel-box p-3 h-100">
                @php
                    $pathGambar = ltrim((string) $hewan->gambar, '/');
                    if (!\Illuminate\Support\Str::startsWith($pathGambar, 'images/')) {
                        $pathGambar = 'images/' . $pathGambar;
                    }
                @endphp
                <img src="{{ asset($pathGambar) }}" 
                alt="{{ $hewan->nama_hewan }}" class="katalog-thumb mb-3">
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <span class="fw-bold">{{ $hewan->nama_hewan }}</span>
                    <span class="tag-ras">{{ $hewan->jenis }}</span>
                </div>
                <div class="small text-muted mb-2">ID: {{ $hewan->id_hewan }} | Ras: {{ $hewan->ras_spesies }}</div>
                <div class="small mb-1"><strong>Usia:</strong> {{ $hewan->usia }}</div>
                <div class="small mb-3"><strong>Pemilik:</strong> {{ $hewan->pemilik }}</div>
                <a href="{{ route('hewan.detail', $hewan->id) }}" class="btn btn-sm btn-pastel-pink w-100">Lihat Detail</a>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="pastel-box p-4 text-center">Data hewan kosong.</div>
        </div>
    @endforelse
</div>
@endsection