<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class LaporanKasExport implements FromView
{
    public function __construct(public array $data) {}

    public function view(): View
    {
        return view('laporan.export_table', $this->data);
    }
}