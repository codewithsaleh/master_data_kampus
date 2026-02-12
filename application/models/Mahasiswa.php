<?php
class Mahasiswa {
    private $db;

    public function __construct($pdo) {
        $this->db = $pdo;
    }

    public function create($data) {
        try {
            $this->db->beginTransaction();

            // 1. Simpan ke tabel users
            $stmtUser = $this->db->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, 'mahasiswa')");
            $hashedPassword = password_hash($data['password'], PASSWORD_BCRYPT);
            $stmtUser->execute([$data['username'], $hashedPassword]);
            
            $userId = $this->db->lastInsertId();

            // 2. Simpan ke tabel mahasiswa
            $stmtMhs = $this->db->prepare("INSERT INTO mahasiswa (user_id, nim, nama_lengkap, prodi, fakultas, angkatan) VALUES (?, ?, ?, ?, ?)");
            $stmtMhs->execute([
                $userId, 
                $data['nim'], 
                $data['nama_lengkap'], 
                $data['prodi'], 
                $data['fakultas'], 
                $data['angkatan']
            ]);

            $this->db->commit();
            return true;
        } catch (Exception $e) {
            $this->db->rollBack();
            return $e->getMessage();
        }
    }

    public function getAll() {
        $sql = "SELECT m.*, u.username FROM mahasiswa m 
                JOIN users u ON m.user_id = u.id 
                ORDER BY m.id DESC";
        return $this->db->query($sql)->fetchAll();
    }
}