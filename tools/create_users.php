<?php
require_once __DIR__ . '/../app/config/database.php';

$db = new Database();   // buat instance
$pdo = $db->pdo;        // ambil koneksi PDO dari property public $pdo

function createUser($pdo, $username, $password, $peran) {
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("INSERT INTO pengguna (username, password, peran) VALUES (?, ?, ?)");
    $stmt->execute([$username, $hash, $peran]);
}

// Tambahkan akun admin & user
createUser($pdo, "admin", "admin123", "admin");
createUser($pdo, "user1", "user123", "user");

echo "✅ Akun admin & user berhasil dibuat!";
