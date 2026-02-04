@extends('layout')

@section('title', 'Hasil Diagnosa')

@section('content')
<div class="mb-8">
    <div class="flex items-center space-x-2 text-gray-600 mb-4">
        <a href="{{ route('kunjungan.index') }}" class="hover:text-blue-600">Kunjungan</a>
        <span>/</span>
        <span class="text-gray-900 font-medium">Hasil Diagnosa</span>
    </div>
    <h1 class="text-4xl font-bold text-gray-800">Hasil Diagnosa</h1>
</div>

<!-- Info Kunjungan -->
<div class="bg-gradient-to-r from-blue-500 to-indigo-600 text-white rounded-xl shadow-lg p-6 mb-6">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div>
            <p class="text-blue-100 text-sm mb-1">Siswa</p>
            <p class="text-xl font-bold">{{ $kunjungan->siswa->nama }}</p>
            <p class="text-blue-100 text-sm">{{ $kunjungan->siswa->nisn }}</p>
        </div>
        <div>
            <p class="text-blue-100 text-sm mb-1">Tanggal</p>
            <p class="text-xl font-bold">{{ \Carbon\Carbon::parse($kunjungan->tanggal)->format('d F Y') }}</p>
        </div>
        <div>
            <p class="text-blue-100 text-sm mb-1">Keluhan</p>
            <p class="text-lg font-semibold">{{ $kunjungan->keluhan }}</p>
        </div>
    </div>
</div>

