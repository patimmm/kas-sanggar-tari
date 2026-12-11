<?php

namespace App\Http\Controllers;

use App\Models\Pemasukan;
use App\Models\Pengeluaran;
use Illuminate\Http\Request;

class TransaksiController extends Controller
{
    public function pemasukanIndex()
    {
        $pemasukans = Pemasukan::orderByDesc('tanggal')->get();

        return view('transaksi.pemasukan', compact('pemasukans'));
    }

    public function pengeluaranIndex()
    {
        $pengeluarans = Pengeluaran::orderByDesc('tanggal')->get();

        return view('transaksi.pengeluaran', compact('pengeluarans'));
    }

    public function storePemasukan(Request $request)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'sumber' => 'required|string|max:150',
            'keterangan' => 'nullable|string',
            'nominal' => 'required|numeric|min:1',
        ]);

        Pemasukan::create($request->all());

        return redirect()
            ->route('transaksi.pemasukan.index')
            ->with('success', 'Pemasukan lain sanggar berhasil dicatat.');
    }

    public function storePengeluaran(Request $request)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'kategori' => 'required|string|max:100',
            'keterangan' => 'required|string|max:255',
            'nominal' => 'required|numeric|min:1',
            'bukti_nota' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $path = $request->hasFile('bukti_nota')
            ? $request->file('bukti_nota')->store('bukti-nota', 'public')
            : null;

        Pengeluaran::create([
            'tanggal' => $request->tanggal,
            'kategori' => $request->kategori,
            'keterangan' => $request->keterangan,
            'nominal' => $request->nominal,
            'bukti_nota' => $path,
        ]);

        return redirect()
            ->route('transaksi.pengeluaran.index')
            ->with('success', 'Rincian pengeluaran sanggar berhasil dicatat.');
    }
}