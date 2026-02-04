<nav x-data="{ open: false }" class="bg-white border-b border-gray-100">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('siswa.index') }}">
                        <x-application-logo class="block h-9 w-auto fill-current text-gray-800" />
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                    <x-nav-link :href="route('siswa.index')" :active="request()->routeIs('siswa.index')">
                        {{ __('Dashboard') }}
                    </x-nav-link><?php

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

                            // Menghitung stok obat dengan cara yang lebih efisien
                            // Asumsi: tabel 'stoks' memiliki kolom 'jenis' ('masuk'/'keluar') dan 'jumlah'
                            $obatWithStok = Obat::withSum(['stoks as stok_masuk' => fn($q) => $q->where('jenis', 'masuk')], 'jumlah')
                                ->withSum(['stoks as stok_keluar' => fn($q) => $q->where('jenis', 'keluar')], 'jumlah')
                                ->get()
                                ->map(function ($obat) {
                                    $obat->sisa_stok = ($obat->stok_masuk ?? 0) - ($obat->stok_keluar ?? 0);
                                    return $obat;
                                });

                            $obatStokRendahCollection = $obatWithStok->where('sisa_stok', '<', 10);
                            $obatStokRendah = $obatStokRendahCollection->count();
                            $obatStokRendahList = $obatStokRendahCollection
                                ->sortBy('sisa_stok')
                                ->take(10);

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
                            // Refactor: Menggunakan collection untuk query yang lebih bersih dan efisien
                            $topPenyakit = Diagnosa::whereNotNull('hasil')->pluck('hasil')
                                ->flatMap(function ($hasil) {
                                    return explode(',', $hasil);
                                })
                                ->map(function ($gejala) {
                                    $gejala = trim($gejala);
                                    if (preg_match('/^(.+?)\s*\(/', $gejala, $matches)) {
                                        return trim($matches[1]);
                                    }
                                    return !empty($gejala) ? $gejala : null;
                                })
                                ->filter()
                                ->countBy()
                                ->sortDesc()
                                ->take(5)
                                ->map(function ($total, $nama) {
                                    return (object)['nama_gejala' => $nama, 'total' => $total];
                                })->values();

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