<!-- Hasil Diagnosa -->
<div class="rounded-xl shadow-lg p-8 mb-6
    @if($kunjungan->diagnosa->tingkat === 'sedang') bg-yellow-50 border-2 border-yellow-200
    @elseif($kunjungan->diagnosa->tingkat === 'berat') bg-red-50 border-2 border-red-200
    @else bg-white border-2 border-gray-200
    @endif">
    <h2 class="text-2xl font-bold text-gray-800 mb-6 flex items-center space-x-2">
        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
        <span>Hasil Diagnosa</span>
    </h2>
    
    <div class="space-y-6">
        <!-- Gejala -->
        <div>
            <p class="text-gray-600 mb-2 font-semibold">Gejala yang Ditemukan</p>
            <div class="bg-gradient-to-r from-blue-50 to-indigo-50 p-4 rounded-lg border-l-4 border-blue-500">
                <p class="text-lg font-semibold text-gray-900">{{ $kunjungan->diagnosa->hasil }}</p>
            </div>
        </div>

        <!-- Tingkat Keparahan -->
        <div>
            <p class="text-gray-600 mb-2 font-semibold">Tingkat Keparahan</p>
            <div class="flex items-center space-x-4">
                <span class="inline-block px-6 py-3 rounded-lg text-lg font-bold
                    @if($kunjungan->diagnosa->tingkat === 'ringan') bg-blue-100 text-blue-800
                    @elseif($kunjungan->diagnosa->tingkat === 'sedang') bg-yellow-200 text-yellow-900
                    @else bg-red-200 text-red-900
                    @endif">
                    {{ ucfirst($kunjungan->diagnosa->tingkat) }}
                </span>
                @if($kunjungan->diagnosa->tingkat === 'berat')
                <div class="flex items-center space-x-2 text-red-600">
                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                    </svg>
                    <span class="font-semibold">Perhatian: Segera hubungi dokter!</span>
                </div>
                @endif
            </div>
        </div>

        <!-- Rekomendasi -->
        <div>
            <p class="text-gray-600 mb-2 font-semibold">Rekomendasi Penanganan</p>
            <div class="bg-gradient-to-r from-green-50 to-emerald-50 p-6 rounded-lg border-l-4 border-green-500">
                <div class="flex items-start space-x-3">
                    <svg class="w-6 h-6 text-green-600 flex-shrink-0 mt-1" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                    </svg>
                    <p class="text-lg font-semibold text-gray-900 leading-relaxed">{{ $kunjungan->diagnosa->rekomendasi }}</p>
                </div>
            </div>
        </div>

        <!-- Rekomendasi Obat -->
        @if(isset($rekomendasiObat) && $rekomendasiObat->count() > 0)
        <div>
            <p class="text-gray-600 mb-2 font-semibold">Rekomendasi Obat</p>
            <div class="bg-gradient-to-r from-purple-50 to-indigo-50 p-6 rounded-lg border-l-4 border-purple-500">
                <div class="overflow-x-auto">
                    <table class="min-w-full bg-white rounded-lg overflow-hidden">
                        <thead class="bg-purple-100">
                            <tr>
                                <th class="py-3 px-4 text-left text-purple-800 font-semibold">No</th>
                                <th class="py-3 px-4 text-left text-purple-800 font-semibold">Nama Obat</th>
                                <th class="py-3 px-4 text-left text-purple-800 font-semibold">Satuan</th>
                                <th class="py-3 px-4 text-left text-purple-800 font-semibold">Stok Tersedia</th>
                                <th class="py-3 px-4 text-left text-purple-800 font-semibold">Keterangan</th>
                                <th class="py-3 px-4 text-left text-purple-800 font-semibold">Dari Gejala</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach($rekomendasiObat as $index => $item)
                            @php
                                $obat = $item['obat'];
                                $sisaStok = $obat->sisa_stok;
                                $stokKritis = $sisaStok < 10; // Contoh: stok dianggap kritis jika kurang dari 10
                            @endphp
                        $stokBadge = $sisaStok < 10 ? 'bg-red-100 text-red-800 border-red-300' : ($sisaStok < 50 ? 'bg-yellow-100 text-yellow-800 border-yellow-300' : 'bg-green-100 text-green-800 border-green-300');
                    @endphp
                    <tr class="hover:bg-gray-50">
                                <td class="py-4 px-4 text-gray-700">{{ $index + 1 }}</td>
                                <td class="py-4 px-4">
                                    <div class="font-medium text-gray-900">{{ $obat->nama }}</div>
                                    <div class="text-sm text-gray-500">{{ $obat->kode_obat }}</div>
                                </td>
                                <td class="py-4 px-4 text-gray-700">{{ $obat->satuan }}</td>
                                <td class="py-4 px-4">
                                    <div class="flex items-center">
                                        <div class="h-2.5 w-24 bg-gray-200 rounded-full mr-2">
                                            @php
                                                $percentage = $sisaStok > 0 ? min(100, ($sisaStok / 100) * 100) : 0;
                                            @endphp
                                            <div class="h-2.5 rounded-full {{ $stokKritis ? 'bg-red-500' : 'bg-green-500' }}" style="width: {{ $percentage }}%"></div>
                                        </div>
                                        <span class="text-sm font-medium {{ $stokKritis ? 'text-red-600' : 'text-gray-700' }}">
                                            {{ $sisaStok }} {{ $obat->satuan }}
                                        </span>
                                    </div>
                                </td>
                                <td class="py-4 px-4">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $stokKritis ? 'bg-red-100 text-red-800' : 'bg-green-100 text-green-800' }}">
                                        {{ $stokKritis ? 'Stok Menipis' : 'Stok Cukup' }}
                                    </span>
                                    @if($item['keterangan'])
                                    <p class="text-sm text-gray-600 mt-1">{{ $item['keterangan'] }}</p>
                                    @endif
                                </td>
                                <td class="py-4 px-4">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                        {{ $item['aturan'] }}
                                    </span>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                
                <!-- Informasi Tambahan -->
                <div class="mt-4 p-4 bg-purple-50 rounded-lg border border-purple-100">
                    <h4 class="text-sm font-semibold text-purple-800 mb-2">Keterangan:</h4>
                    <ul class="text-xs text-purple-700 space-y-1">
                        <li class="flex items-start">
                            <svg class="h-4 w-4 text-purple-500 mr-1 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                            </svg>
                            <span>Obat akan diberikan sesuai dengan ketersediaan stok dan kebijakan petugas kesehatan</span>
                        </li>
                        <li class="flex items-start">
                            <svg class="h-4 w-4 text-purple-500 mr-1 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                            </svg>
                            <span>Stok obat diperbarui secara real-time</span>
                        </li>
                        <li class="flex items-start">
                            <svg class="h-4 w-4 text-purple-500 mr-1 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                            </svg>
                            <span>Untuk informasi lebih lanjut, silakan hubungi petugas kesehatan</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        @else
        <div>
            <p class="text-gray-600 mb-2 font-semibold">Rekomendasi Obat</p>
            <div class="bg-gray-50 p-6 rounded-lg border-l-4 border-gray-400">
                <p class="text-gray-600">Belum ada rekomendasi obat untuk diagnosa ini. Silakan hubungi admin untuk menambahkan rekomendasi obat.</p>
            </div>
        </div>
        @endif
    </div>
</div>

<!-- Action Buttons -->
<div class="flex justify-end space-x-4">
    <a href="{{ route('kunjungan.show', $kunjungan->id) }}" class="px-6 py-3 bg-gray-200 hover:bg-gray-300 text-gray-700 font-bold rounded-lg transition duration-200">
        Kembali ke Detail Kunjungan
    </a>
    <a href="{{ route('diagnosa.form', $kunjungan->id) }}" class="px-6 py-3 bg-gradient-to-r from-blue-500 to-indigo-600 hover:from-blue-600 hover:to-indigo-700 text-white font-bold rounded-lg shadow-lg transform hover:scale-105 transition duration-200 flex items-center space-x-2">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
        </svg>
        <span>Ubah Diagnosa</span>
    </a>
</div>
@endsection
