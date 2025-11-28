@extends('layout')

@section('title', 'Data Aturan')

@section('content')
<div class="mb-6 sm:mb-8">
    <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center mb-4 sm:mb-6 gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl md:text-4xl font-bold text-gray-800 mb-1 sm:mb-2">Data Aturan Gejala</h1>
            <p class="text-sm sm:text-base text-gray-600">Kelola aturan gejala dan solusi UKS</p>
        </div>
        @can('manage rules')
        <a href="{{ route('aturan.create') }}" class="bg-gradient-to-r from-blue-500 to-indigo-600 hover:from-blue-600 hover:to-indigo-700 text-white font-bold py-2.5 sm:py-3 px-4 sm:px-6 rounded-lg shadow-lg transform hover:scale-105 transition duration-200 flex items-center justify-center space-x-2 text-sm sm:text-base">
            <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            <span>Tambah Aturan</span>
        </a>
        @endcan
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6">
    @forelse($aturans as $aturan)

    @php
        // Mapping style untuk badge "tingkat"
        $tingkat = $aturan->tingkat ?? 'ringan';
        $tingkatBadgeMap = [
            'ringan' => 'bg-blue-100 border-blue-400 text-black',
            'sedang' => 'bg-yellow-100 border-yellow-500 text-black',
            'berat'  => 'bg-red-100 border-red-500 text-black',
        ];
        $tingkatBadge = $tingkatBadgeMap[$tingkat] ?? $tingkatBadgeMap['ringan'];
    @endphp

    <div class="bg-white rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 border border-gray-100 overflow-hidden">
        <div class="bg-white border-b-4 border-indigo-600 p-4 shadow-md">
            <div class="flex items-center space-x-2 mb-2">
                <div class="flex-shrink-0 h-12 w-12 bg-white rounded-lg flex items-center justify-center
                text-gray-900 font-black text-lg shadow-md border-2 border-indigo-600">
        {{ $aturan->kode_gejala ?? 'G001' }}
    </div>
                <div class="flex-1 min-w-0">
                    <h3 class="text-base sm:text-lg font-extrabold truncate text-black">{{ $aturan->nama_gejala }}</h3>
                    <p class="text-xs sm:text-sm text-black mt-0.5 font-semibold">
                        Kode:
                        <span class="font-extrabold text-black bg-white border border-gray-300 px-1.5 py-0.5 rounded-md shadow-sm">
                            {{ $aturan->kode_gejala }}
                        </span>
                    </p>
                </div>
            </div>

            <div class="flex items-center gap-2 flex-wrap">
                @if(isset($aturan->jenis_aturan) && $aturan->jenis_aturan)
                    {{-- Badge jenis aturan tetap pil biru, tidak ikut warna kuning --}}
                    <span class="px-3 py-1.5 text-xs font-extrabold rounded-full bg-indigo-100 text-indigo-800 shadow-sm">
                        @if($aturan->jenis_aturan === 'tunggal') Tunggal
                        @elseif($aturan->jenis_aturan === 'kombinasi') Kombinasi
                        @else Rujukan
                        @endif
                    </span>
                @endif

                {{-- Badge tingkat: kotak (segi 4), warna sesuai tingkat, teks hitam --}}
                <span class="px-2.5 py-1 text-xs font-extrabold rounded-md border {{ $tingkatBadge }}">
                    {{ ucfirst($tingkat) }}
                </span>
            </div>
        </div>

        <div class="p-4 sm:p-5 space-y-3">
            <div class="bg-gray-50 rounded-lg p-3 border-l-4 border-blue-600 shadow-sm">
                <div class="flex items-start">
                    <svg class="w-5 h-5 mr-2 text-blue-700 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <div class="flex-1">
                        <p class="text-xs font-extrabold text-black mb-2 uppercase tracking-wide">Solusi/Rekomendasi</p>
                        <p class="text-sm text-black leading-relaxed line-clamp-3 font-bold">{{ Str::limit($aturan->solusi ?? '', 120) }}</p>
                    </div>
                </div>
            </div>

            @if(isset($aturan->larangan) && !empty($aturan->larangan))
            <div class="bg-gray-50 rounded-lg p-3 border-l-4 border-red-600 shadow-sm">
                <div class="flex items-start">
                    <svg class="w-5 h-5 mr-2 text-red-700 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636" />
                    </svg>
                    <div class="flex-1">
                        <p class="text-xs font-extrabold text-black mb-2 uppercase tracking-wide">Larangan</p>
                        <p class="text-sm text-black leading-relaxed line-clamp-2 font-bold">{{ Str::limit($aturan->larangan, 80) }}</p>
                    </div>
                </div>
            </div>
            @endif

            @if(isset($aturan->tindakan_lanjut) && !empty($aturan->tindakan_lanjut))
            <div class="bg-gray-50 rounded-lg p-3 border-l-4 border-amber-600 shadow-sm">
                <div class="flex items-start">
                    <svg class="w-5 h-5 mr-2 text-amber-700 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                    </svg>
                    <div class="flex-1">
                        <p class="text-xs font-extrabold text-black mb-2 uppercase tracking-wide">Tindakan Lanjut</p>
                        <p class="text-sm text-black leading-relaxed line-clamp-2 font-bold">{{ Str::limit($aturan->tindakan_lanjut, 80) }}</p>
                    </div>
                </div>
            </div>
            @endif

            @if(isset($aturan->gejala_kombinasi) && is_array($aturan->gejala_kombinasi) && count($aturan->gejala_kombinasi) > 0)
            <div class="bg-gray-50 rounded-lg p-3 border-l-4 border-purple-600 shadow-sm">
                <div class="flex items-start">
                    <svg class="w-5 h-5 mr-2 text-purple-700 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                    </svg>
                    <div class="flex-1">
                        <p class="text-xs font-extrabold text-black mb-2 uppercase tracking-wide">Gejala Kombinasi</p>
                        <p class="text-sm text-black leading-relaxed font-bold">
                            {{ implode(', ', array_slice($aturan->gejala_kombinasi, 0, 3)) }}
                            @if(count($aturan->gejala_kombinasi) > 3)
                                <span class="text-black font-extrabold">+{{ count($aturan->gejala_kombinasi) - 3 }} lainnya</span>
                            @endif
                        </p>
                    </div>
                </div>
            </div>
            @endif
        </div>

        <div class="px-4 sm:px-5 pb-4 sm:pb-5 pt-3 border-t border-gray-100 bg-gray-50">
            <div class="flex items-center justify-between">
                <a href="{{ route('aturan.show', $aturan->id) }}" class="flex items-center space-x-2 px-4 py-2.5 bg-white hover:bg-gray-100 text-black text-sm font-extrabold rounded-lg transition duration-200 shadow-md hover:shadow-lg border-2 border-gray-300 hover:border-gray-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                    </svg>
                    <span class="font-extrabold text-black">Detail</span>
                </a>

                <div class="flex items-center space-x-2">
                    @can('manage rules')
                    <a href="{{ route('aturan.edit', $aturan->id) }}" class="p-2 text-green-600 hover:bg-green-50 rounded-lg transition" title="Edit">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                        </svg>
                    </a>
                    <form action="{{ route('aturan.destroy', $aturan->id) }}" method="POST" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="p-2 text-red-600 hover:bg-red-50 rounded-lg transition" title="Hapus" onclick="return confirm('Yakin ingin menghapus aturan ini?')">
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
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
        </svg>
        <p class="text-gray-500 text-base sm:text-lg font-medium mb-4">Tidak ada data aturan gejala</p>
        @can('manage rules')
        <a href="{{ route('aturan.create') }}" class="inline-flex items-center space-x-2 px-4 py-2 bg-gradient-to-r from-indigo-500 to-purple-600 hover:from-indigo-600 hover:to-purple-700 text-white font-medium rounded-lg shadow-md hover:shadow-lg transition duration-200">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            <span>Tambah aturan pertama</span>
        </a>
        @endcan
    </div>
    @endforelse
</div>

@if($aturans->hasPages())
<div class="mt-6 flex justify-center">
    <div class="bg-white rounded-lg shadow-md p-4">
        {{ $aturans->links() }}
    </div>
</div>
@endif
@endsection
