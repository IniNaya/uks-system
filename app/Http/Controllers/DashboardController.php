<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use App\Models\Kunjungan;
use App\Models\Obat;
use App\Models\Stok;
use App\Models\Aturan;
use App\Models\Diagnosa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    /**
     * Display the dashboard.
     */
    public function index()
    {
        // Statistik Cards
        $totalSiswa = Siswa::where('status', 'aktif')->count();
        $kunjunganHariIni = Kunjungan::whereDate('tanggal', today())->count();
        $kunjunganMingguIni = Kunjungan::whereBetween('tanggal', [
            Carbon::now()->startOfWeek(),
            Carbon::now()->endOfWeek()
        ])->count();
        $totalObat = Obat::count();
        $obatStokRendah = Obat::with('stoks')
            ->get()
            ->filter(function($obat) {
                return $obat->sisa_stok < 10;
            })
            ->count();

        // Grafik Kunjungan Harian (7 hari terakhir)
        $hariIni = Carbon::today();
        $tujuhHariLalu = Carbon::today()->subDays(6);
        
        $kunjunganHarian = [];
        $labelsHarian = [];
        
        for ($i = 6; $i >= 0; $i--) {
            $tanggal = Carbon::today()->subDays($i);
            $labelsHarian[] = $tanggal->format('d/m');
            $kunjunganHarian[] = Kunjungan::whereDate('tanggal', $tanggal)->count();
        }

        // Grafik Kunjungan Bulanan (6 bulan terakhir)
        $kunjunganBulanan = [];
        $labelsBulanan = [];
        
        for ($i = 5; $i >= 0; $i--) {
            $startMonth = Carbon::now()->subMonths($i)->startOfMonth();
            $endMonth = Carbon::now()->subMonths($i)->endOfMonth();
            // Format: Jan 2025, Feb 2025, etc
            $labelsBulanan[] = $startMonth->format('M Y');
            $kunjunganBulanan[] = Kunjungan::whereBetween('tanggal', [$startMonth, $endMonth])->count();
        }

        // Top 5 Penyakit dari Aturan (berdasarkan frekuensi di diagnosa)
        $allDiagnosa = Diagnosa::whereNotNull('hasil')->get();
        $penyakitCount = [];
        
        foreach ($allDiagnosa as $diagnosa) {
            // Parse hasil diagnosa yang berformat "nama_gejala (kode_gejala), nama_gejala2 (kode_gejala2)"
            $hasil = $diagnosa->hasil;
            if (empty($hasil)) {
                continue;
            }
            
            // Split by comma untuk mendapatkan multiple gejala
            $gejalaList = explode(',', $hasil);
            
            foreach ($gejalaList as $gejala) {
                $gejala = trim($gejala);
                if (empty($gejala)) {
                    continue;
                }
                
                // Extract nama_gejala (sebelum tanda kurung)
                if (preg_match('/^(.+?)\s*\(/', $gejala, $matches)) {
                    $namaGejala = trim($matches[1]);
                    if (!empty($namaGejala)) {
                        if (!isset($penyakitCount[$namaGejala])) {
                            $penyakitCount[$namaGejala] = 0;
                        }
                        $penyakitCount[$namaGejala]++;
                    }
                } else {
                    // Jika tidak ada format dengan kurung, gunakan seluruh string sebagai nama
                    if (!empty($gejala)) {
                        if (!isset($penyakitCount[$gejala])) {
                            $penyakitCount[$gejala] = 0;
                        }
                        $penyakitCount[$gejala]++;
                    }
                }
            }
        }
        
        // Sort dan ambil top 5
        arsort($penyakitCount);
        $topPenyakit = collect();
        if (!empty($penyakitCount)) {
            $topPenyakit = collect(array_slice($penyakitCount, 0, 5, true))->map(function($total, $nama) {
                return (object)['nama_gejala' => $nama, 'total' => $total];
            })->values();
        }

        // Obat Stok Rendah
        $obatStokRendahList = Obat::with('stoks')
            ->get()
            ->map(function($obat) {
                $obat->sisa_stok_terkini = $obat->sisa_stok;
                return $obat;
            })
            ->filter(function($obat) {
                return $obat->sisa_stok_terkini < 10;
            })
            ->sortBy('sisa_stok_terkini')
            ->take(10);

        // Riwayat Kunjungan Terakhir
        $riwayatKunjungan = Kunjungan::with(['siswa', 'diagnosa'])
            ->latest('tanggal')
            ->take(10)
            ->get();

        return view('dashboard.index', compact(
            'totalSiswa',
            'kunjunganHariIni',
            'kunjunganMingguIni',
            'totalObat',
            'obatStokRendah',
            'kunjunganHarian',
            'labelsHarian',
            'kunjunganBulanan',
            'labelsBulanan',
            'topPenyakit',
            'obatStokRendahList',
            'riwayatKunjungan'
        ));
    }
}

