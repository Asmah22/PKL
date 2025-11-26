<?php
require_once __DIR__ . '/../config/database.php';

class LayananModel {
    private $db;
    public function __construct() {
        $database = new Database();
        $this->db = $database->pdo;
    }

    public function getPaginated($limit, $offset, $keyword = null) {
        if ($keyword) {
            $sql = "SELECT l.*, i.nama_instansi, t.nama_tempat
                    FROM layanan l
                    JOIN instansi i ON l.id_instansi = i.id_instansi
                    JOIN tempat t ON i.id_tempat = t.id_tempat
                    WHERE l.nama_layanan LIKE :keyword OR l.deskripsi LIKE :keyword OR i.nama_instansi LIKE :keyword OR t.nama_tempat LIKE :keyword
                    ORDER BY l.id_layanan DESC
                    LIMIT :limit OFFSET :offset";
            $stmt = $this->db->prepare($sql);
            $stmt->bindValue(':keyword', "%$keyword%", PDO::PARAM_STR);
            $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
            $stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
            $stmt->execute();
        } else {
            $sql = "SELECT l.*, i.nama_instansi, t.nama_tempat
                    FROM layanan l
                    JOIN instansi i ON l.id_instansi = i.id_instansi
                    JOIN tempat t ON i.id_tempat = t.id_tempat
                    ORDER BY l.id_layanan DESC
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
                    FROM layanan l
                    JOIN instansi i ON l.id_instansi = i.id_instansi
                    JOIN tempat t ON i.id_tempat = t.id_tempat
                    WHERE l.nama_layanan LIKE :keyword OR l.deskripsi LIKE :keyword OR i.nama_instansi LIKE :keyword OR t.nama_tempat LIKE :keyword";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':keyword' => "%$keyword%"]);
        } else {
            $stmt = $this->db->query("SELECT COUNT(*) as total FROM layanan");
        }
        return $stmt->fetch()['total'];
    }

    public function getById($id) {
        $stmt = $this->db->prepare("SELECT l.*, i.nama_instansi, t.nama_tempat FROM layanan l JOIN instansi i ON l.id_instansi=i.id_instansi JOIN tempat t ON i.id_tempat=t.id_tempat WHERE l.id_layanan = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function create($data) {
        $sql = "INSERT INTO layanan (id_instansi, nama_layanan, deskripsi, persyaratan, alur_layanan, link_video)
                VALUES (:id_instansi, :nama_layanan, :deskripsi, :persyaratan, :alur_layanan, :link_video)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':id_instansi' => $data['id_instansi'],
            ':nama_layanan' => $data['nama_layanan'],
            ':deskripsi' => $data['deskripsi'],
            ':persyaratan' => $data['persyaratan'],
            ':alur_layanan' => $data['alur_layanan'],
            ':link_video' => $data['link_video']
        ]);
    }

    public function update($id, $data) {
        $sql = "UPDATE layanan SET id_instansi=:id_instansi, nama_layanan=:nama_layanan, deskripsi=:deskripsi, persyaratan=:persyaratan, alur_layanan=:alur_layanan, link_video=:link_video WHERE id_layanan=:id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':id_instansi' => $data['id_instansi'],
            ':nama_layanan' => $data['nama_layanan'],
            ':deskripsi' => $data['deskripsi'],
            ':persyaratan' => $data['persyaratan'],
            ':alur_layanan' => $data['alur_layanan'],
            ':link_video' => $data['link_video'],
            ':id' => $id
        ]);
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM layanan WHERE id_layanan = ?");
        return $stmt->execute([$id]);
    }

    // untuk form select: ambil semua instansi
    public function getAllInstansiWithTempat() {
        $stmt = $this->db->query("SELECT i.id_instansi, i.nama_instansi, t.nama_tempat FROM instansi i JOIN tempat t ON i.id_tempat = t.id_tempat ORDER BY t.nama_tempat, i.nama_instansi");
        return $stmt->fetchAll();
    }
}
