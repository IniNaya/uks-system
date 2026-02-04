<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Aturan extends Model
{
    protected $fillable = [
        'nama_gejala',
        'kode_gejala',
        'jenis_aturan',
        'gejala_kombinasi',
        'kondisi_parameter',
        'solusi',
        'larangan',
        'triage',
        'konteks',
        'tindakan_lanjut',
        'catatan_keamanan',
        'tingkat',
    ];

    protected $casts = [
        'gejala_kombinasi' => 'array',
        'kondisi_parameter' => 'array',
    ];

    public function obats()
    {
        return $this->belongsToMany(Obat::class, 'aturan_obat')
            ->withPivot('keterangan')
            ->withTimestamps();
    }
}
