@extends('admin.template')

@section('title', 'Kelola Data Hewan Peliharaan')

@section('styles')
<style>
    .table-hewan-img {
        width: 56px;
        height: 56px;
        object-fit: cover;
        border-radius: 12px;
        border: 2px solid #FFD6E0;
        background-color: #FFF8F5;
    }
    .badge-id-hewan {
        background-color: #FFF1C9;
        color: #3D2C2E;
        padding: 4px 10px;
        border-radius: 999px;
        font-weight: 700;
        font-size: 0.8rem;
    }
    .no-img-box {
        width: 56px;
        height: 56px;
        border-radius: 12px;
        background-color: #FFE5EC;
        color: #5C474A;
        font-size: 0.7rem;
        font-weight: 700;
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
    }
</style>
@endsection

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
    <h4 class="fw-bold mb-0">Data Hewan Peliharaan</h4>
    <div class="d-flex gap-2">
        <a href="{{ route('hewan.pdf') }}" class="btn btn-sm btn-success px-3 py-2">Export PDF</a>
        <a href="{{ route('hewan.create') }}" class="btn btn-sm btn-primary px-3 py-2">+ Tambah Data</a>
    </div>
</div>

<div class="table-responsive">
    <table id="hewanDataTable" class="table table-bordered table-striped align-middle">
        <thead style="background-color: #FFE5EC;">
            <tr>
                <th>No</th>
                <th>ID Hewan</th>
                <th>Gambar</th>
                <th>Nama Hewan</th>
                <th>Jenis</th>
                <th>Usia</th>
                <th>Pemilik</th>
                <th>Ras/Spesies</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($hewans as $i => $hewan)
                @php
                    $imgPath = ltrim((string) $hewan->gambar, '/');
                    if ($imgPath !== '' && !\Illuminate\Support\Str::startsWith($imgPath, 'images/')) {
                        $imgPath = 'images/' . $imgPath;
                    }
                @endphp
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td><span class="badge-id-hewan">{{ $hewan->id_hewan }}</span></td>
                    <td>
                        @if($imgPath !== '' && file_exists(public_path($imgPath)))
                            <img src="{{ asset($imgPath) }}" alt="{{ $hewan->nama_hewan }}" class="table-hewan-img">
                        @else
                            <div class="no-img-box">No Img</div>
                        @endif
                    </td>
                    <td class="fw-semibold">{{ $hewan->nama_hewan }}</td>
                    <td>{{ $hewan->jenis }}</td>
                    <td>{{ $hewan->usia }}</td>
                    <td>{{ $hewan->pemilik }}</td>
                    <td>{{ $hewan->ras_spesies }}</td>
                    <td>
                        <div class="d-flex gap-1">
                            <a href="{{ route('hewan.edit', $hewan->id) }}" class="btn btn-sm btn-warning">Edit</a>
                            <form action="{{ route('hewan.destroy', $hewan->id) }}" method="POST" onsubmit="return confirm('Hapus data {{ $hewan->nama_hewan }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection

@section('scripts')
<script>
    $(document).ready(function () {
        $('#hewanDataTable').DataTable({
            pageLength: 5,
            lengthMenu: [5, 10, 25, 50]
        });
    });
</script>
@endsection