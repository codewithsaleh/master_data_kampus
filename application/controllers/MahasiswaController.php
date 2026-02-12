<?php


require_once __DIR__ . '/../Models/Mahasiswa.php';

class MahasiswaController {
    private $mahasiswaModel;
    public $successMsg = "";
    public $errorMsg = "";

    public function __construct($pdo) {
        $this->mahasiswaModel = new Mahasiswa($pdo);
    }

    // Menangani tampilan utama (Read)
    public function index() {
        return $this->mahasiswaModel->getAll();
    }

    // Menangani penyimpanan data (Create)
    public function store($postData) {
        // Validasi sederhana bisa dilakukan di sini
        if (empty($postData['nim']) || empty($postData['nama_lengkap'])) {
            $this->errorMsg = "NIM dan Nama tidak boleh kosong!";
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
}