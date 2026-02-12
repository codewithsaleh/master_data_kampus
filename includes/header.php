<?php if (!defined('BASE_URL')) die('Akses langsung tidak diizinkan!'); ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Akademik - Master Data</title>
   <link rel="stylesheet" href="<?= BASE_URL ?>public/css/style.css">
</head>
<body class="bg-gray-900 text-gray-100 font-sans antialiased flex h-screen overflow-hidden">

    <!-- Sidebar -->
    <aside class="w-64 bg-gray-950 border-r border-gray-800 flex flex-col transition-all duration-300">
        <!-- Logo / Brand -->
        <div class="h-16 flex items-center px-6 border-b border-gray-800">
            <div class="text-xl font-bold bg-linear-to-r from-blue-500 to-indigo-500 bg-clip-text text-transparent">
                Sistem Kampus
            </div>
        </div>

        <!-- Navigation -->
        <nav class="flex-1 overflow-y-auto py-4 space-y-1">
            
            <!-- Utama -->
            <div class="menu-item relative">
                <button onclick="toggleMenu('menu-utama')" class="w-full flex items-center justify-between px-6 py-3 text-gray-400 hover:text-white hover:bg-gray-800 transition-colors group focus:outline-none">
                    <div class="flex items-center">
                        <span class="text-xs font-semibold uppercase tracking-wider">Utama</span>
                    </div>
                    <svg id="arrow-menu-utama" class="w-4 h-4 transform transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                </button>
                <div id="menu-utama" class="hidden bg-gray-900/50">
                    <a href="<?= BASE_URL ?>index.php" class="flex items-center px-8 py-2 text-sm text-gray-400 hover:text-blue-400 transition-colors border-l-2 border-transparent hover:border-blue-500">
                        <svg class="w-4 h-4 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                        Dashboard
                    </a>
                </div>
            </div>

            <!-- Master Data -->
            <div class="menu-item relative">
                <button onclick="toggleMenu('menu-master')" class="w-full flex items-center justify-between px-6 py-3 text-gray-400 hover:text-white hover:bg-gray-800 transition-colors group focus:outline-none">
                    <div class="flex items-center">
                        <span class="text-xs font-semibold uppercase tracking-wider">Master Data</span>
                    </div>
                    <svg id="arrow-menu-master" class="w-4 h-4 transform transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                </button>
                <div id="menu-master" class="hidden bg-gray-900/50">
                    <a href="<?= BASE_URL ?>modules/mahasiswa/mahasiswa.php" class="flex items-center px-8 py-2 text-sm text-gray-400 hover:text-blue-400 transition-colors border-l-2 border-transparent hover:border-blue-500">
                        <svg class="w-4 h-4 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                        Data Mahasiswa
                    </a>
                    <a href="<?= BASE_URL ?>modules/dosen/index.php" class="flex items-center px-8 py-2 text-sm text-gray-400 hover:text-blue-400 transition-colors border-l-2 border-transparent hover:border-blue-500">
                        <svg class="w-4 h-4 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                        Data Dosen
                    </a>
                    <a href="<?= BASE_URL ?>modules/staf/index.php" class="flex items-center px-8 py-2 text-sm text-gray-400 hover:text-blue-400 transition-colors border-l-2 border-transparent hover:border-blue-500">
                        <svg class="w-4 h-4 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                        Data Staf
                    </a>
                    <!-- Data Akademik Submenu -->
                    <div class="relative">
                        <button onclick="toggleMenu('menu-akademik-sub')" class="w-full flex items-center justify-between px-8 py-2 text-sm text-gray-400 hover:text-blue-400 transition-colors border-l-2 border-transparent hover:border-blue-500 group focus:outline-none">
                            <div class="flex items-center">
                                <svg class="w-4 h-4 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                                Data Akademik
                            </div>
                            <svg id="arrow-menu-akademik-sub" class="w-3 h-3 transform transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </button>
                        <div id="menu-akademik-sub" class="hidden bg-gray-900/30">
                            <a href="<?= BASE_URL ?>modules/akademik/fakultas.php" class="flex items-center px-12 py-2 text-sm text-gray-400 hover:text-blue-400 transition-colors border-l-2 border-transparent hover:border-blue-500">
                                <span class="w-1.5 h-1.5 bg-gray-600 rounded-full mr-3"></span>
                                Fakultas
                            </a>
                            <a href="<?= BASE_URL ?>modules/akademik/prodi.php" class="flex items-center px-12 py-2 text-sm text-gray-400 hover:text-blue-400 transition-colors border-l-2 border-transparent hover:border-blue-500">
                                <span class="w-1.5 h-1.5 bg-gray-600 rounded-full mr-3"></span>
                                Program Studi
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Akademik -->
            <div class="menu-item relative">
                <button onclick="toggleMenu('menu-akademik')" class="w-full flex items-center justify-between px-6 py-3 text-gray-400 hover:text-white hover:bg-gray-800 transition-colors group focus:outline-none">
                    <div class="flex items-center">
                        <span class="text-xs font-semibold uppercase tracking-wider">Akademik</span>
                    </div>
                    <svg id="arrow-menu-akademik" class="w-4 h-4 transform transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                </button>
                <div id="menu-akademik" class="hidden bg-gray-900/50">
                    <a href="#" class="flex items-center px-8 py-2 text-sm text-gray-400 hover:text-blue-400 transition-colors border-l-2 border-transparent hover:border-blue-500">
                        <svg class="w-4 h-4 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                        Jadwal Kuliah
                    </a>
                    <a href="#" class="flex items-center px-8 py-2 text-sm text-gray-400 hover:text-blue-400 transition-colors border-l-2 border-transparent hover:border-blue-500">
                        <svg class="w-4 h-4 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                        Nilai Mahasiswa
                    </a>
                </div>
            </div>

            <!-- Keuangan -->
            <div class="menu-item relative">
                <button onclick="toggleMenu('menu-keuangan')" class="w-full flex items-center justify-between px-6 py-3 text-gray-400 hover:text-white hover:bg-gray-800 transition-colors group focus:outline-none">
                    <div class="flex items-center">
                        <span class="text-xs font-semibold uppercase tracking-wider">Keuangan</span>
                    </div>
                    <svg id="arrow-menu-keuangan" class="w-4 h-4 transform transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                </button>
                <div id="menu-keuangan" class="hidden bg-gray-900/50">
                    <a href="#" class="flex items-center px-8 py-2 text-sm text-gray-400 hover:text-blue-400 transition-colors border-l-2 border-transparent hover:border-blue-500">
                        <svg class="w-4 h-4 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        Pembayaran SPP
                    </a>
                    <a href="#" class="flex items-center px-8 py-2 text-sm text-gray-400 hover:text-blue-400 transition-colors border-l-2 border-transparent hover:border-blue-500">
                        <svg class="w-4 h-4 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 36v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                        Laporan Keuangan
                    </a>
                </div>
            </div>

            <!-- Pendaftaran -->
            <div class="menu-item relative">
                <button onclick="toggleMenu('menu-pendaftaran')" class="w-full flex items-center justify-between px-6 py-3 text-gray-400 hover:text-white hover:bg-gray-800 transition-colors group focus:outline-none">
                    <div class="flex items-center">
                        <span class="text-xs font-semibold uppercase tracking-wider">Pendaftaran</span>
                    </div>
                    <svg id="arrow-menu-pendaftaran" class="w-4 h-4 transform transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                </button>
                <div id="menu-pendaftaran" class="hidden bg-gray-900/50">
                    <a href="#" class="flex items-center px-8 py-2 text-sm text-gray-400 hover:text-blue-400 transition-colors border-l-2 border-transparent hover:border-blue-500">
                        <svg class="w-4 h-4 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path></svg>
                        Mahasiswa Baru
                    </a>
                    <a href="#" class="flex items-center px-8 py-2 text-sm text-gray-400 hover:text-blue-400 transition-colors border-l-2 border-transparent hover:border-blue-500">
                        <svg class="w-4 h-4 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                        Seleksi Masuk
                    </a>
                </div>
            </div>

            <!-- Sistem -->
            <div class="menu-item relative">
                <button onclick="toggleMenu('menu-sistem')" class="w-full flex items-center justify-between px-6 py-3 text-gray-400 hover:text-white hover:bg-gray-800 transition-colors group focus:outline-none">
                    <div class="flex items-center">
                        <span class="text-xs font-semibold uppercase tracking-wider">Sistem</span>
                    </div>
                    <svg id="arrow-menu-sistem" class="w-4 h-4 transform transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                </button>
                <div id="menu-sistem" class="hidden bg-gray-900/50">
                    <a href="#" class="flex items-center px-8 py-2 text-sm text-gray-400 hover:text-blue-400 transition-colors border-l-2 border-transparent hover:border-blue-500">
                        <svg class="w-4 h-4 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                        Pengaturan
                    </a>
                    <a href="#" class="flex items-center px-8 py-2 text-sm text-gray-400 hover:text-blue-400 transition-colors border-l-2 border-transparent hover:border-blue-500">
                        <svg class="w-4 h-4 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                        Manajemen User
                    </a>
                </div>
            </div>
        </nav>

        <!-- User Profile (Bottom Sidebar) -->
        <div class="border-t border-gray-800 p-4">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-full bg-linear-to-tr from-blue-500 to-purple-600 flex items-center justify-center text-white font-bold shadow-lg">
                    A
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-medium text-white truncate">Administrator</p>
                    <p class="text-xs text-gray-500 truncate">admin@kampus.ac.id</p>
                </div>
                <a href="#" class="text-gray-400 hover:text-red-400 transition-colors" title="Keluar">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                    </svg>
                </a>
            </div>
        </div>
    </aside>

    <!-- Main Content Wrapper -->
    <div class="flex-1 flex flex-col min-w-0 overflow-hidden bg-gray-900">
        
        <!-- Top Header (Mobile trigger & Breadcrumbs could go here) -->
        <header class="h-16 flex items-center justify-between px-8 border-b border-gray-800 bg-gray-900/50 backdrop-blur-sm z-10">
            <div class="flex items-center">
                <h2 class="text-xl font-semibold text-white tracking-tight">Administrator</h2>
            </div>
            <div class="flex items-center gap-4">
                <span class="text-sm text-gray-400 bg-gray-800 px-3 py-1 rounded-full border border-gray-700">
                    <?= date('l, d F Y') ?>
                </span>
            </div>
        </header>

        <!-- Main Content Area -->
        <main class="flex-1 overflow-y-auto p-8 scrollbar-thin scrollbar-thumb-gray-700 scrollbar-track-transparent">