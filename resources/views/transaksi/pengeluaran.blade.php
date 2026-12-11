@extends('layouts.app')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h4 class="fw-bold mb-0">Rincian Pengeluaran Sanggar</h4>
        <small class="text-muted">Catat dan pantau pengeluaran per item lengkap dengan kategori serta bukti nota</small>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('transaksi.pemasukan.index') }}" class="btn btn-outline-success rounded-3 px-4 fw-semibold">
            <i class="bi bi-plus-circle me-1"></i> Pemasukan
        </a>
        <a href="{{ route('transaksi.pengeluaran.index') }}" class="btn btn-danger rounded-3 px-4 fw-semibold">
            <i class="bi bi-dash-circle me-1"></i> Pengeluaran
        </a>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="card p-4">
            <h6 class="fw-bold text-danger mb-3"><i class="bi bi-dash-circle-fill me-2"></i>Catat Rincian Pengeluaran (Per Item)</h6>
            <form action="{{ route('transaksi.pengeluaran.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Tanggal</label>
                    <input type="date" name="tanggal" class="form-control rounded-3" value="{{ date('Y-m-d') }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Kategori</label>
                    <input type="text" name="kategori" class="form-control rounded-3" placeholder="Contoh: Kostum & Properti, Latihan & Konsumsi" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Keterangan Item</label>
                    <input type="text" name="keterangan" class="form-control rounded-3" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Nominal (Rp)</label>
                    <input type="number" name="nominal" class="form-control rounded-3" min="1" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Bukti / Nota (Opsional)</label>
                    <input type="file" name="bukti_nota" class="form-control rounded-3" accept="image/*">
                </div>
                <button class="btn btn-danger w-100 rounded-3 py-2 fw-semibold">Simpan Pengeluaran</button>
            </form>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card">
            <div class="card-header bg-white py-3 px-4 border-bottom d-flex justify-content-between align-items-center">
                <h6 class="fw-bold mb-0">Riwayat Rincian Pengeluaran Sanggar</h6>
                <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill px-3">{{ $pengeluarans->count() }} Data</span>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr><th>Tanggal</th><th>Kategori</th><th>Keterangan</th><th>Nominal</th><th>Nota</th></tr>
                    </thead>
                    <tbody>
                    @forelse($pengeluarans as $pg)
                        <tr>
                            <td>{{ $pg->tanggal }}</td>
                            <td><span class="badge bg-secondary bg-opacity-15 text-dark rounded-pill px-3">{{ $pg->kategori }}</span></td>
                            <td>{{ $pg->keterangan }}</td>
                            <td class="text-danger fw-bold">Rp {{ number_format($pg->nominal, 0, ',', '.') }}</td>
                            <td>
                                @if($pg->bukti_nota)
                                    <a href="{{ asset('storage/'.$pg->bukti_nota) }}" target="_blank" class="btn btn-sm btn-outline-secondary rounded-pill">
                                        <i class="bi bi-receipt"></i> Nota
                                    </a>
                                @else <span class="text-muted small">-</span> @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-muted py-4">Belum ada data pengeluaran.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection