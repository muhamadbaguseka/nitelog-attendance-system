<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StatusHarianAdmin extends Model
{
    protected $fillable = [
        'tanggal',
        'dinas',
        'lepas_dinas',
        'cuti',
        'sakit',
        'izin',
        'terlambat',
        'dik',
        'hamil',
    ];
}