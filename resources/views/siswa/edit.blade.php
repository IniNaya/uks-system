@extends('layout')

@section('title', 'Edit Siswa')

@section('content')
<div class="mb-6 sm:mb-8">
    <div class="flex items-center space-x-2 text-gray-600 mb-3 sm:mb-4 text-sm sm:text-base">
        <a href="{{ route('siswa.index') }}" class="hover:text-blue-600">Siswa</a>
        <span>/</span>
        <span class="text-gray-900 font-medium">Edit Siswa</span>
    </div>
    <h1 class="text-2xl sm:text-3xl md:text-4xl font-bold text-gray-800">Edit Data Siswa</h1>
    <p class="text-sm sm:text-base text-gray-600 mt-1 sm:mt-2">Perbarui data siswa di bawah ini. Gunakan untuk update kelas, pindah kelas, atau menandai siswa pindah sekolah.</p>
</div>

<div class="bg-white rounded-xl shadow-lg p-4 sm:p-6 md:p-8">
    <form action="{{ route('siswa.update', $siswa->id) }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-gray-700 text-sm font-bold mb-2" for="nama">
                    <span class="flex items-center space-x-1">
                        <span>Nama Lengkap</span>
                        <span class="text-red-500">*</span>
                    </span>
                </label>
                <input type="text" name="nama" id="nama" value="{{ old('nama', $siswa->nama) }}" required
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200 outline-none">
                @error('nama')
                    <p class="text-red-500 text-xs italic mt-1 flex items-center space-x-1">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                        </svg>
                        <span>{{ $message }}</span>
                    </p>
                @enderror
            </div>

            <div>
                <label class="block text-gray-700 text-sm font-bold mb-2" for="nisn">
                    <span class="flex items-center space-x-1">
                        <span>NISN</span>
                        <span class="text-red-500">*</span>
                    </span>
                </label>
                <input type="text" name="nisn" id="nisn" value="{{ old('nisn', $siswa->nisn) }}" required
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200 outline-none">
                @error('nisn')
                    <p class="text-red-500 text-xs italic mt-1 flex items-center space-x-1">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                        </svg>
                        <span>{{ $message }}</span>
                    </p>
                @enderror
            </div>

            <div>
                <label class="block text-gray-700 text-sm font-bold mb-2" for="jk">
                    <span class="flex items-center space-x-1">
                        <span>Jenis Kelamin</span>
                        <span class="text-red-500">*</span>
                    </span>
                </label>
                <select name="jk" id="jk" required
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200 outline-none bg-white">
                    <option value="">Pilih Jenis Kelamin</option>
                    <option value="L" {{ old('jk', $siswa->jk) === 'L' ? 'selected' : '' }}>Laki-laki</option>
                    <option value="P" {{ old('jk', $siswa->jk) === 'P' ? 'selected' : '' }}>Perempuan</option>
                </select>
                @error('jk')
                    <p class="text-red-500 text-xs italic mt-1 flex items-center space-x-1">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                        </svg>
                        <span>{{ $message }}</span>
                    </p>
                @enderror
            </div>

            <div>
                <label class="block text-gray-700 text-sm font-bold mb-2" for="tempat_lahir">
                    <span class="flex items-center space-x-1">
                        <span>Tempat Lahir</span>
                        <span class="text-red-500">*</span>
                    </span>
                </label>
                <input type="text" name="tempat_lahir" id="tempat_lahir" value="{{ old('tempat_lahir', $siswa->tempat_lahir) }}" required
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200 outline-none">
                @error('tempat_lahir')
                    <p class="text-red-500 text-xs italic mt-1 flex items-center space-x-1">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                        </svg>
                        <span>{{ $message }}</span>
                    </p>
                @enderror
            </div>

            <div>
                <label class="block text-gray-700 text-sm font-bold mb-2" for="tanggal_lahir">
                    <span class="flex items-center space-x-1">
                        <span>Tanggal Lahir</span>
                        <span class="text-red-500">*</span>
                    </span>
                </label>
                <input type="date" name="tanggal_lahir" id="tanggal_lahir" value="{{ old('tanggal_lahir', $siswa->tanggal_lahir) }}" required
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200 outline-none">
                @error('tanggal_lahir')
                    <p class="text-red-500 text-xs italic mt-1 flex items-center space-x-1">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                        </svg>
                        <span>{{ $message }}</span>
                    </p>
                @enderror
            </div>

            <div>
                <label class="block text-gray-700 text-sm font-bold mb-2" for="nik">
                    <span class="flex items-center space-x-1">
                        <span>NIK</span>
                        <span class="text-red-500">*</span>
                    </span>
                </label>
                <input type="text" name="nik" id="nik" value="{{ old('nik', $siswa->nik) }}" required
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200 outline-none">
                @error('nik')
                    <p class="text-red-500 text-xs italic mt-1 flex items-center space-x-1">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                        </svg>
                        <span>{{ $message }}</span>
                    </p>
                @enderror
            </div>

            <div>
                <label class="block text-gray-700 text-sm font-bold mb-2" for="kelas">
                    <span class="flex items-center space-x-1">
                        <span>Kelas</span>
                        <span class="text-blue-600 text-xs font-normal">(Update untuk naik kelas/pindah kelas)</span>
                    </span>
                </label>
                <input type="text" name="kelas" id="kelas" value="{{ old('kelas', $siswa->kelas) }}" placeholder="Contoh: 1A, 2B, 3C, 4D"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200 outline-none">
                @error('kelas')
                    <p class="text-red-500 text-xs italic mt-1 flex items-center space-x-1">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                        </svg>
                        <span>{{ $message }}</span>
                    </p>
                @enderror
            </div>

            <div class="md:col-span-2">
                <label class="block text-gray-700 text-sm font-bold mb-2" for="alamat">
                    <span class="flex items-center space-x-1">
                        <span>Alamat</span>
                    </span>
                </label>
                <textarea name="alamat" id="alamat" rows="3" placeholder="Masukkan alamat lengkap siswa"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200 outline-none">{{ old('alamat', $siswa->alamat) }}</textarea>
                @error('alamat')
                    <p class="text-red-500 text-xs italic mt-1 flex items-center space-x-1">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                        </svg>
                        <span>{{ $message }}</span>
                    </p>
                @enderror
            </div>

            <div>
                <label class="block text-gray-700 text-sm font-bold mb-2" for="berat_badan">
                    <span class="flex items-center space-x-1">
                        <span>Berat Badan (kg)</span>
                    </span>
                </label>
                <input type="text" name="berat_badan" id="berat_badan" value="{{ old('berat_badan', $siswa->berat_badan) }}" placeholder="Contoh: 25"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200 outline-none">
                @error('berat_badan')
                    <p class="text-red-500 text-xs italic mt-1 flex items-center space-x-1">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                        </svg>
                        <span>{{ $message }}</span>
                    </p>
                @enderror
            </div>

            <div>
                <label class="block text-gray-700 text-sm font-bold mb-2" for="tinggi_badan">
                    <span class="flex items-center space-x-1">
                        <span>Tinggi Badan (cm)</span>
                    </span>
                </label>
                <input type="text" name="tinggi_badan" id="tinggi_badan" value="{{ old('tinggi_badan', $siswa->tinggi_badan) }}" placeholder="Contoh: 120"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200 outline-none">
                @error('tinggi_badan')
                    <p class="text-red-500 text-xs italic mt-1 flex items-center space-x-1">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                        </svg>
                        <span>{{ $message }}</span>
                    </p>
                @enderror
            </div>

            <div>
                <label class="block text-gray-700 text-sm font-bold mb-2" for="status">
                    <span class="flex items-center space-x-1">
                        <span>Status</span>
                        <span class="text-red-600 text-xs font-normal">(Pilih "Pindah" jika siswa pindah sekolah)</span>
                    </span>
                </label>
                <select name="status" id="status"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200 outline-none bg-white">
                    <option value="aktif" {{ old('status', $siswa->status ?? 'aktif') === 'aktif' ? 'selected' : '' }}>Aktif</option>
                    <option value="pindah" {{ old('status', $siswa->status ?? 'aktif') === 'pindah' ? 'selected' : '' }}>Pindah Sekolah</option>
                </select>
                @error('status')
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
            <a href="{{ route('siswa.index') }}" class="w-full sm:w-auto px-4 sm:px-6 py-2.5 sm:py-3 bg-gray-200 hover:bg-gray-300 text-gray-700 font-bold rounded-lg transition duration-200 text-center text-sm sm:text-base">
                Batal
            </a>
            <button type="submit" class="w-full sm:w-auto px-4 sm:px-6 py-2.5 sm:py-3 bg-gradient-to-r from-blue-500 to-indigo-600 hover:from-blue-600 hover:to-indigo-700 text-white font-bold rounded-lg shadow-lg transform hover:scale-105 transition duration-200 flex items-center justify-center space-x-2 text-sm sm:text-base">
                <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                <span>Perbarui Data</span>
            </button>
        </div>
    </form>
</div>
@endsection
