<?php
require_once __DIR__ . '/../models/TempatModel.php';
require_once __DIR__ . '/../helpers/auth.php';

class TempatController {
    private $model;

    public function __construct() {
        $this->model = new TempatModel();
    }

    /* ====================================================
     * INDEX — Semua user bisa lihat
     * ==================================================== */
    public function index() {
        requireLogin();
        include __DIR__ . '/../views/tempat/index.php';
    }

    /* ====================================================
     * LIST AJAX — Semua user bisa lihat
     * ==================================================== */
    public function listAjax() {
        requireLogin();
        header('Content-Type: application/json; charset=utf-8');

        // Pastikan tidak ada output lain sebelum JSON
        ob_clean();

        try {
            $keyword = $_GET['q'] ?? '';
            $page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
            $limit = 5;
            $offset = ($page - 1) * $limit;

            $totalData = $this->model->countAll($keyword);
            $totalPages = max(1, ceil($totalData / $limit));
            $data = $this->model->getPaginated($limit, $offset, $keyword);

            echo json_encode([
                'status' => 'success',
                'data' => $data,
                'totalPages' => $totalPages,
                'currentPage' => $page
            ]);
        } catch (Throwable $e) {
            // Tangani error JSON agar tidak kosong
            echo json_encode([
                'status' => 'error',
                'message' => $e->getMessage(),
                'data' => [],
                'totalPages' => 1,
                'currentPage' => 1
            ]);
        }

        exit;
    }

    /* ====================================================
     * DETAIL — Semua user bisa lihat
     * ==================================================== */
    public function show() {
        requireLogin();
        $id = $_GET['id'] ?? null;
        if (!$id) {
            header("Location: ?route=tempat");
            exit;
        }

        $item = $this->model->getById($id);
        include __DIR__ . '/../views/tempat/show.php';
    }

    /* ====================================================
     * CREATE, EDIT, DELETE — hanya admin
     * ==================================================== */
    public function create() {
        requireAdmin();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->model->create($_POST);
            header("Location: ?route=tempat");
            exit;
        }
        include __DIR__ . '/../views/tempat/create.php';
    }

    public function edit() {
        requireAdmin();
        $id = $_GET['id'] ?? null;
        if (!$id) {
            header("Location: ?route=tempat");
            exit;
        }
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->model->update($id, $_POST);
            header("Location: ?route=tempat");
            exit;
        }
        $item = $this->model->getById($id);
        include __DIR__ . '/../views/tempat/edit.php';
    }

    public function delete() {
        requireAdmin();
        $id = $_GET['id'] ?? null;
        if ($id) $this->model->delete($id);
        header("Location: ?route=tempat");
        exit;
    }
}
