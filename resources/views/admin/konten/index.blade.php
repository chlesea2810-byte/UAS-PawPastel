@extends('admin.template')

@section('title', 'Kelola Profile & About - PawPastel')

@section('styles')
<style>
    .badge-tipe-profile {
        background-color: #BDE0FE;
        color: #1D3557;
        padding: 4px 10px;
        border-radius: 999px;
        font-weight: 700;
        font-size: 0.78rem;
    }
    .badge-tipe-about {
        background-color: #FFF1C9;
        color: #4A3525;
        padding: 4px 10px;
        border-radius: 999px;
        font-weight: 700;
        font-size: 0.78rem;
    }
</style>
@endsection

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
    <h4 class="fw-bold mb-0">Kelola Profile &amp; About</h4>
    <a href="{{ route('konten.create') }}" class="btn btn-sm btn-primary px-3 py-2">+ Tambah Konten</a>
</div>

<div class="table-responsive">
    <table id="kontenDataTable" class="table table-bordered table-striped align-middle">
        <thead style="background-color: #FFE5EC;">
            <tr>
                <th>No</th>
                <th>Tipe</th>
                <th>Judul</th>
                <th>Subjudul</th>
                <th>Deskripsi</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($kontens as $i => $item)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>
                        @if($item->tipe === 'profile')
                            <span class="badge-tipe-profile">Profile</span>
                        @else
                            <span class="badge-tipe-about">About</span>
                        @endif
                    </td>
                    <td class="fw-semibold">{{ $item->judul }}</td>
                    <td>{{ $item->subjudul ?? '-' }}</td>
                    <td>{{ \Illuminate\Support\Str::limit($item->deskripsi, 90) }}</td>
                    <td>
                        <div class="d-flex gap-1">
                            <a href="{{ route('konten.edit', $item->id) }}" class="btn btn-sm btn-warning">Edit</a>
                            <form action="{{ route('konten.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Hapus konten {{ $item->judul }}?')">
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
        $('#kontenDataTable').DataTable({
            pageLength: 5,
            lengthMenu: [5, 10, 25]
        });
    });
</script>
@endsection