@extends('layout')

@section('title', 'Tambah Obat')

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const kategoriSelect = document.getElementById('kategori_id');
        const satuanSelect = document.getElementById('satuan');
        
        // Define units for each category
        const categoryUnits = {
            'Tablet/Kapsul': ['Strip', 'Box'],
            'Cairan/Sirup': ['Botol'],
            'Salep/Oles': ['Tube'],
            'Alat/BHP': ['Pcs', 'Box', 'Roll']
        };
        
        // Function to update unit options based on selected category
        function updateUnitOptions() {
            const selectedCategory = kategoriSelect.value;
            console.log('1. Kategori yang dipilih:', selectedCategory);
            
            // Clear existing options except the first one
            console.log('2. Menghapus opsi satuan yang ada');
            while (satuanSelect.options.length > 1) {
                satuanSelect.remove(1);
            }
            
            // If no category selected, show default message
            if (!selectedCategory) {
                console.log('3. Tidak ada kategori yang dipilih, menonaktifkan select satuan');
                satuanSelect.disabled = true;
                return;
            }
            
            // Get units for selected category
            const units = categoryUnits[selectedCategory] || [];
            console.log('4. Daftar satuan yang tersedia:', units);
            
            // Enable the select
            satuanSelect.disabled = false;
            
            // Add new options
            console.log('5. Menambahkan opsi satuan baru');
            units.forEach(unit => {
                console.log('   - Menambahkan satuan:', unit);
                const option = new Option(unit, unit);
                satuanSelect.add(option);
            });
            
            console.log('6. Jumlah opsi satuan setelah ditambahkan:', satuanSelect.options.length);
            
            // Trigger change event to update any dependent fields
            satuanSelect.dispatchEvent(new Event('change'));
        }
        
        // Add event listener for category change
        kategoriSelect.addEventListener('change', function() {
            console.log('Kategori berubah:', this.value);
            updateUnitOptions();
        });
        
        // Initialize units based on default selected category
        console.log('Kategori saat inisialisasi:', kategoriSelect.value);
        if (kategoriSelect.value) {
            updateUnitOptions();
        } else {
            satuanSelect.disabled = true;
        }
    });
</script>
@endpush

@section('content')
<div class="mb-6 sm:mb-8">
    <div class="flex items-center space-x-2 text-gray-600 mb-3 sm:mb-4 text-sm sm:text-base">
        <a href="{{ route('obat.index') }}" class="hover:text-blue-600">Obat</a>
        <span>/</span>
        <span class="text-gray-900 font-medium">Tambah Obat</span>
    </div>
    <h1 class="text-2xl sm:text-3xl md:text-4xl font-bold text-gray-800">Tambah Obat Baru</h1>
    <p class="text-sm sm:text-base text-gray-600 mt-1 sm:mt-2">Lengkapi data obat di bawah ini</p>
</div>

<div class="bg-white rounded-xl shadow-lg p-4 sm:p-6 md:p-8">
    <form action="{{ route('obat.store') }}" method="POST" class="space-y-6">
        @csrf
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-gray-700 text-sm font-bold mb-2" for="nama">
                    <span class="flex items-center space-x-1">
                        <span>Nama Obat</span>
                        <span class="text-red-500">*</span>
                    </span>
                </label>
                <input type="text" name="nama" id="nama" value="{{ old('nama') }}" required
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
                <label class="block text-gray-700 text-sm font-bold mb-2" for="kode_obat">
                    <span class="flex items-center space-x-1">
                        <span>Kode Obat</span>
                        <span class="text-red-500">*</span>
                    </span>
                </label>
                <input type="text" name="kode_obat" id="kode_obat" value="{{ old('kode_obat') }}" required
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200 outline-none">
                @error('kode_obat')
                    <p class="text-red-500 text-xs italic mt-1 flex items-center space-x-1">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                        </svg>
                        <span>{{ $message }}</span>
                    </p>
                @enderror
            </div>

            <div>
                <label class="block text-gray-700 text-sm font-bold mb-2" for="satuan">
                    <span class="flex items-center space-x-1">
                        <span>Satuan</span>
                        <span class="text-red-500">*</span>
                    </span>
                </label>
                <select name="satuan" id="satuan" required
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200 outline-none">
                    <option value="">Pilih Kategori terlebih dahulu</option>
                    {{-- Options will be populated by JavaScript --}}
                </select>
                @error('satuan')
                    <p class="text-red-500 text-xs italic mt-1 flex items-center space-x-1">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                        </svg>
                        <span>{{ $message }}</span>
                    </p>
                @enderror
            </div>

            <div>
                <label class="block text-gray-700 text-sm font-bold mb-2" for="kategori">
                    <span class="flex items-center space-x-1">
                        <span>Kategori</span>
                    </span>
                </label>
                <select name="kategori" id="kategori_id" required
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200 outline-none">
                    <option value="">Pilih Kategori</option>
                    @foreach($categories as $value => $label)
                        <option value="{{ $value }}" {{ old('kategori') == $value ? 'selected' : '' }}>{{ $value }}</option>
                    @endforeach
                </select>
                @error('kategori')
                    <p class="text-red-500 text-xs italic mt-1 flex items-center space-x-1">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                        </svg>
                        <span>{{ $message }}</span>
                    </p>
                @enderror
            </div>

            <div class="md:col-span-2">
                <label class="block text-gray-700 text-sm font-bold mb-2" for="deskripsi">
                    <span class="flex items-center space-x-1">
                        <span>Deskripsi</span>
                    </span>
                </label>
                <textarea name="deskripsi" id="deskripsi" rows="3" placeholder="Masukkan deskripsi obat (opsional)"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200 outline-none">{{ old('deskripsi') }}</textarea>
                @error('deskripsi')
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
            <a href="{{ route('obat.index') }}" class="w-full sm:w-auto px-4 sm:px-6 py-2.5 sm:py-3 bg-gray-200 hover:bg-gray-300 text-gray-700 font-bold rounded-lg transition duration-200 text-center text-sm sm:text-base">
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

