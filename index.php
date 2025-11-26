<?php
/**
 * =====================================
 * 🚀 ENTRY POINT UTAMA APLIKASI PELAYANAN PUBLIK
 * =====================================
 */

// Bersihkan buffer agar output rapi
while (ob_get_level()) ob_end_clean();
ob_start();

require_once __DIR__ . '/app/config/config.php';
if (session_status() === PHP_SESSION_NONE) session_start();

/* ====================== 🔒 CEK SESSION DAN TIMEOUT ====================== */
if (isset($_SESSION['user'])) {
    $currentHost = $_SERVER['HTTP_HOST'] ?? '';
    $savedHost   = $_SESSION['user']['session_host'] ?? null;

    if (!$savedHost) {
        $_SESSION['user']['session_host'] = $currentHost;
    } elseif ($savedHost !== $currentHost) {
        session_unset();
        session_destroy();
        header("Location: ?route=login&expired=1");
        exit;
    }
}

$SESSION_TIMEOUT = 1800;
if (isset($_SESSION['user'])) {
    if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity']) > $SESSION_TIMEOUT) {
        session_unset();
        session_destroy();
        header("Location: ?route=login&expired=1");
        exit;
    }
    $_SESSION['last_activity'] = time();
}

/* ====================== ⚙️ DEVELOPMENT MODE ====================== */
$developmentMode = true;
if ($developmentMode) {
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', 0);
    error_reporting(0);
}

/* ====================== 📦 LOAD CONTROLLERS ====================== */
require_once __DIR__ . '/app/controllers/TempatController.php';
require_once __DIR__ . '/app/controllers/InstansiController.php';
require_once __DIR__ . '/app/controllers/LayananController.php';
require_once __DIR__ . '/app/controllers/RiwayatVideoController.php';
require_once __DIR__ . '/app/controllers/ReportController.php';
require_once __DIR__ . '/app/controllers/PenggunaController.php';
require_once __DIR__ . '/app/controllers/PengaturanController.php';
require_once __DIR__ . '/app/controllers/PanduanController.php';
require_once __DIR__ . '/app/controllers/TentangSayaController.php';
require_once __DIR__ . '/app/controllers/DashboardController.php';
require_once __DIR__ . '/app/controllers/AuthController.php';

/* ====================== 🚦 ROUTING ====================== */
$route  = $_GET['route'] ?? '';
$action = $_GET['action'] ?? 'index';
$role   = $_SESSION['user']['peran'] ?? null;

/* ====================== 🧭 REDIRECT AWAL ====================== */
if ($route === '' || $route === null) {
    header("Location: " . (isset($_SESSION['user']) ? "?route=dashboard" : "?route=login"));
    exit;
}

/* ====================== ✅ CEK LOGIN ====================== */
/*
  Perubahan kecil: jika request adalah AJAX (fetch/X-Requested-With),
  jangan redirect HTML ke login — kembalikan JSON + status 401 agar
  client-side bisa menanganinya (mis. menampilkan pesan / redirect JS).
*/
$isAjax = !empty($_SERVER['HTTP_X_REQUESTED_WITH']) &&
          strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';

if (!isset($_SESSION['user']) && $route !== 'login') {
    if ($isAjax) {
        http_response_code(401);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['ok' => false, 'message' => 'Unauthorized — session expired atau belum login.']);
        exit;
    } else {
        header("Location: ?route=login");
        exit;
    }
}

/* ====================== PEMETAAN ROUTE ====================== */
switch ($route) {
    case 'login': (new AuthController())->login(); break;
    case 'logout': (new AuthController())->logout(); break;
    case 'dashboard': (new DashboardController())->index(); break;

    /* ======================= MENU UTAMA ======================= */
    case 'tempat':
        $controller = new TempatController();
        match ($action) {
            // semua role (admin + user) boleh akses AJAX & show
            'listAjax' => $controller->listAjax(),
            'show'     => $controller->show(),

            // CRUD hanya admin
            'create'   => $role === 'admin' ? $controller->create() : $controller->index(),
            'edit'     => $role === 'admin' ? $controller->edit() : $controller->index(),
            'delete'   => $role === 'admin' ? $controller->delete() : $controller->index(),

            default    => $controller->index(),
        };
        break;

    case 'instansi':
        $controller = new InstansiController();
        match ($action) {
            'listAjax' => $controller->listAjax(),
            'show'     => $controller->show(),
            'create'   => $role === 'admin' ? $controller->create() : $controller->index(),
            'edit'     => $role === 'admin' ? $controller->edit() : $controller->index(),
            'delete'   => $role === 'admin' ? $controller->delete() : $controller->index(),
            default    => $controller->index(),
        };
        break;

    case 'layanan':
        $controller = new LayananController();
        match ($action) {
            'listAjax' => $controller->listAjax(),
            'show'     => $controller->show(),
            'create'   => $role === 'admin' ? $controller->create() : $controller->index(),
            'edit'     => $role === 'admin' ? $controller->edit() : $controller->index(),
            'delete'   => $role === 'admin' ? $controller->delete() : $controller->index(),
            default    => $controller->index(),
        };
        break;

    case 'riwayat_video':
        $controller = new RiwayatVideoController();
        match ($action) {
            'listAjax' => $controller->listAjax(),
            'show'     => $controller->show(),
            'create'   => $role === 'admin' ? $controller->create() : $controller->index(),
            'edit'     => $role === 'admin' ? $controller->edit() : $controller->index(),
            'delete'   => $role === 'admin' ? $controller->delete() : $controller->index(),
            default    => $controller->index(),
        };
        break;

    /* ======================= LAPORAN (HANYA ADMIN) ======================= */
    case 'report':
        if ($role === 'admin') {
            $controller = new ReportController();
            match ($action) {
                'report1' => $controller->report1(),
                'report2' => $controller->report2(),
                'report3' => $controller->report3(),
                'report4' => $controller->report4(),
                'report5' => $controller->report5(),
                'downloadReport' => $controller->downloadReport(),
                default => $controller->index(),
            };
        } else {
            // Jika bukan admin dan request AJAX, kembalikan JSON 403 agar client tahu (bukan redirect HTML)
            if ($isAjax) {
                http_response_code(403);
                header('Content-Type: application/json; charset=utf-8');
                echo json_encode(['ok' => false, 'message' => 'Forbidden — akses laporan hanya untuk admin.']);
                exit;
            } else {
                header("Location: ?route=dashboard");
            }
        }
        break;

    /* ======================= ADMINISTRATIF ======================= */
    case 'pengguna':
        if ($role === 'admin') {
            $controller = new PenggunaController();
            match ($action) {
                'searchAjax' => $controller->searchAjax(),
                default => $controller->index(),
            };
        } else header("Location: ?route=dashboard");
        break;

    case 'pengaturan':
        if ($role === 'admin') {
            $controller = new PengaturanController();
            match ($action) {
                'simpan' => $controller->simpan(),
                'ubahPassword' => $controller->ubahPassword(),
                default => $controller->index(),
            };
        } else header("Location: ?route=dashboard");
        break;

    /* ======================= PANDUAN & TENTANG SAYA ======================= */
    case 'panduan': (new PanduanController())->index(); break;
    case 'tentang_saya': (new TentangSayaController())->index(); break;

    /* ======================= DEFAULT ======================= */
    default:
        header("Location: " . (isset($_SESSION['user']) ? "?route=dashboard" : "?route=login"));
        exit;
}

ob_end_flush();
