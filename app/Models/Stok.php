<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Stok extends Model
{
    protected $fillable = [
        'obat_id',
        'jumlah_masuk',
        'jumlah_keluar',
        'sisa_stok',
        'tanggal',
        'keterangan',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'jumlah_masuk' => 'integer',
        'jumlah_keluar' => 'integer',
        'sisa_stok' => 'integer',
    ];

    protected static function booted()
    {
        static::creating(function ($stok) {
            // Calculate sisa_stok based on the previous record
            $previousStock = self::where('obat_id', $stok->obat_id)
                ->orderBy('tanggal', 'desc')
                ->orderBy('created_at', 'desc')
                ->first();

            $previousBalance = $previousStock ? $previousStock->sisa_stok : 0;
            
            // For new stock entries, calculate the new balance
            $stok->sisa_stok = $previousBalance + $stok->jumlah_masuk - $stok->jumlah_keluar;
        });

        static::created(function ($stok) {
            // Update all subsequent stock records to maintain correct balance
            self::where('obat_id', $stok->obat_id)
                ->where(function ($query) use ($stok) {
                    $query->where('tanggal', '>', $stok->tanggal)
                          ->orWhere(function ($q) use ($stok) {
                              $q->where('tanggal', '=', $stok->tanggal)
                                ->where('id', '>', $stok->id);
                          });
                })
                ->orderBy('tanggal')
                ->orderBy('id')
                ->each(function ($record) {
                    $previousStock = self::where('obat_id', $record->obat_id)
                        ->where(function ($query) use ($record) {
                            $query->where('tanggal', '<', $record->tanggal)
                                  ->orWhere(function ($q) use ($record) {
                                      $q->where('tanggal', '=', $record->tanggal)
                                        ->where('id', '<', $record->id);
                                  });
                        })
                        ->orderBy('tanggal', 'desc')
                        ->orderBy('id', 'desc')
                        ->first();

                    if ($previousStock) {
                        $record->sisa_stok = $previousStock->sisa_stok + $record->jumlah_masuk - $record->jumlah_keluar;
                        $record->saveQuietly(); // Use saveQuietly to prevent infinite loop
                    }
                });
        });
    }

    public function obat()
    {
        return $this->belongsTo(Obat::class);
    }
}

