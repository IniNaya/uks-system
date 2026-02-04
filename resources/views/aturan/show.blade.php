@extends('layout')

@section('title', 'Detail Aturan')

@section('content')
<div class="mb-6 sm:mb-8">
    <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center mb-4 sm:mb-6 gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl md:text-4xl font-bold text-gray-800 mb-1 sm:mb-2">Detail Aturan</h1>
            <p class="text-sm sm:text-base text-gray-600">Informasi lengkap aturan gejala</p>
        </div>
        <div class="flex flex-col sm:flex-row gap-2 sm:gap-3">
            <a href="{{ route('aturan.edit', $aturan->id) }}" class="bg-gradient-to-r from-green-500 to-emerald-600 hover:from-green-600 hover:to-emerald-700 text-white font-bold py-2.5 sm:py-3 px-4 sm:px-6 rounded-lg shadow-lg transform hover:scale-105 transition duration-200 flex items-center justify-center space-x-2 text-sm sm:text-base">
                <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                </svg>
                <span>Edit</span>
            </a>
            <a href="{{ route('aturan.index') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-700 font-bold py-2.5 sm:py-3 px-4 sm:px-6 rounded-lg transition duration-200 text-center text-sm sm:text-base">
                Kembali
            </a>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-4 sm:gap-6">
    <!-- Main Information -->
    <div class="lg:col-span-2 space-y-4 sm:gap-6">
        <!-- Basic Info -->
        <div class="bg-white rounded-xl shadow-lg p-4 sm:p-6">
            <h2 class="text-xl font-bold text-gray-800 mb-4 pb-2 border-b border-gray-200">Informasi Dasar</h2>
            <div class="space-y-4">
                <div>
                    <p class="text-sm text-gray-600 mb-1">Kode Gejala</p>
                    <p class="text-lg font-semibold text-black">{{ $aturan->kode_gejala }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-600 mb-1">Nama Gejala</p>
                    <p class="text-lg font-semibold text-gray-900">{{ $aturan->nama_gejala }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-600 mb-1">Jenis Aturan</p>
                    <span class="inline-block px-3 py-1 rounded-full text-sm font-semibold
                        @if($aturan->jenis_aturan === 'tunggal') bg-blue-100 text-blue-800
                        @elseif($aturan->jenis_aturan === 'kombinasi') bg-purple-100 text-purple-800
                        @else bg-red-100 text-red-800
                        @endif">
                        @if($aturan->jenis_aturan === 'tunggal') Gejala Tunggal
                        @elseif($aturan->jenis_aturan === 'kombinasi') Kombinasi/Eskalasi
                        @else Rujukan Merah Mutlak
                        @endif
                    </span>
                </div>
                <div>
                    <p class="text-sm text-gray-600 mb-1">Tingkat Keparahan</p>
                    <span class="inline-block px-3 py-1 rounded-full text-sm font-semibold
                        @if($aturan->tingkat === 'ringan') bg-blue-100 text-blue-800
                        @elseif($aturan->tingkat === 'sedang') bg-yellow-200 text-yellow-900
                        @else bg-red-200 text-red-900
                        @endif">
                        {{ ucfirst($aturan->tingkat) }}
                    </span>
                </div>
            </div>
        </div>

        <!-- Gejala Kombinasi -->
        @if($aturan->jenis_aturan === 'kombinasi' && $aturan->gejala_kombinasi)
        <div class="bg-white rounded-xl shadow-lg p-4 sm:p-6">
            <h2 class="text-xl font-bold text-gray-800 mb-4 pb-2 border-b border-gray-200">Gejala Kombinasi</h2>
            <div class="flex flex-wrap gap-2">
                @foreach($aturan->gejala_kombinasi as $kode)
                    @php
                        $gejala = \App\Models\Aturan::where('kode_gejala', $kode)->first();
                    @endphp
                    <span class="px-3 py-1 bg-indigo-100 text-indigo-800 rounded-lg text-sm font-medium">
                        {{ $kode }}@if($gejala) - {{ $gejala->nama_gejala }}@endif
                    </span>
                @endforeach
            </div>
        </div>
        @endif

        <!-- Solusi -->
        <div class="bg-white rounded-xl shadow-lg p-4 sm:p-6">
            <h2 class="text-xl font-bold text-gray-800 mb-4 pb-2 border-b border-gray-200">Solusi/Rekomendasi</h2>
            <p class="text-gray-700 leading-relaxed whitespace-pre-line">{{ $aturan->solusi }}</p>
        </div>

        <!-- Larangan -->
        @if($aturan->larangan)
        <div class="bg-white rounded-xl shadow-lg p-4 sm:p-6 border-l-4 border-orange-500">
            <h2 class="text-xl font-bold text-gray-800 mb-4 pb-2 border-b border-gray-200 flex items-center">
                <svg class="w-5 h-5 mr-2 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                </svg>
                Larangan
            </h2>
            <p class="text-gray-700 leading-relaxed whitespace-pre-line">{{ $aturan->larangan }}</p>
        </div>
        @endif

        <!-- Konteks -->
        @if($aturan->konteks)
        <div class="bg-white rounded-xl shadow-lg p-4 sm:p-6">
            <h2 class="text-xl font-bold text-gray-800 mb-4 pb-2 border-b border-gray-200">Konteks</h2>
            <p class="text-gray-700 leading-relaxed whitespace-pre-line">{{ $aturan->konteks }}</p>
        </div>
        @endif

        <!-- Tindakan Lanjut -->
        @if($aturan->tindakan_lanjut)
        <div class="bg-white rounded-xl shadow-lg p-4 sm:p-6 border-l-4 border-blue-500">
            <h2 class="text-xl font-bold text-gray-800 mb-4 pb-2 border-b border-gray-200">Tindakan Lanjutan</h2>
            <p class="text-gray-700 leading-relaxed whitespace-pre-line">{{ $aturan->tindakan_lanjut }}</p>
        </div>
        @endif
    </div>

    <!-- Sidebar -->
    <div class="space-y-4 sm:gap-6">
        <!-- Parameter Vital -->
        @if($aturan->kondisi_parameter)
        <div class="bg-white rounded-xl shadow-lg p-4 sm:p-6">
            <h2 class="text-xl font-bold text-gray-800 mb-4 pb-2 border-b border-gray-200">Parameter Vital</h2>
            <div class="space-y-2">
                @if(isset($aturan->kondisi_parameter['suhu_min']))
                    <div class="flex justify-between">
                        <span class="text-sm text-gray-600">Suhu Minimum:</span>
                        <span class="text-sm font-semibold text-gray-900">{{ $aturan->kondisi_parameter['suhu_min'] }}°C</span>
                    </div>
                @endif
                @if(isset($aturan->kondisi_parameter['spo2_max']))
                    <div class="flex justify-between">
                        <span class="text-sm text-gray-600">SpO₂ Maksimum:</span>
                        <span class="text-sm font-semibold text-gray-900">{{ $aturan->kondisi_parameter['spo2_max'] }}%</span>
                    </div>
                @endif
                @if(isset($aturan->kondisi_parameter['nadi_per_menit']))
                    <div class="flex justify-between">
                        <span class="text-sm text-gray-600">Nadi:</span>
                        <span class="text-sm font-semibold text-gray-900">>{{ $aturan->kondisi_parameter['nadi_per_menit'] }}/min</span>
                    </div>
                @endif
                @if(isset($aturan->kondisi_parameter['napas_per_menit']))
                    <div class="flex justify-between">
                        <span class="text-sm text-gray-600">Napas:</span>
                        <span class="text-sm font-semibold text-gray-900">>{{ $aturan->kondisi_parameter['napas_per_menit'] }}/min</span>
                    </div>
                @endif
                @if(isset($aturan->kondisi_parameter['durasi_jam']))
                    <div class="flex justify-between">
                        <span class="text-sm text-gray-600">Durasi:</span>
                        <span class="text-sm font-semibold text-gray-900">≥{{ $aturan->kondisi_parameter['durasi_jam'] }} jam</span>
                    </div>
                @endif
                @if(isset($aturan->kondisi_parameter['durasi_hari']))
                    <div class="flex justify-between">
                        <span class="text-sm text-gray-600">Durasi:</span>
                        <span class="text-sm font-semibold text-gray-900">>{{ $aturan->kondisi_parameter['durasi_hari'] }} hari</span>
                    </div>
                @endif
                @if(isset($aturan->kondisi_parameter['frekuensi_diare_min']))
                    <div class="flex justify-between">
                        <span class="text-sm text-gray-600">Frekuensi Diare:</span>
                        <span class="text-sm font-semibold text-gray-900">≥{{ $aturan->kondisi_parameter['frekuensi_diare_min'] }}x/hari</span>
                    </div>
                @endif
            </div>
        </div>
        @endif

        <!-- Triage -->
        @if($aturan->triage)
        <div class="bg-white rounded-xl shadow-lg p-4 sm:p-6 border-l-4 border-red-500">
            <h2 class="text-xl font-bold text-gray-800 mb-4 pb-2 border-b border-gray-200">Triage</h2>
            <p class="text-gray-700 font-semibold">{{ $aturan->triage }}</p>
        </div>
        @endif

        <!-- Catatan Keamanan -->
        @if($aturan->catatan_keamanan)
        <div class="bg-red-50 rounded-xl shadow-lg p-4 sm:p-6 border-l-4 border-red-600">
            <h2 class="text-xl font-bold text-red-800 mb-4 pb-2 border-b border-red-200 flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                </svg>
                Catatan Keamanan
            </h2>
            <p class="text-red-800 leading-relaxed whitespace-pre-line">{{ $aturan->catatan_keamanan }}</p>
        </div>
        @endif

        <!-- Rekomendasi Obat -->
        <div class="bg-white rounded-xl shadow-lg p-4 sm:p-6 border-l-4 border-purple-500">
            <div class="flex items-center justify-between mb-4 pb-2 border-b border-gray-200">
                <h2 class="text-xl font-bold text-gray-800 flex items-center">
                    <svg class="w-5 h-5 mr-2 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                    </svg>
                    Rekomendasi Obat
                </h2>
                @can('manage rules')
                <button onclick="document.getElementById('modalTambahObat').classList.remove('hidden')" class="bg-purple-500 hover:bg-purple-600 text-white px-3 py-1.5 rounded-lg text-sm font-semibold flex items-center space-x-1">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    <span>Tambah</span>
                </button>
                @endcan
            </div>
            
            @if($aturan->obats->count() > 0)
            <div class="space-y-3">
                @foreach($aturan->obats as $obat)
                @php
                    $sisaStok = $obat->sisa_stok;
                    $stokBadge = $sisaStok < 10 ? 'bg-red-100 text-red-800 border-red-300' : ($sisaStok < 50 ? 'bg-yellow-100 text-yellow-800 border-yellow-300' : 'bg-green-100 text-green-800 border-green-300');
                @endphp
                <div class="bg-gray-50 rounded-lg p-3 border border-gray-200">
                    <div class="flex items-start justify-between">
                        <div class="flex-1">
                            <div class="flex items-center space-x-2 mb-1">
                                <h4 class="font-bold text-gray-900">{{ $obat->nama }}</h4>
                                <span class="px-2 py-0.5 text-xs font-semibold rounded border {{ $stokBadge }}">
                                    Stok: {{ $sisaStok }} {{ $obat->satuan }}
                                </span>
                            </div>
                            <p class="text-xs text-gray-600 mb-1">Kode: {{ $obat->kode_obat }}</p>
                            @if($obat->pivot->keterangan)
                            <p class="text-xs text-gray-700 mt-1 bg-white p-2 rounded border-l-2 border-purple-400">
                                {{ $obat->pivot->keterangan }}
                            </p>
                            @endif
                        </div>
                        @can('manage rules')
                        <form action="{{ route('aturan.detach-obat', [$aturan->id, $obat->id]) }}" method="POST" class="ml-2" onsubmit="return confirm('Hapus obat dari rekomendasi?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-800">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                </svg>
                            </button>
                        </form>
                        @endcan
                    </div>
                </div>
                @endforeach
            </div>
            @else
            <p class="text-gray-500 text-center py-4">Belum ada rekomendasi obat untuk gejala ini.</p>
            @endif
        </div>
    </div>
</div>

<!-- Modal Tambah Obat -->
@can('manage rules')
<div id="modalTambahObat" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-xl shadow-2xl max-w-md w-full p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-xl font-bold text-gray-800">Tambah Rekomendasi Obat</h3>
            <button onclick="document.getElementById('modalTambahObat').classList.add('hidden')" class="text-gray-400 hover:text-gray-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
        <form action="{{ route('aturan.attach-obat', $aturan->id) }}" method="POST">
            @csrf
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Pilih Obat</label>
                    <select name="obat_id" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                        <option value="">-- Pilih Obat --</option>
                        @foreach(\App\Models\Obat::orderBy('nama')->get() as $obat)
                            @if(!$aturan->obats->contains($obat->id))
                            <option value="{{ $obat->id }}">{{ $obat->nama }} ({{ $obat->kode_obat }})</option>
                            @endif
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Keterangan Penggunaan (Opsional)</label>
                    <textarea name="keterangan" rows="3" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent" placeholder="Contoh: 3x sehari setelah makan"></textarea>
                </div>
            </div>
            <div class="flex justify-end space-x-3 mt-6">
                <button type="button" onclick="document.getElementById('modalTambahObat').classList.add('hidden')" class="px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-700 rounded-lg font-semibold">
                    Batal
                </button>
                <button type="submit" class="px-4 py-2 bg-purple-500 hover:bg-purple-600 text-white rounded-lg font-semibold">
                    Tambah
                </button>
            </div>
        </form>
    </div>
</div>
@endcan
@endsection









