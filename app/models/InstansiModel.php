<?php
require_once __DIR__ . '/../config/database.php';

class InstansiModel {
    private $db;
    public function __construct() {
        $database = new Database();
        $this->db = $database->pdo;
    }

    // Get paginated (dengan optional keyword)
    public function getPaginated($limit, $offset, $keyword = null) {
        if ($keyword) {
            $sql = "SELECT i.*, t.nama_tempat
                    FROM instansi i
                    JOIN tempat t ON i.id_tempat = t.id_tempat
                    WHERE i.nama_instansi LIKE :keyword OR i.deskripsi LIKE :keyword OR t.nama_tempat LIKE :keyword
                    ORDER BY i.id_instansi DESC
                    LIMIT :limit OFFSET :offset";
            $stmt = $this->db->prepare($sql);
            $stmt->bindValue(':keyword', "%$keyword%", PDO::PARAM_STR);
            $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
            $stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
            $stmt->execute();
        } else {
            $sql = "SELECT i.*, t.nama_tempat
                    FROM instansi i
                    JOIN tempat t ON i.id_tempat = t.id_tempat
                    ORDER BY i.id_instansi DESC
                    LIMIT :limit OFFSET :offset";
            $stmt = $this->db->prepare($sql);
            $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
            $stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
            $stmt->execute();
        }
        return $stmt->fetchAll();
    }

    // Hitung total (untuk pagination)
    public function countAll($keyword = null) {
        if ($keyword) {
            $sql = "SELECT COUNT(*) as total
                    FROM instansi i
                    JOIN tempat t ON i.id_tempat = t.id_tempat
                    WHERE i.nama_instansi LIKE :keyword OR i.deskripsi LIKE :keyword OR t.nama_tempat LIKE :keyword";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':keyword' => "%$keyword%"]);
        } else {
            $stmt = $this->db->query("SELECT COUNT(*) as total FROM instansi");
        }
        return $stmt->fetch()['total'];
    }

    public function getById($id) {
        $stmt = $this->db->prepare("SELECT i.*, t.nama_tempat FROM instansi i JOIN tempat t ON i.id_tempat=t.id_tempat WHERE i.id_instansi = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function create($data) {
        $sql = "INSERT INTO instansi (id_tempat, nama_instansi, deskripsi, kontak, link_video)
                VALUES (:id_tempat, :nama_instansi, :deskripsi, :kontak, :link_video)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':id_tempat' => $data['id_tempat'],
            ':nama_instansi' => $data['nama_instansi'],
            ':deskripsi' => $data['deskripsi'],
            ':kontak' => $data['kontak'],
            ':link_video' => $data['link_video']
        ]);
    }

    public function update($id, $data) {
        $sql = "UPDATE instansi SET id_tempat=:id_tempat, nama_instansi=:nama_instansi, deskripsi=:deskripsi, kontak=:kontak, link_video=:link_video WHERE id_instansi=:id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':id_tempat' => $data['id_tempat'],
            ':nama_instansi' => $data['nama_instansi'],
            ':deskripsi' => $data['deskripsi'],
            ':kontak' => $data['kontak'],
            ':link_video' => $data['link_video'],
            ':id' => $id
        ]);
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM instansi WHERE id_instansi = ?");
        return $stmt->execute([$id]);
    }

    // Untuk form select: ambil semua tempat
    public function getAllTempat() {
        $stmt = $this->db->query("SELECT * FROM tempat ORDER BY nama_tempat ASC");
        return $stmt->fetchAll();
    }
}
