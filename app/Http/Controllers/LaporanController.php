<?php

namespace App\Http\Controllers;

use App\Exports\LaporanKasExport;
use App\Models\Pemasukan;
use App\Models\Pengeluaran;
use App\Models\TagihanKas;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;

class LaporanController extends Controller
{
    private function buildLaporanData(string $periode): array
    {
        $awalBulan = "{$periode}-01";

        $kasSebelum = TagihanKas::where('status', 'Lunas')
            ->where('periode', '<', $periode)
            ->sum('nominal');
        $pemasukanSebelum = Pemasukan::where('tanggal', '<', $awalBulan)->sum('nominal');
        $pengeluaranSebelum = Pengeluaran::where('tanggal', '<', $awalBulan)->sum('nominal');

        $saldoAwal = ($kasSebelum + $pemasukanSebelum) - $pengeluaranSebelum;

        $kasBulanIni = TagihanKas::where('status', 'Lunas')
            ->where('periode', $periode)
            ->sum('nominal');
        $pemasukanLainList = Pemasukan::where('tanggal', 'like', "{$periode}%")->get();
        $totalPemasukanLain = $pemasukanLainList->sum('nominal');
        $totalPemasukan = $kasBulanIni + $totalPemasukanLain;

        $pengeluaranList = Pengeluaran::where('tanggal', 'like', "{$periode}%")->orderBy('tanggal')->get();
        $subtotalKategori = $pengeluaranList->groupBy('kategori')->map->sum('nominal');
        $totalPengeluaran = $pengeluaranList->sum('nominal');

        $saldoAkhir = $saldoAwal + $totalPemasukan - $totalPengeluaran;

        $isAdmin = Auth::check() && Auth::user()->role === 'admin';

        $anggotaLunas = $isAdmin
            ? TagihanKas::with('user')->where('periode', $periode)->where('status', 'Lunas')->get()
            : collect();

        $anggotaMenunggak = $isAdmin
            ? TagihanKas::with('user')->where('periode', $periode)->where('status', '!=', 'Lunas')->get()
            : collect();

        return compact(
            'periode', 'saldoAwal', 'kasBulanIni', 'pemasukanLainList',
            'totalPemasukanLain', 'totalPemasukan', 'pengeluaranList',
            'subtotalKategori', 'totalPengeluaran', 'saldoAkhir',
            'anggotaLunas', 'anggotaMenunggak'
        );
    }

    public function index(Request $request)
    {
        $periode = $request->input('periode', now()->format('Y-m'));
        $data = $this->buildLaporanData($periode);

        return view('laporan.index', $data);
    }

    public function exportPdf(Request $request)
    {
        $periode = $request->input('periode', now()->format('Y-m'));
        $data = $this->buildLaporanData($periode);

        $pdf = Pdf::loadView('laporan.export_table', $data)->setPaper('a4', 'portrait');
        return $pdf->download("Laporan-Kas-Sanggar-{$periode}.pdf");
    }

    public function exportExcel(Request $request)
    {
        $periode = $request->input('periode', now()->format('Y-m'));
        $data = $this->buildLaporanData($periode);

        return Excel::download(new LaporanKasExport($data), "Laporan-Kas-Sanggar-{$periode}.xlsx");
    }
}