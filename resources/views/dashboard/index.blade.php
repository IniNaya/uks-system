@extends('layout')

@section('title', 'Dashboard')

@section('content')
<div class="mb-6 sm:mb-8">
    <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center mb-4 sm:mb-6 gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl md:text-4xl font-bold text-gray-800 mb-1 sm:mb-2">Dashboard UKS</h1>
            <p class="text-sm sm:text-base text-gray-600">Ringkasan data dan statistik UKS</p>
        </div>
    </div>
</div>

<!-- Statistik Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4 sm:gap-6 mb-6">
    <div class="bg-white rounded-xl shadow-lg border-b-4 border-blue-600 p-4 sm:p-6 hover:shadow-xl transition-all duration-300">
        <div class="flex items-center justify-between mb-2">
            <div class="bg-blue-100 p-3 rounded-lg">
                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                </svg>
            </div>
        </div>
        <p class="text-sm text-gray-600 mb-1 font-semibold">Total Siswa</p>
        <p class="text-3xl font-extrabold text-gray-900">{{ $totalSiswa }}</p>
    </div>

    <div class="bg-white rounded-xl shadow-lg border-b-4 border-green-600 p-4 sm:p-6 hover:shadow-xl transition-all duration-300">
        <div class="flex items-center justify-between mb-2">
            <div class="bg-green-100 p-3 rounded-lg">
                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                </svg>
            </div>
        </div>
        <p class="text-sm text-gray-600 mb-1 font-semibold">Kunjungan Hari Ini</p>
        <p class="text-3xl font-extrabold text-gray-900">{{ $kunjunganHariIni }}</p>
    </div>

    <div class="bg-white rounded-xl shadow-lg border-b-4 border-purple-600 p-4 sm:p-6 hover:shadow-xl transition-all duration-300">
        <div class="flex items-center justify-between mb-2">
            <div class="bg-purple-100 p-3 rounded-lg">
                <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
            </div>
        </div>
        <p class="text-sm text-gray-600 mb-1 font-semibold">Kunjungan Minggu Ini</p>
        <p class="text-3xl font-extrabold text-gray-900">{{ $kunjunganMingguIni }}</p>
    </div>

    <div class="bg-white rounded-xl shadow-lg border-b-4 border-indigo-600 p-4 sm:p-6 hover:shadow-xl transition-all duration-300">
        <div class="flex items-center justify-between mb-2">
            <div class="bg-indigo-100 p-3 rounded-lg">
                <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                </svg>
            </div>
        </div>
        <p class="text-sm text-gray-600 mb-1 font-semibold">Total Obat</p>
        <p class="text-3xl font-extrabold text-gray-900">{{ $totalObat }}</p>
    </div>

    <div class="bg-white rounded-xl shadow-lg border-b-4 {{ $obatStokRendah > 0 ? 'border-red-600' : 'border-gray-400' }} p-4 sm:p-6 hover:shadow-xl transition-all duration-300">
        <div class="flex items-center justify-between mb-2">
            <div class="bg-red-100 p-3 rounded-lg">
                <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                </svg>
            </div>
        </div>
        <p class="text-sm text-gray-600 mb-1 font-semibold">Obat Stok Rendah</p>
        <p class="text-3xl font-extrabold {{ $obatStokRendah > 0 ? 'text-red-600' : 'text-gray-900' }}">{{ $obatStokRendah }}</p>
    </div>
</div>

<!-- Charts and Tables -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
    <!-- Grafik Kunjungan Harian -->
    <div class="bg-white rounded-xl shadow-lg border border-gray-100 p-4 sm:p-6">
        <h3 class="text-base font-bold text-gray-800 mb-3">Kunjungan Harian (7 Hari)</h3>
        <div style="height: 160px;">
            <canvas id="chartHarian"></canvas>
        </div>
    </div>

    <!-- Grafik Kunjungan Bulanan -->
    <div class="bg-white rounded-xl shadow-lg border border-gray-100 p-4 sm:p-6">
        <h3 class="text-base font-bold text-gray-800 mb-3">Kunjungan Bulanan (6 Bulan)</h3>
        <div style="height: 160px;">
            <canvas id="chartBulanan"></canvas>
        </div>
    </div>
</div>

<!-- Top 5 Keluhan dan Action Lists -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
    <!-- Top 5 Penyakit -->
    <div class="bg-white rounded-xl shadow-lg border border-gray-100 p-6">
        <h3 class="text-xl font-bold text-gray-800 mb-4 pb-2 border-b border-gray-200">Top 5 Penyakit</h3>
        @if($topPenyakit->count() > 0)
        <div class="space-y-3">
            @foreach($topPenyakit as $index => $penyakit)
            <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg border-l-4 border-indigo-600 hover:bg-gray-100 transition">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-indigo-100 text-indigo-700 rounded-full flex items-center justify-center font-bold text-sm shadow-sm">
                        {{ $index + 1 }}
                    </div>
                    <div>
                        <p class="font-bold text-gray-900">{{ Str::limit($penyakit->nama_gejala, 50) }}</p>
                        <p class="text-xs text-gray-500 font-semibold">{{ $penyakit->total }} kali</p>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <p class="text-gray-500 text-center py-8">Belum ada data penyakit</p>
        @endif
    </div>

    <!-- Obat Stok Rendah -->
    <div class="bg-white rounded-xl shadow-lg border border-gray-100 p-6">
        <div class="flex items-center justify-between mb-4 pb-2 border-b border-gray-200">
            <h3 class="text-xl font-bold text-gray-800">Obat Stok Rendah</h3>
            @can('view medicines')
            <a href="{{ route('obat.index') }}" class="text-sm text-blue-600 hover:text-blue-700 font-semibold">Lihat Semua</a>
            @endcan
        </div>
        @if($obatStokRendahList->count() > 0)
        <div class="space-y-2 max-h-64 overflow-y-auto">
            @foreach($obatStokRendahList as $obat)
            <div class="flex items-center justify-between p-3 bg-red-50 border border-red-200 rounded-lg hover:bg-red-100 transition">
                <div class="flex-1">
                    <p class="font-bold text-gray-900">{{ $obat->nama }}</p>
                    <p class="text-xs text-gray-500 font-semibold">{{ $obat->kode_obat }}</p>
                </div>
                <div class="text-right">
                    <p class="text-sm font-bold text-red-600">{{ $obat->sisa_stok_terkini }}</p>
                    <p class="text-xs text-gray-500">{{ $obat->satuan }}</p>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <p class="text-gray-500 text-center py-8">Tidak ada obat dengan stok rendah</p>
        @endif
    </div>
