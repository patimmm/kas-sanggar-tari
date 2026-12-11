<?php

namespace Database\Seeders;

use App\Models\KasSetting;
use App\Models\Pemasukan;
use App\Models\Pengeluaran;
use App\Models\TagihanKas;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class KasSeeder extends Seeder
{
    public function run(): void
    {
        KasSetting::create([
            'nama_organisasi' => 'Sanggar Tari Sekar Budaya',
            'nominal_bulanan' => 35000,
            'info_rekening' => 'DANA 085748092636 a.n. Fatimatus Sholihah (Bendahara Sanggar) | QRIS & Kirim DANA Tersedia',
        ]);

        User::create([
            'name' => 'Fatimatus Sholihah',
            'nim' => 'SGR-001',
            'email' => 'admin@kas.test',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'is_active' => true,
        ]);

        $anggotaList = [
            ['name' => 'Aulia Rahmawati', 'nim' => 'SGR-002', 'email' => 'aulia@kas.test'],
            ['name' => 'Bima Saputra', 'nim' => 'SGR-003', 'email' => 'bima@kas.test'],
            ['name' => 'Citra Lestari', 'nim' => 'SGR-004', 'email' => 'citra@kas.test'],
            ['name' => 'Dimas Pratama', 'nim' => 'SGR-005', 'email' => 'dimas@kas.test'],
        ];

        $periodes = ['2026-10', '2026-11', '2026-12'];

        foreach ($anggotaList as $idx => $data) {
            $user = User::create([
                'name' => $data['name'],
                'nim' => $data['nim'],
                'email' => $data['email'],
                'password' => Hash::make('password123'),
                'role' => 'anggota',
                'is_active' => true,
            ]);

            foreach ($periodes as $pIdx => $periode) {
                $isLunas = ($idx < 2 && $pIdx < 2) || ($idx === 0 && $pIdx === 2);
                TagihanKas::create([
                    'user_id' => $user->id,
                    'periode' => $periode,
                    'nominal' => 35000,
                    'status' => $isLunas ? 'Lunas' : 'Belum bayar',
                    'metode_pembayaran' => $isLunas ? 'QRIS' : null,
                    'tanggal_bayar' => $isLunas ? now()->subDays(10) : null,
                    'verified_at' => $isLunas ? now()->subDays(9) : null,
                ]);
            }
        }

        Pemasukan::create([
            'tanggal' => '2026-11-12',
            'sumber' => 'Tampil Pentas Seni Budaya',
            'keterangan' => 'Honor penampilan tari pembuka acara kota',
            'nominal' => 350000,
        ]);

        Pengeluaran::insert([
            [
                'tanggal' => '2026-11-18',
                'kategori' => 'Kostum & Properti',
                'keterangan' => 'Perbaikan selendang tari dan jarik',
                'nominal' => 85000,
                'bukti_nota' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'tanggal' => '2026-12-03',
                'kategori' => 'Latihan & Konsumsi',
                'keterangan' => 'Air mineral dan snack latihan sanggar',
                'nominal' => 70000,
                'bukti_nota' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}