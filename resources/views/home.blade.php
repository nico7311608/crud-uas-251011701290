@extends('layouts.app')
@section('title', 'Beranda')

@push('styles')
<style>
    .hero {
        background: linear-gradient(135deg, #0d6efd 0%, #6610f2 100%);
        position: relative;
        overflow: hidden;
    }
    .hero::before, .hero::after {
        content: ""; position: absolute; border-radius: 50%;
        background: rgba(255,255,255,.08);
    }
    .hero::before { width: 320px; height: 320px; top: -120px; right: -80px; }
    .hero::after  { width: 200px; height: 200px; bottom: -90px; left: 30%; }
    .hero > * { position: relative; z-index: 1; }

    .stat-wrap { margin-top: -3rem; position: relative; z-index: 2; }
    .stat-card { transition: transform .2s, box-shadow .2s; }
    .stat-card:hover, .vehicle-card:hover { transform: translateY(-4px); box-shadow: 0 .75rem 1.5rem rgba(0,0,0,.12) !important; }
    .vehicle-card { transition: transform .2s, box-shadow .2s; }
    .vehicle-img { height: 170px; object-fit: cover; }
    .status-badge { position: absolute; top: .75rem; right: .75rem; }
    .plate {
        display: inline-block; background: #fff; border: 2px solid #212529;
        border-radius: .4rem; padding: .1rem .6rem; font-weight: 700;
        letter-spacing: .08em; font-family: monospace;
    }
    .jenis-icon { width: 56px; height: 56px; }
    .filter-btn.active { background: #0d6efd; color: #fff; border-color: #0d6efd; }
</style>
@endpush

@section('content')

{{-- HERO --}}
<section class="hero text-white rounded-4 shadow p-4 p-md-5 pb-5">
    <div class="row align-items-center pb-4">
        <div class="col-lg-8">
            <span class="badge bg-light text-primary mb-3 px-3 py-2">
                <i class="bi bi-broadcast"></i> Pemantauan Parkir
            </span>
            <h1 class="display-5 fw-bold mb-3">Sistem Informasi Parkir Kendaraan</h1>
            <p class="lead mb-4 opacity-75">
                Pantau kendaraan yang masuk dan keluar area parkir dengan data yang tercatat rapi dan mudah dicari.
            </p>
            <a href="#data" class="btn btn-light btn-lg fw-semibold me-2">
                <i class="bi bi-arrow-down-circle"></i> Lihat Data
            </a>
        </div>
        <div class="col-lg-4 d-none d-lg-block text-center">
            <i class="bi bi-p-square-fill" style="font-size: 9rem; opacity: .9;"></i>
        </div>
    </div>
</section>

{{-- STATISTIK --}}
<section class="stat-wrap px-2 px-md-4 mb-5">
    <div class="row g-3">
        <div class="col-md-4">
            <div class="card stat-card border-0 shadow">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="bg-primary bg-opacity-10 text-primary rounded-3 p-3 fs-3"><i class="bi bi-car-front-fill"></i></div>
                    <div><div class="text-muted small">Total Kendaraan</div><div class="fs-2 fw-bold">{{ $total }}</div></div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card stat-card border-0 shadow">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="bg-success bg-opacity-10 text-success rounded-3 p-3 fs-3"><i class="bi bi-p-circle-fill"></i></div>
                    <div><div class="text-muted small">Sedang Parkir</div><div class="fs-2 fw-bold">{{ $aktif }}</div></div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card stat-card border-0 shadow">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="bg-secondary bg-opacity-10 text-secondary rounded-3 p-3 fs-3"><i class="bi bi-box-arrow-right"></i></div>
                    <div><div class="text-muted small">Sudah Keluar</div><div class="fs-2 fw-bold">{{ $selesai }}</div></div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- PER JENIS --}}
