<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk — Kas Sanggar Tari</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: #f8fafc; min-height: 100vh; }
        .brand-panel { background: linear-gradient(145deg, #0f172a 0%, #1d4ed8 55%, #0284c7 100%); color: #fff; position: relative; overflow: hidden; }
        .brand-panel::after { content: ""; position: absolute; width: 340px; height: 340px; border-radius: 50%; background: rgba(255, 255, 255, 0.06); bottom: -110px; right: -90px; }
        .login-card { border: 1px solid #e2e8f0; border-radius: 20px; box-shadow: 0 20px 45px rgba(15, 23, 42, 0.06); }
        .form-control { padding: 0.72rem 0.95rem; border-radius: 12px; border-color: #cbd5e1; }
        .form-control:focus { border-color: #2563eb; box-shadow: 0 0 0 0.2rem rgba(37, 99, 235, 0.15); }
        .btn-primary-glow { background: linear-gradient(135deg, #2563eb, #1d4ed8); border: none; border-radius: 12px; padding: 0.75rem 1.2rem; font-weight: 700; box-shadow: 0 10px 22px rgba(29, 78, 216, 0.28); }
    </style>
</head>
<body>
<div class="container-fluid p-0">
    <div class="row g-0 min-vh-100">
        <div class="col-lg-6 d-none d-lg-flex flex-column justify-content-between p-5 brand-panel">
            <div class="d-flex align-items-center gap-3 z-1">
                <div class="bg-white bg-opacity-15 p-3 rounded-4"><i class="bi bi-wallet2 fs-3 text-info"></i></div>
                <div>
                    <h4 class="fw-bold mb-0">Kas Sanggar Tari</h4>
                    <small class="text-white-50">Manajemen Iuran Anggota, Pentas & Saldo Sanggar</small>
                </div>
            </div>
            <div class="z-1 my-auto">
                <span class="badge bg-info bg-opacity-20 text-info border border-info border-opacity-25 rounded-pill px-3 py-2 mb-3">
                    <i class="bi bi-stars me-1"></i> DANA 085748092636 • QRIS • PDF & Excel
                </span>
                <h1 class="display-6 fw-bold mb-3">Kelola kas sanggar tari, tunggakan, dan saldo bulanan lebih rapi.</h1>
                <div class="row g-3 mt-2">
                    <div class="col-6">
                        <div class="p-3 rounded-4 bg-white bg-opacity-10">
                            <i class="bi bi-shield-check fs-4 text-info d-block mb-1"></i>
                            <div class="fw-semibold">Verifikasi Bertahap</div>
                            <small class="text-white-50">Belum bayar → Menunggu → Lunas</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-3 rounded-4 bg-white bg-opacity-10">
                            <i class="bi bi-file-earmark-bar-graph fs-4 text-info d-block mb-1"></i>
                            <div class="fw-semibold">Saldo Berantai</div>
                            <small class="text-white-50">PDF & Excel siap cetak</small>
                        </div>
                    </div>
                </div>
            </div>
            <div class="small text-white-50 z-1">Projek Akhir Pemrograman Web 2 • Fatimatus Sholihah</div>
        </div>
        <div class="col-lg-6 d-flex align-items-center justify-content-center p-4 p-md-5">
            <div class="card login-card bg-white w-100 p-4 p-md-5" style="max-width: 460px;">
                <h3 class="fw-bold mb-1">Selamat Datang</h3>
                <p class="text-muted small mb-4">Masuk menggunakan akun Bendahara/Admin atau Anggota Sanggar.</p>
                @if($errors->any())
                    <div class="alert alert-danger border-0 rounded-3 py-2 small">
                        <i class="bi bi-exclamation-circle-fill me-1"></i>{{ $errors->first() }}
                    </div>
                @endif
                <form action="{{ route('login.post') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Alamat Email</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email', 'admin@kas.test') }}" required autofocus>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-semibold small">Password</label>
                        <input type="password" name="password" class="form-control" value="password123" required>
                    </div>
                    <button type="submit" class="btn btn-primary btn-primary-glow w-100 text-white">
                        <i class="bi bi-box-arrow-in-right me-1"></i> Masuk ke Aplikasi
                    </button>
                </form>
                <div class="mt-4 p-3 rounded-4 bg-light border small">
                    <div class="fw-bold text-dark mb-1"><i class="bi bi-key-fill text-primary me-1"></i> Akun Demo Seeder</div>
                    <div class="text-muted">Admin / Bendahara: <code class="text-dark">admin@kas.test</code> • <code class="text-dark">password123</code></div>
                    <div class="text-muted">Anggota Sanggar: <code class="text-dark">aulia@kas.test</code> • <code class="text-dark">password123</code></div>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>