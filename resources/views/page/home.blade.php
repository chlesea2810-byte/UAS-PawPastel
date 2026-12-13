@extends('layouts.app')

@section('title', 'Beranda - PawPastel')

@section('styles')
<style>
    .hero-pastel {
        background: linear-gradient(135deg, #FFE5EC 0%, #E2ECE9 55%, #DDEBF7 100%);
        border: 2px solid #FFFFFF;
        border-radius: 24px;
        padding: 40px 28px;
    }
    .hewan-card-img {
        height: 190px;
        width: 100%;
        object-fit: cover;
        border-top-left-radius: 18px;
        border-top-right-radius: 18px;
    }
    .chip-jenis {
        background-color: #FFF1C9;
        color: #5C474A;
        font-weight: 700;
        border-radius: 999px;
        padding: 4px 12px;
        font-size: 0.78rem;
    }
</style>
@endsection

@section('content')
<div class="hero-pastel text-center mb-4">
    <h1 class="fw-bold mb-2">Direktori Hewan Peliharaan</h1>
    <p class="mb-4 text-muted">Koleksi data hewan peliharaan lucu</p>
    <a href="{{ route('hewan.katalog') }}" class="btn btn-pastel-pink px-4 py-2 me-2">Lihat Semua Hewan</a>
    <a href="{{ route('dashboard') }}" class="btn btn-pastel-sky px-4 py-2">Lihat Dashboard</a>
</div>

<div class="row g-4">
    @forelse($hewans as $hewan)
        @php
            $imgPath = ltrim((string) $hewan->gambar, '/');
            if ($imgPath !== '' && !\Illuminate\Support\Str::startsWith($imgPath, 'images/')) {
                $imgPath = 'images/' . $imgPath;
            }
        @endphp
        <div class="col-md-4">
            <div class="pastel-box h-100">
                @if($imgPath !== '' && file_exists(public_path($imgPath)))
                    <img src="{{ asset($imgPath) }}" alt="{{ $hewan->nama_hewan }}" class="hewan-card-img">
                @else
                    <div class="hewan-card-img d-flex align-items-center justify-content-center small text-muted" style="background-color: #FFE5EC;">
                        Gambar tidak tersedia
                    </div>
                @endif
                <div class="p-3">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="fw-bold small text-muted">{{ $hewan->id_hewan }}</span>
                        <span class="chip-jenis">{{ $hewan->jenis }}</span>
                    </div>
                    <h5 class="fw-bold mb-1">{{ $hewan->nama_hewan }}</h5>
                    <p class="small text-muted mb-2">{{ $hewan->ras_spesies }} • {{ $hewan->usia }}</p>
                    <p class="small mb-3"><strong>Pemilik:</strong> {{ $hewan->pemilik }}</p>
                    <a href="{{ route('hewan.detail', $hewan->id) }}" class="btn btn-sm btn-pastel-mint w-100">Detail</a>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="pastel-box p-4 text-center">Belum ada data hewan peliharaan.</div>
        </div>
    @endforelse
</div>
@endsection