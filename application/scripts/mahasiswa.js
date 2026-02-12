function fetchProdi(fakultasId, targetSelectId) {
    const targetSelect = document.getElementById(targetSelectId);
    targetSelect.innerHTML = '<option value="" disabled selected>Loading...</option>';
    targetSelect.disabled = true;

    if (!fakultasId) return Promise.resolve(); // Return resolved promise if no ID

    // Return the fetch promise chain
    return fetch(`../../application/handles/mahasiswa_action.php?action=get_prodi&fakultas_id=${fakultasId}`)
        .then(response => response.json())
        .then(data => {
            targetSelect.innerHTML = '<option value="" disabled selected>Pilih Program Studi</option>';
            data.forEach(prodi => {
                const option = document.createElement('option');
                option.value = prodi.id;
                option.textContent = prodi.nama_prodi;
                targetSelect.appendChild(option);
            });
            targetSelect.disabled = false;
        })
        .catch(error => {
            console.error('Error fetching prodi:', error);
            targetSelect.innerHTML = '<option value="" disabled selected>Gagal memuat data</option>';
        });
}

function openCreateModal() {
    const modal = document.getElementById('addMahasiswaModal');
    modal.classList.remove('hidden');
    document.body.classList.add('overflow-hidden');
}

function closeCreateModal() {
    const modal = document.getElementById('addMahasiswaModal');
    modal.classList.add('hidden');
    document.body.classList.remove('overflow-hidden');
}

function closeModal() {
    closeCreateModal();
}

function openEditModal(id, nim, nama, prodi, angkatan, fakultas) {
    document.getElementById('edit_id').value = id;
    document.getElementById('edit_nim').value = nim;
    document.getElementById('edit_nama').value = nama;
    document.getElementById('edit_angkatan').value = angkatan;

    // Set Fakultas
    const fakultasSelect = document.getElementById('edit_fakultas');
    if (fakultasSelect) {
        fakultasSelect.value = fakultas;

        // Fetch Prodi and then set value
        fetchProdi(fakultas, 'edit_prodi').then(() => {
            document.getElementById('edit_prodi').value = prodi;
        });
    } else {
        // Fallback if no fakultas select (legacy support)
        document.getElementById('edit_prodi').value = prodi;
    }

    const modal = document.getElementById('editMahasiswaModal');
    modal.classList.remove('hidden');
    document.body.classList.add('overflow-hidden');
}

function closeEditModal() {
    const modal = document.getElementById('editMahasiswaModal');
    modal.classList.add('hidden');
    document.body.classList.remove('overflow-hidden');
}

function openDeleteModal(id, nama) {
    document.getElementById('delete_id').value = id;
    document.getElementById('delete_nama').textContent = nama;

    const modal = document.getElementById('deleteMahasiswaModal');
    modal.classList.remove('hidden');
    document.body.classList.add('overflow-hidden');
}

// Filter & Search Logic
let searchTimeout;

function filterMahasiswa() {
    const search = document.getElementById('search').value;
    const sortBy = document.getElementById('sort_by').value;

    // Clear previous timeout (Debounce)
    clearTimeout(searchTimeout);

    // Set new timeout
    searchTimeout = setTimeout(() => {
        const tbody = document.getElementById('mahasiswaTableBody');

        // Show loading state (Optional but good UX)
        // tbody.innerHTML = '<tr><td colspan="6" class="px-6 py-12 text-center text-gray-500">Loading...</td></tr>';

        fetch(`../../application/handles/mahasiswa_action.php?action=filter_mahasiswa&search=${encodeURIComponent(search)}&sort_by=${encodeURIComponent(sortBy)}`)
            .then(response => response.json())
            .then(data => {
                renderTable(data);
            })
            .catch(error => {
                console.error('Error fetching data:', error);
                tbody.innerHTML = '<tr><td colspan="6" class="px-6 py-12 text-center text-red-500">Gagal memuat data.</td></tr>';
            });
    }, 300); // 300ms delay
}

function renderTable(data) {
    const tbody = document.getElementById('mahasiswaTableBody');
    tbody.innerHTML = '';

    if (data.length === 0) {
        tbody.innerHTML = `
            <tr class="bg-gray-800 border-b border-gray-700">
                <td colspan="6" class="px-6 py-12 text-center text-gray-500">
                    <div class="flex flex-col items-center justify-center">
                        <svg class="w-16 h-16 mb-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                        </svg>
                        <p class="text-lg font-medium">Data tidak ditemukan</p>
                    </div>
                </td>
            </tr>
        `;
        return;
    }

    // Helper functions for escaping
    const esc = (str) => {
        if (str === null || str === undefined) return '';
        return String(str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    };

    data.forEach((row, index) => {
        const tr = document.createElement('tr');
        tr.className = 'bg-gray-800 border-b border-gray-700 hover:bg-gray-700/50 transition-colors';

        // Check if optional fields exist
        const fakultasId = row.fakultas || ''; // Use key from JSON response (might be 'fakultas' or 'fakultas_id' depending on model)
        // In Mahasiswa.php: 
        // SELECT m.* ... 
        // m.fakultas is the column name.

        tr.innerHTML = `
            <td class="px-6 py-4 text-center">${index + 1}</td>
            <td class="px-6 py-4 font-mono text-blue-400">${esc(row.nim)}</td>
            <td class="px-6 py-4 font-medium text-white">${esc(row.nama_lengkap)}</td>
            <td class="px-6 py-4">${esc(row.nama_prodi)}</td>
            <td class="px-6 py-4 text-center">
                <span class="bg-gray-700 text-gray-300 text-xs font-medium px-2.5 py-0.5 rounded border border-gray-600">${esc(row.angkatan)}</span>
            </td>
            <td class="px-6 py-4">
                <div class="flex items-center justify-center gap-2">
                    <button onclick="openEditModal('${esc(row.id)}', '${esc(row.nim)}', '${esc(row.nama_lengkap)}', '${esc(row.prodi)}', '${esc(row.angkatan)}', '${esc(row.fakultas)}')" class="p-2 text-white bg-yellow-500 rounded-lg hover:bg-yellow-600 transition-colors shadow-sm" title="Edit Data">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                    </button>
                    <button onclick="openDeleteModal('${esc(row.id)}', '${esc(row.nama_lengkap)}')" class="p-2 text-white bg-red-500 rounded-lg hover:bg-red-600 transition-colors shadow-sm" title="Hapus Data">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                    </button>
                </div>
            </td>
        `;
        tbody.appendChild(tr);
    });
}