<section class="mb-5">
    <h4 class="fw-bold mb-3">Berdasarkan Jenis Kendaraan</h4>
    @php
        $ikon = ['Motor' => 'bi-bicycle', 'Mobil' => 'bi-car-front-fill', 'Truk' => 'bi-truck', 'Bus' => 'bi-bus-front-fill'];
        $warna = ['Motor' => 'primary', 'Mobil' => 'success', 'Truk' => 'warning', 'Bus' => 'danger'];
    @endphp
    <div class="row g-3">
        @foreach ($perJenis as $jenis => $jumlah)
            <div class="col-6 col-lg-3">
                <div class="card stat-card border-0 shadow-sm h-100 text-center">
                    <div class="card-body">
                        <div class="jenis-icon bg-{{ $warna[$jenis] }} bg-opacity-10 text-{{ $warna[$jenis] }} rounded-circle d-flex align-items-center justify-content-center mx-auto mb-2 fs-3">
                            <i class="bi {{ $ikon[$jenis] }}"></i>
                        </div>
                        <div class="fs-3 fw-bold">{{ $jumlah }}</div>
                        <div class="text-muted">{{ $jenis }}</div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</section>

{{-- DATA KENDARAAN --}}
<section id="data" class="mb-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-3">
        <h4 class="fw-bold mb-0">Kendaraan Terbaru</h4>
        <input type="search" id="cari" class="form-control" style="max-width: 280px;"
               placeholder="Cari plat atau nama pemilik...">
    </div>

    <div class="d-flex flex-wrap gap-2 mb-3">
        <button class="btn btn-outline-primary btn-sm filter-btn active" data-filter="semua">Semua</button>
        @foreach (['Motor', 'Mobil', 'Truk', 'Bus'] as $j)
            <button class="btn btn-outline-primary btn-sm filter-btn" data-filter="{{ $j }}">{{ $j }}</button>
        @endforeach
    </div>

    <div class="row g-3" id="daftar">
        @forelse ($parkir as $p)
            <div class="col-6 col-md-4 col-lg-3 item"
                 data-jenis="{{ $p->jenis_kendaraan }}"
                 data-teks="{{ strtolower($p->nomor_plat.' '.$p->nama_pemilik) }}">
                <div class="card vehicle-card h-100 border-0 shadow-sm">
                    <div class="position-relative">
                        <img src="{{ $p->gambar ? asset('storage/'.$p->gambar) : 'https://placehold.co/400x250?text=No+Image' }}"
                             class="card-img-top vehicle-img" alt="{{ $p->nomor_plat }}">
                        @if ($p->jam_keluar)
                            <span class="badge bg-secondary status-badge">Sudah keluar</span>
                        @else
                            <span class="badge bg-success status-badge">Sedang parkir</span>
                        @endif
                    </div>
                    <div class="card-body">
                        <span class="plate mb-2">{{ $p->nomor_plat }}</span>
                        <div><span class="badge bg-info text-dark">{{ $p->jenis_kendaraan }}</span></div>
                        <p class="small text-muted mb-1 mt-2"><i class="bi bi-person"></i> {{ $p->nama_pemilik }}</p>
                        <p class="small mb-0"><i class="bi bi-box-arrow-in-right text-success"></i> {{ $p->jam_masuk->format('d M Y, H:i') }}</p>
                        @if ($p->jam_keluar)
                            <p class="small mb-0"><i class="bi bi-box-arrow-right text-danger"></i> {{ $p->jam_keluar->format('d M Y, H:i') }}</p>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12"><div class="alert alert-info mb-0">Belum ada data parkir.</div></div>
        @endforelse
    </div>

    <div id="kosong" class="alert alert-warning mt-3 d-none">Tidak ada kendaraan yang cocok dengan pencarian.</div>
</section>
@endsection

@push('scripts')
<script>
    (function () {
        var items = document.querySelectorAll('#daftar .item');
        var cari = document.getElementById('cari');
        var kosong = document.getElementById('kosong');
        var filter = 'semua';

        function terapkan() {
            var q = cari.value.trim().toLowerCase();
            var tampil = 0;
            items.forEach(function (el) {
                var cocokJenis = filter === 'semua' || el.dataset.jenis === filter;
                var cocokTeks = el.dataset.teks.indexOf(q) !== -1;
                var ok = cocokJenis && cocokTeks;
                el.classList.toggle('d-none', !ok);
                if (ok) tampil++;
            });
            kosong.classList.toggle('d-none', tampil !== 0 || items.length === 0);
        }

        document.querySelectorAll('.filter-btn').forEach(function (btn) {
            btn.addEventListener('click', function () {
                document.querySelectorAll('.filter-btn').forEach(function (b) { b.classList.remove('active'); });
                btn.classList.add('active');
                filter = btn.dataset.filter;
                terapkan();
            });
        });
        cari.addEventListener('input', terapkan);
    })();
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