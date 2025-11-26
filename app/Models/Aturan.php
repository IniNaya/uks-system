<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Aturan extends Model
{
    protected $fillable = [
        'nama_gejala',
        'kode_gejala',
        'solusi',
        'tingkat',
    ];
}