</div>

<!-- Riwayat Kunjungan Terakhir -->
<div class="bg-white rounded-xl shadow-lg border border-gray-100 p-6">
    <div class="flex items-center justify-between mb-4 pb-2 border-b border-gray-200">
        <h3 class="text-xl font-bold text-gray-800">Riwayat Kunjungan Terakhir</h3>
        @can('view visits')
        <a href="{{ route('kunjungan.index') }}" class="text-sm text-blue-600 hover:text-blue-700 font-semibold">Lihat Semua</a>
        @endcan
    </div>
    @if($riwayatKunjungan->count() > 0)
    <div class="overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead class="bg-gray-50 text-gray-700">
                <tr>
                    <th class="px-4 py-3 text-left font-semibold">Tanggal</th>
                    <th class="px-4 py-3 text-left font-semibold">Siswa</th>
                    <th class="px-4 py-3 text-left font-semibold">Keluhan</th>
                    <th class="px-4 py-3 text-right font-semibold">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($riwayatKunjungan as $kunjungan)
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="px-4 py-3 text-gray-700 font-medium">{{ \Carbon\Carbon::parse($kunjungan->tanggal)->format('d/m/Y') }}</td>
                    <td class="px-4 py-3 font-bold text-gray-800">{{ $kunjungan->siswa->nama }}</td>
                    <td class="px-4 py-3 text-gray-700">{{ Str::limit($kunjungan->keluhan, 50) }}</td>
                    <td class="px-4 py-3 text-right">
                        <a href="{{ route('kunjungan.show', $kunjungan) }}" class="text-blue-600 hover:text-blue-700 font-semibold">Lihat</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @else
    <p class="text-gray-500 text-center py-8">Belum ada riwayat kunjungan</p>
    @endif
</div>

<!-- Chart.js Script -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
    // Grafik Kunjungan Harian
    const ctxHarian = document.getElementById('chartHarian');
    if (ctxHarian) {
        new Chart(ctxHarian, {
            type: 'line',
            data: {
                labels: @json($labelsHarian),
                datasets: [{
                    label: 'Jumlah Kunjungan',
                    data: @json($kunjunganHarian),
                    borderColor: 'rgb(59, 130, 246)',
                    backgroundColor: 'rgba(59, 130, 246, 0.1)',
                    tension: 0.3,
                    fill: true,
                    borderWidth: 2,
                    pointRadius: 4,
                    pointHoverRadius: 6,
                    pointBackgroundColor: 'rgb(59, 130, 246)',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        enabled: true,
                        backgroundColor: 'rgba(0, 0, 0, 0.8)',
                        padding: 8,
                        titleFont: {
                            size: 11
                        },
                        bodyFont: {
                            size: 11
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1,
                            font: {
                                size: 10
                            },
                            padding: 5
                        },
                        grid: {
                            color: 'rgba(0, 0, 0, 0.05)',
                            drawBorder: false
                        }
                    },
                    x: {
                        ticks: {
                            font: {
                                size: 10
                            },
                            padding: 5,
                            maxRotation: 0,
                            minRotation: 0
                        },
                        grid: {
                            display: false
                        }
                    }
                },
                layout: {
                    padding: {
                        top: 5,
                        bottom: 5,
                        left: 5,
                        right: 5
                    }
                }
            }
        });
    }

    // Grafik Kunjungan Bulanan
    const ctxBulanan = document.getElementById('chartBulanan');
    if (ctxBulanan) {
        new Chart(ctxBulanan, {
            type: 'bar',
            data: {
                labels: @json($labelsBulanan),
                datasets: [{
                    label: 'Jumlah Kunjungan',
                    data: @json($kunjunganBulanan),
                    backgroundColor: 'rgba(139, 92, 246, 0.7)',
                    borderColor: 'rgb(139, 92, 246)',
                    borderWidth: 1,
                    borderRadius: 4,
                    borderSkipped: false
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        enabled: true,
                        backgroundColor: 'rgba(0, 0, 0, 0.8)',
                        padding: 8,
                        titleFont: {
                            size: 11
                        },
                        bodyFont: {
                            size: 11
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1,
                            font: {
                                size: 10
                            },
                            padding: 5
                        },
                        grid: {
                            color: 'rgba(0, 0, 0, 0.05)',
                            drawBorder: false
                        }
                    },
                    x: {
                        ticks: {
                            font: {
                                size: 10
                            },
                            padding: 5,
                            maxRotation: 0,
                            minRotation: 0
                        },
                        grid: {
                            display: false
                        }
                    }
                },
                layout: {
                    padding: {
                        top: 5,
                        bottom: 5,
                        left: 5,
                        right: 5
                    }
                }
            }
        });
    }
</script>
@endsection
