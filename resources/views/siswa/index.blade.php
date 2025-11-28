@extends('layout')

@section('title', 'Data Siswa')

@section('content')
<!-- Header Section -->
<div class="mb-5">
    <h2 class="text-2xl font-semibold text-gray-800 mb-1">Data Siswa</h2>
    <p class="text-sm text-gray-500">Kelola data siswa UKS</p>
</div>

<!-- Bar Filter & Aksi -->
<div class="mb-5">
    <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-4">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <!-- Search Bar -->
            <form method="GET" action="{{ route('siswa.index') }}" class="relative flex-1 min-w-[200px] sm:max-w-sm" id="searchForm">
                @if(request('per_page'))
                <input type="hidden" name="per_page" value="{{ request('per_page') }}">
                @endif
                @if(request('sort'))
                <input type="hidden" name="sort" value="{{ request('sort') }}">
                @endif
                @if(request('dir'))
                <input type="hidden" name="dir" value="{{ request('dir') }}">
                @endif
                <div class="relative">
                    <input type="text"
                           name="search"
                           id="search"
                           value="{{ $search ?? request('search') }}"
                           autocomplete="off"
                           placeholder="Cari nama atau NISN..."
                           class="w-full px-5 py-3 pl-5 pr-12 text-base border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-blue-400 transition-all duration-150 bg-white shadow-sm hover:shadow-md"
                           aria-label="Cari siswa">
                    <div class="absolute right-0 top-0 bottom-0 flex items-center pr-4 pointer-events-none">
                        <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                    @if(request('search'))
                    <button type="button"
                            onclick="document.getElementById('search').value=''; document.getElementById('searchForm').submit();"
                            class="absolute right-12 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-gray-600 transition-colors p-1 rounded-full hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-blue-400"
                            aria-label="Hapus pencarian">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                    @endif
                </div>
                <div id="search_results" class="absolute z-50 w-full top-full mt-2 bg-white border border-gray-200 rounded-xl shadow-2xl max-h-64 overflow-y-auto hidden opacity-0 transform translate-y-[-10px] transition-all duration-300 ease-out">
                    <!-- Results will be populated here -->
                </div>
            </form>

            <!-- Actions Group -->
            <div class="flex flex-wrap items-center gap-3">
                <!-- Tombol Sort Dropdown -->
                <div x-data="{open:false}" class="relative">
                    <button @click="open=!open"
                            type="button"
                            class="inline-flex items-center gap-2 px-3 py-2 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors focus:outline-none focus:ring-2 focus:ring-blue-400">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4" />
                        </svg>
                        <span>Sort</span>
                    </button>
                    <div x-cloak x-show="open" @click.outside="open=false" x-transition
                         class="absolute right-0 z-20 mt-2 w-48 rounded-lg bg-white shadow-lg ring-1 ring-black/5 p-1">
                        @php
                            $opts = [
                                ['key'=>'nama', 'label'=>'Nama'],
                                ['key'=>'nisn', 'label'=>'NISN'],
                                ['key'=>'tgl_lahir', 'label'=>'Tanggal Lahir'],
                                ['key'=>'jenis_kelamin', 'label'=>'Jenis Kelamin'],
                            ];
                            $toggleDir = ($dir ?? 'asc') === 'asc' ? 'desc' : 'asc';
                            $currentSort = $sort ?? 'nama';
                        @endphp
                        @foreach ($opts as $o)
                            <a href="{{ request()->fullUrlWithQuery(['sort'=>$o['key'], 'dir'=> ($currentSort === $o['key'] ? $toggleDir : 'asc')]) }}"
                               class="flex items-center justify-between px-3 py-2 rounded-md hover:bg-gray-50 transition-colors">
                                <span>{{ $o['label'] }}</span>
                                @if ($currentSort === $o['key'])
                                    @if(($dir ?? 'asc') === 'asc')
                                        <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7" />
                                        </svg>
                                    @else
                                        <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                        </svg>
                                    @endif
                                @endif
                            </a>
                        @endforeach
                    </div>
                </div>

                <!-- Dropdown Per Halaman -->
                <form method="GET" action="{{ route('siswa.index') }}" class="flex items-center gap-2">
                    @if($search ?? request('search'))
                    <input type="hidden" name="search" value="{{ $search ?? request('search') }}">
                    @endif
                    @if($sort ?? request('sort'))
                    <input type="hidden" name="sort" value="{{ $sort ?? request('sort') }}">
                    @endif
                    @if($dir ?? request('dir'))
                    <input type="hidden" name="dir" value="{{ $dir ?? request('dir') }}">
                    @endif
                    <label class="text-sm font-medium text-gray-700 whitespace-nowrap hidden sm:inline" for="per_page">
                        Tampilkan:
                    </label>
                    <select name="per_page"
                            id="per_page"
                            onchange="this.form.submit()"
                            class="px-3 py-2 text-sm border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-blue-400 transition-all duration-150 bg-white shadow-sm hover:shadow-md min-w-[120px] cursor-pointer">
                        <option value="10" {{ ($perPage ?? request('per_page', 10)) == 10 ? 'selected' : '' }}>10 per halaman</option>
                        <option value="20" {{ ($perPage ?? request('per_page')) == 20 ? 'selected' : '' }}>20 per halaman</option>
                        <option value="50" {{ ($perPage ?? request('per_page')) == 50 ? 'selected' : '' }}>50 per halaman</option>
                    </select>
                </form>

                <!-- Reset Filter -->
                @if(($search ?? request('search')) || ($perPage ?? request('per_page', 10)) != 10 || ($sort ?? request('sort')) != 'nama' || ($dir ?? request('dir')) != 'asc')
                <a href="{{ route('siswa.index') }}"
                   class="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium text-gray-700 bg-gray-50 hover:bg-gray-100 rounded-lg shadow-sm hover:shadow-md transition-all duration-150 focus:outline-none focus:ring-2 focus:ring-gray-400 focus:ring-offset-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                    <span>Reset</span>
                </a>
                @endif

                <!-- Tambah Siswa Button -->
                @can('manage students')
                <a href="{{ route('siswa.create') }}"
                   class="inline-flex items-center justify-center gap-2.5 px-4 py-2 text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 active:scale-[0.98] rounded-lg shadow-sm hover:shadow-md transition-all duration-150 focus:outline-none focus:ring-2 focus:ring-blue-400 focus:ring-offset-2 whitespace-nowrap">
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    <span class="text-center">Tambah Siswa</span>
                </a>
                @endcan
            </div>
        </div>
    </div>
