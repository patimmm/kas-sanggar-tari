@extends('layouts.app')

@section('content')
<div class="card p-4 mb-4">
    <div class="row g-3 align-items-center">
        <div class="col-md-8">
            <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-3 py-1 mb-2">
                Pembayaran Iuran Sanggar via DANA, QRIS, Transfer &amp; VA
            </span>
            <h6 class="fw-bold mb-1">{{ $setting->nama_organisasi ?? 'Kas Sanggar Tari' }}</h6>
            <p class="mb-2 text-secondary">
                <strong>Tujuan Pembayaran:</strong> {{ $setting->info_rekening ?? '-' }}
            </p>
            <ol class="ps-3 mb-0 small text-muted">
                <li class="mb-1">
                    Pilih metode pembayaran pada tabel di bawah (<strong>DANA</strong>, <strong>QRIS</strong>, <strong>Transfer Bank</strong>, atau <strong>Virtual Account</strong>).
                </li>
                <li class="mb-0">
                    Lakukan pembayaran sesuai instruksi metode yang dipilih, unggah bukti bayar, lalu tunggu verifikasi bendahara sanggar.
                </li>
            </ol>
        </div>
        <div class="col-md-4 text-center">
            @if(file_exists(public_path('images/qris-dana.jpeg')))
                <button type="button"
                        class="btn p-0 border-0 bg-transparent"
                        data-bs-toggle="modal"
                        data-bs-target="#qrisModal"
                        title="Klik untuk memperbesar QRIS">
                    <img src="{{ asset('images/qris-dana.jpeg') }}"
                         alt="QRIS DANA Pembayaran Kas Sanggar"
                         class="img-fluid rounded-3 border shadow-sm"
                         style="max-height: 180px; cursor: zoom-in;">
                </button>
                <div class="small text-muted mt-1">Klik gambar QRIS untuk memperbesar</div>
            @else
                <div class="p-3 bg-light rounded-3 border small text-muted">
                    Taruh gambar QRIS di <code>public/images/qris-dana.jpeg</code> untuk menampilkannya di sini.
                </div>
            @endif
        </div>
    </div>
</div>

@if(file_exists(public_path('images/qris-dana.jpeg')))
<div class="modal fade" id="qrisModal" tabindex="-1" aria-labelledby="qrisModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow">
            <div class="modal-header border-0 pb-0">
                <h6 class="modal-title fw-bold" id="qrisModalLabel">QRIS Pembayaran Kas Sanggar</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body text-center pt-2 pb-4">
                <img src="{{ asset('images/qris-dana.jpeg') }}"
                     alt="QRIS DANA Pembayaran Kas Sanggar"
                     class="img-fluid rounded-3 border"
                     style="max-height: 70vh;">
                <div class="small text-muted mt-3">
                    DANA <strong>085748092636</strong> a.n. Fatimatus Sholihah
                </div>
            </div>
        </div>
    </div>
</div>
@endif

@if(auth()->user()->role === 'admin')
<div class="card p-4 mb-4">
    <h6 class="fw-bold mb-3"><i class="bi bi-sliders me-2 text-primary"></i>Atur Nominal Iuran Bulanan & Buat Tagihan Anggota Aktif</h6>
    <form action="{{ route('tagihan.generate') }}" method="POST" class="row g-3 align-items-end">
        @csrf
        <div class="col-md-4">
            <label class="form-label small fw-semibold">Nominal Iuran Bulanan (Rp)</label>
            <input type="number" name="nominal_bulanan" class="form-control rounded-3" value="{{ $setting->nominal_bulanan ?? 35000 }}" required>
        </div>
        <div class="col-md-4">
            <label class="form-label small fw-semibold">Periode Bulan</label>
            <input type="month" name="periode" class="form-control rounded-3" value="{{ $periode }}" required>
        </div>
        <div class="col-md-4">
            <button class="btn btn-primary w-100 rounded-3 py-2 fw-semibold">
                <i class="bi bi-lightning-charge-fill me-1"></i> Simpan & Generate Tagihan
            </button>
        </div>
    </form>
</div>
@endif

