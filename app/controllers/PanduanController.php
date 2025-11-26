<?php
class PanduanController {

    public function __construct() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    /**
     * 🔹 Halaman utama Panduan Penggunaan Aplikasi
     */
    public function index() {
        // Jika nanti panduan disimpan di database, bisa ambil di sini
        $data['judul'] = "Panduan Penggunaan Aplikasi";
        $data['deskripsi'] = "Panduan resmi penggunaan sistem pelayanan publik berbasis web.";

        // 🔹 Gunakan layout global agar Bootstrap dan sidebar aktif
        require_once __DIR__ . '/../views/layout/header.php';
        require_once __DIR__ . '/../views/panduan/index.php';
        require_once __DIR__ . '/../views/layout/footer.php';
    }
}
