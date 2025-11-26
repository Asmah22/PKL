<?php
require_once __DIR__ . '/../config/database.php';

class RiwayatVideoModel {
    private $db;
    public function __construct() {
        $database = new Database();
        $this->db = $database->pdo;
    }

    public function getPaginated($limit, $offset, $keyword = null) {
        if ($keyword) {
            $sql = "SELECT rv.*, l.nama_layanan, i.nama_instansi, t.nama_tempat
                    FROM riwayat_video rv
                    JOIN layanan l ON rv.id_layanan = l.id_layanan
                    JOIN instansi i ON l.id_instansi = i.id_instansi
                    JOIN tempat t ON i.id_tempat = t.id_tempat
                    WHERE l.nama_layanan LIKE :keyword OR rv.deskripsi LIKE :keyword OR i.nama_instansi LIKE :keyword OR t.nama_tempat LIKE :keyword
                    ORDER BY rv.id_riwayat DESC
                    LIMIT :limit OFFSET :offset";
            $stmt = $this->db->prepare($sql);
            $stmt->bindValue(':keyword', "%$keyword%", PDO::PARAM_STR);
            $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
            $stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
            $stmt->execute();
        } else {
            $sql = "SELECT rv.*, l.nama_layanan, i.nama_instansi, t.nama_tempat
                    FROM riwayat_video rv
                    JOIN layanan l ON rv.id_layanan = l.id_layanan
                    JOIN instansi i ON l.id_instansi = i.id_instansi
                    JOIN tempat t ON i.id_tempat = t.id_tempat
                    ORDER BY rv.id_riwayat DESC
                    LIMIT :limit OFFSET :offset";
            $stmt = $this->db->prepare($sql);
            $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
            $stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
            $stmt->execute();
        }
        return $stmt->fetchAll();
    }

    public function countAll($keyword = null) {
        if ($keyword) {
            $sql = "SELECT COUNT(*) as total
                    FROM riwayat_video rv
                    JOIN layanan l ON rv.id_layanan = l.id_layanan
                    JOIN instansi i ON l.id_instansi = i.id_instansi
                    JOIN tempat t ON i.id_tempat = t.id_tempat
                    WHERE l.nama_layanan LIKE :keyword OR rv.deskripsi LIKE :keyword OR i.nama_instansi LIKE :keyword OR t.nama_tempat LIKE :keyword";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':keyword' => "%$keyword%"]);
        } else {
            $stmt = $this->db->query("SELECT COUNT(*) as total FROM riwayat_video");
        }
        return $stmt->fetch()['total'];
    }

    public function getById($id) {
        $stmt = $this->db->prepare("SELECT rv.*, l.nama_layanan FROM riwayat_video rv JOIN layanan l ON rv.id_layanan = l.id_layanan WHERE rv.id_riwayat = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function create($data) {
        $sql = "INSERT INTO riwayat_video (id_layanan, link_video, tanggal, deskripsi, status) VALUES (:id_layanan, :link_video, :tanggal, :deskripsi, :status)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':id_layanan' => $data['id_layanan'],
            ':link_video' => $data['link_video'],
            ':tanggal' => $data['tanggal'],
            ':deskripsi' => $data['deskripsi'],
            ':status' => $data['status']
        ]);
    }

    public function update($id, $data) {
        $sql = "UPDATE riwayat_video SET id_layanan=:id_layanan, link_video=:link_video, tanggal=:tanggal, deskripsi=:deskripsi, status=:status WHERE id_riwayat=:id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':id_layanan' => $data['id_layanan'],
            ':link_video' => $data['link_video'],
            ':tanggal' => $data['tanggal'],
            ':deskripsi' => $data['deskripsi'],
            ':status' => $data['status'],
            ':id' => $id
        ]);
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM riwayat_video WHERE id_riwayat = ?");
        return $stmt->execute([$id]);
    }

    public function getAllLayanan() {
        $stmt = $this->db->query("SELECT id_layanan, nama_layanan FROM layanan ORDER BY nama_layanan");
        return $stmt->fetchAll();
    }
}
