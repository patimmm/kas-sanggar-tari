@extends('layouts.app')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h4 class="fw-bold mb-0">Pemasukan Sanggar</h4>
        <small class="text-muted">Catat dan pantau pemasukan pentas, sewa kostum, donasi, maupun sponsorship</small>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('transaksi.pemasukan.index') }}" class="btn btn-success rounded-3 px-4 fw-semibold">
            <i class="bi bi-plus-circle me-1"></i> Pemasukan
        </a>
        <a href="{{ route('transaksi.pengeluaran.index') }}" class="btn btn-outline-danger rounded-3 px-4 fw-semibold">
            <i class="bi bi-dash-circle me-1"></i> Pengeluaran
        </a>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="card p-4">
            <h6 class="fw-bold text-success mb-3"><i class="bi bi-plus-circle-fill me-2"></i>Catat Pemasukan Sanggar</h6>
            <form action="{{ route('transaksi.pemasukan.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Tanggal</label>
                    <input type="date" name="tanggal" class="form-control rounded-3" value="{{ date('Y-m-d') }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Sumber Pemasukan</label>
                    <input type="text" name="sumber" class="form-control rounded-3" placeholder="Contoh: Pentas Seni, Sewa Kostum" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Keterangan</label>
                    <input type="text" name="keterangan" class="form-control rounded-3" placeholder="Opsional">
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Nominal (Rp)</label>
                    <input type="number" name="nominal" class="form-control rounded-3" min="1" required>
                </div>
                <button class="btn btn-success w-100 rounded-3 py-2 fw-semibold">Simpan Pemasukan</button>
            </form>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card">
            <div class="card-header bg-white py-3 px-4 border-bottom d-flex justify-content-between align-items-center">
                <h6 class="fw-bold mb-0">Riwayat Pemasukan Lain Sanggar</h6>
                <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3">{{ $pemasukans->count() }} Data</span>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr><th>Tanggal</th><th>Sumber</th><th>Keterangan</th><th>Nominal</th></tr>
                    </thead>
                    <tbody>
                    @forelse($pemasukans as $p)
                        <tr>
                            <td>{{ $p->tanggal }}</td>
                            <td class="fw-semibold">{{ $p->sumber }}</td>
                            <td class="text-muted small">{{ $p->keterangan ?? '-' }}</td>
                            <td class="text-success fw-bold">Rp {{ number_format($p->nominal, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-center text-muted py-4">Belum ada pemasukan lain.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection