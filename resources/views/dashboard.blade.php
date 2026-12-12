@extends('layouts.admin')
@section('title', 'Dashboard')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h4 class="mb-0">Dashboard</h4>
        <small class="text-muted">Halo, {{ auth()->user()->name }}. Berikut ringkasan data parkir.</small>
    </div>
    <a href="{{ route('parkir.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg"></i> Tambah Data</a>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="card border-0 shadow-sm h-100"><div class="card-body d-flex align-items-center gap-3">
            <div class="bg-primary bg-opacity-10 text-primary rounded-3 p-3 fs-3"><i class="bi bi-car-front-fill"></i></div>
            <div><div class="text-muted small">Total Kendaraan</div><div class="fs-3 fw-bold">{{ $total }}</div></div>
        </div></div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card border-0 shadow-sm h-100"><div class="card-body d-flex align-items-center gap-3">
            <div class="bg-success bg-opacity-10 text-success rounded-3 p-3 fs-3"><i class="bi bi-p-circle-fill"></i></div>
            <div><div class="text-muted small">Sedang Parkir</div><div class="fs-3 fw-bold">{{ $aktif }}</div></div>
        </div></div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card border-0 shadow-sm h-100"><div class="card-body d-flex align-items-center gap-3">
            <div class="bg-secondary bg-opacity-10 text-secondary rounded-3 p-3 fs-3"><i class="bi bi-box-arrow-right"></i></div>
            <div><div class="text-muted small">Sudah Keluar</div><div class="fs-3 fw-bold">{{ $selesai }}</div></div>
        </div></div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card border-0 shadow-sm h-100"><div class="card-body d-flex align-items-center gap-3">
            <div class="bg-warning bg-opacity-10 text-warning rounded-3 p-3 fs-3"><i class="bi bi-calendar-check"></i></div>
            <div><div class="text-muted small">Masuk Hari Ini</div><div class="fs-3 fw-bold">{{ $hariIni }}</div></div>
        </div></div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm h-100"><div class="card-body">
            <h6 class="fw-bold">Kendaraan Masuk (7 Hari Terakhir)</h6>
            <canvas id="chartHarian" height="110"></canvas>
        </div></div>
    </div>
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm h-100"><div class="card-body">
            <h6 class="fw-bold">Berdasarkan Jenis</h6>
            <canvas id="chartJenis"></canvas>
        </div></div>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-2">
            <h6 class="fw-bold mb-0">Data Terbaru</h6>
            <a href="{{ route('parkir.index') }}" class="btn btn-outline-primary btn-sm">Lihat Semua</a>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr><th>ID</th><th>Nomor Plat</th><th>Jenis</th><th>Pemilik</th><th>Jam Masuk</th><th>Status</th></tr>
                </thead>
                <tbody>
                @forelse ($terbaru as $p)
                    <tr>
                        <td>PK-{{ str_pad($p->id_parkir, 4, '0', STR_PAD_LEFT) }}</td>
                        <td class="fw-bold">{{ $p->nomor_plat }}</td>
                        <td>{{ $p->jenis_kendaraan }}</td>
                        <td>{{ $p->nama_pemilik }}</td>
                        <td>{{ $p->jam_masuk->format('d-m-Y H:i') }}</td>
                        <td>
                            @if ($p->jam_keluar)
                                <span class="badge bg-secondary">Sudah keluar</span>
                            @else
                                <span class="badge bg-success">Sedang parkir</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted">Belum ada data.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
    new Chart(document.getElementById('chartHarian'), {
        type: 'bar',
        data: {
            labels: @json($labels7),
            datasets: [{
                label: 'Kendaraan masuk',
                data: @json($data7),
                backgroundColor: 'rgba(13,110,253,0.7)',
                borderRadius: 6
            }]
        },
        options: {
            plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
        }
    });

    new Chart(document.getElementById('chartJenis'), {
        type: 'doughnut',
        data: {
            labels: @json($jenisList),
            datasets: [{
                data: @json($perJenis),
                backgroundColor: ['#0d6efd', '#198754', '#ffc107', '#dc3545']
            }]
        },
        options: { plugins: { legend: { position: 'bottom' } } }
    });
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