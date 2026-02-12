<?php
require_once '../../config/config.php';
require_once '../../config/database.php';
require_once '../../application/handles/mahasiswa_action.php';


include '../../includes/header.php';
?>

<div class="flex flex-col gap-6 relative">
    <!-- Alert Message -->
    <?php if (!empty($message)): ?>
        <div class="p-4 mb-4 text-sm rounded-lg <?= $messageType === 'success' ? 'text-green-800 bg-green-50 dark:bg-gray-800 dark:text-green-400' : 'text-red-800 bg-red-50 dark:bg-gray-800 dark:text-red-400' ?>" role="alert">
            <span class="font-medium"><?= $messageType === 'success' ? 'Berhasil!' : 'Gagal!' ?></span> <?= $message ?>
        </div>
    <?php endif; ?>

    <!-- Page Header & Breadcrumbs -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h2 class="text-2xl font-bold text-white">Data Mahasiswa</h2>
            <nav class="flex" aria-label="Breadcrumb">
                <ol class="inline-flex items-center space-x-1 md:space-x-3">
                    <li class="inline-flex items-center">
                        <a href="<?= BASE_URL ?>index.php" class="inline-flex items-center text-sm font-medium text-gray-400 hover:text-white">
                            <svg class="w-3 h-3 mr-2.5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
                                <path d="m19.707 9.293-2-2-7-7a1 1 0 0 0-1.414 0l-7 7-2 2a1 1 0 0 0 1.414 1.414L2 10.414V18a2 2 0 0 0 2 2h3a1 1 0 0 0 1-1v-4a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v4a1 1 0 0 0 1 1h3a2 2 0 0 0 2-2v-7.586l.293.293a1 1 0 0 0 1.414-1.414Z"/>
                            </svg>
                            Home
                        </a>
                    </li>
                    <li>
                        <div class="flex items-center">
                            <svg class="w-3 h-3 text-gray-400 mx-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 6 10">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 9 4-4-4-4"/>
                            </svg>
                            <span class="ml-1 text-sm font-medium text-gray-400 md:ml-2">Master Data</span>
                        </div>
                    </li>
                    <li aria-current="page">
                        <div class="flex items-center">
                            <svg class="w-3 h-3 text-gray-400 mx-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 6 10">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 9 4-4-4-4"/>
                            </svg>
                            <span class="ml-1 text-sm font-medium text-gray-100 md:ml-2">Data Mahasiswa</span>
                        </div>
                    </li>
                </ol>
            </nav>
        </div>
        <div class="flex items-center gap-2">
            <button onclick="openCreateModal()" class="flex items-center justify-center px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700 transition-colors shadow-lg">
                <svg class="w-3.5 h-3.5 mr-2" fill="none" viewBox="0 0 18 18">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 1v16M1 9h16"/>
                </svg>
                Tambah Mahasiswa
            </button>
        </div>
    </div>

    <!-- Toolbar: Sort & Search -->
    <div class="flex flex-col md:flex-row justify-between items-center bg-gray-800 p-4 rounded-lg border border-gray-700 gap-4">
        <div class="flex items-center gap-2 w-full md:w-auto">
            <label for="sort_by" class="text-sm font-medium text-gray-300 whitespace-nowrap">Sort by:</label>
            <select id="sort_by" onchange="filterMahasiswa()" class="bg-gray-700 border border-gray-600 text-gray-300 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full md:w-48 p-2">
                <option value="id_desc">Default (Terbaru)</option>
                <option value="nim_asc">NIM (A-Z)</option>
                <option value="nim_desc">NIM (Z-A)</option>
                <option value="nama_asc">Nama (A-Z)</option>
                <option value="nama_desc">Nama (Z-A)</option>
                <option value="angkatan_asc">Angkatan (Terlama)</option>
                <option value="angkatan_desc">Angkatan (Terbaru)</option>
            </select>
        </div>
        <div class="w-full md:w-1/3">
            <label for="search" class="mb-2 text-sm font-medium text-gray-900 sr-only dark:text-white">Search</label>
            <div class="relative">
                <div class="absolute inset-y-0 start-0 flex items-center ps-3 pointer-events-none">
                    <svg class="w-4 h-4 text-gray-500 dark:text-gray-400" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m19 19-4-4m0-7A7 7 0 1 1 1 8a7 7 0 0 1 14 0Z"/>
                    </svg>
                </div>
                <input type="search" id="search" class="block w-full p-2.5 ps-10 text-sm text-gray-900 border border-gray-600 rounded-lg bg-gray-700 focus:ring-blue-500 focus:border-blue-500 dark:placeholder-gray-400 dark:text-white" placeholder="Cari Nama atau NIM..." oninput="filterMahasiswa()">
            </div>
        </div>
    </div>

    <!-- Data Table -->
    <div class="relative overflow-x-auto shadow-md sm:rounded-xl border border-gray-700">
        <table class="w-full text-sm text-left rtl:text-right text-gray-400">
            <thead class="text-xs text-gray-300 uppercase bg-gray-700/50">
                <tr>
                    <th scope="col" class="px-6 py-3 w-12 text-center">No</th>
                    <th scope="col" class="px-6 py-3">NIM</th>
                    <th scope="col" class="px-6 py-3">Nama Lengkap</th>
                    <th scope="col" class="px-6 py-3">Program Studi</th>
                    <th scope="col" class="px-6 py-3 text-center">Angkatan</th>
                    <th scope="col" class="px-6 py-3 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody id="mahasiswaTableBody">
                <?php if (empty($mahasiswa_data)): ?>
                    <tr class="bg-gray-800 border-b border-gray-700">
                        <td colspan="6" class="px-6 py-12 text-center text-gray-500">
                            <div class="flex flex-col items-center justify-center">
                                <svg class="w-16 h-16 mb-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                                </svg>
                                <p class="text-lg font-medium">Belum ada data mahasiswa</p>
                                <p class="text-sm mt-1">Silakan tambahkan mahasiswa baru.</p>
                            </div>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php $no = 1; foreach ($mahasiswa_data as $row): ?>
                    <tr class="bg-gray-800 border-b border-gray-700 hover:bg-gray-700/50 transition-colors">
                        <td class="px-6 py-4 text-center"><?= $no++ ?></td>
                        <td class="px-6 py-4 font-mono text-blue-400"><?= htmlspecialchars($row['nim']) ?></td>
                        <td class="px-6 py-4 font-medium text-white"><?= htmlspecialchars($row['nama_lengkap']) ?></td>
                        <td class="px-6 py-4"><?= htmlspecialchars($row['nama_prodi']) ?></td>
                        <td class="px-6 py-4 text-center">
                            <span class="bg-gray-700 text-gray-300 text-xs font-medium px-2.5 py-0.5 rounded border border-gray-600"><?= htmlspecialchars($row['angkatan']) ?></span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center justify-center gap-2">
                                <button onclick="openEditModal('<?= $row['id'] ?>', '<?= htmlspecialchars($row['nim']) ?>', '<?= htmlspecialchars($row['nama_lengkap']) ?>', '<?= htmlspecialchars($row['prodi']) ?>', '<?= htmlspecialchars($row['angkatan']) ?>', '<?= htmlspecialchars($row['fakultas']) ?>')" class="p-2 text-white bg-yellow-500 rounded-lg hover:bg-yellow-600 transition-colors shadow-sm" title="Edit Data">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                </button>
                                <button onclick="openDeleteModal('<?= $row['id'] ?>', '<?= htmlspecialchars($row['nama_lengkap']) ?>')" class="p-2 text-white bg-red-500 rounded-lg hover:bg-red-600 transition-colors shadow-sm" title="Hapus Data">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                </button>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Add Mahasiswa Modal -->
<div id="addMahasiswaModal" class="hidden fixed inset-0 z-100 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <div class="fixed inset-0 bg-black/80 backdrop-blur-sm transition-opacity" onclick="closeCreateModal()"></div>

    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="relative bg-gray-800 rounded-xl shadow-2xl transform transition-all max-w-lg w-full border border-gray-700 overflow-hidden">
            <div class="px-6 py-6">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-xl font-bold text-white">Tambah Mahasiswa Baru</h3>
                    <button onclick="closeModal()" class="text-gray-400 hover:text-white transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>
                
                <form action="" method="POST">
                    <div class="space-y-4">
                        <div>
                            <label class="block mb-2 text-sm font-medium text-gray-300">NIM</label>
                            <input type="text" name="nim" class="w-full bg-gray-900 border border-gray-700 text-white text-sm rounded-lg p-2.5 focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition-all" placeholder="Contoh: 220101001" required>
                        </div>
                        <div>
                            <label class="block mb-2 text-sm font-medium text-gray-300">Nama Lengkap</label>
                            <input type="text" name="nama_lengkap" class="w-full bg-gray-900 border border-gray-700 text-white text-sm rounded-lg p-2.5 focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition-all" placeholder="Nama Mahasiswa" required>
                        </div>
                        <div>
                            <label class="block mb-2 text-sm font-medium text-gray-300">Fakultas</label>
                            <select name="fakultas" id="add_fakultas" onchange="fetchProdi(this.value, 'add_prodi')" class="w-full bg-gray-900 border border-gray-700 text-white text-sm rounded-lg p-2.5 focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition-all" required>
                                <option value="" disabled selected>Pilih Fakultas</option>
                                <?php foreach ($fakultas_data as $fakultas): ?>
                                    <option value="<?= $fakultas['id'] ?>"><?= htmlspecialchars($fakultas['nama_fakultas']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div>
                            <label class="block mb-2 text-sm font-medium text-gray-300">Program Studi</label>
                            <select name="prodi" id="add_prodi" class="w-full bg-gray-900 border border-gray-700 text-white text-sm rounded-lg p-2.5 focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition-all" required>
                                <option value="" disabled selected>Pilih Fakultas Terlebih Dahulu</option>
                            </select>
                        </div>
                        <div>
                            <label class="block mb-2 text-sm font-medium text-gray-300">Angkatan</label>
                            <input type="number" name="angkatan" class="w-full bg-gray-900 border border-gray-700 text-white text-sm rounded-lg p-2.5 focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition-all" placeholder="Contoh: 2023" required>
                        </div>
                    </div>
                    
                    <div class="mt-8 flex gap-3">
                        <button type="button" onclick="closeModal()" class="flex-1 px-4 py-2.5 bg-gray-700 text-gray-300 rounded-lg hover:bg-gray-600 transition-colors font-medium">Batal</button>
                        <button type="submit" name="simpan_mahasiswa" class="flex-1 px-4 py-2.5 bg-blue-600 text-white rounded-lg hover:bg-blue-700 shadow-lg shadow-blue-900/20 transition-all font-medium">Simpan Data</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Edit Mahasiswa Modal -->
<div id="editMahasiswaModal" class="hidden fixed inset-0 z-100 overflow-y-auto">
    <div class="fixed inset-0 bg-black/80 backdrop-blur-sm transition-opacity" onclick="closeEditModal()"></div>
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="relative bg-gray-800 rounded-xl shadow-2xl transform transition-all max-w-lg w-full border border-gray-700">
            <div class="px-6 py-6">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-xl font-bold text-white">Edit Data Mahasiswa</h3>
                    <button onclick="closeEditModal()" class="text-gray-400 hover:text-white transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>
                <form action="" method="POST" id="editForm">
                    <input type="hidden" name="id_mahasiswa" id="edit_id">
                    <div class="space-y-4">
                        <div>
                            <label class="block mb-2 text-sm font-medium text-gray-300">NIM</label>
                            <input type="text" name="nim" id="edit_nim" class="w-full bg-gray-900 border border-gray-700 text-white text-sm rounded-lg p-2.5 focus:ring-2 focus:ring-blue-500 outline-none" required>
                        </div>
                        <div>
                            <label class="block mb-2 text-sm font-medium text-gray-300">Nama Lengkap</label>
                            <input type="text" name="nama_lengkap" id="edit_nama" class="w-full bg-gray-900 border border-gray-700 text-white text-sm rounded-lg p-2.5 focus:ring-2 focus:ring-blue-500 outline-none" required>
                        </div>
                        <div>
                            <label class="block mb-2 text-sm font-medium text-gray-300">Fakultas</label>
                            <select name="fakultas" id="edit_fakultas" onchange="fetchProdi(this.value, 'edit_prodi')" class="w-full bg-gray-900 border border-gray-700 text-white text-sm rounded-lg p-2.5 focus:ring-2 focus:ring-blue-500 outline-none" required>
                                <option value="" disabled>Pilih Fakultas</option>
                                <?php foreach ($fakultas_data as $fakultas): ?>
                                    <option value="<?= $fakultas['id'] ?>"><?= htmlspecialchars($fakultas['nama_fakultas']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div>
                            <label class="block mb-2 text-sm font-medium text-gray-300">Program Studi</label>
                            <select name="prodi" id="edit_prodi" class="w-full bg-gray-900 border border-gray-700 text-white text-sm rounded-lg p-2.5 focus:ring-2 focus:ring-blue-500 outline-none" required>
                                <option value="" disabled selected>Pilih Program Studi</option>
                            </select>
                        </div>
                        <div>
                            <label class="block mb-2 text-sm font-medium text-gray-300">Angkatan</label>
                            <input type="number" name="angkatan" id="edit_angkatan" class="w-full bg-gray-900 border border-gray-700 text-white text-sm rounded-lg p-2.5 focus:ring-2 focus:ring-blue-500 outline-none" required>
                        </div>
                    </div>
                    <div class="mt-8 flex gap-3">
                        <button type="button" onclick="closeEditModal()" class="flex-1 px-4 py-2.5 bg-gray-700 text-gray-300 rounded-lg hover:bg-gray-600 transition-colors font-medium">Batal</button>
                        <button type="submit" name="update_mahasiswa" class="flex-1 px-4 py-2.5 bg-yellow-600 text-white rounded-lg hover:bg-yellow-700 shadow-lg shadow-yellow-900/20 transition-all font-medium">Update Data</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Delete Mahasiswa Modal -->
<div id="deleteMahasiswaModal" class="hidden fixed inset-0 z-100 overflow-y-auto">
    <div class="fixed inset-0 bg-black/80 backdrop-blur-sm transition-opacity" onclick="closeDeleteModal()"></div>
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="relative bg-gray-800 rounded-xl shadow-2xl transform transition-all max-w-sm w-full border border-gray-700 p-6 text-center">
            <div class="w-14 h-14 bg-red-900/30 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
            </div>
            <h3 class="text-xl font-bold text-white mb-2">Hapus Data Mahasiswa?</h3>
            <p class="text-gray-400 text-sm mb-6">Apakah Anda yakin ingin menghapus data mahasiswa <span id="delete_nama" class="font-semibold text-white"></span>? Tindakan ini tidak dapat dibatalkan.</p>
            <form action="" method="POST">
                <input type="hidden" name="id_mahasiswa" id="delete_id">
                <div class="flex gap-3">
                    <button type="button" onclick="closeDeleteModal()" class="flex-1 px-4 py-2.5 bg-gray-700 text-gray-300 rounded-lg hover:bg-gray-600 transition-colors font-medium">Batal</button>
                    <button type="submit" name="hapus_mahasiswa" class="flex-1 px-4 py-2.5 bg-red-600 text-white rounded-lg hover:bg-red-700 shadow-lg shadow-red-900/20 transition-all font-medium">Hapus</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="../../application/scripts/mahasiswa.js"></script>

<?php include '../../includes/footer.php'; ?>
