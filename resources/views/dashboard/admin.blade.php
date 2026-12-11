@extends('layouts.app')

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-4">
    <div>
        <h4 class="fw-bold mb-0">Dashboard Bendahara / Admin Sanggar</h4>
        <small class="text-muted">Ringkasan saldo kas, verifikasi setoran, dan deteksi tunggakan per periode</small>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('tagihan.index') }}" class="btn btn-primary btn-sm rounded-pill px-3">
            <i class="bi bi-plus-circle me-1"></i> Kelola Tagihan
        </a>
        <a href="{{ route('laporan.index') }}" class="btn btn-outline-dark btn-sm rounded-pill px-3">
            <i class="bi bi-file-earmark-pdf me-1"></i> Laporan
        </a>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card p-4 text-white h-100" style="background: linear-gradient(135deg, #1d4ed8, #0284c7);">
            <div class="d-flex justify-content-between align-items-start mb-2">
                <span class="small text-white-75">Saldo Kas Sanggar</span>
                <i class="bi bi-cash-stack fs-4 text-info"></i>
            </div>
            <h4 class="fw-bold mt-1 mb-0">Rp {{ number_format($saldoSaatIni, 0, ',', '.') }}</h4>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-4 h-100">
            <div class="d-flex justify-content-between align-items-start mb-2">
                <span class="small text-muted fw-semibold">Menunggu Verifikasi</span>
                <span class="badge bg-info bg-opacity-15 text-info p-2 rounded-3"><i class="bi bi-hourglass-split fs-6"></i></span>
            </div>
            <h4 class="fw-bold text-primary mt-1 mb-0">{{ $menungguVerifikasi->count() }} Tagihan</h4>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-4 h-100">
            <div class="d-flex justify-content-between align-items-start mb-2">
                <span class="small text-muted fw-semibold">Belum Bayar ({{ $bulanIni }})</span>
                <span class="badge bg-warning bg-opacity-20 text-warning p-2 rounded-3"><i class="bi bi-clock-history fs-6"></i></span>
            </div>
            <h4 class="fw-bold text-warning mt-1 mb-0">{{ $tagihanBulanIni->count() }} Tagihan</h4>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-4 h-100">
            <div class="d-flex justify-content-between align-items-start mb-2">
                <span class="small text-muted fw-semibold">Tunggakan Bulan Lalu</span>
                <span class="badge bg-danger bg-opacity-15 text-danger p-2 rounded-3"><i class="bi bi-exclamation-octagon fs-6"></i></span>
            </div>
            <h4 class="fw-bold text-danger mt-1 mb-0">{{ $tunggakanSebelumnya->count() }} Tagihan</h4>
        </div>
    </div>
</div>

@if(auth()->user()->role === 'admin')
<div class="row g-4">
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header bg-white py-3 px-4 border-bottom d-flex justify-content-between align-items-center">
                <h6 class="fw-bold mb-0"><i class="bi bi-calendar-check me-2 text-primary"></i>Belum Bayar Bulan Ini ({{ $bulanIni }})</h6>
                <span class="badge bg-light text-dark border">{{ $tagihanBulanIni->count() }} orang</span>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead><tr><th>Anggota Sanggar</th><th>Nominal</th><th>Status</th></tr></thead>
                    <tbody>
                    @forelse($tagihanBulanIni as $t)
                        <tr>
                            <td><div class="fw-semibold">{{ $t->user->name }}</div><small class="text-muted">{{ $t->user->nim }}</small></td>
                            <td class="fw-semibold">Rp {{ number_format($t->nominal, 0, ',', '.') }}</td>
                            <td><span class="badge rounded-pill {{ $t->status === 'Menunggu verifikasi' ? 'bg-info text-dark' : 'bg-warning text-dark' }}">{{ $t->status }}</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="text-center text-muted py-4">Semua anggota sanggar sudah Lunas bulan ini.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header bg-white py-3 px-4 border-bottom d-flex justify-content-between align-items-center">
                <h6 class="fw-bold text-danger mb-0"><i class="bi bi-exclamation-triangle me-2"></i>Deteksi Tunggakan Bulan Sebelumnya</h6>
                <span class="badge bg-danger bg-opacity-10 text-danger">{{ $tunggakanSebelumnya->count() }} item</span>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead><tr><th>Periode</th><th>Anggota Sanggar</th><th>Nominal</th><th>Status</th></tr></thead>
                    <tbody>
                    @forelse($tunggakanSebelumnya as $t)
                        <tr>
                            <td><span class="badge bg-danger rounded-pill">{{ $t->periode }}</span></td>
                            <td class="fw-semibold">{{ $t->user->name }}</td>
                            <td>Rp {{ number_format($t->nominal, 0, ',', '.') }}</td>
                            <td><span class="badge bg-secondary bg-opacity-15 text-dark">{{ $t->status }}</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-center text-muted py-4">Tidak ada tunggakan dari bulan sebelumnya.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endif
@endsection