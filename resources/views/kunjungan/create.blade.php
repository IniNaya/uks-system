@extends('layout')

@section('title', 'Tambah Kunjungan')

@section('content')
<div class="mb-6 sm:mb-8">
    <div class="flex items-center space-x-2 text-gray-600 mb-3 sm:mb-4 text-sm sm:text-base">
        <a href="{{ route('kunjungan.index') }}" class="hover:text-blue-600">Kunjungan</a>
        <span>/</span>
        <span class="text-gray-900 font-medium">Tambah Kunjungan</span>
    </div>
    <h1 class="text-2xl sm:text-3xl md:text-4xl font-bold text-gray-800">Tambah Kunjungan Baru</h1>
    <p class="text-sm sm:text-base text-gray-600 mt-1 sm:mt-2">Lengkapi data kunjungan di bawah ini</p>
</div>

<div class="bg-white rounded-xl shadow-lg p-4 sm:p-6 md:p-8">
    <form action="{{ route('kunjungan.store') }}" method="POST" class="space-y-6">
        @csrf
        
        <div class="space-y-6">
            <div>
                <label class="block text-gray-700 text-sm font-bold mb-2" for="siswa_search">
                    <span class="flex items-center space-x-1">
                        <span>Cari Siswa</span>
                        <span class="text-red-500">*</span>
                    </span>
                </label>
                <div class="relative">
                    <input type="text" 
                           id="siswa_search" 
                           autocomplete="off"
                           placeholder="Ketik nama atau NISN siswa..."
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200 outline-none pr-10">
                    <svg class="absolute right-3 top-1/2 transform -translate-y-1/2 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                    <input type="hidden" name="siswa_id" id="siswa_id" required>
                    <div id="siswa_results" class="absolute z-50 w-full mt-1 bg-white border border-gray-300 rounded-lg shadow-lg max-h-60 overflow-y-auto hidden">
                        <!-- Results will be populated here -->
                    </div>
                </div>
                <div id="selected_siswa" class="mt-2 hidden">
                    <div class="bg-blue-50 border border-blue-200 rounded-lg p-3 flex items-center justify-between">
                        <div class="flex items-center space-x-3">
                            <div class="flex-shrink-0 h-10 w-10 bg-gradient-to-br from-blue-400 to-indigo-500 rounded-full flex items-center justify-center text-white font-bold">
                                <span id="selected_initial">-</span>
                            </div>
                            <div>
                                <p class="font-semibold text-gray-900" id="selected_nama">-</p>
                                <p class="text-sm text-gray-600" id="selected_nisn">-</p>
                            </div>
                        </div>
                        <button type="button" onclick="clearSelection()" class="text-red-600 hover:text-red-800">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                </div>
                @error('siswa_id')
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
                        <span>Tanggal Kunjungan</span>
                        <span class="text-red-500">*</span>
                    </span>
                </label>
                <input type="date" name="tanggal" id="tanggal" value="{{ old('tanggal', date('Y-m-d')) }}" required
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
                <label class="block text-gray-700 text-sm font-bold mb-2" for="keluhan">
                    <span class="flex items-center space-x-1">
                        <span>Keluhan</span>
                        <span class="text-red-500">*</span>
                    </span>
                </label>
                <textarea name="keluhan" id="keluhan" rows="4" required
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200 outline-none">{{ old('keluhan') }}</textarea>
                @error('keluhan')
                    <p class="text-red-500 text-xs italic mt-1 flex items-center space-x-1">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                        </svg>
                        <span>{{ $message }}</span>
                    </p>
                @enderror
            </div>

            <div>
                <label class="block text-gray-700 text-sm font-bold mb-2" for="catatan">Catatan (Opsional)</label>
                <textarea name="catatan" id="catatan" rows="3"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200 outline-none">{{ old('catatan') }}</textarea>
                @error('catatan')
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
            <a href="{{ route('kunjungan.index') }}" class="w-full sm:w-auto px-4 sm:px-6 py-2.5 sm:py-3 bg-gray-200 hover:bg-gray-300 text-gray-700 font-bold rounded-lg transition duration-200 text-center text-sm sm:text-base">
                Batal
            </a>
            <button type="submit" class="w-full sm:w-auto px-4 sm:px-6 py-2.5 sm:py-3 bg-gradient-to-r from-blue-500 to-indigo-600 hover:from-blue-600 hover:to-indigo-700 text-white font-bold rounded-lg shadow-lg transform hover:scale-105 transition duration-200 flex items-center justify-center space-x-2 text-sm sm:text-base">
                <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                <span class="text-center">Simpan & Lanjutkan Diagnosa</span>
            </button>
        </div>
    </form>
