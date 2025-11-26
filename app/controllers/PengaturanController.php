<?php
require_once __DIR__ . '/../config/database.php';

class PengaturanController {
    private $db;

    public function __construct() {
        $this->db = (new Database())->pdo;
        if (session_status() === PHP_SESSION_NONE) session_start();
    }

    /**
     * 🔹 Halaman utama pengaturan aplikasi
     */
    public function index() {
        // Nilai default (bisa dikembangkan ambil dari tabel 'pengaturan' nanti)
        $data['app_name'] = 'Aplikasi Pelayanan Publik';
        $data['admin_email'] = 'admin@pelayanan.go.id';

        // 🔹 Panggil layout global (Bootstrap + Sidebar aktif)
        require_once __DIR__ . '/../views/layout/header.php';
        require_once __DIR__ . '/../views/pengaturan/index.php';
        require_once __DIR__ . '/../views/layout/footer.php';
    }

    /**
     * 🔹 Simpan pengaturan sistem
     * (Saat ini hanya simulasi, belum tersimpan di database)
     */
    public function simpan() {
        $_SESSION['message'] = "✅ Pengaturan berhasil disimpan (simulasi, belum disimpan ke database).";
        header("Location: ?route=pengaturan");
        exit;
    }

    /**
     * 🔹 Ubah password akun pengguna yang sedang login
     */
    public function ubahPassword() {
        $lama = $_POST['password_lama'] ?? '';
        $baru = $_POST['password_baru'] ?? '';
        $konfirmasi = $_POST['password_konfirmasi'] ?? '';
        $username = $_SESSION['user']['username'] ?? '';

        // 🔸 Validasi kesamaan password baru & konfirmasi
        if ($baru !== $konfirmasi) {
            $_SESSION['error'] = "❌ Konfirmasi password tidak sama.";
            header("Location: ?route=pengaturan");
            exit;
        }

        // 🔸 Ambil data user dari database
        $stmt = $this->db->prepare("SELECT password FROM pengguna WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        if ($user && password_verify($lama, $user['password'])) {
            // 🔸 Update password baru
            $newHash = password_hash($baru, PASSWORD_BCRYPT);
            $update = $this->db->prepare("UPDATE pengguna SET password = ? WHERE username = ?");
            $update->execute([$newHash, $username]);

            $_SESSION['message'] = "✅ Password berhasil diperbarui.";
        } else {
            $_SESSION['error'] = "❌ Password lama salah.";
        }

        header("Location: ?route=pengaturan");
        exit;
    }
}
