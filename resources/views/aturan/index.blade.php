@extends('layout')

@section('title', 'Data Aturan')

@section('content')
<div class="mb-6 sm:mb-8">
    <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center mb-4 sm:mb-6 gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl md:text-4xl font-bold text-gray-800 mb-1 sm:mb-2">Data Aturan Gejala</h1>
            <p class="text-sm sm:text-base text-gray-600">Kelola aturan gejala dan solusi UKS</p>
        </div>
        <a href="{{ route('aturan.create') }}" class="bg-gradient-to-r from-blue-500 to-indigo-600 hover:from-blue-600 hover:to-indigo-700 text-white font-bold py-2.5 sm:py-3 px-4 sm:px-6 rounded-lg shadow-lg transform hover:scale-105 transition duration-200 flex items-center justify-center space-x-2 text-sm sm:text-base">
            <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            <span>Tambah Aturan</span>
        </a>
    </div>
</div>

<!-- Desktop Table View -->
<div class="hidden md:block bg-white rounded-xl shadow-lg overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gradient-to-r from-blue-500 to-indigo-600 text-white">
                <tr>
                    <th class="px-4 lg:px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider">No</th>
                    <th class="px-4 lg:px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider">Kode</th>
                    <th class="px-4 lg:px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider">Nama Gejala</th>
                    <th class="px-4 lg:px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider">Jenis</th>
                    <th class="px-4 lg:px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider">Tingkat</th>
                    <th class="px-4 lg:px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($aturans as $aturan)
                <tr class="hover:bg-blue-50 transition duration-150">
                    <td class="px-4 lg:px-6 py-3 whitespace-nowrap text-sm text-gray-600 font-medium">{{ $loop->iteration + ($aturans->currentPage() - 1) * $aturans->perPage() }}</td>
                    <td class="px-4 lg:px-6 py-3 whitespace-nowrap">
                        <span class="text-sm font-semibold text-gray-900">{{ $aturan->kode_gejala }}</span>
                    </td>
                    <td class="px-4 lg:px-6 py-3 whitespace-nowrap">
                        <div class="text-sm font-medium text-gray-900">{{ $aturan->nama_gejala }}</div>
                    </td>
                    <td class="px-4 lg:px-6 py-3 whitespace-nowrap">
                        <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded
                            @if($aturan->jenis_aturan === 'tunggal') bg-blue-100 text-blue-800
                            @elseif($aturan->jenis_aturan === 'kombinasi') bg-purple-100 text-purple-800
                            @else bg-red-100 text-red-800
                            @endif">
                            @if($aturan->jenis_aturan === 'tunggal') Tunggal
                            @elseif($aturan->jenis_aturan === 'kombinasi') Kombinasi
                            @else Rujukan
                            @endif
                        </span>
                    </td>
                    <td class="px-4 lg:px-6 py-3 whitespace-nowrap">
                        <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full
                            @if($aturan->tingkat === 'ringan') bg-green-100 text-green-800
                            @elseif($aturan->tingkat === 'sedang') bg-yellow-100 text-yellow-800
                            @else bg-red-100 text-red-800
                            @endif">
                            {{ ucfirst($aturan->tingkat) }}
                        </span>
                    </td>
                    <td class="px-4 lg:px-6 py-3 whitespace-nowrap text-sm font-medium">
                        <div class="flex items-center space-x-2">
                            <a href="{{ route('aturan.show', $aturan->id) }}" class="text-blue-600 hover:text-blue-900 hover:bg-blue-50 px-2 py-1 rounded transition" title="Lihat">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                            </a>
                            <a href="{{ route('aturan.edit', $aturan->id) }}" class="text-green-600 hover:text-green-900 hover:bg-green-50 px-2 py-1 rounded transition" title="Edit">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                </svg>
                            </a>
                            <form action="{{ route('aturan.destroy', $aturan->id) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-900 hover:bg-red-50 px-2 py-1 rounded transition" title="Hapus" onclick="return confirm('Yakin ingin menghapus aturan ini?')">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                    </svg>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-12 text-center">
                        <div class="flex flex-col items-center">
                            <svg class="w-16 h-16 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                            <p class="text-gray-500 text-lg font-medium">Tidak ada data aturan</p>
                            <a href="{{ route('aturan.create') }}" class="mt-4 text-blue-600 hover:text-blue-800 font-medium">Tambah aturan pertama</a>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Mobile Card View -->
<div class="md:hidden space-y-4">
    @forelse($aturans as $aturan)
    <div class="bg-white rounded-xl shadow-lg p-4 border border-gray-100">
        <div class="flex items-start justify-between mb-3">
            <div class="flex-1 min-w-0">
                <h3 class="text-base font-bold text-gray-900 truncate">{{ $aturan->nama_gejala }}</h3>
                <p class="text-xs text-gray-600 mt-1">Kode: <span class="font-semibold text-gray-700">{{ $aturan->kode_gejala }}</span></p>
            </div>
            <div class="flex flex-col gap-1 ml-2 flex-shrink-0">
                <span class="px-2 py-1 text-xs font-semibold rounded
                    @if($aturan->jenis_aturan === 'tunggal') bg-blue-100 text-blue-800
                    @elseif($aturan->jenis_aturan === 'kombinasi') bg-purple-100 text-purple-800
                    @else bg-red-100 text-red-800
                    @endif">
                    @if($aturan->jenis_aturan === 'tunggal') Tunggal
                    @elseif($aturan->jenis_aturan === 'kombinasi') Kombinasi
                    @else Rujukan
                    @endif
                </span>
                <span class="px-2 py-1 text-xs font-semibold rounded-full
                    @if($aturan->tingkat === 'ringan') bg-green-100 text-green-800
                    @elseif($aturan->tingkat === 'sedang') bg-yellow-100 text-yellow-800
                    @else bg-red-100 text-red-800
                    @endif">
                    {{ ucfirst($aturan->tingkat) }}
                </span>
            </div>
        </div>
        <div class="mb-4">
            <p class="text-sm text-gray-600 line-clamp-2">{{ $aturan->solusi }}</p>
        </div>
        <div class="flex items-center justify-between pt-3 border-t border-gray-100">
            <div class="flex items-center space-x-2">
                <a href="{{ route('aturan.show', $aturan->id) }}" class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition" title="Lihat">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                    </svg>
                </a>
                <a href="{{ route('aturan.edit', $aturan->id) }}" class="p-2 text-green-600 hover:bg-green-50 rounded-lg transition" title="Edit">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                    </svg>
                </a>
                <form action="{{ route('aturan.destroy', $aturan->id) }}" method="POST" class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="p-2 text-red-600 hover:bg-red-50 rounded-lg transition" title="Hapus" onclick="return confirm('Yakin ingin menghapus aturan ini?')">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                        </svg>
                    </button>
                </form>
            </div>
        </div>
    </div>
    @empty
    <div class="bg-white rounded-xl shadow-lg p-8 text-center">
        <svg class="w-16 h-16 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
        </svg>
        <p class="text-gray-500 text-base font-medium mb-4">Tidak ada data aturan</p>
        <a href="{{ route('aturan.create') }}" class="inline-block text-blue-600 hover:text-blue-800 font-medium">Tambah aturan pertama</a>
    </div>
    @endforelse
</div>

@if($aturans->hasPages())
<div class="mt-6 flex justify-center">
    <div class="bg-white rounded-lg shadow-md p-4">
        {{ $aturans->links() }}
    </div>
</div>
@endif
@endsection


