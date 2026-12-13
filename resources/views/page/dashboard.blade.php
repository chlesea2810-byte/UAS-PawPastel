@extends('layouts.app')

@section('title', 'Dashboard Hewan - PawPastel')

@section('styles')
<style>
    .stat-pink {
        background-color: #FFE5EC;
        border-radius: 18px;
        padding: 20px;
    }
    .stat-mint {
        background-color: #D8F3DC;
        border-radius: 18px;
        padding: 20px;
    }
    .stat-peach {
        background-color: #FFEDD8;
        border-radius: 18px;
        padding: 20px;
    }
    .dash-thumb {
        width: 48px;
        height: 48px;
        object-fit: cover;
        border-radius: 10px;
    }
</style>
@endsection

@section('content')
<div class="pastel-box p-4 mb-4">
    <h3 class="fw-bold mb-3">Dashboard Data Hewan Peliharaan</h3>
    <div class="row g-3">
        <div class="col-md-4">
            <div class="stat-pink">
                <div class="small fw-semibold">Total Hewan Terdaftar</div>
                <div class="fs-2 fw-bold">{{ $totalHewan }}</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-mint">
                <div class="small fw-semibold">Jumlah Jenis Hewan</div>
                <div class="fs-2 fw-bold">{{ $totalJenis }}</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-peach">
                <div class="small fw-semibold">Kategori UAS</div>
                <div class="fs-5 fw-bold mt-2">Hewan Peliharaan</div>
            </div>
        </div>
    </div>
</div>

<div class="pastel-box p-4">
    <h5 class="fw-bold mb-3">Rekap Data Hewan</h5>
    <div class="table-responsive">
        <table id="publicDashboardTable" class="table table-bordered align-middle">
            <thead>
                <tr>
                    <th>ID Hewan</th>
                    <th>Gambar</th>
                    <th>Nama Hewan</th>
                    <th>Jenis</th>
                    <th>Usia</th>
                    <th>Pemilik</th>
                    <th>Ras/Spesies</th>
                </tr>
            </thead>
            <tbody>
                @foreach($hewans as $hewan)
                    @php
                        $imgPath = ltrim((string) $hewan->gambar, '/');
                        if ($imgPath !== '' && !\Illuminate\Support\Str::startsWith($imgPath, 'images/')) {
                            $imgPath = 'images/' . $imgPath;
                        }
                    @endphp
                    <tr>
                        <td>{{ $hewan->id_hewan }}</td>
                        <td>
                            @if($imgPath !== '' && file_exists(public_path($imgPath)))
                                <img src="{{ asset($imgPath) }}" class="dash-thumb" alt="{{ $hewan->nama_hewan }}">
                            @else
                                <span class="text-muted small">-</span>
                            @endif
                        </td>
                        <td>{{ $hewan->nama_hewan }}</td>
                        <td>{{ $hewan->jenis }}</td>
                        <td>{{ $hewan->usia }}</td>
                        <td>{{ $hewan->pemilik }}</td>
                        <td>{{ $hewan->ras_spesies }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection

@section('scripts')
<script>
    $(document).ready(function () {
        $('#publicDashboardTable').DataTable();
    });
</script>
@endsection