@extends('layout')

@section('title', 'Edit Aturan')

@section('content')
<div class="mb-6">
    <h1 class="text-3xl font-bold text-gray-800">Edit Data Aturan</h1>
</div>

<div class="bg-white shadow-md rounded-lg p-6">
    <form action="{{ route('aturan.update', $aturan->id) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="space-y-6">
            <div>
                <label class="block text-gray-700 text-sm font-bold mb-2" for="nama_gejala">Nama Gejala</label>
                <input type="text" name="nama_gejala" id="nama_gejala" value="{{ old('nama_gejala', $aturan->nama_gejala) }}" required
                    class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                @error('nama_gejala')
                    <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-gray-700 text-sm font-bold mb-2" for="kode_gejala">Kode Gejala</label>
                <input type="text" name="kode_gejala" id="kode_gejala" value="{{ old('kode_gejala', $aturan->kode_gejala) }}" required
                    class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                @error('kode_gejala')
                    <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-gray-700 text-sm font-bold mb-2" for="tingkat">Tingkat Keparahan</label>
                <select name="tingkat" id="tingkat" required
                    class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                    <option value="">Pilih Tingkat</option>
                    <option value="ringan" {{ old('tingkat', $aturan->tingkat) === 'ringan' ? 'selected' : '' }}>Ringan</option>
                    <option value="sedang" {{ old('tingkat', $aturan->tingkat) === 'sedang' ? 'selected' : '' }}>Sedang</option>
                    <option value="berat" {{ old('tingkat', $aturan->tingkat) === 'berat' ? 'selected' : '' }}>Berat</option>
                </select>
                @error('tingkat')
                    <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-gray-700 text-sm font-bold mb-2" for="solusi">Solusi/Rekomendasi</label>
                <textarea name="solusi" id="solusi" rows="4" required
                    class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">{{ old('solusi', $aturan->solusi) }}</textarea>
                @error('solusi')
                    <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="mt-6 flex justify-end space-x-4">
            <a href="{{ route('aturan.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                Batal
            </a>
            <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                Update
            </button>
        </div>
    </form>
</div>
@endsection









