<?php
// app/models/ReportModel.php

$configPath = __DIR__ . '/../config/database.php';
if (!file_exists($configPath)) {
    exit("❌ File database.php tidak ditemukan di: {$configPath}");
}
require_once $configPath;

class ReportModel {
    private $pdo;

    public function __construct() {
        try {
            $db = new Database();
            $this->pdo = $db->pdo;
        } catch (PDOException $e) {
            exit("❌ Koneksi database gagal: " . $e->getMessage());
        }
    }

    /* ============================================================
     * 🟢 Report 1: Data Tempat & Instansi
     * ============================================================ */
    public function getTempatInstansi() {
        try {
            $sql = "SELECT 
                        i.id_instansi, 
                        i.nama_instansi, 
                        t.nama_tempat, 
                        t.alamat, 
                        t.jam_operasional, 
                        i.kontak
                    FROM instansi i
                    LEFT JOIN tempat t ON i.id_tempat = t.id_tempat
                    ORDER BY t.nama_tempat ASC";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute();
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            return $this->handleError('Tempat & Instansi', $e);
        }
    }

    /* ============================================================
     * 🟢 Report 2: Daftar Layanan per Instansi (✅ sudah tampil id_layanan)
     * ============================================================ */
    public function getLayananPerInstansi() {
        try {
            $sql = "SELECT 
                        l.id_layanan,
                        l.nama_layanan,
                        i.nama_instansi,
                        COALESCE(i.kontak, '-') AS kontak
                    FROM layanan l
                    LEFT JOIN instansi i ON l.id_instansi = i.id_instansi
                    ORDER BY l.id_layanan ASC";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute();
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            return $this->handleError('Layanan per Instansi', $e);
        }
    }

    /* ============================================================
     * 🟢 Report 3: Riwayat Video Layanan
     * ============================================================ */
    public function getRiwayatVideo() {
        try {
            $sql = "SELECT 
                        v.id_riwayat, 
                        COALESCE(l.nama_layanan, '-') AS nama_layanan,
                        COALESCE(i.nama_instansi, '-') AS nama_instansi,
                        COALESCE(v.deskripsi, '-') AS deskripsi,
                        COALESCE(v.link_video, '-') AS link_video,
                        COALESCE(v.status, '-') AS status,
                        DATE_FORMAT(v.tanggal, '%d-%m-%Y') AS tanggal_upload
                    FROM riwayat_video v
                    LEFT JOIN layanan l ON v.id_layanan = l.id_layanan
                    LEFT JOIN instansi i ON l.id_instansi = i.id_instansi
                    ORDER BY v.tanggal DESC";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute();
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            return $this->handleError('Riwayat Video', $e);
        }
    }

    /* ============================================================
     * 🟢 Report 4: Aktivitas Pengguna
     * ============================================================ */
    public function getAktivitasPengguna() {
        try {
            $sql = "SELECT 
                        id_pengguna, 
                        username, 
                        COALESCE(peran, '-') AS role, 
                        COALESCE(DATE_FORMAT(created_at, '%d-%m-%Y %H:%i'), '-') AS last_login
                    FROM pengguna
                    ORDER BY created_at DESC";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute();
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            return $this->handleError('Aktivitas Pengguna', $e);
        }
    }

    /* ============================================================
     * 🟢 Report 5: Rekap Instansi – Layanan – Video
     * ============================================================ */
    public function getRekapILV() {
    try {
        $sql = "SELECT 
                    l.id_layanan, 
                    i.nama_instansi, 
                    l.nama_layanan, 
                    COALESCE(v.link_video, '-') AS link_video,
                    COALESCE(v.status, '-') AS status
                FROM instansi i
                LEFT JOIN layanan l ON l.id_instansi = i.id_instansi
                LEFT JOIN riwayat_video v ON v.id_layanan = l.id_layanan
                ORDER BY i.nama_instansi ASC, l.nama_layanan ASC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        return $this->handleError('Rekap ILV', $e);
    }
}


    /* ============================================================
     * 🛠️ Helper Error Handler
     * ============================================================ */
    private function handleError($context, $e) {
        error_log("❌ Gagal mengambil data {$context}: " . $e->getMessage());
        return []; // biar tidak crash
    }
}
