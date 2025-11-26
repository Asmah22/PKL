<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../helpers/auth.php';

class DashboardController
{
    private $db;

    public function __construct()
    {
        // 🔹 Inisialisasi koneksi database langsung
        $this->db = (new Database())->pdo;
    }

    public function index()
    {
        requireLogin(); // pastikan login

        $bulan = $_GET['bulan'] ?? null;
        $tahun = $_GET['tahun'] ?? null;

        // =============================
        // 📊 TOTAL DATA
        // =============================
        $data['total_tempat'] = (int)$this->db->query("SELECT COUNT(*) FROM tempat")->fetchColumn();
        $data['total_instansi'] = (int)$this->db->query("SELECT COUNT(*) FROM instansi")->fetchColumn();
        $data['total_layanan'] = (int)$this->db->query("SELECT COUNT(*) FROM layanan")->fetchColumn();

        // =============================
        // 📅 DAFTAR TAHUN (riwayat_video)
        // =============================
        $stmt = $this->db->query("SELECT DISTINCT YEAR(tanggal) AS tahun FROM riwayat_video ORDER BY tahun DESC");
        $data['daftar_tahun'] = $stmt->fetchAll(PDO::FETCH_COLUMN);

        // =============================
        // 📈 VIDEO / LAYANAN PER BULAN
        // =============================
        $sql = "
            SELECT 
                YEAR(rv.tanggal) AS tahun,
                MONTH(rv.tanggal) AS bulan_angka,
                COUNT(*) AS total
            FROM riwayat_video rv
            WHERE 1=1
        ";

        $params = [];
        if (!empty($bulan)) {
            $sql .= " AND MONTH(rv.tanggal) = :bulan";
            $params[':bulan'] = $bulan;
        }
        if (!empty($tahun)) {
            $sql .= " AND YEAR(rv.tanggal) = :tahun";
            $params[':tahun'] = $tahun;
        }

        // Gunakan GROUP BY dengan kolom fungsi agar aman dari ONLY_FULL_GROUP_BY
        $sql .= " GROUP BY YEAR(rv.tanggal), MONTH(rv.tanggal)
                  ORDER BY YEAR(rv.tanggal), MONTH(rv.tanggal)";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $data['layanan_per_bulan'] = [];

        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $data['layanan_per_bulan'][] = [
                'bulan' => $this->namaBulan((int)$row['bulan_angka']),
                'total' => (int)$row['total']
            ];
        }

        // Fallback agar tidak kosong
        if (empty($data['layanan_per_bulan'])) {
            $data['layanan_per_bulan'][] = ['bulan' => date('F'), 'total' => 0];
        }

        // =============================
        // 📊 LAYANAN PER INSTANSI
        // =============================
        $stmt = $this->db->prepare("
            SELECT 
                i.nama_instansi,
                COUNT(l.id_layanan) AS total_layanan
            FROM instansi i
            LEFT JOIN layanan l ON i.id_instansi = l.id_instansi
            GROUP BY i.id_instansi, i.nama_instansi
            ORDER BY total_layanan DESC
        ");
        $stmt->execute();
        $data['layanan_per_instansi'] = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if (empty($data['layanan_per_instansi'])) {
            $data['layanan_per_instansi'][] = ['nama_instansi' => 'Belum Ada Data', 'total_layanan' => 0];
        }

        // =============================
        // 🥧 INSTANSI PER TEMPAT
        // =============================
        $stmt = $this->db->prepare("
            SELECT 
                t.nama_tempat,
                COUNT(i.id_instansi) AS total_instansi
            FROM tempat t
            LEFT JOIN instansi i ON t.id_tempat = i.id_tempat
            GROUP BY t.id_tempat, t.nama_tempat
            ORDER BY total_instansi DESC
        ");
        $stmt->execute();
        $data['instansi_per_tempat'] = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if (empty($data['instansi_per_tempat'])) {
            $data['instansi_per_tempat'][] = ['nama_tempat' => 'Belum Ada', 'total_instansi' => 0];
        }

        // =============================
        // 🖥️ TAMPILKAN VIEW
        // =============================
        include __DIR__ . '/../views/layout/header.php';
        include __DIR__ . '/../views/dashboard/index.php';
        include __DIR__ . '/../views/layout/footer.php';
    }

    // 🔹 Helper nama bulan
    private function namaBulan($angka)
    {
        $bulan = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        ];
        return $bulan[$angka] ?? $angka;
    }
}
