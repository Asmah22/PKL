<?php
require_once __DIR__ . '/../config/database.php';

class Pengguna {
    private $db;

    public function __construct() {
        // Gunakan koneksi dari class Database di app/config/database.php
        $this->db = (new Database())->pdo;
    }

    /**
     * Ambil semua pengguna
     */
    public function getAll($search = '') {
        if (!empty($search)) {
            $stmt = $this->db->prepare("
                SELECT * FROM pengguna
                WHERE username LIKE :search OR peran LIKE :search
                ORDER BY created_at DESC
            ");
            $stmt->bindValue(':search', "%$search%");
        } else {
            $stmt = $this->db->prepare("SELECT * FROM pengguna ORDER BY created_at DESC");
        }
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Ambil pengguna berdasarkan ID
     */
    public function getById($id) {
        $stmt = $this->db->prepare("SELECT * FROM pengguna WHERE id_pengguna = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Tambah pengguna baru
     */
    public function create($username, $password, $peran = 'user') {
        $hash = password_hash($password, PASSWORD_BCRYPT);
        $stmt = $this->db->prepare("
            INSERT INTO pengguna (username, password, peran, created_at)
            VALUES (?, ?, ?, NOW())
        ");
        return $stmt->execute([$username, $hash, $peran]);
    }

    /**
     * Update data pengguna (tanpa ubah password)
     */
    public function update($id, $username, $peran) {
        $stmt = $this->db->prepare("
            UPDATE pengguna SET username = ?, peran = ? WHERE id_pengguna = ?
        ");
        return $stmt->execute([$username, $peran, $id]);
    }

    /**
     * Update password pengguna
     */
    public function updatePassword($id, $passwordBaru) {
        $hash = password_hash($passwordBaru, PASSWORD_BCRYPT);
        $stmt = $this->db->prepare("
            UPDATE pengguna SET password = ? WHERE id_pengguna = ?
        ");
        return $stmt->execute([$hash, $id]);
    }

    /**
     * Hapus pengguna berdasarkan ID
     */
    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM pengguna WHERE id_pengguna = ?");
        return $stmt->execute([$id]);
    }
}
