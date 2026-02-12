<?php
require_once __DIR__ . '/../Models/Fakultas.php';

class FakultasController {
    private $fakultasModel;
    public $successMsg = "";
    public $errorMsg = "";

    public function __construct($pdo) {
        $this->fakultasModel = new Fakultas($pdo);
    }

    public function index() {
        return $this->fakultasModel->getAll();
    }

    public function store($postData) {
        if (empty($postData['nama_fakultas']) || empty($postData['kode_fakultas'])) {
            $this->errorMsg = "Nama dan Kode Fakultas tidak boleh kosong!";
            return false;
        }

        $result = $this->fakultasModel->create($postData);
        
        if ($result === true) {
            $this->successMsg = "Data fakultas berhasil disimpan!";
            return true;
        } else {
            $this->errorMsg = "Gagal menyimpan: " . $result;
            return false;
        }
    }

    public function update($postData) {
        if (empty($postData['id']) || empty($postData['nama_fakultas']) || empty($postData['kode_fakultas'])) {
            $this->errorMsg = "Data tidak lengkap!";
            return false;
        }

        $result = $this->fakultasModel->update($postData['id'], $postData);
        
        if ($result === true) {
            $this->successMsg = "Data fakultas berhasil diperbarui!";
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

        $result = $this->fakultasModel->delete($id);

        if ($result === true) {
            $this->successMsg = "Data fakultas berhasil dihapus!";
            return true;
        } else {
            $this->errorMsg = "Gagal menghapus: " . $result;
            return false;
        }
    }
}
