@extends('layouts.app')

@section('title', 'Profil - PawPastel')

@section('styles')
<style>
    .profile-banner-pastel {
        background: linear-gradient(120deg, #FFE5EC 0%, #FFF1C9 50%, #BDE0FE 100%);
        border-radius: 20px;
        padding: 24px;
        border: 2px solid #FFFFFF;
    }
    .profile-item-pastel {
        background-color: #FFF8F5;
        border: 1.5px solid #FFD6E0;
        border-radius: 16px;
        padding: 18px;
    }
</style>
@endsection

@section('content')
<div class="pastel-box p-4 mb-4">
    <div class="profile-banner-pastel d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
            <h3 class="fw-bold mb-1">Profil PawPastel</h3>
            <p class="text-muted mb-0">Informasi profil Data Hewan Peliharaan</p>
        </div>
        <span class="badge rounded-pill px-3 py-2" style="background-color: #B8F2E6; color: #1F4E5F;">
            Total Hewan: {{ $totalHewan }}
        </span>
    </div>
</div>

<div class="row g-4">
    @forelse($profiles as $profile)
        <div class="col-md-6">
            <div class="profile-item-pastel h-100">
                <h5 class="fw-bold mb-1">{{ $profile->judul }}</h5>
                @if($profile->subjudul)
                    <div class="small text-muted mb-2">{{ $profile->subjudul }}</div>
                @endif
                <p class="mb-0">{{ $profile->deskripsi }}</p>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="pastel-box p-4 text-center">Belum ada data profil.</div>
        </div>
    @endforelse
</div>
@endsection