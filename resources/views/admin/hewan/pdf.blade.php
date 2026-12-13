<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Hewan Peliharaan</title>
    <style>
        body {
            font-family: sans-serif;
            font-size: 11px;
            color: #3D2C2E;
            background-color: #FFF8F5;
        }
        .kop-pastel {
            text-align: center;
            background-color: #FFE5EC;
            border: 1.5px solid #FF9EBB;
            border-radius: 10px;
            padding: 12px;
            margin-bottom: 14px;
        }
        .kop-pastel h2 {
            margin: 0;
            font-size: 16px;
            color: #3D2C2E;
        }
        .kop-pastel p {
            margin: 4px 0 0;
            font-size: 11px;
            color: #5C474A;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background-color: #FFFFFF;
        }
        th {
            background-color: #FFF1C9;
            color: #3D2C2E;
            border: 1px solid #E5C1CD;
            padding: 7px 8px;
            text-align: left;
        }
        td {
            border: 1px solid #E5C1CD;
            padding: 6px 8px;
            vertical-align: middle;
        }
        tr:nth-child(even) td {
            background-color: #FFF9FA;
        }
        img.pdf-hewan-img {
            width: 44px;
            height: 44px;
            object-fit: cover;
            border-radius: 6px;
            border: 1px solid #FFD6E0;
        }
    </style>
</head>
<body>
    <div class="kop-pastel">
        <h2>LAPORAN DATA HEWAN PELIHARAAN</h2>
        <p>UAS Rekayasa Web — Program Studi Sistem Informasi UNPAM (NIM Akhir 0)</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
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
            @foreach($hewans as $i => $hewan)
                @php
                    $imgPath = ltrim((string) $hewan->gambar, '/');
                    if ($imgPath !== '' && !\Illuminate\Support\Str::startsWith($imgPath, 'images/')) {
                        $imgPath = 'images/' . $imgPath;
                    }
                    $fullPath = $imgPath !== '' ? public_path($imgPath) : '';
                @endphp
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $hewan->id_hewan }}</td>
                    <td>
                        @if($fullPath !== '' && file_exists($fullPath))
                            <img src="{{ $fullPath }}" alt="{{ $hewan->nama_hewan }}" class="pdf-hewan-img">
                        @else
                            -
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
</body>
</html>