<?php
require_once __DIR__ . '/../Models/Mahasiswa.php';
require_once __DIR__ . '/../Models/Fakultas.php';
require_once __DIR__ . '/../Models/Prodi.php';

class MahasiswaController {
    private $mahasiswaModel;
    public $successMsg = "";
    public $errorMsg = "";

    public function __construct($pdo) {
        $this->mahasiswaModel = new Mahasiswa($pdo);
        $this->fakultasModel = new Fakultas($pdo); // Assuming Fakultas model exists
        $this->prodiModel = new Prodi($pdo); // Assuming Prodi model exists
    }

    // Menangani tampilan utama (Read)
    public function index() {
        $keyword = $_GET['search'] ?? "";
        $sortBy = $_GET['sort_by'] ?? "id_desc";
        return $this->mahasiswaModel->getAll($keyword, $sortBy);
    }

    public function getFakultasForDropdown() {
        // Fetch all Fakultas
        // Need to ensure Fakultas model has getAll
        return $this->fakultasModel->getAll(); 
    }

    public function getProdiByFakultas($fakultas_id) {
        $allProdi = $this->prodiModel->getAll();
        // Filter by fakultas_id (simple php filter for now)
        $filteredProdi = array_filter($allProdi, function($prodi) use ($fakultas_id) {
            return $prodi['fakultas_id'] == $fakultas_id;
        });
        return array_values($filteredProdi);
    }

    // Menangani penyimpanan data (Create)
    public function store($postData) {
        // Validasi
        if (empty($postData['nim']) || empty($postData['nama_lengkap']) || empty($postData['prodi']) || empty($postData['fakultas'])) {
            $this->errorMsg = "Semua field harus diisi!";
            return false;
        }

        $result = $this->mahasiswaModel->create($postData);
        
        if ($result === true) {
            $this->successMsg = "Data mahasiswa berhasil disimpan!";
            return true;
        } else {
            $this->errorMsg = "Gagal menyimpan: " . $result;
            return false;
        }
    }

    // Menangani update data (Update)
    public function update($id, $postData) {
        // Validasi
        if (empty($postData['nim']) || empty($postData['nama_lengkap']) || empty($postData['prodi']) || empty($postData['angkatan'])) {
            $this->errorMsg = "Semua field wajib diisi!";
            return false;
        }

        $result = $this->mahasiswaModel->update($id, $postData);

        if ($result === true) {
            $this->successMsg = "Data mahasiswa berhasil diupdate!";
            return true;
        } else {
            $this->errorMsg = "Gagal mengupdate: " . $result;
            return false;
        }
    }

    // Menangani hapus data (Delete)
    public function delete($id) {
        $result = $this->mahasiswaModel->delete($id);

        if ($result === true) {
            $this->successMsg = "Data mahasiswa berhasil dihapus!";
            return true;
        } else {
            $this->errorMsg = "Gagal menghapus: " . $result;
            return false;
        }
    }
}