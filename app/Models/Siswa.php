<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Siswa extends Model
{
    protected $fillable = [
        'nama',
        'nisn',
        'jk',
        'tempat_lahir',
        'tanggal_lahir',
        'nik',
    ];

    public function kunjungans()
    {
        return $this->hasMany(Kunjungan::class);
    }
}
