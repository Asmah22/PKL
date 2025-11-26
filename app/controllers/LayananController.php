<?php
require_once __DIR__ . '/../models/LayananModel.php';
require_once __DIR__ . '/../helpers/auth.php';

class LayananController {
    private $model;

    public function __construct() {
        $this->model = new LayananModel();
    }

    // 🔹 daftar (semua user bisa lihat, wajib login)
    public function index() {
        requireLogin();

        $keyword = $_GET['q'] ?? null;
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $limit = 5;
        $offset = ($page - 1) * $limit;

        $totalData = $this->model->countAll($keyword);
        $totalPages = ($totalData > 0) ? ceil($totalData / $limit) : 1;

        $data = $this->model->getPaginated($limit, $offset, $keyword);
        include __DIR__ . '/../views/layanan/index.php';
    }

    // 🔹 tambah data (khusus admin)
    public function create() {
        requireAdmin();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->model->create($_POST);
            header('Location: ?route=layanan');
            exit;
        }
        $instansi = $this->model->getAllInstansiWithTempat();
        include __DIR__ . '/../views/layanan/create.php';
    }

    // 🔹 edit data (khusus admin)
    public function edit() {
        requireAdmin();

        $id = $_GET['id'] ?? null;
        if (!$id) { header('Location: ?route=layanan'); exit; }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->model->update($id, $_POST);
            header('Location: ?route=layanan');
            exit;
        }
        $item = $this->model->getById($id);
        $instansi = $this->model->getAllInstansiWithTempat();
        include __DIR__ . '/../views/layanan/edit.php';
    }

    // 🔹 hapus data (khusus admin)
    public function delete() {
        requireAdmin();

        $id = $_GET['id'] ?? null;
        if ($id) {
            $this->model->delete($id);
        }
        header('Location: ?route=layanan');
        exit;
    }

    // 🔹 detail data (semua user bisa lihat)
    public function show() {
        requireLogin();

        $id = $_GET['id'] ?? null;
        if (!$id) { header('Location: ?route=layanan'); exit; }
        $item = $this->model->getById($id);
        include __DIR__ . '/../views/layanan/show.php';
    }

    // 🔹 list AJAX (semua user bisa lihat)
    public function listAjax() {
        requireLogin();

        header('Content-Type: application/json');

        $keyword = $_GET['q'] ?? null;
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $limit = 5;
        $offset = ($page - 1) * $limit;

        $totalData = $this->model->countAll($keyword);
        $totalPages = ($totalData > 0) ? ceil($totalData / $limit) : 1;

        $data = $this->model->getPaginated($limit, $offset, $keyword);

        echo json_encode([
            'data' => $data,
            'totalPages' => $totalPages,
            'currentPage' => $page
        ]);
        exit;
    }
}
