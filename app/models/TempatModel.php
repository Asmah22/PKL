<?php
require_once __DIR__ . '/../config/database.php';

class TempatModel {
    private $db;

    public function __construct() {
        $database = new Database();
        $this->db = $database->pdo;
    }

    public function getPaginated($limit, $offset, $keyword = null) {
        try {
            if ($keyword) {
                $sql = "SELECT * FROM tempat 
                        WHERE nama_tempat LIKE :keyword OR alamat LIKE :keyword OR deskripsi LIKE :keyword
                        ORDER BY id_tempat DESC 
                        LIMIT :limit OFFSET :offset";
                $stmt = $this->db->prepare($sql);
                $stmt->bindValue(':keyword', "%$keyword%", PDO::PARAM_STR);
            } else {
                $sql = "SELECT * FROM tempat ORDER BY id_tempat DESC LIMIT :limit OFFSET :offset";
                $stmt = $this->db->prepare($sql);
            }

            $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
            $stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
            $stmt->execute();

            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Throwable $e) {
            return [];
        }
    }

    public function countAll($keyword = null) {
        if ($keyword) {
            $sql = "SELECT COUNT(*) AS total FROM tempat 
                    WHERE nama_tempat LIKE :keyword OR alamat LIKE :keyword OR deskripsi LIKE :keyword";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':keyword' => "%$keyword%"]);
        } else {
            $stmt = $this->db->query("SELECT COUNT(*) AS total FROM tempat");
        }
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return (int)$result['total'];
    }

    public function getById($id) {
        $stmt = $this->db->prepare("SELECT * FROM tempat WHERE id_tempat = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($data) {
        $stmt = $this->db->prepare("
            INSERT INTO tempat (nama_tempat, alamat, jam_operasional, deskripsi, link_maps)
            VALUES (:nama, :alamat, :jam, :deskripsi, :link_maps)
        ");
        return $stmt->execute([
            ':nama' => $data['nama_tempat'],
            ':alamat' => $data['alamat'],
            ':jam' => $data['jam_operasional'],
            ':deskripsi' => $data['deskripsi'],
            ':link_maps' => $data['link_maps']
        ]);
    }

    public function update($id, $data) {
        $stmt = $this->db->prepare("
            UPDATE tempat SET nama_tempat=:nama, alamat=:alamat, jam_operasional=:jam,
            deskripsi=:deskripsi, link_maps=:link_maps WHERE id_tempat=:id
        ");
        return $stmt->execute([
            ':nama' => $data['nama_tempat'],
            ':alamat' => $data['alamat'],
            ':jam' => $data['jam_operasional'],
            ':deskripsi' => $data['deskripsi'],
            ':link_maps' => $data['link_maps'],
            ':id' => $id
        ]);
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM tempat WHERE id_tempat = ?");
        return $stmt->execute([$id]);
    }
}
