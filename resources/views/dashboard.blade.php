<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UKS System Dashboard</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    {{-- Library untuk animasi --}}
    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />

    {{-- Library untuk ikon --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    {{-- CSS Kustom --}}
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
</head>
<body>
    <div class="container">
        <aside class="sidebar">
            <div class="sidebar-header">
                <i class="fa-solid fa-heart-pulse"></i>
                <h2>UKS System</h2>
            </div>
            <ul class="sidebar-menu">
                {{-- Ganti href dengan route yang sesuai --}}
                <li class="active"><a href="#"><i class="fa-solid fa-tachometer-alt"></i> <span>Dashboard</span></a></li>
                <li><a href="#"><i class="fa-solid fa-user-graduate"></i> <span>Data Siswa</span></a></li>
                <li><a href="#"><i class="fa-solid fa-notes-medical"></i> <span>Kunjungan</span></a></li>
                <li><a href="#"><i class="fa-solid fa-pills"></i> <span>Data Obat</span></a></li>
                <li><a href="#"><i class="fa-solid fa-boxes-stacked"></i> <span>Stok Obat</span></a></li>
                <li><a href="#"><i class="fa-solid fa-file-medical"></i> <span>Diagnosa</span></a></li>
                <li><a href="#"><i class="fa-solid fa-cogs"></i> <span>Pengaturan</span></a></li>
            </ul>
            <div class="sidebar-footer">
                <a href="#">
                    <i class="fa-solid fa-right-from-bracket"></i>
                    <span>Logout</span>
                </a>
            </div>
        </aside>

        <main class="main-content">
            <header class="main-header">
                <h3>Dashboard Overview</h3>
                <div class="user-profile">
                    <span>Halo, Admin</span>
                    <img src="https://i.pravatar.cc/40" alt="User Avatar">
                </div>
            </header>

            @yield('content')

        </main>
    </div>

    {{-- Library untuk Grafik --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    {{-- Library untuk Animasi --}}
    <script src="https://unpkg.com/aos@next/dist/aos.js"></script>
    <script>
      AOS.init({
        duration: 800,
        once: true,
      });
    </script>

    {{-- Section untuk script kustom dari halaman anak --}}
    @stack('scripts')
</body>
</html>


