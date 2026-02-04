<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Obat extends Model
{
    // Unit constants
    const UNIT_STRIP = 'Strip';
    const UNIT_BOTOL = 'Botol';
    const UNIT_TUBE = 'Tube';
    const UNIT_PCS = 'Pcs';
    const UNIT_BOX = 'Box';
    const UNIT_ROLL = 'Roll';

    // Category constants
    const CATEGORY_TABLET = 'Tablet/Kapsul';
    const CATEGORY_CAIRAN = 'Cairan/Sirup';
    const CATEGORY_SALEP = 'Salep/Oles';
    const CATEGORY_ALAT = 'Alat/BHP';
    
    // Stock reduction types
    const STOCK_REDUCE_PER_ITEM = 'per_item';
    const STOCK_REDUCE_PER_USE = 'per_use';

    protected $fillable = [
        'nama',
        'kode_obat',
        'satuan',
        'kategori',
        'deskripsi',
        'harga_beli',
        'harga_jual',
    ];

    protected $casts = [
        'harga_beli' => 'decimal:2',
        'harga_jual' => 'decimal:2',
    ];

    public static function getUnits()
    {
        return [
            self::UNIT_STRIP => 'Strip',
            self::UNIT_BOTOL => 'Botol',
            self::UNIT_TUBE => 'Tube',
            self::UNIT_PCS => 'Pcs',
            self::UNIT_BOX => 'Box',
            self::UNIT_ROLL => 'Roll',
        ];
    }

    public static function getCategories()
    {
        return [
            self::CATEGORY_TABLET => 'Tablet/Kapsul (Stok berkurang otomatis per butir)',
            self::CATEGORY_CAIRAN => 'Cairan/Sirup (Stok botol, tidak berkurang per pakai)',
            self::CATEGORY_SALEP => 'Salep/Oles (Stok tube, tidak berkurang per pakai)',
            self::CATEGORY_ALAT => 'Alat/BHP (Masker/Plester, stok berkurang per pcs)'
        ];
    }
    
    /**
     * Get the stock reduction type based on category
     * 
     * @param string $category
     * @return string
     */
    public static function getStockReductionType($category)
    {
        switch ($category) {
            case self::CATEGORY_TABLET:
                return self::STOCK_REDUCE_PER_ITEM;
            case self::CATEGORY_CAIRAN:
            case self::CATEGORY_SALEP:
                return self::STOCK_REDUCE_PER_USE;
            case self::CATEGORY_ALAT:
                return self::STOCK_REDUCE_PER_ITEM;
            default:
                return self::STOCK_REDUCE_PER_ITEM; // Default to per item reduction
        }
    }
    
    /**
     * Get the default unit for a category
     * 
     * @param string $category
     * @return string
     */
    public static function getDefaultUnitForCategory($category)
    {
        switch ($category) {
            case self::CATEGORY_TABLET:
                return self::UNIT_STRIP;
            case self::CATEGORY_CAIRAN:
                return self::UNIT_BOTOL;
            case self::CATEGORY_SALEP:
                return self::UNIT_TUBE;
            case self::CATEGORY_ALAT:
                return self::UNIT_PCS;
            default:
                return self::UNIT_PCS;
        }
    }

    public function stoks()
    {
        return $this->hasMany(Stok::class);
    }

    public function getSisaStokAttribute()
    {
        return $this->stoks()->latest('tanggal')->first()?->sisa_stok ?? 0;
    }

    public function isStockReducedPerUse()
    {
        return in_array($this->kategori, [self::CATEGORY_TABLET, self::CATEGORY_ALAT]);
    }
}

