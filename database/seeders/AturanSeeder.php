<?php

namespace Database\Seeders;

use App\Models\Aturan;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AturanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $aturans = [
            [
                'nama_gejala' => 'Pusing',
                'kode_gejala' => 'G001',
                'solusi' => 'Istirahat cukup, minum air putih, kompres dingin di dahi',
                'tingkat' => 'ringan',
            ],
            [
                'nama_gejala' => 'Demam',
                'kode_gejala' => 'G002',
                'solusi' => 'Kompres dengan air hangat, minum paracetamol, istirahat',
                'tingkat' => 'sedang',
            ],
            [
                'nama_gejala' => 'Batuk',
                'kode_gejala' => 'G003',
                'solusi' => 'Minum air hangat, hindari makanan dingin, minum obat batuk',
                'tingkat' => 'ringan',
            ],
            [
                'nama_gejala' => 'Mual',
                'kode_gejala' => 'G004',
                'solusi' => 'Hindari makanan pedas dan berminyak, minum air hangat, istirahat',
                'tingkat' => 'ringan',
            ],
            [
                'nama_gejala' => 'Luka Ringan',
                'kode_gejala' => 'G005',
                'solusi' => 'Bersihkan luka dengan air bersih, oleskan antiseptik, tutup dengan plester',
                'tingkat' => 'ringan',
            ],
            [
                'nama_gejala' => 'Sakit Perut',
                'kode_gejala' => 'G006',
                'solusi' => 'Hindari makanan pedas, minum air hangat, istirahat',
                'tingkat' => 'sedang',
            ],
            [
                'nama_gejala' => 'Sesak Napas',
                'kode_gejala' => 'G007',
                'solusi' => 'Segera hubungi dokter, duduk dengan posisi tegak, hindari aktivitas berat',
                'tingkat' => 'berat',
            ],
            [
                'nama_gejala' => 'Muntah',
                'kode_gejala' => 'G008',
                'solusi' => 'Hindari makanan padat, minum air putih sedikit-sedikit, istirahat',
                'tingkat' => 'sedang',
            ],
            [
                'nama_gejala' => 'Pingsan',
                'kode_gejala' => 'G009',
                'solusi' => 'Segera hubungi dokter atau bawa ke rumah sakit terdekat',
                'tingkat' => 'berat',
            ],
            [
                'nama_gejala' => 'Luka Berat',
                'kode_gejala' => 'G010',
                'solusi' => 'Segera bawa ke rumah sakit untuk penanganan medis',
                'tingkat' => 'berat',
            ],
        ];

        foreach ($aturans as $aturan) {
            Aturan::create($aturan);
        }
    }
}
