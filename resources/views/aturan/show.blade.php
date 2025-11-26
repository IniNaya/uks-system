@extends('layout')

@section('title', 'Detail Aturan')

@section('content')
<div class="mb-6">
    <div class="flex justify-between items-center">
        <h1 class="text-3xl font-bold text-gray-800">Detail Aturan</h1>
        <div class="space-x-2">
            <a href="{{ route('aturan.edit', $aturan->id) }}" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                Edit
            </a>
            <a href="{{ route('aturan.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                Kembali
            </a>
        </div>
    </div>
</div>

<div class="bg-white shadow-md rounded-lg p-6">
    <div class="space-y-4">
        <div>
            <p class="text-gray-600">Kode Gejala</p>
            <p class="text-lg font-semibold">{{ $aturan->kode_gejala }}</p>
        </div>
        <div>
            <p class="text-gray-600">Nama Gejala</p>
            <p class="text-lg font-semibold">{{ $aturan->nama_gejala }}</p>
        </div>
        <div>
            <p class="text-gray-600">Tingkat Keparahan</p>
            <span class="inline-block px-3 py-1 rounded-full text-sm font-semibold
                @if($aturan->tingkat === 'ringan') bg-green-100 text-green-800
                @elseif($aturan->tingkat === 'sedang') bg-yellow-100 text-yellow-800
                @else bg-red-100 text-red-800
                @endif">
                {{ ucfirst($aturan->tingkat) }}
            </span>
        </div>
        <div>
            <p class="text-gray-600">Solusi/Rekomendasi</p>
            <p class="text-lg font-semibold">{{ $aturan->solusi }}</p>
        </div>
    </div>
</div>
@endsection








