<?php
require_once __DIR__ . '/../Models/Prodi.php';
require_once __DIR__ . '/../Models/Fakultas.php';

class ProdiController {
    private $prodiModel;
    private $fakultasModel;
    public $successMsg = "";
    public $errorMsg = "";

    public function __construct($pdo) {
        $this->prodiModel = new Prodi($pdo);
        $this->fakultasModel = new Fakultas($pdo); // Needed for dropdown
    }

    public function index() {
        return $this->prodiModel->getAll();
    }
    
    public function getFakultasForDropdown() {
        return $this->fakultasModel->getAll();
    }

    public function store($postData) {
        if (empty($postData['kode_prodi']) || empty($postData['nama_prodi']) || empty($postData['jenjang']) || empty($postData['fakultas_id'])) {
            $this->errorMsg = "Semua field harus diisi!";
            return false;
        }

        $result = $this->prodiModel->create($postData);
        
        if ($result === true) {
            $this->successMsg = "Data program studi berhasil disimpan!";
            return true;
        } else {
            $this->errorMsg = "Gagal menyimpan: " . $result;
            return false;
        }
    }

    public function update($postData) {
        if (empty($postData['id']) || empty($postData['kode_prodi']) || empty($postData['nama_prodi']) || empty($postData['jenjang']) || empty($postData['fakultas_id'])) {
            $this->errorMsg = "Data tidak lengkap!";
            return false;
        }

        $result = $this->prodiModel->update($postData['id'], $postData);
        
        if ($result === true) {
            $this->successMsg = "Data program studi berhasil diperbarui!";
            return true;
        } else {
            $this->errorMsg = "Gagal memperbarui: " . $result;
            return false;
        }
    }

    public function delete($id) {
        if (empty($id)) {
            $this->errorMsg = "ID tidak valid!";
            return false;
        }

        $result = $this->prodiModel->delete($id);

        if ($result === true) {
            $this->successMsg = "Data program studi berhasil dihapus!";
            return true;
        } else {
            $this->errorMsg = "Gagal menghapus: " . $result;
            return false;
        }
    }
}
