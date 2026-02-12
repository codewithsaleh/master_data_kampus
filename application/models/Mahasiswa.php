<?php
class Mahasiswa {
    private $db;

    public function __construct($pdo) {
        $this->db = $pdo;
    }

    // Create
    public function create($data) {
        try {
            $this->db->beginTransaction();

            // 1. Simpan ke tabel users
            $stmtUser = $this->db->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, 'mahasiswa')");
            // Password default is NIM
            $hashedPassword = password_hash($data['nim'], PASSWORD_BCRYPT); 
            $stmtUser->execute([$data['nim'], $hashedPassword]);
            
            $userId = $this->db->lastInsertId();

            // 2. Simpan ke tabel mahasiswa
            // Columns: id, user_id, nim, nama_lengkap, prodi, fakultas, angkatan
            $stmtMhs = $this->db->prepare("INSERT INTO mahasiswa (user_id, nim, nama_lengkap, prodi, fakultas, angkatan) VALUES (?, ?, ?, ?, ?, ?)");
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

    // Read (All) with Search and Sort
    public function getAll($keyword = "", $sortBy = "id_desc") {
        try {
            $sql = "SELECT m.*, u.username, p.nama_prodi, f.nama_fakultas 
                    FROM mahasiswa m 
                    JOIN users u ON m.user_id = u.id 
                    LEFT JOIN prodi p ON m.prodi = p.id 
                    LEFT JOIN fakultas f ON p.fakultas_id = f.id";
            
            // Search Filtering
            if (!empty($keyword)) {
                $sql .= " WHERE m.nim LIKE :keyword OR m.nama_lengkap LIKE :keyword";
            }

            // Sorting
            switch ($sortBy) {
                case 'nim_asc':
                    $sql .= " ORDER BY m.nim ASC";
                    break;
                case 'nim_desc':
                    $sql .= " ORDER BY m.nim DESC";
                    break;
                case 'nama_asc':
                    $sql .= " ORDER BY m.nama_lengkap ASC";
                    break;
                case 'nama_desc':
                    $sql .= " ORDER BY m.nama_lengkap DESC";
                    break;
                case 'angkatan_asc':
                    $sql .= " ORDER BY m.angkatan ASC";
                    break;
                case 'angkatan_desc':
                    $sql .= " ORDER BY m.angkatan DESC";
                    break;
                default:
                    $sql .= " ORDER BY m.id DESC";
                    break;
            }
            
            $stmt = $this->db->prepare($sql);

            if (!empty($keyword)) {
                $stmt->bindValue(':keyword', "%$keyword%");
            }
            
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return [];
        }
    }

    // Update
    public function update($id, $data) {
        try {
            $stmt = $this->db->prepare("UPDATE mahasiswa SET nim = ?, nama_lengkap = ?, prodi = ?, angkatan = ? WHERE id = ?");
            $stmt->execute([
                $data['nim'],
                $data['nama_lengkap'],
                $data['prodi'],
                $data['angkatan'],
                $id
            ]);
            return true;
        } catch (PDOException $e) {
            return "Error: " . $e->getMessage();
        }
    }

    // Delete
    public function delete($id) {
        try {
            // First get user_id to delete from users table too
            $stmtGet = $this->db->prepare("SELECT user_id FROM mahasiswa WHERE id = ?");
            $stmtGet->execute([$id]);
            $row = $stmtGet->fetch(PDO::FETCH_ASSOC);

            $this->db->beginTransaction();

            $stmt = $this->db->prepare("DELETE FROM mahasiswa WHERE id = ?");
            $stmt->execute([$id]);

            if ($row) {
                $stmtUser = $this->db->prepare("DELETE FROM users WHERE id = ?");
                $stmtUser->execute([$row['user_id']]);
            }

            $this->db->commit();
            return true;
        } catch (PDOException $e) {
            $this->db->rollBack();
            return "Error: " . $e->getMessage();
        }
    }
}