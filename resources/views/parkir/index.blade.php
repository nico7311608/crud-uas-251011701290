@extends('layouts.admin')
@section('title', 'Data Parkir')
@section('content')
<div class="card shadow-sm border-0">
    <div class="card-body">
        <h4 class="mb-3">Data Kendaraan Parkir</h4>
        <a href="{{ route('parkir.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg"></i> Tambah Data</a>
        <a href="{{ route('parkir.pdf') }}" class="btn btn-danger btn-sm"><i class="bi bi-file-earmark-pdf"></i> Export PDF</a>

        <div class="table-responsive mt-3">
            <table id="tabel" class="table table-striped table-bordered align-middle">
                <thead class="table-light">
                    <tr>
                        <th>No</th><th>ID Parkir</th><th>Gambar</th><th>Nomor Plat</th>
                        <th>Jenis</th><th>Pemilik</th><th>Jam Masuk</th><th>Jam Keluar</th><th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                @foreach ($parkir as $p)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>PK-{{ str_pad($p->id_parkir, 4, '0', STR_PAD_LEFT) }}</td>
                        <td>
                            @if ($p->gambar)
                                <img src="{{ asset('storage/'.$p->gambar) }}" width="70" class="rounded">
                            @else <span class="text-muted">-</span> @endif
                        </td>
                        <td class="fw-bold">{{ $p->nomor_plat }}</td>
                        <td>{{ $p->jenis_kendaraan }}</td>
                        <td>{{ $p->nama_pemilik }}</td>
                        <td>{{ $p->jam_masuk->format('d-m-Y H:i') }}</td>
                        <td>{{ $p->jam_keluar?->format('d-m-Y H:i') ?? '-' }}</td>
                        <td class="text-nowrap">
                            <a href="{{ route('parkir.edit', $p) }}" class="btn btn-success btn-sm">Edit</a>
                            <form action="{{ route('parkir.destroy', $p) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Yakin hapus data ini?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-danger btn-sm">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(function () { $('#tabel').DataTable(); });
</script>
<script>
    document.addEventListener('keydown', function(e) {
        if (e.ctrlKey && e.key.toLowerCase() === 'p') {
            e.preventDefault();
            alert('Halaman ini tidak dapat dicetak!');
        }
    });
</script>
@endpush