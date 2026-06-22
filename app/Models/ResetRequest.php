<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ResetRequest extends Model
{
    protected $fillable = [
        'user_id',
        'nama',
        'nrp',
        'jabatan',
        'status',
    ];
}