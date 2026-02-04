@extends('layout')

@section('title', 'Edit Stok')

@section('content')
<div class="mb-6 sm:mb-8">
    <div class="flex items-center space-x-2 text-gray-600 mb-3 sm:mb-4 text-sm sm:text-base">
        <a href="{{ route('stok.index') }}" class="hover:text-blue-600">Stok</a>
        <span>/</span>
        <span class="text-gray-900 font-medium">Edit Stok</span>
    </div>
    <h1 class="text-2xl sm:text-3xl md:text-4xl font-bold text-gray-800">Edit Data Stok</h1>
    <p class="text-sm sm:text-base text-gray-600 mt-1 sm:mt-2">Perbarui data stok di bawah ini</p>
</div>

<div class="bg-white rounded-xl shadow-lg p-4 sm:p-6 md:p-8">
    <form action="{{ route('stok.update', $stok->id) }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-gray-700 text-sm font-bold mb-2" for="obat_id">
                    <span class="flex items-center space-x-1">
                        <span>Obat</span>
                        <span class="text-red-500">*</span>
                    </span>
                </label>
                <select name="obat_id" id="obat_id" required
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200 outline-none bg-white">
                    <option value="">Pilih Obat</option>
                    @foreach($obats as $obat)
                    <option value="{{ $obat->id }}" {{ old('obat_id', $stok->obat_id) == $obat->id ? 'selected' : '' }}>{{ $obat->nama }} ({{ $obat->kode_obat }})</option>
                    @endforeach
                </select>
                @error('obat_id')
                    <p class="text-red-500 text-xs italic mt-1 flex items-center space-x-1">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                        </svg>
                        <span>{{ $message }}</span>
                    </p>
                @enderror
            </div>

            <div>
                <label class="block text-gray-700 text-sm font-bold mb-2" for="tanggal">
                    <span class="flex items-center space-x-1">
                        <span>Tanggal</span>
                        <span class="text-red-500">*</span>
                    </span>
                </label>
                <input type="date" name="tanggal" id="tanggal" value="{{ old('tanggal', $stok->tanggal->format('Y-m-d')) }}" required
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200 outline-none">
                @error('tanggal')
                    <p class="text-red-500 text-xs italic mt-1 flex items-center space-x-1">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                        </svg>
                        <span>{{ $message }}</span>
                    </p>
                @enderror
            </div>

            <div>
                <label class="block text-gray-700 text-sm font-bold mb-2" for="jumlah_masuk">
                    <span class="flex items-center space-x-1">
                        <span>Jumlah Masuk</span>
                        <span class="text-red-500">*</span>
                    </span>
                </label>
                <input type="number" name="jumlah_masuk" id="jumlah_masuk" value="{{ old('jumlah_masuk', $stok->jumlah_masuk) }}" min="0" required
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200 outline-none">
                @error('jumlah_masuk')
                    <p class="text-red-500 text-xs italic mt-1 flex items-center space-x-1">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                        </svg>
                        <span>{{ $message }}</span>
                    </p>
                @enderror
            </div>

            <div>
                <label class="block text-gray-700 text-sm font-bold mb-2" for="jumlah_keluar">
                    <span class="flex items-center space-x-1">
                        <span>Jumlah Keluar</span>
                    </span>
                </label>
                <input type="number" name="jumlah_keluar" id="jumlah_keluar" value="{{ old('jumlah_keluar', $stok->jumlah_keluar) }}" min="0"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200 outline-none">
                @error('jumlah_keluar')
                    <p class="text-red-500 text-xs italic mt-1 flex items-center space-x-1">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                        </svg>
                        <span>{{ $message }}</span>
                    </p>
                @enderror
            </div>

            <div class="md:col-span-2">
                <label class="block text-gray-700 text-sm font-bold mb-2" for="keterangan">
                    <span class="flex items-center space-x-1">
                        <span>Keterangan</span>
                    </span>
                </label>
                <textarea name="keterangan" id="keterangan" rows="3"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200 outline-none">{{ old('keterangan', $stok->keterangan) }}</textarea>
                @error('keterangan')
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
            <a href="{{ route('stok.index') }}" class="w-full sm:w-auto px-4 sm:px-6 py-2.5 sm:py-3 bg-gray-200 hover:bg-gray-300 text-gray-700 font-bold rounded-lg transition duration-200 text-center text-sm sm:text-base">
                Batal
            </a>
            <button type="submit" class="w-full sm:w-auto px-4 sm:px-6 py-2.5 sm:py-3 bg-gradient-to-r from-blue-500 to-indigo-600 hover:from-blue-600 hover:to-indigo-700 text-white font-bold rounded-lg shadow-lg transform hover:scale-105 transition duration-200 flex items-center justify-center space-x-2 text-sm sm:text-base">
                <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                <span>Simpan Perubahan</span>
            </button>
        </div>
    </form>
</div>
@endsection

