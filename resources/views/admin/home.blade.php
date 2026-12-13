@extends('admin.template')

@section('title', 'Beranda Admin - PawPastel')

@section('styles')
<style>
    .admin-welcome-box {
        background: linear-gradient(120deg, #FFE5EC 0%, #BDE0FE 100%);
        border-radius: 16px;
        padding: 24px;
    }
</style>
@endsection

@section('content')
<div class="admin-welcome-box mb-3">
    <h4 class="fw-bold mb-1">Selamat Datang di Panel Admin</h4>
    <p class="mb-0">Kelola data hewan peliharaan (NIM Akhir 0) dan cetak laporan PDF.</p>
</div>
<div class="p-3 rounded-4" style="background-color: #FFF8F5;">
    <strong>Total Data Hewan Saat Ini:</strong> {{ $totalHewan }} entri
</div>
@endsection