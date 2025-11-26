<?php
// Perbaiki path ke config
require_once __DIR__ . '/../config/database.php';

class PenggunaModel {
    private $pdo;

    public function __construct() {
        $this->pdo = (new Database())->pdo;
    }

    // Ambil user berdasarkan username
    public function getByUsername($username) {
        $stmt = $this->pdo->prepare("SELECT * FROM pengguna WHERE username = :username LIMIT 1");
        $stmt->execute([':username' => $username]);
        return $stmt->fetch();
    }

    // Tambah pengguna baru
    public function create($username, $password, $peran = 'user') {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $this->pdo->prepare("INSERT INTO pengguna (username, password, peran) VALUES (:u, :p, :r)");
        return $stmt->execute([
            ':u' => $username,
            ':p' => $hash,
            ':r' => $peran
        ]);
    }

    // Update password pengguna
    public function updatePassword($id_pengguna, $newPassword) {
        $hash = password_hash($newPassword, PASSWORD_DEFAULT);
        $stmt = $this->pdo->prepare("UPDATE pengguna SET password = :p WHERE id_pengguna = :id");
        return $stmt->execute([
            ':p' => $hash,
            ':id' => $id_pengguna
        ]);
    }
}
