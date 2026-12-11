<?php

namespace App\Http\Controllers;

use App\Models\KasSetting;
use App\Models\Pemasukan;
use App\Models\Pengeluaran;
use App\Models\TagihanKas;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $setting = KasSetting::first();
        $bulanIni = now()->format('Y-m');

        if ($user->role === 'admin') {
            $tagihanBulanIni = TagihanKas::with('user')
                ->where('periode', $bulanIni)
                ->where('status', '!=', 'Lunas')
                ->get();

            $tunggakanSebelumnya = TagihanKas::with('user')
                ->where('periode', '<', $bulanIni)
                ->where('status', '!=', 'Lunas')
                ->orderBy('periode')
                ->get();

            $menungguVerifikasi = TagihanKas::with('user')
                ->where('status', 'Menunggu verifikasi')
                ->get();

            $totalKasMasuk = TagihanKas::where('status', 'Lunas')->sum('nominal');
            $totalPemasukanLain = Pemasukan::sum('nominal');
            $totalPengeluaran = Pengeluaran::sum('nominal');
            $saldoSaatIni = ($totalKasMasuk + $totalPemasukanLain) - $totalPengeluaran;

            $totalAnggota = User::where('role', 'anggota')->where('is_active', true)->count();

            return view('dashboard.admin', compact(
                'setting', 'bulanIni', 'tagihanBulanIni', 'tunggakanSebelumnya',
                'menungguVerifikasi', 'saldoSaatIni', 'totalAnggota'
            ));
        }

        $tagihanSayaBulanIni = TagihanKas::where('user_id', $user->id)
            ->where('periode', $bulanIni)
            ->first();

        $tunggakanSaya = TagihanKas::where('user_id', $user->id)
            ->where('periode', '<', $bulanIni)
            ->where('status', '!=', 'Lunas')
            ->orderBy('periode')
            ->get();

        return view('dashboard.anggota', compact(
            'setting', 'bulanIni', 'tagihanSayaBulanIni', 'tunggakanSaya'
        ));
    }
}