</div>

<!-- Desktop Table View -->
<div class="mt-4 overflow-x-auto rounded-xl border border-gray-200 bg-white shadow-sm">
    <table class="min-w-full text-sm">
        <thead class="bg-gray-50 text-gray-700">
            @php
                function sort_link($key, $label, $currentSort, $currentDir) {
                    $next = ($currentSort === $key && $currentDir === 'asc') ? 'desc' : 'asc';
                    $url = request()->fullUrlWithQuery(['sort'=>$key, 'dir'=>$next]);
                    $icon = '';
                    if ($currentSort === $key) {
                        $icon = $currentDir === 'asc' ? '▲' : '▼';
                    }
                    return '<a href="'.$url.'" class="inline-flex items-center gap-1 hover:underline transition-colors">'.$label.' <span class="text-xs">'.$icon.'</span></a>';
                }
                $currentSort = $sort ?? 'nama';
                $currentDir = $dir ?? 'asc';
            @endphp
            <tr>
                <th class="px-4 py-3 text-left">{!! sort_link('nama','Nama', $currentSort, $currentDir) !!}</th>
                <th class="px-4 py-3 text-left">{!! sort_link('nisn','NISN', $currentSort, $currentDir) !!}</th>
                <th class="px-4 py-3 text-left">{!! sort_link('kelas','Kelas', $currentSort, $currentDir) !!}</th>
                <th class="px-4 py-3 text-left">{!! sort_link('tgl_lahir','Tanggal Lahir', $currentSort, $currentDir) !!}</th>
                <th class="px-4 py-3 text-left">{!! sort_link('jenis_kelamin','JK', $currentSort, $currentDir) !!}</th>
                <th class="px-4 py-3 text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($siswa ?? [] as $row)
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="px-4 py-3 font-medium text-gray-800">{{ $row->nama }}</td>
                    <td class="px-4 py-3 text-gray-700">{{ $row->nisn }}</td>
                    <td class="px-4 py-3 text-gray-700">{{ $row->kelas ?? '-' }}</td>
                    <td class="px-4 py-3 text-gray-700">{{ \Illuminate\Support\Carbon::parse($row->tanggal_lahir)->format('d/m/Y') }}</td>
                    <td class="px-4 py-3">
                        <span class="inline-flex items-center rounded-full px-2 py-0.5 text-xs font-medium {{ $row->jk === 'L' ? 'bg-blue-50 text-blue-700' : 'bg-pink-50 text-pink-700' }}">
                            {{ $row->jk }}
                        </span>
                    </td>
                    <td class="px-4 py-3 text-right">
                        <div class="flex items-center justify-end gap-2">
                            <a href="{{ route('siswa.show', $row) }}" class="px-2 py-1 rounded hover:bg-gray-100 text-blue-600 hover:text-blue-700 transition-colors">Lihat</a>
                            @can('manage students')
                            <a href="{{ route('siswa.edit', $row) }}" class="px-2 py-1 rounded hover:bg-gray-100 text-green-600 hover:text-green-700 transition-colors">Edit</a>
                            @endcan
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="px-4 py-6 text-center text-gray-500">Belum ada data siswa.</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Mobile Card View -->
<div class="md:hidden space-y-3 mt-4">
    @forelse($siswa ?? [] as $row)
    <div class="relative overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm hover:shadow-md hover:translate-y-[1px] transition-all duration-150">
        <!-- Accent Bar Left -->
        <div class="absolute left-0 top-0 h-full w-1 {{ $row->jk === 'L' ? 'bg-blue-500/70' : 'bg-pink-500/70' }}"></div>

        <div class="p-4 pl-5">
            <!-- Row 1: Avatar + Nama + Badge Gender -->
            <div class="flex items-start justify-between gap-3 mb-3">
                <div class="flex items-center gap-3 flex-1 min-w-0">
                    <div class="flex-shrink-0 h-10 w-10 bg-blue-100 text-blue-700 rounded-full flex items-center justify-center font-semibold text-sm shadow-sm">
                        {{ substr($row->nama, 0, 1) }}
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 truncate">{{ $row->nama }}</h3>
                </div>
                <span class="px-2 py-0.5 text-xs font-medium rounded-full flex-shrink-0 {{ $row->jk === 'L' ? 'bg-blue-50 text-blue-700' : 'bg-pink-50 text-pink-700' }}">
                    {{ $row->jk }}
                </span>
            </div>

            <!-- Row 2: NISN -->
            <div class="mb-2">
                <p class="text-sm text-gray-500">NISN: <span class="font-medium text-gray-700">{{ $row->nisn }}</span></p>
            </div>

            <!-- Row 3: Tanggal Lahir -->
            <div class="flex items-center gap-1 text-gray-500 text-sm mb-4">
                <svg class="w-4 h-4 text-gray-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
                <span>{{ \Illuminate\Support\Carbon::parse($row->tanggal_lahir)->format('d/m/Y') }}</span>
            </div>

            <!-- Footer: Actions -->
            <div class="flex items-center justify-between pt-3 border-t border-gray-100">
                <div class="flex items-center gap-2">
                    <a href="{{ route('siswa.show', $row) }}" class="px-2 py-1 rounded hover:bg-gray-100 text-blue-600 hover:text-blue-700 transition-colors">Lihat</a>
                    @can('manage students')
                    <a href="{{ route('siswa.edit', $row) }}" class="px-2 py-1 rounded hover:bg-gray-100 text-green-600 hover:text-green-700 transition-colors">Edit</a>
                    @endcan
                </div>
            </div>
        </div>
    </div>
    @empty
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-8 text-center">
        <svg class="w-20 h-20 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
        </svg>
        <p class="text-gray-500 text-base font-medium mb-1">Tidak ada data siswa</p>
        @if(request('search'))
        <p class="text-gray-500 text-sm mb-4">Belum ada siswa ditemukan. Coba tambah data baru atau ketik nama lain.</p>
        @else
        <p class="text-gray-500 text-sm mb-4">Mulai dengan menambahkan siswa pertama</p>
        @endif
        @can('manage students')
        <a href="{{ route('siswa.create') }}" class="inline-flex items-center px-4 py-2 bg-blue-500 hover:bg-blue-600 text-white text-sm font-semibold rounded-lg shadow-sm hover:shadow-md transform hover:scale-105 transition-all duration-200">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Tambah Siswa
        </a>
        @endcan
    </div>
    @endforelse
