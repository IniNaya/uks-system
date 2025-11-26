@extends('layout')

@section('title', 'Detail Siswa')

@section('content')
<div class="mb-6 sm:mb-8">
    <div class="flex items-center space-x-2 text-gray-600 mb-3 sm:mb-4 text-sm sm:text-base">
        <a href="{{ route('siswa.index') }}" class="hover:text-blue-600">Siswa</a>
        <span>/</span>
        <span class="text-gray-900 font-medium">Detail</span>
    </div>
    <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl md:text-4xl font-bold text-gray-800">Detail Siswa</h1>
            <p class="text-sm sm:text-base text-gray-600 mt-1 sm:mt-2">Informasi lengkap data siswa</p>
        </div>
        <div class="flex flex-col sm:flex-row gap-2 sm:gap-3">
            <a href="{{ route('siswa.edit', $siswa->id) }}" class="bg-gradient-to-r from-green-500 to-emerald-600 hover:from-green-600 hover:to-emerald-700 text-white font-bold py-2.5 sm:py-3 px-4 sm:px-6 rounded-lg shadow-lg transform hover:scale-105 transition duration-200 flex items-center justify-center space-x-2 text-sm sm:text-base">
                <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                </svg>
                <span>Edit</span>
            </a>
            <a href="{{ route('siswa.index') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-700 font-bold py-2.5 sm:py-3 px-4 sm:px-6 rounded-lg transition duration-200 text-center text-sm sm:text-base">
                Kembali
            </a>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-4 sm:gap-6">
    <!-- Informasi Siswa -->
    <div class="lg:col-span-2 bg-white rounded-xl shadow-lg p-4 sm:p-6 md:p-8">
        <h2 class="text-2xl font-bold text-gray-800 mb-6 flex items-center space-x-2">
            <div class="w-10 h-10 bg-gradient-to-br from-blue-400 to-indigo-500 rounded-full flex items-center justify-center text-white font-bold text-xl">
                {{ substr($siswa->nama, 0, 1) }}
            </div>
            <span>Informasi Siswa</span>
        </h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="bg-gradient-to-br from-blue-50 to-indigo-50 p-4 rounded-lg">
                <p class="text-sm text-gray-600 mb-1">NISN</p>
                <p class="text-lg font-bold text-gray-900">{{ $siswa->nisn }}</p>
            </div>
            <div class="bg-gradient-to-br from-blue-50 to-indigo-50 p-4 rounded-lg">
                <p class="text-sm text-gray-600 mb-1">Nama Lengkap</p>
                <p class="text-lg font-bold text-gray-900">{{ $siswa->nama }}</p>
            </div>
            <div class="bg-gradient-to-br from-blue-50 to-indigo-50 p-4 rounded-lg">
                <p class="text-sm text-gray-600 mb-1">Jenis Kelamin</p>
                <span class="inline-block px-3 py-1 text-sm font-semibold rounded-full {{ $siswa->jk === 'L' ? 'bg-blue-100 text-blue-800' : 'bg-pink-100 text-pink-800' }}">
                    {{ $siswa->jk === 'L' ? 'Laki-laki' : 'Perempuan' }}
                </span>
            </div>
            <div class="bg-gradient-to-br from-blue-50 to-indigo-50 p-4 rounded-lg">
                <p class="text-sm text-gray-600 mb-1">Tempat, Tanggal Lahir</p>
                <p class="text-lg font-bold text-gray-900">{{ $siswa->tempat_lahir }}, {{ \Carbon\Carbon::parse($siswa->tanggal_lahir)->format('d F Y') }}</p>
            </div>
            <div class="bg-gradient-to-br from-blue-50 to-indigo-50 p-4 rounded-lg md:col-span-2">
                <p class="text-sm text-gray-600 mb-1">NIK</p>
                <p class="text-lg font-bold text-gray-900">{{ $siswa->nik }}</p>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="bg-white rounded-xl shadow-lg p-6">
        <h3 class="text-xl font-bold text-gray-800 mb-4">Aksi Cepat</h3>
        <div class="space-y-3">
            <a href="{{ route('kunjungan.create') }}?siswa_id={{ $siswa->id }}" class="block w-full bg-gradient-to-r from-purple-500 to-pink-600 hover:from-purple-600 hover:to-pink-700 text-white font-bold py-3 px-4 rounded-lg shadow-lg transform hover:scale-105 transition duration-200 text-center flex items-center justify-center space-x-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                <span>Tambah Kunjungan</span>
            </a>
        </div>
    </div>
</div>

<!-- Riwayat Kunjungan -->
<div class="mt-6 bg-white rounded-xl shadow-lg p-8">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Riwayat Kunjungan</h2>
        <a href="{{ route('kunjungan.create') }}?siswa_id={{ $siswa->id }}" class="bg-gradient-to-r from-blue-500 to-indigo-600 hover:from-blue-600 hover:to-indigo-700 text-white font-bold py-2 px-4 rounded-lg shadow-lg transform hover:scale-105 transition duration-200 flex items-center space-x-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            <span>Tambah Kunjungan</span>
        </a>
    </div>
    
    @if($siswa->kunjungans->count() > 0)
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gradient-to-r from-blue-500 to-indigo-600 text-white">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-semibold uppercase">Tanggal</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold uppercase">Keluhan</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold uppercase">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach($siswa->kunjungans as $kunjungan)
                <tr class="hover:bg-blue-50 transition">
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ \Carbon\Carbon::parse($kunjungan->tanggal)->format('d/m/Y') }}</td>
                    <td class="px-6 py-4 text-sm text-gray-600">{{ Str::limit($kunjungan->keluhan, 50) }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <a href="{{ route('kunjungan.show', $kunjungan->id) }}" class="text-blue-600 hover:text-blue-900 font-medium">Lihat Detail</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @else
    <div class="text-center py-12">
        <svg class="w-16 h-16 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
        </svg>
        <p class="text-gray-500 text-lg font-medium mb-4">Belum ada riwayat kunjungan</p>
        <a href="{{ route('kunjungan.create') }}?siswa_id={{ $siswa->id }}" class="inline-block bg-gradient-to-r from-blue-500 to-indigo-600 hover:from-blue-600 hover:to-indigo-700 text-white font-bold py-2 px-6 rounded-lg shadow-lg transform hover:scale-105 transition duration-200">
            Tambah Kunjungan Pertama
        </a>
    </div>
    @endif
</div>
@endsection
