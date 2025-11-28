@extends('layout')

@section('title', 'Detail Kunjungan')

@section('content')
<div class="mb-6">
    <div class="flex justify-between items-center">
        <h1 class="text-3xl font-bold text-gray-800">Detail Kunjungan</h1>
        <div class="space-x-2">
            <a href="{{ route('kunjungan.edit', $kunjungan->id) }}" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                Edit
            </a>
            <a href="{{ route('kunjungan.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                Kembali
            </a>
        </div>
    </div>
</div>

<div class="bg-white shadow-md rounded-lg p-6 mb-6">
    <h2 class="text-2xl font-semibold mb-4">Informasi Kunjungan</h2>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <p class="text-gray-600">Tanggal</p>
            <p class="text-lg font-semibold">{{ \Carbon\Carbon::parse($kunjungan->tanggal)->format('d F Y') }}</p>
        </div>
        <div>
            <p class="text-gray-600">Siswa</p>
            <p class="text-lg font-semibold">{{ $kunjungan->siswa->nama }} ({{ $kunjungan->siswa->nisn }})</p>
        </div>
        <div class="md:col-span-2">
            <p class="text-gray-600">Keluhan</p>
            <p class="text-lg font-semibold">{{ $kunjungan->keluhan }}</p>
        </div>
        @if($kunjungan->catatan)
        <div class="md:col-span-2">
            <p class="text-gray-600">Catatan</p>
            <p class="text-lg font-semibold">{{ $kunjungan->catatan }}</p>
        </div>
        @endif
    </div>
</div>

@if($kunjungan->diagnosa)
<div class="shadow-md rounded-lg p-6 mb-6
    @if($kunjungan->diagnosa->tingkat === 'sedang') bg-yellow-50 border-2 border-yellow-200
    @elseif($kunjungan->diagnosa->tingkat === 'berat') bg-red-50 border-2 border-red-200
    @else bg-white border-2 border-gray-200
    @endif">
    <h2 class="text-2xl font-semibold mb-4">Hasil Diagnosa</h2>
    <div class="space-y-4">
        <div>
            <p class="text-gray-600">Gejala yang Ditemukan</p>
            <p class="text-lg font-semibold">{{ $kunjungan->diagnosa->hasil }}</p>
        </div>
        <div>
            <p class="text-gray-600">Tingkat Keparahan</p>
            <span class="inline-block px-3 py-1 rounded-full text-sm font-semibold
                @if($kunjungan->diagnosa->tingkat === 'ringan') bg-blue-100 text-blue-800
                @elseif($kunjungan->diagnosa->tingkat === 'sedang') bg-yellow-200 text-yellow-900
                @else bg-red-200 text-red-900
                @endif">
                {{ ucfirst($kunjungan->diagnosa->tingkat) }}
            </span>
        </div>
        <div>
            <p class="text-gray-600">Rekomendasi</p>
            <p class="text-lg font-semibold">{{ $kunjungan->diagnosa->rekomendasi }}</p>
        </div>
    </div>
</div>
@else
<div class="bg-yellow-50 border border-yellow-200 rounded-lg p-6 mb-6">
    <p class="text-yellow-800 mb-4">Belum ada diagnosa untuk kunjungan ini.</p>
    <a href="{{ route('diagnosa.form', $kunjungan->id) }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
        Lakukan Diagnosa
    </a>
</div>
@endif
@endsection


