<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KasSetting extends Model
{
    protected $fillable = ['nama_organisasi', 'nominal_bulanan', 'info_rekening'];
}