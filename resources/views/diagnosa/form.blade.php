@extends('layout')

@section('title', 'Form Diagnosa')

@section('content')
<div class="mb-8">
    <div class="flex items-center space-x-2 text-gray-600 mb-4">
        <a href="{{ route('kunjungan.index') }}" class="hover:text-blue-600">Kunjungan</a>
        <span>/</span>
        <span class="text-gray-900 font-medium">Diagnosa</span>
    </div>
    <h1 class="text-4xl font-bold text-gray-800">Form Diagnosa</h1>
</div>

<!-- Info Kunjungan -->
<div class="bg-gradient-to-r from-blue-500 to-indigo-600 text-white rounded-xl shadow-lg p-6 mb-6">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div>
            <p class="text-blue-100 text-sm mb-1">Siswa</p>
            <p class="text-xl font-bold">{{ $kunjungan->siswa->nama }}</p>
            <p class="text-blue-100 text-sm">{{ $kunjungan->siswa->nisn }}</p>
        </div>
        <div>
            <p class="text-blue-100 text-sm mb-1">Tanggal</p>
            <p class="text-xl font-bold">{{ \Carbon\Carbon::parse($kunjungan->tanggal)->format('d F Y') }}</p>
        </div>
        <div>
            <p class="text-blue-100 text-sm mb-1">Keluhan</p>
            <p class="text-lg font-semibold">{{ $kunjungan->keluhan }}</p>
        </div>
    </div>
</div>

<div class="bg-white rounded-xl shadow-lg p-8">
    <form action="{{ route('diagnosa.proses', $kunjungan->id) }}" method="POST">
        @csrf
        
        <div class="mb-6">
            <h2 class="text-2xl font-bold text-gray-800 mb-4 flex items-center space-x-2">
                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                <span>Pilih Gejala yang Ditemukan</span>
            </h2>
            <p class="text-gray-600 mb-6">Centang semua gejala yang sesuai dengan kondisi pasien</p>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @foreach($aturans as $aturan)
                <label class="relative flex items-start p-4 border-2 border-gray-200 rounded-lg hover:border-blue-400 hover:bg-blue-50 cursor-pointer transition duration-200 group">
                    <input type="checkbox" name="gejala[]" value="{{ $aturan->id }}" 
                        class="mt-1 mr-4 h-5 w-5 text-blue-600 focus:ring-blue-500 border-gray-300 rounded cursor-pointer">
                    <div class="flex-1">
                        <div class="flex items-center justify-between mb-2">
                            <span class="font-semibold text-gray-900 group-hover:text-blue-600 transition">{{ $aturan->nama_gejala }}</span>
                            <span class="text-xs px-3 py-1 rounded-full font-semibold
                                @if($aturan->tingkat === 'ringan') bg-blue-100 text-blue-800
                                @elseif($aturan->tingkat === 'sedang') bg-yellow-200 text-yellow-900
                                @else bg-red-200 text-red-900
                                @endif">
                                {{ ucfirst($aturan->tingkat) }}
                            </span>
                        </div>
                        <p class="text-xs text-black mb-1 font-semibold">{{ $aturan->kode_gejala }}</p>
                        <p class="text-sm text-gray-600">{{ Str::limit($aturan->solusi, 80) }}</p>
                    </div>
                </label>
                @endforeach
            </div>
            @error('gejala')
                <p class="text-red-500 text-xs italic mt-2 flex items-center space-x-1">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                    </svg>
                    <span>{{ $message }}</span>
                </p>
            @enderror
        </div>

        <div class="flex justify-end space-x-4 pt-6 border-t border-gray-200">
            <a href="{{ route('kunjungan.show', $kunjungan->id) }}" class="px-6 py-3 bg-gray-200 hover:bg-gray-300 text-gray-700 font-bold rounded-lg transition duration-200">
                Batal
            </a>
            <button type="submit" class="px-6 py-3 bg-gradient-to-r from-blue-500 to-indigo-600 hover:from-blue-600 hover:to-indigo-700 text-white font-bold rounded-lg shadow-lg transform hover:scale-105 transition duration-200 flex items-center space-x-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span>Proses Diagnosa</span>
            </button>
        </div>
    </form>
</div>
@endsection
