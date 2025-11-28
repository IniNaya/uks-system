@extends('layout')

@section('title', 'Data Kunjungan')

@section('content')
<div class="mb-6 sm:mb-8">
    <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center mb-4 sm:mb-6 gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl md:text-4xl font-bold text-gray-800 mb-1 sm:mb-2">Data Kunjungan</h1>
            <p class="text-sm sm:text-base text-gray-600">Riwayat kunjungan siswa ke UKS</p>
        </div>
        <a href="{{ route('kunjungan.create') }}" class="bg-gradient-to-r from-blue-500 to-indigo-600 hover:from-blue-600 hover:to-indigo-700 text-white font-bold py-2.5 sm:py-3 px-4 sm:px-6 rounded-lg shadow-lg transform hover:scale-105 transition duration-200 flex items-center justify-center space-x-2 text-sm sm:text-base">
            <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            <span>Tambah Kunjungan</span>
        </a>
    </div>

    <!-- Export Excel Form -->
    <div class="bg-white rounded-xl shadow-lg p-4 sm:p-6 mb-4 sm:mb-6">
        <div class="flex flex-col md:flex-row gap-3 sm:gap-4 items-end">
            <div class="flex-1 grid grid-cols-1 md:grid-cols-2 gap-3 sm:gap-4 w-full">
                <div>
                    <label class="block text-gray-700 text-xs sm:text-sm font-bold mb-2" for="start_date">Dari Tanggal</label>
                    <input type="date"
                           id="start_date"
                           class="w-full px-3 sm:px-4 py-2 sm:py-3 text-sm sm:text-base border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200 outline-none">
                </div>
                <div>
                    <label class="block text-gray-700 text-xs sm:text-sm font-bold mb-2" for="end_date">Sampai Tanggal</label>
                    <input type="date"
                           id="end_date"
                           class="w-full px-3 sm:px-4 py-2 sm:py-3 text-sm sm:text-base border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200 outline-none">
                </div>
            </div>
            <div class="flex gap-2 w-full md:w-auto">
                <button type="button"
                        onclick="exportExcel()"
                        class="flex-1 md:flex-none bg-gradient-to-r from-green-500 to-emerald-600 hover:from-green-600 hover:to-emerald-700 text-white font-bold py-2.5 sm:py-3 px-4 sm:px-6 rounded-lg shadow-lg transform hover:scale-105 transition duration-200 flex items-center justify-center space-x-2 text-sm sm:text-base">
                    <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    <span>Export Excel</span>
                </button>
            </div>
        </div>
        <p class="text-xs text-gray-500 mt-2">Kosongkan tanggal untuk export semua data, atau pilih rentang tanggal untuk filter</p>
    </div>
</div>

