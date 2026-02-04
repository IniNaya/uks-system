<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sistem UKS')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body x-data="{ openSidebar: false }" 
      :class="openSidebar ? 'overflow-hidden md:overflow-auto' : ''" 
      @keydown.escape.window="openSidebar = false"
      class="bg-gradient-to-br from-blue-50 via-white to-indigo-50 min-h-screen">
    <!-- Top Navbar - Kompak -->
    <header class="bg-gradient-to-r from-blue-600 to-indigo-600 text-white shadow-sm sticky top-0 z-40">
        <div class="mx-auto max-w-6xl px-4 py-3 flex items-center gap-3">
            <button class="inline-flex items-center justify-center rounded-lg p-2 focus:outline-none focus:ring-2 focus:ring-white/60 hover:bg-white/20 transition-colors"
                    @click="openSidebar = !openSidebar"
                    aria-label="Toggle sidebar" 
                    aria-controls="app-sidebar" 
                    :aria-expanded="openSidebar.toString()">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>
            <a href="{{ auth()->check() ? route('siswa.index') : route('login') }}" class="flex items-center gap-2.5 text-lg font-semibold hover:text-blue-100 transition-colors focus:outline-none focus:ring-2 focus:ring-white/50 rounded-lg px-2 py-1">
                <div class="bg-white/20 p-1.5 rounded-lg">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                    </svg>
                </div>
                <span class="hidden sm:inline">Sistem UKS</span>
                <span class="sm:hidden">UKS</span>
            </a>
            
            @auth
            <div class="ml-auto flex items-center gap-2">
                <div x-data="{ open: false }" class="relative">
                    <button @click="open = !open" 
                            class="rounded-full bg-white/10 px-3 py-1.5 text-sm font-medium focus:outline-none focus:ring-2 focus:ring-white/60 hover:bg-white/20 transition-colors"
                            aria-label="User menu"
                            aria-expanded="false">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </button>
                    <div x-show="open" 
                         x-transition
                         @click.outside="open = false"
                         class="absolute right-0 mt-2 w-48 rounded-lg bg-white text-gray-700 shadow-lg ring-1 ring-black/5 z-50">
                        <div class="py-1">
                            <a href="{{ route('profile.edit') }}" 
                               class="block px-4 py-2 text-sm hover:bg-gray-50 transition-colors">
                                Profil
                            </a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" 
                                        class="w-full text-left px-4 py-2 text-sm hover:bg-gray-50 transition-colors">
                                    Logout
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            @endauth
        </div>
    </header>

    <!-- Flash Messages dengan Animasi -->
    @if(session('success'))
        <div class="container mx-auto px-4 mt-4 animate-slide-down">
            <div class="bg-green-50 border-l-4 border-green-500 text-green-700 p-4 rounded-lg shadow-lg flex items-center space-x-3">
                <svg class="w-6 h-6 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                </svg>
                <span class="font-medium">{{ session('success') }}</span>
            </div>
        </div>
    @endif

    @if(session('error'))
        <div class="container mx-auto px-4 mt-4 animate-slide-down">
            <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-4 rounded-lg shadow-lg flex items-center space-x-3">
                <svg class="w-6 h-6 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                </svg>
                <span class="font-medium">{{ session('error') }}</span>
            </div>
        </div>
    @endif

    <!-- Main Layout with Sidebar -->
    <div class="relative md:grid md:grid-cols-[16rem_1fr]">
        <!-- Overlay (mobile only) -->
        <div x-show="openSidebar" 
             x-transition:enter="transition-opacity duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition-opacity duration-300"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="fixed inset-0 bg-black/30 md:hidden z-40" 
             @click="openSidebar = false" 
             aria-hidden="true"></div>

        <!-- Sidebar -->
        <aside id="app-sidebar"
               class="fixed md:sticky top-[56px] left-0 h-[calc(100vh-56px)] z-50 w-64 bg-white border-r border-gray-200 shadow-lg md:shadow-none
                      transform transition-transform duration-300 ease-in-out"
               :class="openSidebar ? 'translate-x-0' : '-translate-x-full md:translate-x-0'"
               aria-label="Sidebar navigasi">
            <div class="h-full flex flex-col px-5 py-4 gap-2 overflow-y-auto">
                <!-- Header untuk mobile -->
                <div class="flex items-center justify-between md:hidden mb-2 pb-2 border-b border-gray-200">
                    <span class="text-sm font-medium text-gray-700">Menu</span>
                    <button @click="openSidebar = false" 
                            class="rounded-lg p-2 focus:outline-none focus:ring-2 focus:ring-blue-400 hover:bg-gray-100 transition-colors" 
                            aria-label="Tutup sidebar">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <!-- Navigation Items -->
                <nav class="space-y-2">
                    @php
                        $currentRoute = request()->route()->getName();
                    @endphp
                    
                    <a href="{{ route('dashboard') }}"
                       @click="if (window.innerWidth < 768) { openSidebar = false; }"
                       class="flex items-center gap-3 px-4 py-2.5 rounded-lg transition-all duration-150 focus:outline-none focus:ring-2 focus:ring-blue-400 focus:ring-offset-2 {{ request()->routeIs('dashboard') ? 'bg-blue-50 text-blue-600 font-medium border-l-4 border-blue-600' : 'text-gray-700 hover:bg-gray-50' }}"
                       aria-current="{{ request()->routeIs('dashboard') ? 'page' : 'false' }}">
                        <svg class="w-5 h-5 flex-shrink-0" fill="{{ request()->routeIs('dashboard') ? 'currentColor' : 'none' }}" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                        </svg>
                        <span>Dashboard</span>
                    </a>
                    
                    @can('view students')
                    <a href="{{ route('siswa.index') }}"
                       @click="if (window.innerWidth < 768) { openSidebar = false; }"
                       class="flex items-center gap-3 px-4 py-2.5 rounded-lg transition-all duration-150 focus:outline-none focus:ring-2 focus:ring-blue-400 focus:ring-offset-2 {{ request()->routeIs('siswa.*') ? 'bg-blue-50 text-blue-600 font-medium border-l-4 border-blue-600' : 'text-gray-700 hover:bg-gray-50' }}"
                       aria-current="{{ request()->routeIs('siswa.*') ? 'page' : 'false' }}">
                        <svg class="w-5 h-5 flex-shrink-0" fill="{{ request()->routeIs('siswa.*') ? 'currentColor' : 'none' }}" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                        <span>Siswa</span>
                    </a>
                    @endcan
                    
                    @can('view visits')
                    <a href="{{ route('kunjungan.index') }}"
                       @click="if (window.innerWidth < 768) { openSidebar = false; }"
                       class="flex items-center gap-3 px-4 py-2.5 rounded-lg transition-all duration-150 focus:outline-none focus:ring-2 focus:ring-blue-400 focus:ring-offset-2 {{ request()->routeIs('kunjungan.*') ? 'bg-blue-50 text-blue-600 font-medium border-l-4 border-blue-600' : 'text-gray-700 hover:bg-gray-50' }}"
                       aria-current="{{ request()->routeIs('kunjungan.*') ? 'page' : 'false' }}">
                        <svg class="w-5 h-5 flex-shrink-0" fill="{{ request()->routeIs('kunjungan.*') ? 'currentColor' : 'none' }}" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                        </svg>
                        <span>Kunjungan</span>
                    </a>
                    @endcan
                    
                    @can('view rules')
                    <a href="{{ route('aturan.index') }}"
                       @click="if (window.innerWidth < 768) { openSidebar = false; }"
                       class="flex items-center gap-3 px-4 py-2.5 rounded-lg transition-all duration-150 focus:outline-none focus:ring-2 focus:ring-blue-400 focus:ring-offset-2 {{ request()->routeIs('aturan.*') ? 'bg-blue-50 text-blue-600 font-medium border-l-4 border-blue-600' : 'text-gray-700 hover:bg-gray-50' }}"
                       aria-current="{{ request()->routeIs('aturan.*') ? 'page' : 'false' }}">
                        <svg class="w-5 h-5 flex-shrink-0" fill="{{ request()->routeIs('aturan.*') ? 'currentColor' : 'none' }}" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        <span>Aturan</span>
                    </a>
                    @endcan

                    @can('view medicines')
                    <a href="{{ route('obat.index') }}"
                       @click="if (window.innerWidth < 768) { openSidebar = false; }"
                       class="flex items-center gap-3 px-4 py-2.5 rounded-lg transition-all duration-150 focus:outline-none focus:ring-2 focus:ring-blue-400 focus:ring-offset-2 {{ request()->routeIs('obat.*') ? 'bg-blue-50 text-blue-600 font-medium border-l-4 border-blue-600' : 'text-gray-700 hover:bg-gray-50' }}"
                       aria-current="{{ request()->routeIs('obat.*') ? 'page' : 'false' }}">
                        <svg class="w-5 h-5 flex-shrink-0" fill="{{ request()->routeIs('obat.*') ? 'currentColor' : 'none' }}" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                        </svg>
                        <span>Obat</span>
                    </a>
                    @endcan

                    @can('view medicines')
                    <a href="{{ route('stok.index') }}"
                       @click="if (window.innerWidth < 768) { openSidebar = false; }"
                       class="flex items-center gap-3 px-4 py-2.5 rounded-lg transition-all duration-150 focus:outline-none focus:ring-2 focus:ring-blue-400 focus:ring-offset-2 {{ request()->routeIs('stok.*') ? 'bg-blue-50 text-blue-600 font-medium border-l-4 border-blue-600' : 'text-gray-700 hover:bg-gray-50' }}"
                       aria-current="{{ request()->routeIs('stok.*') ? 'page' : 'false' }}">
                        <svg class="w-5 h-5 flex-shrink-0" fill="{{ request()->routeIs('stok.*') ? 'currentColor' : 'none' }}" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                        </svg>
                        <span>Stok</span>
                    </a>
                    @endcan

                    @role('admin')
                    <div class="mt-4 pt-4 border-t border-gray-200">
                        <div class="px-4 mb-2">
                            <span class="text-xs uppercase tracking-wide text-gray-400 font-semibold">Admin</span>
                        </div>
                        @can('view users')
                        <a href="{{ route('users.index') }}"
                           @click="if (window.innerWidth < 768) { openSidebar = false; }"
                           class="flex items-center gap-3 px-4 py-2.5 rounded-lg transition-all duration-150 focus:outline-none focus:ring-2 focus:ring-blue-400 focus:ring-offset-2 {{ request()->routeIs('users.*') ? 'bg-blue-50 text-blue-600 font-medium border-l-4 border-blue-600' : 'text-gray-700 hover:bg-gray-50' }}"
                           aria-current="{{ request()->routeIs('users.*') ? 'page' : 'false' }}">
                            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                            </svg>
                            <span>Pengguna</span>
                        </a>
                        @endcan
                        @can('view roles')
                        <a href="{{ route('roles.index') }}"
                           @click="if (window.innerWidth < 768) { openSidebar = false; }"
                           class="flex items-center gap-3 px-4 py-2.5 rounded-lg transition-all duration-150 focus:outline-none focus:ring-2 focus:ring-blue-400 focus:ring-offset-2 {{ request()->routeIs('roles.*') ? 'bg-blue-50 text-blue-600 font-medium border-l-4 border-blue-600' : 'text-gray-700 hover:bg-gray-50' }}"
                           aria-current="{{ request()->routeIs('roles.*') ? 'page' : 'false' }}">
                            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z" />
                            </svg>
                            <span>Role & Izin</span>
                        </a>
                        @endcan
                    </div>
                    @endrole
                </nav>
            </div>
        </aside>

        <!-- Main Content Area -->
        <main class="min-h-[calc(100vh-56px)] md:col-start-2">
            <div class="mx-auto max-w-6xl px-4 sm:px-6 py-6">
                @yield('content')
            </div>
        </main>
    </div>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white mt-12 py-6">
        <div class="container mx-auto px-4 text-center">
            <p class="text-gray-400">© 2025 Sistem UKS - Unit Kesehatan Sekolah Terintegrasi</p>
        </div>
    </footer>

    <style>
        @keyframes slide-down {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        .animate-slide-down {
            animation: slide-down 0.3s ease-out;
        }
        /* Hide scrollbar but keep functionality */
        .overflow-y-auto::-webkit-scrollbar {
            display: none;
        }
        .overflow-y-auto {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
        /* Hide horizontal scrollbar */
        body {
            overflow-x: hidden;
        }
        html {
            overflow-x: hidden;
        }
    </style>
    
    <!-- Alpine.js -->
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
</body>
</html>
