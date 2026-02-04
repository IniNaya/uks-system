@extends('layout')

@section('title', 'Data Stok')

@section('content')
<div class="mb-6 sm:mb-8">
    <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center mb-4 sm:mb-6 gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl md:text-4xl font-bold text-gray-800 mb-1 sm:mb-2">Data Stok Obat</h1>
            <p class="text-sm sm:text-base text-gray-600">Kelola data stok obat UKS</p>
        </div>
        @can('manage medicines')
        <a href="{{ route('stok.create') }}" class="bg-gradient-to-r from-blue-500 to-indigo-600 hover:from-blue-600 hover:to-indigo-700 text-white font-bold py-2.5 sm:py-3 px-4 sm:px-6 rounded-lg shadow-lg transform hover:scale-105 transition duration-200 flex items-center justify-center space-x-2 text-sm sm:text-base">
            <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            <span>+ Tambah Stok</span>
        </a>
        @endcan
    </div>
</div>

<!-- Filter Bar -->
<div class="mb-6 bg-white rounded-xl shadow-lg p-4">
    <form method="GET" action="{{ route('stok.index') }}" class="flex flex-wrap items-center gap-3">
        <div class="flex-1 min-w-[200px]">
            <input type="text"
                   name="search"
                   value="{{ $search ?? request('search') }}"
                   placeholder="Cari nama obat..."
                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
        </div>
        <div class="min-w-[150px]">
            <select name="obat_id"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent bg-white">
                <option value="0">Semua Obat</option>
                @foreach($obats as $obat)
                <option value="{{ $obat->id }}" {{ ($obatId ?? request('obat_id', 0)) == $obat->id ? 'selected' : '' }}>{{ $obat->nama }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="px-4 py-2 bg-blue-500 hover:bg-blue-600 text-white font-semibold rounded-lg transition">
            Cari
        </button>
        @if(($search ?? request('search')) || ($obatId ?? request('obat_id', 0)) > 0)
        <a href="{{ route('stok.index') }}" class="px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-700 font-semibold rounded-lg transition">
            Reset
        </a>
        @endif
    </form>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6">
    @forelse($stoks ?? [] as $stok)
    @php
        $stokBadge = $stok->sisa_stok < 10 ? 'bg-red-100 border-red-500 text-red-900' : ($stok->sisa_stok < 50 ? 'bg-yellow-100 border-yellow-500 text-yellow-900' : 'bg-green-100 border-green-500 text-green-900');
    @endphp

    <div class="bg-white rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 border border-gray-100 overflow-hidden">
        <div class="bg-white border-b-4 border-indigo-600 p-4 shadow-md">
            <div class="flex items-center space-x-2 mb-2">
                <div class="flex-shrink-0 h-12 w-12 bg-white rounded-lg flex items-center justify-center
                text-gray-900 font-black text-lg shadow-md border-2 border-indigo-600">
                    {{ substr($stok->obat->kode_obat, 0, 3) }}
                </div>
                <div class="flex-1 min-w-0">
                    <h3 class="text-base sm:text-lg font-extrabold truncate text-black">{{ $stok->obat->nama }}</h3>
                    <p class="text-xs sm:text-sm text-black mt-0.5 font-semibold">
                        {{ \Carbon\Carbon::parse($stok->tanggal)->format('d/m/Y') }}
                    </p>
                </div>
            </div>

            <div class="flex items-center gap-2 flex-wrap">
                <span class="px-2.5 py-1 text-xs font-extrabold rounded-md border {{ $stokBadge }}">
                    Sisa: {{ $stok->sisa_stok }}
                </span>
            </div>
        </div>

        <div class="p-4 sm:p-5 space-y-3">
            <div class="grid grid-cols-2 gap-3">
                <div class="bg-green-50 rounded-lg p-3 border-l-4 border-green-600 shadow-sm">
                    <p class="text-xs font-extrabold text-black mb-1 uppercase tracking-wide">Masuk</p>
                    <p class="text-lg font-bold text-green-700">{{ $stok->jumlah_masuk }}</p>
                </div>
                <div class="bg-red-50 rounded-lg p-3 border-l-4 border-red-600 shadow-sm">
                    <p class="text-xs font-extrabold text-black mb-1 uppercase tracking-wide">Keluar</p>
                    <p class="text-lg font-bold text-red-700">{{ $stok->jumlah_keluar }}</p>
                </div>
            </div>

            @if($stok->keterangan)
            <div class="bg-gray-50 rounded-lg p-3 border-l-4 border-amber-600 shadow-sm">
                <div class="flex items-start">
                    <svg class="w-5 h-5 mr-2 text-amber-700 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <div class="flex-1">
                        <p class="text-xs font-extrabold text-black mb-1 uppercase tracking-wide">Keterangan</p>
                        <p class="text-sm text-black leading-relaxed line-clamp-2 font-bold">{{ Str::limit($stok->keterangan, 80) }}</p>
                    </div>
                </div>
            </div>
            @endif
        </div>

        <div class="px-4 sm:px-5 pb-4 sm:pb-5 pt-3 border-t border-gray-100 bg-gray-50">
            <div class="flex items-center justify-between">
                <a href="{{ route('stok.show', $stok->id) }}" class="flex items-center space-x-2 px-4 py-2.5 bg-white hover:bg-gray-100 text-black text-sm font-extrabold rounded-lg transition duration-200 shadow-md hover:shadow-lg border-2 border-gray-300 hover:border-gray-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                    </svg>
                    <span class="font-extrabold text-black">Detail</span>
                </a>

                <div class="flex items-center space-x-2">
                    @can('manage medicines')
                    <a href="{{ route('stok.edit', $stok->id) }}" class="p-2 text-green-600 hover:bg-green-50 rounded-lg transition" title="Edit">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                        </svg>
                    </a>
                    <form action="{{ route('stok.destroy', $stok->id) }}" method="POST" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="p-2 text-red-600 hover:bg-red-50 rounded-lg transition" title="Hapus" onclick="return confirm('Yakin ingin menghapus stok ini?')">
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
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
        </svg>
        <p class="text-gray-500 text-base sm:text-lg font-medium mb-4">Tidak ada data stok</p>
        @can('manage medicines')
        <a href="{{ route('stok.create') }}" class="inline-flex items-center space-x-2 px-4 py-2 bg-gradient-to-r from-indigo-500 to-purple-600 hover:from-indigo-600 hover:to-purple-700 text-white font-medium rounded-lg shadow-md hover:shadow-lg transition duration-200">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            <span>Tambah stok pertama</span>
        </a>
        @endcan
    </div>
    @endforelse
</div>

@if(isset($stoks) && $stoks->hasPages())
<div class="mt-6 flex justify-center">
    <div class="bg-white rounded-lg shadow-md p-4">
        {{ $stoks->onEachSide(1)->links() }}
    </div>
</div>
@endif
@endsection