</div>

<script>
const siswaData = @json($siswas);
let selectedSiswa = null;

document.getElementById('siswa_search').addEventListener('input', function(e) {
    const query = e.target.value.toLowerCase().trim();
    const resultsDiv = document.getElementById('siswa_results');
    
    if (query.length < 2) {
        resultsDiv.classList.add('hidden');
        return;
    }
    
    const filtered = siswaData.filter(siswa => 
        siswa.nama.toLowerCase().includes(query) || 
        siswa.nisn.includes(query)
    ).slice(0, 10);
    
    if (filtered.length === 0) {
        resultsDiv.innerHTML = '<div class="p-3 text-gray-500 text-center">Tidak ada siswa ditemukan</div>';
        resultsDiv.classList.remove('hidden');
        return;
    }
    
    resultsDiv.innerHTML = filtered.map(siswa => `
        <div class="p-3 hover:bg-blue-50 cursor-pointer border-b border-gray-100 last:border-b-0" 
             onclick="selectSiswa(${siswa.id}, '${siswa.nama.replace(/'/g, "\\'")}', '${siswa.nisn}', '${siswa.nama.charAt(0)}')">
            <div class="flex items-center space-x-3">
                <div class="flex-shrink-0 h-8 w-8 bg-gradient-to-br from-blue-400 to-indigo-500 rounded-full flex items-center justify-center text-white font-bold text-sm">
                    ${siswa.nama.charAt(0)}
                </div>
                <div>
                    <p class="font-semibold text-gray-900">${siswa.nama}</p>
                    <p class="text-xs text-gray-600">NISN: ${siswa.nisn}</p>
                </div>
            </div>
        </div>
    `).join('');
    
    resultsDiv.classList.remove('hidden');
});

function selectSiswa(id, nama, nisn, initial) {
    document.getElementById('siswa_id').value = id;
    document.getElementById('siswa_search').value = nama + ' (' + nisn + ')';
    document.getElementById('selected_nama').textContent = nama;
    document.getElementById('selected_nisn').textContent = 'NISN: ' + nisn;
    document.getElementById('selected_initial').textContent = initial;
    document.getElementById('siswa_results').classList.add('hidden');
    document.getElementById('selected_siswa').classList.remove('hidden');
    document.getElementById('siswa_search').disabled = true;
    selectedSiswa = { id, nama, nisn, initial };
}

function clearSelection() {
    document.getElementById('siswa_id').value = '';
    document.getElementById('siswa_search').value = '';
    document.getElementById('siswa_search').disabled = false;
    document.getElementById('selected_siswa').classList.add('hidden');
    document.getElementById('siswa_search').focus();
    selectedSiswa = null;
}

// Close results when clicking outside
document.addEventListener('click', function(e) {
    const searchDiv = document.getElementById('siswa_search').closest('.relative');
    if (!searchDiv.contains(e.target)) {
        document.getElementById('siswa_results').classList.add('hidden');
    }
});

// Handle old value if exists
@if(old('siswa_id'))
    const oldSiswaId = {{ old('siswa_id') }};
    const oldSiswa = siswaData.find(s => s.id == oldSiswaId);
    if (oldSiswa) {
        selectSiswa(oldSiswa.id, oldSiswa.nama, oldSiswa.nisn, oldSiswa.nama.charAt(0));
    }
@endif
</script>
@endsection
