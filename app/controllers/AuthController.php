<?php
require_once __DIR__ . '/../models/PenggunaModel.php';
require_once __DIR__ . '/../helpers/auth.php';

class AuthController {
    private $model;

    public function __construct() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $this->model = new PenggunaModel();
    }

    /* =====================================================
     * 🔹 LOGIN
     * ===================================================== */
    public function login() {
        // Jika sudah login → arahkan langsung ke dashboard
        if (isLoggedIn()) {
            header("Location: ?route=dashboard");
            exit;
        }

        $error = null;

        // 🔔 Notifikasi sesi habis / logout sukses
        if (isset($_GET['expired']) && $_GET['expired'] == 1) {
            $error = "⏰ Sesi Anda telah berakhir, silakan login kembali.";
        } elseif (isset($_GET['loggedout']) && $_GET['loggedout'] == 1) {
            $error = "✅ Anda telah logout dengan aman.";
        }

        // 🔐 Proses login
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = trim($_POST['username'] ?? '');
            $password = $_POST['password'] ?? '';

            if (empty($username) || empty($password)) {
                $error = "⚠️ Harap isi username dan password.";
            } else {
                $user = $this->model->getByUsername($username);

                if ($user && password_verify($password, $user['password'])) {
                    unset($user['password']); // jangan simpan hash password

                    // 🔹 Gunakan fungsi helper loginUser()
                    loginUser($user);

                    // Simpan aktivitas login
                    $_SESSION['user']['last_login'] = date('Y-m-d H:i:s');

                    // 🔹 Redirect otomatis
                    redirectAfterLogin();
                } else {
                    $error = "⚠️ Username atau password salah!";
                }
            }
        }

        // Tampilkan halaman login
        include __DIR__ . '/../views/auth/login.php';
    }

    /* =====================================================
     * 🔹 LOGOUT
     * ===================================================== */
    public function logout() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // 🔹 Gunakan helper logoutUser()
        logoutUser();

        // Hapus cookie session (aman)
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params["path"], $params["domain"],
                $params["secure"], $params["httponly"]
            );
        }

        // Redirect dengan notifikasi logout sukses
        header("Location: ?route=login&loggedout=1");
        exit;
    }
}
