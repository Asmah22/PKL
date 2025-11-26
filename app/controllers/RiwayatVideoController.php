<?php
require_once __DIR__ . '/../models/RiwayatVideoModel.php';
require_once __DIR__ . '/../helpers/auth.php';

class RiwayatVideoController {
    private $model;
    private $limit_default = 5;

    public function __construct() {
        $this->model = new RiwayatVideoModel();
    }

    // 🔹 Daftar (hanya login)
    public function index() {
        requireLogin();
        include __DIR__ . '/../views/riwayat_video/index.php';
    }

    // 🔹 Redirect helper
    private function redirect($route = 'riwayat_video') {
        header('Location: ?route=' . $route);
        exit;
    }

    // 🔹 Sanitasi input
    private function sanitize(array $data) {
        return [
            'id_layanan' => isset($data['id_layanan']) ? (int)$data['id_layanan'] : null,
            'link_video' => isset($data['link_video']) ? trim($data['link_video']) : '',
            'tanggal'    => isset($data['tanggal']) ? $data['tanggal'] : date('Y-m-d'),
            'deskripsi'  => isset($data['deskripsi']) ? trim($data['deskripsi']) : '',
            'status'     => (isset($data['status']) && in_array(strtolower($data['status']), ['aktif','nonaktif']))
                            ? strtolower($data['status'])
                            : 'nonaktif',
        ];
    }

    // 🔹 Create (khusus admin)
    public function create() {
        requireAdmin();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $payload = $this->sanitize($_POST);

            if (empty($payload['id_layanan']) || empty($payload['link_video']) || empty($payload['tanggal'])) {
                if (session_status() === PHP_SESSION_NONE) session_start();
                $_SESSION['flash_error'] = 'Lengkapi field yang wajib (layanan, link video, tanggal).';
                $this->redirect('riwayat_video&action=create');
            }

            try {
                $this->model->create($payload);
            } catch (Exception $e) {
                error_log('RiwayatVideo create error: '.$e->getMessage());
                if (session_status() === PHP_SESSION_NONE) session_start();
                $_SESSION['flash_error'] = 'Gagal menyimpan data. Cek log.';
            }

            $this->redirect('riwayat_video');
        }

        $layanan = $this->model->getAllLayanan();
        include __DIR__ . '/../views/riwayat_video/create.php';
    }

    // 🔹 Edit (khusus admin)
    public function edit() {
        requireAdmin();

        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if (!$id) { $this->redirect('riwayat_video'); }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $payload = $this->sanitize($_POST);

            try {
                $this->model->update($id, $payload);
            } catch (Exception $e) {
                error_log('RiwayatVideo update error: '.$e->getMessage());
                if (session_status() === PHP_SESSION_NONE) session_start();
                $_SESSION['flash_error'] = 'Gagal memperbarui data.';
            }

            $this->redirect('riwayat_video');
        }

        $item = $this->model->getById($id);
        if (!$item) { $this->redirect('riwayat_video'); }

        $layanan = $this->model->getAllLayanan();
        include __DIR__ . '/../views/riwayat_video/edit.php';
    }

    // 🔹 Delete (khusus admin)
    public function delete() {
        requireAdmin();

        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if ($id) {
            try {
                $this->model->delete($id);
            } catch (Exception $e) {
                error_log('RiwayatVideo delete error: '.$e->getMessage());
            }
        }
        $this->redirect('riwayat_video');
    }

    // 🔹 Detail (semua login bisa lihat)
    public function show() {
        requireLogin();

        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if (!$id) { $this->redirect('riwayat_video'); }

        $item = $this->model->getById($id);
        if (!$item) { $this->redirect('riwayat_video'); }

        include __DIR__ . '/../views/riwayat_video/show.php';
    }

    // 🔹 List AJAX (semua login bisa lihat)
    public function listAjax() {
        requireLogin();
        header('Content-Type: application/json; charset=utf-8');

        $keyword = isset($_GET['q']) ? trim($_GET['q']) : '';
        $page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
        $limit = $this->limit_default;
        $offset = ($page - 1) * $limit;

        try {
            $totalData = $this->model->countAll($keyword);
            $totalPages = ($totalData > 0) ? (int)ceil($totalData / $limit) : 1;
            $data = $this->model->getPaginated($limit, $offset, $keyword);

            echo json_encode([
                'data' => $data,
                'totalPages' => $totalPages,
                'currentPage' => $page
            ]);
        } catch (Exception $e) {
            error_log('RiwayatVideo listAjax error: '.$e->getMessage());
            http_response_code(500);
            echo json_encode(['error' => 'Terjadi kesalahan pada server.']);
        }

        exit;
    }
}
