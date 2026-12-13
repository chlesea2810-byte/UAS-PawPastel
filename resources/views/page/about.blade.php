@extends('layouts.app')

@section('title', 'Tentang Aplikasi - PawPastel')

@section('styles')
<style>
    .about-card-pastel {
        background-color: #FFF8F5;
        border: 1.5px solid #FFE5EC;
        border-radius: 18px;
        padding: 22px;
    }
    .about-tag-pastel {
        background-color: #FFF1C9;
        color: #4A3525;
        border-radius: 999px;
        padding: 4px 12px;
        font-size: 0.78rem;
        font-weight: 700;
        display: inline-block;
    }
</style>
@endsection

@section('content')
<div class="pastel-box p-4 mb-4">
    <h3 class="fw-bold mb-1">Tentang Aplikasi</h3>
    <p class="text-muted mb-0">Informasi aplikasi</p>
</div>

<div class="row g-4">
    @forelse($abouts as $about)
        <div class="col-md-6">
            <div class="about-card-pastel h-100">
                <span class="about-tag-pastel mb-2">About</span>
                <h5 class="fw-bold mb-1">{{ $about->judul }}</h5>
                @if($about->subjudul)
                    <div class="small text-muted mb-2">{{ $about->subjudul }}</div>
                @endif
                <p class="mb-0">{{ $about->deskripsi }}</p>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="pastel-box p-4 text-center">Belum ada data about.</div>
        </div>
    @endforelse
</div>
@endsection