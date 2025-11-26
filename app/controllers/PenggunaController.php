<?php
require_once __DIR__ . '/../config/database.php';

class PenggunaController {
    private $db;

    public function __construct() {
        $this->db = (new Database())->pdo;
    }

    /**
     * 🔹 Halaman utama Data Pengguna
     * Menampilkan tabel pengguna + form pencarian (Bootstrap aktif)
     */
    public function index() {
        $search = $_GET['search'] ?? '';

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
        $data['pengguna'] = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // ✅ Gunakan layout utama agar Bootstrap & sidebar aktif
        require_once __DIR__ . '/../views/layout/header.php';
        require_once __DIR__ . '/../views/pengguna/index.php';
        require_once __DIR__ . '/../views/layout/footer.php';
    }

    /**
     * 🔹 AJAX Realtime Search
     * Dipanggil lewat fetch() di view pengguna/index.php
     */
    public function searchAjax() {
        $keyword = trim($_GET['keyword'] ?? '');

        // Query pencarian realtime
        $stmt = $this->db->prepare("
            SELECT * FROM pengguna 
            WHERE username LIKE :keyword OR peran LIKE :keyword 
            ORDER BY created_at DESC
        ");
        $stmt->bindValue(':keyword', "%$keyword%");
        $stmt->execute();
        $users = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // 🔹 Kembalikan HTML <tr> saja agar bisa disisipkan langsung di tabel via JS
        if (!empty($users)) {
            $no = 1;
            foreach ($users as $user) {
                echo "
                <tr>
                  <td class='text-center'>{$no}</td>
                  <td>" . htmlspecialchars($user['username']) . "</td>
                  <td class='text-center'>
                    <span class='badge bg-" . ($user['peran'] === 'admin' ? 'primary' : 'secondary') . "'>
                      " . htmlspecialchars(ucfirst($user['peran'])) . "
                    </span>
                  </td>
                  <td class='text-center'>" .
                    (!empty($user['created_at']) 
                      ? date('d-m-Y', strtotime($user['created_at'])) 
                      : '-') . "
                  </td>
                </tr>";
                $no++;
            }
        } else {
            echo "
            <tr>
              <td colspan='4' class='text-center text-muted py-3'>
                <i class='bi bi-info-circle'></i> Tidak ditemukan hasil untuk pencarian ini.
              </td>
            </tr>";
        }

        exit; // hentikan agar tidak include layout
    }

    /**
     * 🔹 Export ke Excel
     * Menyimpan data pengguna ke file .xls
     */
    public function exportExcel() {
        $stmt = $this->db->query("SELECT * FROM pengguna ORDER BY created_at DESC");
        $data = $stmt->fetchAll();

        header("Content-Type: application/vnd.ms-excel");
        header("Content-Disposition: attachment; filename=data_pengguna.xls");

        echo "No\tUsername\tPeran\tTanggal Daftar\n";
        $no = 1;
        foreach ($data as $row) {
            echo "{$no}\t{$row['username']}\t{$row['peran']}\t{$row['created_at']}\n";
            $no++;
        }
        exit;
    }
}
