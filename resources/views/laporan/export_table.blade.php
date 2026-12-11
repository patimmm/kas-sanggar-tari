<style>
    table { width: 100%; border-collapse: collapse; margin-bottom: 16px; font-size: 13px; }
    th, td { border: 1px solid #cbd5e1; padding: 8px; text-align: left; }
    th { background-color: #f1f5f9; }
</style>

<h3>Laporan Keuangan Kas Sanggar Tari — Periode {{ $periode }}</h3>

<table>
    <tr><th width="45%">Saldo Awal Bulan</th><td>Rp {{ number_format($saldoAwal, 0, ',', '.') }}</td></tr>
    <tr><th>Pemasukan Iuran Anggota (Lunas)</th><td>Rp {{ number_format($kasBulanIni, 0, ',', '.') }}</td></tr>
    <tr><th>Pemasukan Lain-lain (Pentas / Donasi)</th><td>Rp {{ number_format($totalPemasukanLain, 0, ',', '.') }}</td></tr>
    <tr><th>Total Pemasukan</th><td><strong>Rp {{ number_format($totalPemasukan, 0, ',', '.') }}</strong></td></tr>
    <tr><th>Total Pengeluaran</th><td><strong>Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}</strong></td></tr>
    <tr><th>Saldo Akhir Bulan</th><td><strong>Rp {{ number_format($saldoAkhir, 0, ',', '.') }}</strong></td></tr>
</table>

<h4>Rincian Pengeluaran Per Item</h4>
<table>
    <thead><tr><th>Tanggal</th><th>Kategori</th><th>Keterangan</th><th>Nominal</th></tr></thead>
    <tbody>
    @forelse($pengeluaranList as $pg)
        <tr>
            <td>{{ $pg->tanggal }}</td>
            <td>{{ $pg->kategori }}</td>
            <td>{{ $pg->keterangan }}</td>
            <td>Rp {{ number_format($pg->nominal, 0, ',', '.') }}</td>
        </tr>
    @empty
        <tr><td colspan="4">Tidak ada pengeluaran pada bulan ini.</td></tr>
    @endforelse
    </tbody>
</table>

<h4>Subtotal Pengeluaran Per Kategori</h4>
<table>
    <thead><tr><th>Kategori</th><th>Subtotal</th></tr></thead>
    <tbody>
    @forelse($subtotalKategori as $kat => $sub)
        <tr><td>{{ $kat }}</td><td>Rp {{ number_format($sub, 0, ',', '.') }}</td></tr>
    @empty
        <tr><td colspan="2">-</td></tr>
    @endforelse
    </tbody>
</table>

@if(auth()->check() && auth()->user()->role === 'admin')
<h4>Status Iuran Anggota Sanggar ({{ $periode }})</h4>
<table>
    <thead><tr><th>Nama Anggota</th><th>ID Anggota</th><th>Status</th><th>Metode Bayar</th></tr></thead>
    <tbody>
    @foreach($anggotaLunas as $l)
        <tr><td>{{ $l->user->name }}</td><td>{{ $l->user->nim }}</td><td>Lunas</td><td>{{ $l->metode_pembayaran ?? '-' }}</td></tr>
    @endforeach
    @foreach($anggotaMenunggak as $m)
        <tr><td>{{ $m->user->name }}</td><td>{{ $m->user->nim }}</td><td>Menunggak ({{ $m->status }})</td><td>-</td></tr>
    @endforeach
    </tbody>
</table>
@endif