</div>

<!-- Pagination -->
@if(isset($siswa) && $siswa->hasPages())
<div class="mt-4">
    <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-3">
        <div class="flex justify-center">
            {{ $siswa->onEachSide(1)->links() }}
        </div>
    </div>
</div>
@endif

<script>
const siswaData = @json($allSiswas);
let searchTimeout = null;

function showResults() {
    const resultsDiv = document.getElementById('search_results');
    resultsDiv.classList.remove('hidden');
    // Trigger animation
    setTimeout(() => {
        resultsDiv.classList.remove('opacity-0', 'translate-y-[-10px]');
        resultsDiv.classList.add('opacity-100', 'translate-y-0');
    }, 10);
}

function hideResults() {
    const resultsDiv = document.getElementById('search_results');
    resultsDiv.classList.add('opacity-0', 'translate-y-[-10px]');
    setTimeout(() => {
        resultsDiv.classList.add('hidden');
    }, 300);
}

document.getElementById('search').addEventListener('input', function(e) {
    const query = e.target.value.trim();
    const resultsDiv = document.getElementById('search_results');

    // Clear previous timeout
    if (searchTimeout) {
        clearTimeout(searchTimeout);
    }

    // Hide results if query is too short
    if (query.length < 1) {
        hideResults();
        return;
    }

    // Debounce search
    searchTimeout = setTimeout(() => {
        const queryLower = query.toLowerCase();

        const filtered = siswaData.filter(siswa =>
            siswa.nama.toLowerCase().includes(queryLower) ||
            siswa.nisn.includes(query)
        ).slice(0, 8);

        if (filtered.length === 0) {
            resultsDiv.innerHTML = `
                <div class="p-6 text-center animate-fade-in">
                    <svg class="w-12 h-12 mx-auto mb-3 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <p class="text-gray-500 text-sm font-medium mb-1">Belum ada siswa ditemukan</p>
                    <p class="text-gray-500 text-xs">Coba tambah data baru atau ketik nama lain. <button onclick="document.getElementById('search').value=''; document.getElementById('searchForm').submit();" class="text-blue-600 hover:text-blue-700 underline focus:outline-none focus:ring-2 focus:ring-blue-400 rounded">Bersihkan filter</button></p>
                </div>
            `;
            showResults();
            return;
        }

        // Create HTML with staggered animation
        resultsDiv.innerHTML = filtered.map((siswa, index) => `
            <div class="search-result-item p-3 hover:bg-gradient-to-r hover:from-blue-50 hover:to-indigo-50 cursor-pointer border-b border-gray-100 last:border-b-0 transition-all duration-150 transform hover:scale-[1.02] hover:shadow-sm"
                 style="animation-delay: ${index * 30}ms"
                 onclick="selectSiswaSearch('${siswa.nama.replace(/'/g, "\\'")}', '${siswa.nisn}')">
                <div class="flex items-center justify-between">
                    <div class="flex-1 min-w-0">
                        <p class="font-medium text-gray-900 text-sm truncate">${siswa.nama}</p>
                        <p class="text-xs text-gray-500 mt-0.5">NISN: <span class="font-semibold text-gray-700">${siswa.nisn}</span></p>
                    </div>
                    <svg class="w-5 h-5 text-gray-400 ml-2 flex-shrink-0 opacity-0 group-hover:opacity-100 transition-opacity" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                </div>
            </div>
        `).join('');

        showResults();

        // Add staggered animation to items
        setTimeout(() => {
            const items = resultsDiv.querySelectorAll('.search-result-item');
            items.forEach((item, index) => {
                item.style.opacity = '0';
                item.style.transform = 'translateX(-10px)';
                setTimeout(() => {
                    item.style.transition = 'all 0.3s ease-out';
                    item.style.opacity = '1';
                    item.style.transform = 'translateX(0)';
                }, index * 30);
            });
        }, 10);
    }, 200);
});

