<?php

namespace App\Http\Controllers;

use App\Models\KasSetting;
use App\Models\TagihanKas;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class TagihanKasController extends Controller
{
    public function index(Request $request)
    {
        $periode = $request->input('periode', now()->format('Y-m'));
        $setting = KasSetting::first();
        $tagihans = TagihanKas::with('user')
            ->where('periode', $periode)
            ->get();

        return view('tagihan.index', compact('tagihans', 'periode', 'setting'));
    }

    public function updateSettingAndGenerate(Request $request)
    {
        $request->validate([
            'nominal_bulanan' => 'required|numeric|min:1000',
            'periode' => 'required|date_format:Y-m',
        ]);

        $setting = KasSetting::first();
        $setting->update(['nominal_bulanan' => $request->nominal_bulanan]);

        $anggotaAktif = User::where('role', 'anggota')->where('is_active', true)->get();

        foreach ($anggotaAktif as $anggota) {
            TagihanKas::firstOrCreate(
                ['user_id' => $anggota->id, 'periode' => $request->periode],
                ['nominal' => $request->nominal_bulanan, 'status' => 'Belum bayar']
            );
        }

        return back()->with('success', "Nominal iuran diperbarui & tagihan periode {$request->periode} berhasil dibuat untuk semua anggota sanggar aktif.");
    }

    public function bayar(Request $request, TagihanKas $tagihan)
    {
        if ($tagihan->user_id !== Auth::id() && Auth::user()->role !== 'admin') {
            abort(403);
        }

        $request->validate([
            'metode_pembayaran' => 'required|in:Transfer Bank,QRIS,Virtual Account,DANA',
            'bukti_bayar' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $folderTujuan = public_path('storage/bukti-bayar');
        if (!File::exists($folderTujuan)) {
            File::makeDirectory($folderTujuan, 0755, true);
        }

        $file = $request->file('bukti_bayar');
        $namaFile = now()->format('YmdHis') . '_' . Str::random(8) . '.' . $file->getClientOriginalExtension();
        $file->move($folderTujuan, $namaFile);

        $tagihan->update([
            'metode_pembayaran' => $request->metode_pembayaran,
            'bukti_bayar' => 'bukti-bayar/' . $namaFile,
            'status' => 'Menunggu verifikasi',
            'tanggal_bayar' => now(),
        ]);

        return back()->with('success', "Bukti pembayaran via {$request->metode_pembayaran} berhasil diunggah. Status: Menunggu verifikasi bendahara.");
    }

    public function verifikasi(TagihanKas $tagihan)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403);
        }

        $tagihan->update([
            'status' => 'Lunas',
            'verified_at' => now(),
        ]);

        return back()->with('success', "Tagihan {$tagihan->user->name} ({$tagihan->periode}) telah diverifikasi menjadi Lunas.");
    }
}