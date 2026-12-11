<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kas Sanggar Tari</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root { --sidebar-width: 260px; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f1f5f9; color: #0f172a; }
        .sidebar { width: var(--sidebar-width); min-height: 100vh; background: linear-gradient(180deg, #0f172a 0%, #172554 100%); color: #e2e8f0; position: fixed; top: 0; left: 0; z-index: 1030; padding: 1.5rem 1rem; }
        .sidebar .nav-link { color: #94a3b8; border-radius: 12px; padding: 0.72rem 1rem; font-weight: 500; display: flex; align-items: center; gap: 0.75rem; margin-bottom: 0.25rem; transition: all 0.2s ease; }
        .sidebar .nav-link:hover { color: #fff; background: rgba(255, 255, 255, 0.07); }
        .sidebar .nav-link.active { color: #fff; background: linear-gradient(135deg, #2563eb, #0284c7); font-weight: 600; box-shadow: 0 8px 18px rgba(37, 99, 235, 0.35); }
        .main-wrapper { margin-left: var(--sidebar-width); min-height: 100vh; display: flex; flex-direction: column; }
        .topbar { background: rgba(255, 255, 255, 0.9); backdrop-filter: blur(10px); border-bottom: 1px solid #e2e8f0; padding: 0.9rem 1.75rem; }
        .card { border: 1px solid #e2e8f0; border-radius: 16px; box-shadow: 0 4px 16px rgba(15, 23, 42, 0.03); }
        .table thead th { font-size: 0.78rem; text-transform: uppercase; letter-spacing: 0.04em; color: #64748b; background-color: #f8fafc; padding: 0.85rem 1rem; }
        .table tbody td { padding: 0.85rem 1rem; vertical-align: middle; }
        @media (max-width: 991.98px) { .sidebar { display: none; } .main-wrapper { margin-left: 0; } }
    </style>
</head>
<body>
<aside class="sidebar d-none d-lg-flex flex-column justify-content-between">
    <div>
        <a href="{{ route('dashboard') }}" class="d-flex align-items-center gap-2 text-decoration-none text-white px-2 mb-4">
            <div class="bg-primary bg-opacity-25 border border-info border-opacity-25 rounded-3 p-2"><i class="bi bi-wallet2 fs-5 text-info"></i></div>
            <div>
                <div class="fw-bold fs-6">Kas Sanggar Tari</div>
                <div class="small text-secondary" style="font-size: 0.72rem;">Iuran, Pentas & Saldo</div>
            </div>
        </a>
        <div class="small text-uppercase fw-bold text-secondary px-3 mb-2" style="font-size: 0.68rem; letter-spacing: 0.08em;">Menu Utama</div>
        <nav class="nav flex-column">
            <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}"><i class="bi bi-grid-1x2-fill"></i> Dashboard</a>
            <a class="nav-link {{ request()->routeIs('tagihan.*') ? 'active' : '' }}" href="{{ route('tagihan.index') }}"><i class="bi bi-receipt-cutoff"></i> Tagihan & Pembayaran</a>
            @if(auth()->user()->role === 'admin')
                <a class="nav-link {{ request()->routeIs('transaksi.pemasukan.*') ? 'active' : '' }}" href="{{ route('transaksi.pemasukan.index') }}"><i class="bi bi-plus-circle"></i> Pemasukan</a>
                <a class="nav-link {{ request()->routeIs('transaksi.pengeluaran.*') ? 'active' : '' }}" href="{{ route('transaksi.pengeluaran.index') }}"><i class="bi bi-dash-circle"></i> Pengeluaran</a>
            @endif
            <a class="nav-link {{ request()->routeIs('laporan.*') ? 'active' : '' }}" href="{{ route('laporan.index') }}"><i class="bi bi-file-earmark-spreadsheet"></i> Laporan Bulanan</a>
        </nav>
    </div>
    <div class="p-3 rounded-4" style="background: rgba(255,255,255,0.06);">
        <div class="fw-semibold small text-white text-truncate">{{ auth()->user()->name }}</div>
        <span class="badge bg-info text-dark text-uppercase mb-2" style="font-size: 0.65rem;">{{ auth()->user()->role }}</span>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button class="btn btn-sm btn-outline-light w-100 rounded-3"><i class="bi bi-box-arrow-left me-1"></i> Keluar</button>
        </form>
    </div>
</aside>

<div class="offcanvas offcanvas-start text-bg-dark" tabindex="-1" id="mobileSidebar">
    <div class="offcanvas-header border-bottom border-secondary border-opacity-25">
        <h5 class="offcanvas-title fw-bold"><i class="bi bi-wallet2 me-2 text-info"></i>Kas Sanggar Tari</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"></button>
    </div>
    <div class="offcanvas-body d-flex flex-column justify-content-between">
        <nav class="nav flex-column gap-1">
            <a class="nav-link text-white {{ request()->routeIs('dashboard') ? 'fw-bold text-info' : '' }}" href="{{ route('dashboard') }}">Dashboard</a>
            <a class="nav-link text-white {{ request()->routeIs('tagihan.*') ? 'fw-bold text-info' : '' }}" href="{{ route('tagihan.index') }}">Tagihan & Pembayaran</a>
            @if(auth()->user()->role === 'admin')
                <a class="nav-link text-white {{ request()->routeIs('transaksi.pemasukan.*') ? 'fw-bold text-info' : '' }}" href="{{ route('transaksi.pemasukan.index') }}">Pemasukan</a>
                <a class="nav-link text-white {{ request()->routeIs('transaksi.pengeluaran.*') ? 'fw-bold text-info' : '' }}" href="{{ route('transaksi.pengeluaran.index') }}">Pengeluaran</a>
            @endif
            <a class="nav-link text-white {{ request()->routeIs('laporan.*') ? 'fw-bold text-info' : '' }}" href="{{ route('laporan.index') }}">Laporan Bulanan</a>
        </nav>
        <form action="{{ route('logout') }}" method="POST" class="mt-4">
            @csrf
            <button class="btn btn-outline-light btn-sm w-100">Keluar</button>
        </form>
    </div>
</div>

<div class="main-wrapper">
    <header class="topbar d-flex justify-content-between align-items-center sticky-top">
        <div class="d-flex align-items-center gap-3">
            <button class="btn btn-outline-secondary btn-sm d-lg-none" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar">
                <i class="bi bi-list fs-5"></i>
            </button>
            <div>
                <span class="fw-bold text-dark">Sistem Manajemen Kas Sanggar Tari</span>
                <div class="small text-muted d-none d-sm-block">{{ now()->translatedFormat('l, d F Y') }}</div>
            </div>
        </div>
        <span class="badge rounded-pill bg-primary bg-opacity-10 text-primary px-3 py-2">
            <i class="bi bi-person-badge me-1"></i> {{ auth()->user()->nim ?? strtoupper(auth()->user()->role) }}
        </span>
    </header>
    <main class="container-fluid p-4 flex-grow-1">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-4 mb-4">
                <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger border-0 shadow-sm rounded-4 mb-4">
                <div class="fw-bold mb-1"><i class="bi bi-exclamation-triangle-fill me-1"></i> Periksa kembali inputan kamu:</div>
                <ul class="mb-0 small">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
            </div>
        @endif
        @yield('content')
    </main>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>