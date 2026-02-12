<?php
class Prodi {
    private $db;

    public function __construct($pdo) {
        $this->db = $pdo;
    }

    public function create($data) {
        try {
            $stmt = $this->db->prepare("INSERT INTO prodi (kode_prodi, nama_prodi, jenjang, fakultas_id) VALUES (?, ?, ?, ?)");
            $stmt->execute([
                $data['kode_prodi'],
                $data['nama_prodi'],
                $data['jenjang'],
                $data['fakultas_id']
            ]);
            return true;
        } catch (PDOException $e) {
            return "Error: " . $e->getMessage();
        }
    }

    public function update($id, $data) {
        try {
            $stmt = $this->db->prepare("UPDATE prodi SET kode_prodi = ?, nama_prodi = ?, jenjang = ?, fakultas_id = ? WHERE id = ?");
            $stmt->execute([
                $data['kode_prodi'],
                $data['nama_prodi'],
                $data['jenjang'],
                $data['fakultas_id'],
                $id
            ]);
            return true;
        } catch (PDOException $e) {
            return "Error: " . $e->getMessage();
        }
    }

    public function delete($id) {
        try {
            $stmt = $this->db->prepare("DELETE FROM prodi WHERE id = ?");
            $stmt->execute([$id]);
            return true;
        } catch (PDOException $e) {
            return "Error: " . $e->getMessage();
        }
    }

    public function getAll() {
        try {
            // Join with fakultas table to get nama_fakultas
            $sql = "SELECT p.*, f.nama_fakultas 
                    FROM prodi p 
                    LEFT JOIN fakultas f ON p.fakultas_id = f.id 
                    ORDER BY p.id DESC";
            
            $stmt = $this->db->query($sql);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return [];
        }
    }
}