<!-- Card View untuk Semua Device -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6">
    @forelse($kunjungans as $kunjungan)
    <div class="rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 border overflow-hidden group
        @if($kunjungan->diagnosa && $kunjungan->diagnosa->tingkat === 'sedang') bg-yellow-50 border-yellow-200
        @elseif($kunjungan->diagnosa && $kunjungan->diagnosa->tingkat === 'berat') bg-red-50 border-red-200
        @else bg-white border-gray-100
        @endif">
        <!-- Header Card dengan Gradient -->
        <div class="bg-gradient-to-r from-blue-500 to-indigo-600 p-4 text-white">
            <div class="flex items-center justify-between mb-2">
                <div class="flex items-center space-x-3">
                    <div class="flex-shrink-0 h-12 w-12 bg-white/20 backdrop-blur-sm rounded-full flex items-center justify-center text-white font-bold text-lg border-2 border-white/30">
                        {{ substr($kunjungan->siswa->nama, 0, 1) }}
                    </div>
                    <div class="flex-1 min-w-0">
                        <h3 class="text-base sm:text-lg font-bold truncate">{{ $kunjungan->siswa->nama }}</h3>
                        <p class="text-xs sm:text-sm text-blue-100">NISN: {{ $kunjungan->siswa->nisn }}</p>
                    </div>
                </div>
                @if($kunjungan->diagnosa)
                    <span class="px-2.5 py-1 text-xs font-semibold rounded-full bg-green-500 text-white shadow-md">
                        <svg class="w-3 h-3 inline mr-1" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                        </svg>
                        Diagnosa
                    </span>
                @else
                    <span class="px-2.5 py-1 text-xs font-semibold rounded-full bg-yellow-400 text-yellow-900 shadow-md">
                        <svg class="w-3 h-3 inline mr-1" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                        </svg>
                        Belum
                    </span>
                @endif
            </div>
        </div>

        <!-- Body Card -->
        <div class="p-4 sm:p-5 space-y-3">
            <!-- Tanggal -->
            <div class="flex items-center text-sm text-gray-600 bg-gray-50 rounded-lg p-2.5">
                <svg class="w-4 h-4 mr-2 text-blue-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
                <span class="font-medium">{{ \Carbon\Carbon::parse($kunjungan->tanggal)->format('d F Y') }}</span>
            </div>

            <!-- Keluhan -->
            <div class="bg-blue-50 rounded-lg p-3 border-l-4 border-blue-500">
                <div class="flex items-start">
                    <svg class="w-5 h-5 mr-2 text-blue-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    <div class="flex-1">
                        <p class="text-xs font-semibold text-blue-700 mb-1">Keluhan</p>
                        <p class="text-sm text-gray-700 leading-relaxed">{{ Str::limit($kunjungan->keluhan, 100) }}</p>
                    </div>
                </div>
            </div>

            <!-- Catatan (jika ada) -->
            @if($kunjungan->catatan)
            <div class="bg-gray-50 rounded-lg p-3 border-l-4 border-gray-400">
                <div class="flex items-start">
                    <svg class="w-5 h-5 mr-2 text-gray-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                    </svg>
                    <div class="flex-1">
                        <p class="text-xs font-semibold text-gray-700 mb-1">Catatan</p>
                        <p class="text-sm text-gray-600 leading-relaxed">{{ Str::limit($kunjungan->catatan, 80) }}</p>
                    </div>
                </div>
            </div>
            @endif

            <!-- Diagnosa Info (jika ada) -->
            @if($kunjungan->diagnosa)
            <div class="bg-gradient-to-r from-green-50 to-emerald-50 rounded-lg p-3 border-l-4 border-green-500">
                <div class="flex items-start">
                    <svg class="w-5 h-5 mr-2 text-green-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <div class="flex-1">
                        <div class="flex items-center justify-between mb-1">
                            <p class="text-xs font-semibold text-green-700">Hasil Diagnosa</p>
                            <span class="px-2 py-0.5 text-xs font-semibold rounded-full
                                @if($kunjungan->diagnosa->tingkat === 'ringan') bg-blue-200 text-blue-800
                                @elseif($kunjungan->diagnosa->tingkat === 'sedang') bg-yellow-300 text-yellow-900
                                @else bg-red-300 text-red-900
                                @endif">
                                {{ ucfirst($kunjungan->diagnosa->tingkat) }}
                            </span>
                        </div>
                        <p class="text-xs text-gray-700 leading-relaxed">{{ Str::limit($kunjungan->diagnosa->hasil, 80) }}</p>
                    </div>
                </div>
            </div>
            @endif
        </div>

        <!-- Footer Card dengan Aksi -->
        <div class="px-4 sm:px-5 pb-4 sm:pb-5 pt-3 border-t border-gray-100 bg-gray-50">
            <div class="flex items-center justify-between">
                <a href="{{ route('kunjungan.show', $kunjungan->id) }}"
                   class="flex items-center space-x-2 px-3 py-2 bg-blue-500 hover:bg-blue-600 text-white text-sm font-medium rounded-lg transition duration-200 shadow-sm hover:shadow-md">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                    </svg>
                    <span>Detail</span>
                </a>
                <div class="flex items-center space-x-2">
                    @can('manage visits')
                    <a href="{{ route('kunjungan.edit', $kunjungan->id) }}"
                       class="p-2 text-green-600 hover:bg-green-50 rounded-lg transition"
                       title="Edit">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                        </svg>
                    </a>
                    <form action="{{ route('kunjungan.destroy', $kunjungan->id) }}" method="POST" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="p-2 text-red-600 hover:bg-red-50 rounded-lg transition"
                                title="Hapus"
                                onclick="return confirm('Yakin ingin menghapus kunjungan ini?')">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                            </svg>
                        </button>
                    </form>
                    @endcan
                </div>
            </div>
        </div>
    </div>
    @empty
    <div class="col-span-full bg-white rounded-xl shadow-lg p-8 sm:p-12 text-center">
        <svg class="w-16 h-16 sm:w-20 sm:h-20 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
        </svg>
        <p class="text-gray-500 text-base sm:text-lg font-medium mb-4">Tidak ada data kunjungan</p>
        @can('manage visits')
        <a href="{{ route('kunjungan.create') }}"
           class="inline-flex items-center space-x-2 px-4 py-2 bg-gradient-to-r from-blue-500 to-indigo-600 hover:from-blue-600 hover:to-indigo-700 text-white font-medium rounded-lg shadow-md hover:shadow-lg transition duration-200">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            <span>Tambah kunjungan pertama</span>
        </a>
        @endcan
    </div>
    @endforelse
</div>

@if($kunjungans->hasPages())
<div class="mt-6 flex justify-center">
    <div class="bg-white rounded-lg shadow-md p-4">
        {{ $kunjungans->links() }}
    </div>
</div>
@endif

<script>
function exportExcel() {
    const startDate = document.getElementById('start_date').value;
    const endDate = document.getElementById('end_date').value;

    let url = '{{ route("kunjungan.export") }}';
    const params = new URLSearchParams();

    if (startDate) {
        params.append('start_date', startDate);
    }
    if (endDate) {
        params.append('end_date', endDate);
    }

    if (params.toString()) {
        url += '?' + params.toString();
    }

    window.location.href = url;
}
</script>
@endsection
