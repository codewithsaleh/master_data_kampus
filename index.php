<?php 
require_once 'config/database.php';
require_once 'config/config.php';
include 'includes/header.php'; 

// Query sederhana untuk statistik (nanti kita isi)
// $countMhs = $pdo->query("SELECT COUNT(*) FROM mahasiswa")->fetchColumn();
?>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    <div class="bg-gray-800 p-6 rounded-xl shadow-lg border border-gray-700 hover:border-blue-500/50 transition-colors">
        <div class="flex items-center justify-between mb-4">
            <p class="text-sm font-medium text-gray-400 uppercase tracking-wider">Total Mahasiswa</p>
            <div class="p-2 bg-blue-500/10 rounded-lg text-blue-400">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
            </div>
        </div>
        <p class="text-3xl font-bold text-white">1,240</p>
        <p class="text-sm text-green-400 mt-2 flex items-center">
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
            +2.5% bulan ini
        </p>
    </div>
    
    <div class="bg-gray-800 p-6 rounded-xl shadow-lg border border-gray-700 hover:border-purple-500/50 transition-colors">
        <div class="flex items-center justify-between mb-4">
            <p class="text-sm font-medium text-gray-400 uppercase tracking-wider">Dosen Aktif</p>
            <div class="p-2 bg-purple-500/10 rounded-lg text-purple-400">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
            </div>
        </div>
        <p class="text-3xl font-bold text-white">85</p>
        <p class="text-sm text-gray-500 mt-2">Tetap stabil</p>
    </div>

    <div class="bg-gray-800 p-6 rounded-xl shadow-lg border border-gray-700 hover:border-emerald-500/50 transition-colors">
        <div class="flex items-center justify-between mb-4">
            <p class="text-sm font-medium text-gray-400 uppercase tracking-wider">Staf Administrasi</p>
            <div class="p-2 bg-emerald-500/10 rounded-lg text-emerald-400">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
            </div>
        </div>
        <p class="text-3xl font-bold text-white">12</p>
        <p class="text-sm text-gray-500 mt-2">Tetap stabil</p>
    </div>
</div>

<div class="mt-8 bg-gray-800 p-8 rounded-xl shadow-lg border border-gray-700">
    <h3 class="text-lg font-bold mb-4 text-white">Selamat Datang di Sistem Akademik</h3>
    <p class="text-gray-400">Silakan gunakan menu di sidebar sebelah kiri untuk mengelola data master kampus Anda. Sistem ini memungkinkan Anda untuk melakukan operasi CRUD pada data Mahasiswa, Dosen, dan Staf.</p>
</div>

<?php include 'includes/footer.php'; ?>