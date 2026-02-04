@extends('layout')

@section('title', 'Detail Stok')

@section('content')
<div class="mb-6 sm:mb-8">
    <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center mb-4 sm:mb-6 gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl md:text-4xl font-bold text-gray-800 mb-1 sm:mb-2">Detail Stok</h1>
            <p class="text-sm sm:text-base text-gray-600">Informasi lengkap data stok</p>
        </div>
        <div class="flex flex-col sm:flex-row gap-2 sm:gap-3">
            @can('manage medicines')
            <a href="{{ route('stok.edit', $stok->id) }}" class="bg-gradient-to-r from-green-500 to-emerald-600 hover:from-green-600 hover:to-emerald-700 text-white font-bold py-2.5 sm:py-3 px-4 sm:px-6 rounded-lg shadow-lg transform hover:scale-105 transition duration-200 flex items-center justify-center space-x-2 text-sm sm:text-base">
                <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                </svg>
                <span>Edit</span>
            </a>
            @endcan
            <a href="{{ route('stok.index') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-700 font-bold py-2.5 sm:py-3 px-4 sm:px-6 rounded-lg transition duration-200 text-center text-sm sm:text-base">
                Kembali
            </a>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-4 sm:gap-6">
    <!-- Informasi Stok -->
    <div class="lg:col-span-2 space-y-4 sm:gap-6">
        <div class="bg-white rounded-xl shadow-lg p-4 sm:p-6">
            <h2 class="text-xl font-bold text-gray-800 mb-4 pb-2 border-b border-gray-200">Informasi Stok</h2>
            <div class="space-y-4">
                <div>
                    <p class="text-sm text-gray-600 mb-1">Obat</p>
                    <p class="text-lg font-semibold text-gray-900">{{ $stok->obat->nama }}</p>
                    <p class="text-sm text-gray-500">Kode: {{ $stok->obat->kode_obat }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-600 mb-1">Tanggal</p>
                    <p class="text-lg font-semibold text-gray-900">{{ \Carbon\Carbon::parse($stok->tanggal)->format('d F Y') }}</p>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div class="bg-green-50 rounded-lg p-4 border-l-4 border-green-600">
                        <p class="text-sm text-gray-600 mb-1">Jumlah Masuk</p>
                        <p class="text-2xl font-bold text-green-700">{{ $stok->jumlah_masuk }}</p>
                    </div>
                    <div class="bg-red-50 rounded-lg p-4 border-l-4 border-red-600">
                        <p class="text-sm text-gray-600 mb-1">Jumlah Keluar</p>
                        <p class="text-2xl font-bold text-red-700">{{ $stok->jumlah_keluar }}</p>
                    </div>
                </div>
                <div class="bg-gray-50 rounded-lg p-4 border-l-4 {{ $stok->sisa_stok < 10 ? 'border-red-600' : ($stok->sisa_stok < 50 ? 'border-yellow-600' : 'border-green-600') }}">
                    <p class="text-sm text-gray-600 mb-1">Sisa Stok</p>
                    @php
                        $badgeClass = $stok->sisa_stok < 10 ? 'text-red-700' : ($stok->sisa_stok < 50 ? 'text-yellow-700' : 'text-green-700');
                    @endphp
                    <p class="text-3xl font-bold {{ $badgeClass }}">{{ $stok->sisa_stok }}</p>
                </div>
                @if($stok->keterangan)
                <div>
                    <p class="text-sm text-gray-600 mb-1">Keterangan</p>
                    <p class="text-gray-700 leading-relaxed whitespace-pre-line">{{ $stok->keterangan }}</p>
                </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Sidebar -->
    <div class="space-y-4 sm:gap-6">
        <div class="bg-white rounded-xl shadow-lg p-6">
            <h3 class="text-xl font-bold text-gray-800 mb-4">Informasi Obat</h3>
            <div class="space-y-3">
                <div>
                    <p class="text-sm text-gray-600 mb-1">Kategori</p>
                    <p class="font-semibold text-gray-900">{{ $stok->obat->kategori ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-600 mb-1">Satuan</p>
                    <p class="font-semibold text-gray-900">{{ $stok->obat->satuan }}</p>
                </div>
            </div>
            <div class="mt-4 pt-4 border-t border-gray-200">
                <a href="{{ route('obat.show', $stok->obat->id) }}" class="block w-full text-center bg-blue-500 hover:bg-blue-600 text-white font-semibold py-2 px-4 rounded-lg transition">
                    Lihat Detail Obat
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
