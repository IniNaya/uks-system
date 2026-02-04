@extends('layout')

@section('title', 'Detail Obat')

@section('content')
<div class="mb-6 sm:mb-8">
    <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center mb-4 sm:mb-6 gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl md:text-4xl font-bold text-gray-800 mb-1 sm:mb-2">Detail Obat</h1>
            <p class="text-sm sm:text-base text-gray-600">Informasi lengkap data obat</p>
        </div>
        <div class="flex flex-col sm:flex-row gap-2 sm:gap-3">
            @can('manage medicines')
            <a href="{{ route('obat.edit', $obat->id) }}" class="bg-gradient-to-r from-green-500 to-emerald-600 hover:from-green-600 hover:to-emerald-700 text-white font-bold py-2.5 sm:py-3 px-4 sm:px-6 rounded-lg shadow-lg transform hover:scale-105 transition duration-200 flex items-center justify-center space-x-2 text-sm sm:text-base">
                <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                </svg>
                <span>Edit</span>
            </a>
            @endcan
            <a href="{{ route('obat.index') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-700 font-bold py-2.5 sm:py-3 px-4 sm:px-6 rounded-lg transition duration-200 text-center text-sm sm:text-base">
                Kembali
            </a>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-4 sm:gap-6">
    <!-- Informasi Obat -->
    <div class="lg:col-span-2 space-y-4 sm:gap-6">
        <!-- Basic Info -->
        <div class="bg-white rounded-xl shadow-lg p-4 sm:p-6">
            <h2 class="text-xl font-bold text-gray-800 mb-4 pb-2 border-b border-gray-200">Informasi Dasar</h2>
            <div class="space-y-4">
                <div>
                    <p class="text-sm text-gray-600 mb-1">Kode Obat</p>
                    <p class="text-lg font-semibold text-black">{{ $obat->kode_obat }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-600 mb-1">Nama Obat</p>
                    <p class="text-lg font-semibold text-gray-900">{{ $obat->nama }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-600 mb-1">Kategori</p>
                    <span class="inline-block px-3 py-1 rounded-full text-sm font-semibold bg-indigo-100 text-indigo-800">
                        {{ $obat->kategori ?? 'Tidak ada kategori' }}
                    </span>
                </div>
                <div>
                    <p class="text-sm text-gray-600 mb-1">Satuan</p>
                    <p class="text-lg font-semibold text-gray-900">{{ $obat->satuan }}</p>
                </div>
                @if($obat->deskripsi)
                <div>
                    <p class="text-sm text-gray-600 mb-1">Deskripsi</p>
                    <p class="text-gray-700 leading-relaxed whitespace-pre-line">{{ $obat->deskripsi }}</p>
                </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Sidebar -->
    <div class="space-y-4 sm:gap-6">
        <!-- Quick Actions -->
        <div class="bg-white rounded-xl shadow-lg p-6">
            <h3 class="text-xl font-bold text-gray-800 mb-4">Aksi Cepat</h3>
            <div class="space-y-3">
                <a href="{{ route('stok.create') }}?obat_id={{ $obat->id }}" class="block w-full bg-gradient-to-r from-purple-500 to-pink-600 hover:from-purple-600 hover:to-pink-700 text-white font-bold py-3 px-4 rounded-lg shadow-lg transform hover:scale-105 transition duration-200 text-center flex items-center justify-center space-x-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    <span>Tambah Stok</span>
                </a>
            </div>
        </div>

        <!-- Stok Saat Ini -->
        <div class="bg-white rounded-xl shadow-lg p-6">
            <h3 class="text-xl font-bold text-gray-800 mb-4">Stok Saat Ini</h3>
            <div class="p-4 bg-gray-50 rounded-lg border-l-4 {{ $obat->sisa_stok < 10 ? 'border-red-600' : ($obat->sisa_stok < 50 ? 'border-yellow-600' : 'border-green-600') }}">
                @php
                    $sisaStok = $obat->sisa_stok;
                    $badgeClass = $sisaStok < 10 ? 'text-red-700' : ($sisaStok < 50 ? 'text-yellow-700' : 'text-green-700');
                @endphp
                <p class="text-3xl font-bold {{ $badgeClass }} mb-1">{{ $sisaStok }}</p>
                <p class="text-sm text-gray-600 font-semibold">{{ $obat->satuan }}</p>
            </div>
        </div>
    </div>
</div>

<!-- Riwayat Stok -->
<div class="mt-6 bg-white rounded-xl shadow-lg p-6">
    <div class="flex justify-between items-center mb-6 pb-2 border-b border-gray-200">
        <h2 class="text-xl font-bold text-gray-800">Riwayat Stok</h2>
        <a href="{{ route('stok.create') }}?obat_id={{ $obat->id }}" class="bg-gradient-to-r from-blue-500 to-indigo-600 hover:from-blue-600 hover:to-indigo-700 text-white font-bold py-2 px-4 rounded-lg shadow-lg transform hover:scale-105 transition duration-200 flex items-center space-x-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            <span>Tambah Stok</span>
        </a>
    </div>
    
    @if($obat->stoks->count() > 0)
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gradient-to-r from-blue-500 to-indigo-600 text-white">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-semibold uppercase">Tanggal</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold uppercase">Masuk</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold uppercase">Keluar</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold uppercase">Sisa</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold uppercase">Keterangan</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach($obat->stoks as $stok)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 font-medium">{{ \Carbon\Carbon::parse($stok->tanggal)->format('d/m/Y') }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-green-600 font-bold">{{ $stok->jumlah_masuk }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-red-600 font-bold">{{ $stok->jumlah_keluar }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-gray-900">{{ $stok->sisa_stok }}</td>
                    <td class="px-6 py-4 text-sm text-gray-500">{{ $stok->keterangan ?? '-' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @else
    <div class="text-center py-8">
        <p class="text-gray-500">Belum ada riwayat stok untuk obat ini.</p>
    </div>
    @endif
</div>
@endsection
