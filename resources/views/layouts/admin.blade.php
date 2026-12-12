<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin') - E-Parkir</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <style>
        .sidebar {
            width: 250px !important;
            flex: 0 0 250px;
            background-color: #1e293b !important;
            min-height: 100vh;
        }
        .sidebar .brand { color: #fff; font-weight: 700; font-size: 1.25rem; padding: 1.25rem 1.5rem; }
        .sidebar .menu-label { color: #94a3b8; font-size: .7rem; letter-spacing: .08em; padding: .75rem 1.5rem .25rem; }
        .sidebar .nav-link { color: #cbd5e1 !important; padding: .65rem 1.5rem; border-radius: 0; }
        .sidebar .nav-link:hover { background: #334155; color: #fff !important; }
        .sidebar .nav-link.active { background: #0d6efd; color: #fff !important; }
        .content-wrap { flex: 1; min-width: 0; }
        @media (max-width: 991.98px) {
            .sidebar { flex: none; min-height: 100%; }
        }
    </style>
    @stack('styles')
</head>
<body class="bg-light">
<div class="d-flex">

    <div class="offcanvas-lg offcanvas-start sidebar" tabindex="-1" id="sidebar">
        <div class="brand d-flex justify-content-between align-items-center">
            <span><i class="bi bi-p-square-fill"></i> E-Parkir</span>
            <button class="btn-close btn-close-white d-lg-none" data-bs-dismiss="offcanvas" data-bs-target="#sidebar"></button>
        </div>
        <div class="menu-label">MENU</div>
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                    <i class="bi bi-speedometer2 me-2"></i> Dashboard
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('parkir.*') ? 'active' : '' }}" href="{{ route('parkir.index') }}">
                    <i class="bi bi-car-front me-2"></i> Data Parkir
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="{{ route('home') }}" target="_blank">
                    <i class="bi bi-globe me-2"></i> Lihat Website
                </a>
            </li>
        </ul>
    </div>

    <div class="content-wrap">
        <nav class="navbar bg-white shadow-sm px-3">
            <button class="btn btn-outline-secondary btn-sm d-lg-none" data-bs-toggle="offcanvas" data-bs-target="#sidebar">
                <i class="bi bi-list"></i>
            </button>
            <span class="text-muted small d-none d-lg-inline">Panel Admin</span>
            <div class="ms-auto d-flex align-items-center gap-3">
                <span class="small"><i class="bi bi-person-circle"></i> {{ auth()->user()->name }}</span>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button class="btn btn-outline-danger btn-sm"><i class="bi bi-box-arrow-right"></i> Logout</button>
                </form>
            </div>
        </nav>

        <main class="p-4">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    {{ session('success') }}
                    <button class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @yield('content')
        </main>

        <footer class="text-center text-muted py-3 small">
            &copy; {{ date('Y') }} UAS Rekayasa Web - Universitas Pamulang
        </footer>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
@stack('scripts')
</body>
</html>