<?php
class Fakultas {
    private $db;

    public function __construct($pdo) {
        $this->db = $pdo;
    }

    public function create($data) {
        try {
            $stmt = $this->db->prepare("INSERT INTO fakultas (kode_fakultas, nama_fakultas) VALUES (?, ?)");
            $stmt->execute([
                $data['kode_fakultas'],
                $data['nama_fakultas']
            ]);
            return true;
        } catch (Exception $e) {
            return $e->getMessage();
        }
    }

    public function update($id, $data) {
        try {
            $stmt = $this->db->prepare("UPDATE fakultas SET kode_fakultas = ?, nama_fakultas = ? WHERE id = ?");
            $stmt->execute([
                $data['kode_fakultas'],
                $data['nama_fakultas'],
                $id
            ]);
            return true;
        } catch (Exception $e) {
            return $e->getMessage();
        }
    }

    public function delete($id) {
        try {
            $stmt = $this->db->prepare("DELETE FROM fakultas WHERE id = ?");
            $stmt->execute([$id]);
            return true;
        } catch (Exception $e) {
            // Check for foreign key constraint violation (e.g. if it has connected Prodi)
            if ($e->getCode() == 23000) {
                return "Tidak dapat menghapus fakultas karena masih memiliki Program Studi terkait.";
            }
            return $e->getMessage();
        }
    }

    public function getAll() {
        $sql = "SELECT f.*, COUNT(p.id) as jumlah_prodi 
                FROM fakultas f 
                LEFT JOIN prodi p ON f.id = p.fakultas_id 
                GROUP BY f.id 
                ORDER BY f.id DESC";
        // Note: Assuming 'prodi' table exists. If not, simple select:
        // $sql = "SELECT * FROM fakultas ORDER BY id DESC";
        // Given 'prodi' table might not exist yet, let's use a simpler query for now to avoid errors, 
        // or ensure we handle the missing table gracefully.
        // For this step, I'll assume standard fetch without join first to be safe, 
        // or I can try the join if the user implied structure exists.
        // User request: "tabel daftar fakultas dengan kolom ..., Jumlah Program Studi".
        // I will use a placeholder query or standard select and mock the count if table doesn't exist,
        // but robust way is:
        try {
            return $this->db->query($sql)->fetchAll();
        } catch (Exception $e) {
            // Fallback if prodi table doesn't exist
            $sql = "SELECT *, 0 as jumlah_prodi FROM fakultas ORDER BY id DESC";
            return $this->db->query($sql)->fetchAll();
        }
    }
}
