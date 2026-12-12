<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: sans-serif; font-size: 11px; }
        h2, p { text-align: center; margin: 2px 0; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #333; padding: 5px; text-align: left; }
        th { background: #e9ecef; }
    </style>
</head>
<body>
    <h2>LAPORAN DATA KENDARAAN PARKIR</h2>
    <p>Dicetak: {{ now()->format('d-m-Y H:i') }}</p>
    <table>
        <thead>
            <tr>
                <th>No</th><th>ID Parkir</th><th>Gambar</th><th>Nomor Plat</th>
                <th>Jenis</th><th>Pemilik</th><th>Jam Masuk</th><th>Jam Keluar</th>
            </tr>
        </thead>
        <tbody>
        @foreach ($parkir as $p)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>PK-{{ str_pad($p->id_parkir, 4, '0', STR_PAD_LEFT) }}</td>
                <td>
                    @if ($p->gambar && file_exists(public_path('storage/'.$p->gambar)))
                        <img src="{{ public_path('storage/'.$p->gambar) }}" width="60">
                    @else - @endif
                </td>
                <td>{{ $p->nomor_plat }}</td>
                <td>{{ $p->jenis_kendaraan }}</td>
                <td>{{ $p->nama_pemilik }}</td>
                <td>{{ $p->jam_masuk->format('d-m-Y H:i') }}</td>
                <td>{{ $p->jam_keluar?->format('d-m-Y H:i') ?? '-' }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>
</body>
</html>