<div class="card">
    <div class="card-header bg-white py-3 px-4 border-bottom d-flex justify-content-between align-items-center flex-wrap gap-2">
        <h6 class="fw-bold mb-0">Daftar Tagihan Iuran Periode <span class="text-primary">{{ $periode }}</span></h6>
        <form method="GET" class="d-flex gap-2">
            <input type="month" name="periode" class="form-control form-control-sm rounded-3" value="{{ $periode }}">
            <button class="btn btn-outline-primary btn-sm rounded-3 px-3">Filter</button>
        </form>
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr><th>Anggota Sanggar</th><th>Nominal</th><th>Metode</th><th>Bukti</th><th>Status</th><th>Aksi</th></tr>
            </thead>
            <tbody>
            @forelse($tagihans as $t)
                @if(auth()->user()->role === 'admin' || $t->user_id === auth()->id())
                <tr>
                    <td><div class="fw-semibold">{{ $t->user->name }}</div><small class="text-muted">{{ $t->user->nim }}</small></td>
                    <td class="fw-semibold">Rp {{ number_format($t->nominal, 0, ',', '.') }}</td>
                    <td>{{ $t->metode_pembayaran ?? '-' }}</td>
                    <td>
                        @if($t->bukti_bayar)
                            <a href="{{ asset('storage/' . $t->bukti_bayar) }}" target="_blank" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
                                <i class="bi bi-image me-1"></i> Lihat Bukti
                            </a>
                        @else <span class="text-muted small">Belum ada</span> @endif
                    </td>
                    <td>
                        @php
                            $badge = match($t->status) {
                                'Lunas' => 'bg-success',
                                'Menunggu verifikasi' => 'bg-info text-dark',
                                default => 'bg-warning text-dark'
                            };
                        @endphp
                        <span class="badge rounded-pill px-3 py-2 {{ $badge }}">{{ $t->status }}</span>
                    </td>
                    <td>
                        @if($t->status !== 'Lunas' && ($t->user_id === auth()->id() || auth()->user()->role === 'admin'))
                        <form action="{{ route('tagihan.bayar', $t->id) }}" method="POST" enctype="multipart/form-data" class="d-flex gap-1 flex-wrap mb-1">
                            @csrf
                            <select name="metode_pembayaran" class="form-select form-select-sm rounded-3 metode-select" style="width:auto" required>
                                <option value="DANA" {{ old('metode_pembayaran', $t->metode_pembayaran) === 'DANA' ? 'selected' : '' }}>DANA</option>
                                <option value="QRIS" {{ old('metode_pembayaran', $t->metode_pembayaran) === 'QRIS' ? 'selected' : '' }}>QRIS</option>
                                <option value="Transfer Bank" {{ old('metode_pembayaran', $t->metode_pembayaran) === 'Transfer Bank' ? 'selected' : '' }}>Transfer Bank</option>
                                <option value="Virtual Account" {{ old('metode_pembayaran', $t->metode_pembayaran) === 'Virtual Account' ? 'selected' : '' }}>Virtual Account</option>
                            </select>
                            <input type="file" name="bukti_bayar" class="form-control form-control-sm rounded-3" style="width:180px" accept="image/*" required>
                            <button class="btn btn-primary btn-sm rounded-3 px-3">Upload</button>
                        </form>
                        @endif
                        @if(auth()->user()->role === 'admin' && $t->status === 'Menunggu verifikasi')
                        <form action="{{ route('tagihan.verifikasi', $t->id) }}" method="POST">
                            @csrf
                            <button class="btn btn-success btn-sm rounded-pill px-3">
                                <i class="bi bi-check-lg me-1"></i> Verifikasi Lunas
                            </button>
                        </form>
                        @endif
                    </td>
                </tr>
                @endif
            @empty
                <tr><td colspan="6" class="text-center text-muted py-5">Belum ada tagihan pada periode ini.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const panduan = document.getElementById('panduan-metode');
    const infoMap = {
        'DANA': '<strong>Panduan DANA:</strong> Kirim ke nomor DANA <strong>085748092636</strong> (a.n. Fatimatus Sholihah), lalu unggah bukti bayar di bawah.',
        'QRIS': '<strong>Panduan QRIS:</strong> Klik &amp; scan gambar <strong>QRIS DANA</strong> di sebelah kanan untuk melakukan pembayaran, lalu unggah bukti bayar.',
        'Transfer Bank': '<strong>Panduan Transfer Bank:</strong> Lakukan transfer ke rekening kas sanggar ({{ $setting->info_rekening ?? "DANA 085748092636 a.n. Fatimatus Sholihah" }}), lalu unggah bukti transfer.',
        'Virtual Account': '<strong>Panduan Virtual Account:</strong> Lakukan pembayaran melalui Virtual Account sanggar ({{ $setting->info_rekening ?? "DANA 085748092636 a.n. Fatimatus Sholihah" }}), lalu unggah bukti pembayaran.'
    };

    document.querySelectorAll('.metode-select').forEach(function (select) {
        select.addEventListener('change', function () {
            if (panduan && infoMap[this.value]) {
                panduan.innerHTML = infoMap[this.value];
            }
            if (this.value === 'QRIS') {
                const modalEl = document.getElementById('qrisModal');
                if (modalEl && window.bootstrap) {
                    bootstrap.Modal.getOrCreateInstance(modalEl).show();
                }
            }
        });
    });
});
</script>
@endsection