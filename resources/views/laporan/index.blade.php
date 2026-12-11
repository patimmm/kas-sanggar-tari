@extends('layouts.app')

@section('content')
<div class="card p-4 mb-4">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h5 class="fw-bold mb-0">Laporan Keuangan Bulanan Sanggar ({{ $periode }})</h5>
            <small class="text-muted">Saldo akhir otomatis menjadi saldo awal bulan berikutnya</small>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <form method="GET" class="d-flex gap-2">
                <input type="month" name="periode" class="form-control form-control-sm rounded-3" value="{{ $periode }}">
                <button class="btn btn-primary btn-sm rounded-3 px-3">Filter</button>
            </form>
            <a href="{{ route('laporan.pdf', ['periode' => $periode]) }}" class="btn btn-danger btn-sm rounded-pill px-3">
                <i class="bi bi-file-earmark-pdf me-1"></i> Cetak PDF
            </a>
            <a href="{{ route('laporan.excel', ['periode' => $periode]) }}" class="btn btn-success btn-sm rounded-pill px-3">
                <i class="bi bi-file-earmark-excel me-1"></i> Export Excel
            </a>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3"><div class="card p-3 h-100"><small class="text-muted fw-semibold">Saldo Awal</small><h5 class="fw-bold mt-1 mb-0">Rp {{ number_format($saldoAwal, 0, ',', '.') }}</h5></div></div>
    <div class="col-sm-6 col-xl-3"><div class="card p-3 h-100"><small class="text-success fw-semibold">Total Pemasukan</small><h5 class="fw-bold text-success mt-1 mb-0">+ Rp {{ number_format($totalPemasukan, 0, ',', '.') }}</h5></div></div>
    <div class="col-sm-6 col-xl-3"><div class="card p-3 h-100"><small class="text-danger fw-semibold">Total Pengeluaran</small><h5 class="fw-bold text-danger mt-1 mb-0">- Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}</h5></div></div>
    <div class="col-sm-6 col-xl-3"><div class="card p-3 h-100 bg-dark text-white"><small class="text-info fw-semibold">Saldo Akhir</small><h5 class="fw-bold mt-1 mb-0">Rp {{ number_format($saldoAkhir, 0, ',', '.') }}</h5></div></div>
</div>

<div class="card p-4">
    @include('laporan.export_table')
</div>
@endsection