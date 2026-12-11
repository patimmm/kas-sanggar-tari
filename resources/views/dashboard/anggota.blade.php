@extends('layouts.app')

@section('content')
<div class="mb-4">
    <h4 class="fw-bold mb-0">Halo, {{ auth()->user()->name }}</h4>
    <small class="text-muted">Pantau tagihan iuran sanggar bulanan, status pembayaran, dan tunggakan kamu di sini</small>
</div>

<div class="card p-4 mb-4 border-0" style="background: linear-gradient(135deg, #eff6ff, #f0f9ff);">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
        <div>
            <span class="badge bg-primary rounded-pill mb-2">{{ $setting->nama_organisasi ?? 'Kas Sanggar Tari' }}</span>
            <div class="fw-bold text-dark">Informasi Pembayaran Iuran Sanggar</div>
            <div class="text-secondary small">{{ $setting->info_rekening ?? '-' }}</div>
        </div>
        <a href="{{ route('tagihan.index') }}" class="btn btn-primary rounded-pill px-4">
            <i class="bi bi-credit-card me-1"></i> Bayar Iuran Sekarang
        </a>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-6">
        <div class="card p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold mb-0">Tagihan Bulan Ini ({{ $bulanIni }})</h6>
                <i class="bi bi-calendar2-event fs-5 text-primary"></i>
            </div>
            @if($tagihanSayaBulanIni)
                <h3 class="fw-bold mb-2">Rp {{ number_format($tagihanSayaBulanIni->nominal, 0, ',', '.') }}</h3>
                <div class="mb-3">
                    <span class="badge rounded-pill px-3 py-2 {{ $tagihanSayaBulanIni->status === 'Lunas' ? 'bg-success' : ($tagihanSayaBulanIni->status === 'Menunggu verifikasi' ? 'bg-info text-dark' : 'bg-warning text-dark') }}">{{ $tagihanSayaBulanIni->status }}</span>
                </div>
                <a href="{{ route('tagihan.index', ['periode' => $bulanIni]) }}" class="btn btn-outline-primary btn-sm rounded-pill px-3">Lihat / Upload Bukti Bayar</a>
            @else
                <p class="text-muted mb-0">Tagihan bulan ini belum diterbitkan.</p>
            @endif
        </div>
    </div>

    <div class="col-md-6">
        <div class="card p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold text-danger mb-0">Tunggakan Bulan Sebelumnya</h6>
                <span class="badge bg-danger rounded-pill">{{ $tunggakanSaya->count() }}</span>
            </div>
            @forelse($tunggakanSaya as $tg)
                <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                    <div>
                        <div class="fw-bold">Periode {{ $tg->periode }}</div>
                        <small class="text-muted">Rp {{ number_format($tg->nominal, 0, ',', '.') }} • {{ $tg->status }}</small>
                    </div>
                    <a href="{{ route('tagihan.index', ['periode' => $tg->periode]) }}" class="btn btn-danger btn-sm rounded-pill px-3">Lunasi</a>
                </div>
            @empty
                <div class="text-center py-4 text-success">
                    <i class="bi bi-patch-check-fill fs-2 d-block mb-2"></i>
                    <div class="fw-semibold">Mantap! Tidak ada tunggakan bulan sebelumnya.</div>
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection