<?php
require_once '../../config/config.php';
require_once '../../config/database.php';
require_once '../../application/controllers/FakultasController.php';
require_once '../../application/handles/fakultas_action.php';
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
            <h2 class="text-2xl font-bold text-white">Data Fakultas</h2>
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
                            <span class="ml-1 text-sm font-medium text-gray-100 md:ml-2">Data Fakultas</span>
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
                Tambah Fakultas
            </button>
        </div>
    </div>

    <!-- Data Table -->
    <div class="relative overflow-x-auto shadow-md sm:rounded-xl border border-gray-700">
        <table class="w-full text-sm text-left rtl:text-right text-gray-400">
            <thead class="text-xs text-gray-300 uppercase bg-gray-700/50">
                <tr>
                    <th scope="col" class="px-6 py-3 w-12 text-center">No</th>
                    <th scope="col" class="px-6 py-3">Kode Fakultas</th>
                    <th scope="col" class="px-6 py-3">Nama Fakultas</th>
                    <th scope="col" class="px-6 py-3 text-center">Jumlah Program Studi</th>
                    <th scope="col" class="px-6 py-3 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($fakultas_data)): ?>
                    <tr class="bg-gray-800 border-b border-gray-700">
                        <td colspan="5" class="px-6 py-12 text-center text-gray-500">
                            <div class="flex flex-col items-center justify-center">
                                <svg class="w-16 h-16 mb-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                                </svg>
                                <p class="text-lg font-medium">Belum ada data fakultas</p>
                                <p class="text-sm mt-1">Silakan tambahkan fakultas baru.</p>
                            </div>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($fakultas_data as $index => $row): ?>
                        <tr class="bg-gray-800 border-b border-gray-700 hover:bg-gray-700/50 transition-colors">
                            <td class="px-6 py-4 text-center"><?= $index + 1 ?></td>
                            <td class="px-6 py-4 font-mono text-blue-400"><?= htmlspecialchars($row['kode_fakultas']) ?></td>
                            <td class="px-6 py-4 font-medium text-white"><?= htmlspecialchars($row['nama_fakultas']) ?></td>
                            <td class="px-6 py-4 text-center">
                                <span class="bg-gray-700 text-gray-300 text-xs font-medium px-2.5 py-0.5 rounded border border-gray-600">
                                    <?= isset($row['jumlah_prodi']) ? $row['jumlah_prodi'] : 0 ?> Prodi
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center justify-center gap-2">
                                    <button onclick="toggleProdi('<?= $row['id'] ?>')" class="p-2 text-white bg-blue-500 rounded-lg hover:bg-blue-600 transition-colors shadow-sm" title="Lihat Prodi">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    </button>
                                    <button onclick="openEditModal('<?= $row['id'] ?>', '<?= htmlspecialchars($row['kode_fakultas']) ?>', '<?= htmlspecialchars($row['nama_fakultas']) ?>')" class="p-2 text-white bg-yellow-500 rounded-lg hover:bg-yellow-600 transition-colors shadow-sm" title="Edit Data">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                    </button>
                                    <button onclick="openDeleteModal('<?= $row['id'] ?>', '<?= htmlspecialchars($row['nama_fakultas']) ?>')" class="p-2 text-white bg-red-500 rounded-lg hover:bg-red-600 transition-colors shadow-sm" title="Hapus Data">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <!-- Hidden Row for Prodi List -->
                        <tr id="prodi-row-<?= $row['id'] ?>" class="hidden bg-gray-900 border-b border-gray-700 transition-all">
                            <td colspan="5" class="px-6 py-4">
                                <div class="p-4 bg-gray-800/50 rounded-lg border border-gray-700">
                                    <h4 class="text-sm font-bold text-gray-200 mb-3 flex items-center">
                                        <svg class="w-4 h-4 mr-2 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                                        Daftar Program Studi
                                    </h4>
                                    <?php if (isset($prodi_by_fakultas[$row['id']]) && count($prodi_by_fakultas[$row['id']]) > 0): ?>
                                        <div class="relative overflow-x-auto rounded-lg">
                                            <table class="w-full text-xs text-left text-gray-400">
                                                <thead class="text-xs text-gray-400 uppercase bg-gray-800">
                                                    <tr>
                                                        <th class="px-4 py-2">Kode</th>
                                                        <th class="px-4 py-2">Program Studi</th>
                                                        <th class="px-4 py-2 text-center">Jenjang</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php foreach ($prodi_by_fakultas[$row['id']] as $prodi): ?>
                                                        <tr class="border-b border-gray-700 last:border-0 hover:bg-gray-700/30">
                                                            <td class="px-4 py-2 font-mono text-blue-400"><?= htmlspecialchars($prodi['kode_prodi']) ?></td>
                                                            <td class="px-4 py-2 font-medium text-gray-300"><?= htmlspecialchars($prodi['nama_prodi']) ?></td>
                                                            <td class="px-4 py-2 text-center">
                                                                <span class="bg-gray-700 text-gray-300 px-2 py-0.5 rounded text-[10px] border border-gray-600">
                                                                    <?= htmlspecialchars($prodi['jenjang']) ?>
                                                                </span>
                                                            </td>
                                                        </tr>
                                                    <?php endforeach; ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    <?php else: ?>
                                        <p class="text-sm text-gray-500 italic">Tidak ada program studi terdaftar.</p>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Add Fakultas Modal -->
<div id="addFakultasModal" class="hidden fixed inset-0 z-[100] overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <div class="fixed inset-0 bg-black/80 backdrop-blur-sm transition-opacity" onclick="closeCreateModal()"></div>

    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="relative bg-gray-800 rounded-xl shadow-2xl transform transition-all max-w-lg w-full border border-gray-700 overflow-hidden">
            <div class="px-6 py-6">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-xl font-bold text-white">Tambah Fakultas Baru</h3>
                    <button onclick="closeModal()" class="text-gray-400 hover:text-white transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>
                
                <form action="" method="POST">
                    <div class="space-y-4">
                        <div>
                            <label class="block mb-2 text-sm font-medium text-gray-300">Kode Fakultas</label>
                            <input type="text" name="kode_fakultas" class="w-full bg-gray-900 border border-gray-700 text-white text-sm rounded-lg p-2.5 focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition-all" placeholder="Contoh: F01" required>
                        </div>
                        <div>
                            <label class="block mb-2 text-sm font-medium text-gray-300">Nama Fakultas</label>
                            <input type="text" name="nama_fakultas" class="w-full bg-gray-900 border border-gray-700 text-white text-sm rounded-lg p-2.5 focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition-all" placeholder="Contoh: Fakultas Teknik" required>
                        </div>
                    </div>
                    
                    <div class="mt-8 flex gap-3">
                        <button type="button" onclick="closeModal()" class="flex-1 px-4 py-2.5 bg-gray-700 text-gray-300 rounded-lg hover:bg-gray-600 transition-colors font-medium">Batal</button>
                        <button type="submit" name="simpan_fakultas" class="flex-1 px-4 py-2.5 bg-blue-600 text-white rounded-lg hover:bg-blue-700 shadow-lg shadow-blue-900/20 transition-all font-medium">Simpan Data</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Edit Fakultas Modal -->
<div id="editFakultasModal" class="hidden fixed inset-0 z-[100] overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <div class="fixed inset-0 bg-black/80 backdrop-blur-sm transition-opacity" onclick="closeEditModal()"></div>

    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="relative bg-gray-800 rounded-xl shadow-2xl transform transition-all max-w-lg w-full border border-gray-700 overflow-hidden">
            <div class="px-6 py-6">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-xl font-bold text-white">Edit Fakultas</h3>
                    <button onclick="closeEditModal()" class="text-gray-400 hover:text-white transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>
                
                <form action="" method="POST">
                    <input type="hidden" name="id_fakultas" id="edit_id_fakultas">
                    <div class="space-y-4">
                        <div>
                            <label class="block mb-2 text-sm font-medium text-gray-300">Kode Fakultas</label>
                            <input type="text" name="kode_fakultas" id="edit_kode_fakultas" class="w-full bg-gray-900 border border-gray-700 text-white text-sm rounded-lg p-2.5 focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition-all" required>
                        </div>
                        <div>
                            <label class="block mb-2 text-sm font-medium text-gray-300">Nama Fakultas</label>
                            <input type="text" name="nama_fakultas" id="edit_nama_fakultas" class="w-full bg-gray-900 border border-gray-700 text-white text-sm rounded-lg p-2.5 focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition-all" required>
                        </div>
                    </div>
                    
                    <div class="mt-8 flex gap-3">
                        <button type="button" onclick="closeEditModal()" class="flex-1 px-4 py-2.5 bg-gray-700 text-gray-300 rounded-lg hover:bg-gray-600 transition-colors font-medium">Batal</button>
                        <button type="submit" name="update_fakultas" class="flex-1 px-4 py-2.5 bg-blue-600 text-white rounded-lg hover:bg-blue-700 shadow-lg shadow-blue-900/20 transition-all font-medium">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div id="deleteFakultasModal" class="hidden fixed inset-0 z-[100] overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <div class="fixed inset-0 bg-black/80 backdrop-blur-sm transition-opacity" onclick="closeDeleteModal()"></div>

    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="relative bg-gray-800 rounded-xl shadow-2xl transform transition-all max-w-sm w-full border border-gray-700 overflow-hidden">
            <div class="p-6 text-center">
                <svg class="mx-auto mb-4 text-red-500 w-12 h-12" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 11V6m0 8h.01M19 10a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
                </svg>
                <h3 class="mb-2 text-lg font-normal text-white">Yakin ingin menghapus fakultas ini?</h3>
                <p class="mb-5 text-sm text-gray-400">Data "<span id="delete_nama_fakultas" class="font-bold text-gray-300"></span>" akan dihapus permanen.</p>
                
                <form action="" method="POST" class="flex justify-center gap-3">
                    <input type="hidden" name="id_fakultas" id="delete_id_fakultas">
                    <button type="button" onclick="closeDeleteModal()" class="px-5 py-2.5 bg-gray-700 text-gray-300 rounded-lg hover:bg-gray-600 transition-colors font-medium text-sm">Batal</button>
                    <button type="submit" name="hapus_fakultas" class="px-5 py-2.5 bg-red-600 text-white rounded-lg hover:bg-red-700 shadow-lg shadow-red-900/20 transition-all font-medium text-sm">Ya, Hapus</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function openCreateModal() {
    const modal = document.getElementById('addFakultasModal');
    modal.classList.remove('hidden');
    // Lock scroll body utama agar tidak double scroll
    document.body.classList.add('overflow-hidden');
}

function closeCreateModal() {
    const modal = document.getElementById('addFakultasModal');
    modal.classList.add('hidden');
    document.body.classList.remove('overflow-hidden');
}

function openEditModal(id, kode, nama) {
    const modal = document.getElementById('editFakultasModal');
    document.getElementById('edit_id_fakultas').value = id;
    document.getElementById('edit_kode_fakultas').value = kode;
    document.getElementById('edit_nama_fakultas').value = nama;
    
    // Pindahkan modal ke body agar tidak terpotong oleh overflow container
    document.body.appendChild(modal);
    modal.classList.remove('hidden');
    document.body.classList.add('overflow-hidden');
}

function closeEditModal() {
    const modal = document.getElementById('editFakultasModal');
    modal.classList.add('hidden');
    document.body.classList.remove('overflow-hidden');
}

function openDeleteModal(id, nama) {
    const modal = document.getElementById('deleteFakultasModal');
    document.getElementById('delete_id_fakultas').value = id;
    document.getElementById('delete_nama_fakultas').textContent = nama;
    
    document.body.appendChild(modal);
    modal.classList.remove('hidden');
    document.body.classList.add('overflow-hidden');
}

function closeDeleteModal() {
    const modal = document.getElementById('deleteFakultasModal');
    modal.classList.add('hidden');
    document.body.classList.remove('overflow-hidden');
}

function toggleProdi(id) {
    const row = document.getElementById('prodi-row-' + id);
    if (row.classList.contains('hidden')) {
        row.classList.remove('hidden');
    } else {
        row.classList.add('hidden');
    }
}
</script>

<?php include '../../includes/footer.php'; ?>
