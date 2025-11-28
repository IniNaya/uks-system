@extends('layout')

@section('title', 'Tambah Aturan')

@section('content')
<div class="mb-6 sm:mb-8">
    <div class="flex items-center space-x-2 text-gray-600 mb-3 sm:mb-4 text-sm sm:text-base">
        <a href="{{ route('aturan.index') }}" class="hover:text-blue-600">Aturan</a>
        <span>/</span>
        <span class="text-gray-900 font-medium">Tambah Aturan</span>
    </div>
    <h1 class="text-2xl sm:text-3xl md:text-4xl font-bold text-gray-800">Tambah Aturan Gejala Baru</h1>
    <p class="text-sm sm:text-base text-gray-600 mt-1 sm:mt-2">Lengkapi data aturan gejala di bawah ini</p>
</div>

<div class="bg-white rounded-xl shadow-lg p-4 sm:p-6 md:p-8">
    <form action="{{ route('aturan.store') }}" method="POST" class="space-y-6">
        @csrf
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-gray-700 text-sm font-bold mb-2" for="nama_gejala">
                    <span class="flex items-center space-x-1">
                        <span>Nama Gejala</span>
                        <span class="text-red-500">*</span>
                    </span>
                </label>
                <input type="text" name="nama_gejala" id="nama_gejala" value="{{ old('nama_gejala') }}" required
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200 outline-none">
                @error('nama_gejala')
                    <p class="text-red-500 text-xs italic mt-1 flex items-center space-x-1">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                        </svg>
                        <span>{{ $message }}</span>
                    </p>
                @enderror
            </div>

            <div>
                <label class="block text-gray-700 text-sm font-bold mb-2" for="kode_gejala">
                    <span class="flex items-center space-x-1">
                        <span>Kode Gejala</span>
                        <span class="text-red-500">*</span>
                    </span>
                </label>
                <input type="text" name="kode_gejala" id="kode_gejala" value="{{ old('kode_gejala') }}" required
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200 outline-none">
                @error('kode_gejala')
                    <p class="text-red-500 text-xs italic mt-1 flex items-center space-x-1">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                        </svg>
                        <span>{{ $message }}</span>
                    </p>
                @enderror
            </div>

            <div>
                <label class="block text-gray-700 text-sm font-bold mb-2" for="tingkat">
                    <span class="flex items-center space-x-1">
                        <span>Tingkat Keparahan</span>
                        <span class="text-red-500">*</span>
                    </span>
                </label>
                <select name="tingkat" id="tingkat" required
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200 outline-none bg-white">
                    <option value="">Pilih Tingkat</option>
                    <option value="ringan" {{ old('tingkat') === 'ringan' ? 'selected' : '' }}>Ringan</option>
                    <option value="sedang" {{ old('tingkat') === 'sedang' ? 'selected' : '' }}>Sedang</option>
                    <option value="berat" {{ old('tingkat') === 'berat' ? 'selected' : '' }}>Berat</option>
                </select>
                @error('tingkat')
                    <p class="text-red-500 text-xs italic mt-1 flex items-center space-x-1">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                        </svg>
                        <span>{{ $message }}</span>
                    </p>
                @enderror
            </div>

            <div class="md:col-span-2">
                <label class="block text-gray-700 text-sm font-bold mb-2" for="solusi">
                    <span class="flex items-center space-x-1">
                        <span>Solusi/Rekomendasi</span>
                        <span class="text-red-500">*</span>
                    </span>
                </label>
                <textarea name="solusi" id="solusi" rows="4" required
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200 outline-none">{{ old('solusi') }}</textarea>
                @error('solusi')
                    <p class="text-red-500 text-xs italic mt-1 flex items-center space-x-1">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                        </svg>
                        <span>{{ $message }}</span>
                    </p>
                @enderror
            </div>
        </div>

        <div class="flex flex-col sm:flex-row justify-end gap-3 sm:gap-4 pt-4 sm:pt-6 border-t border-gray-200">
            <a href="{{ route('aturan.index') }}" class="w-full sm:w-auto px-4 sm:px-6 py-2.5 sm:py-3 bg-gray-200 hover:bg-gray-300 text-gray-700 font-bold rounded-lg transition duration-200 text-center text-sm sm:text-base">
                Batal
            </a>
            <button type="submit" class="w-full sm:w-auto px-4 sm:px-6 py-2.5 sm:py-3 bg-gradient-to-r from-blue-500 to-indigo-600 hover:from-blue-600 hover:to-indigo-700 text-white font-bold rounded-lg shadow-lg transform hover:scale-105 transition duration-200 flex items-center justify-center space-x-2 text-sm sm:text-base">
                <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                <span>Simpan Data</span>
            </button>
        </div>
    </form>
</div>
@endsection