function selectSiswaSearch(nama, nisn) {
    const searchInput = document.getElementById('search');
    searchInput.value = nama;
    hideResults();
    // Auto submit after selection
    setTimeout(() => {
        document.getElementById('searchForm').submit();
    }, 200);
}

// Close results when clicking outside
document.addEventListener('click', function(e) {
    const searchDiv = document.getElementById('search').closest('.relative');
    if (searchDiv && !searchDiv.contains(e.target)) {
        hideResults();
    }
});

// Submit form on Enter key
document.getElementById('search').addEventListener('keydown', function(e) {
    if (e.key === 'Enter') {
        e.preventDefault();
        hideResults();
        document.getElementById('searchForm').submit();
    }
});

// Add focus effect
document.getElementById('search').addEventListener('focus', function() {
    if (this.value.trim().length > 0) {
        const resultsDiv = document.getElementById('search_results');
        if (!resultsDiv.classList.contains('hidden')) {
            showResults();
        }
    }
});
</script>

<style>
@keyframes fade-in {
    from {
        opacity: 0;
        transform: translateY(-10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.animate-fade-in {
    animation: fade-in 0.3s ease-out;
}

.search-result-item:hover svg {
    opacity: 1 !important;
    transform: translateX(2px);
    transition: all 0.2s ease;
}
</style>
@endsection
