<?php
/**
 * ==========================================================
 * 🔒 AUTH HELPER - Pemeriksaan Login, Role & Session Timeout Aman
 * ==========================================================
 * Digunakan oleh seluruh controller dan layout (header/footer)
 * ----------------------------------------------------------
 * Fitur:
 *  ✅ Cek login / logout status
 *  ✅ Auto logout jika session kadaluarsa
 *  ✅ Akses role (admin / user)
 *  ✅ Fungsi requireLogin(), requireAdmin(), logoutUser(), loginUser()
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * ==========================================================
 * 🕒 KONFIGURASI TIMEOUT (AUTO LOGOUT)
 * ==========================================================
 */
$SESSION_TIMEOUT = 1800; // 30 menit

if (isset($_SESSION['user'])) {
    if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity']) > $SESSION_TIMEOUT) {
        // Auto logout jika melebihi batas waktu
        session_unset();
        session_destroy();
        header("Location: ?route=login&expired=1");
        exit;
    }
    $_SESSION['last_activity'] = time();
}

/**
 * ==========================================================
 * 🔹 FUNGSI LOGIN & ROLE
 * ==========================================================
 */

// ✅ Mengecek apakah user sedang login
if (!function_exists('isLoggedIn')) {
    function isLoggedIn(): bool {
        return isset($_SESSION['user']);
    }
}

// ✅ Mengambil data user aktif
if (!function_exists('currentUser')) {
    function currentUser(): ?array {
        return $_SESSION['user'] ?? null;
    }
}

// ✅ Mengecek apakah user adalah admin
if (!function_exists('isAdmin')) {
    function isAdmin(): bool {
        return (isset($_SESSION['user']['peran']) && $_SESSION['user']['peran'] === 'admin');
    }
}

// ✅ Mengecek apakah user adalah user biasa
if (!function_exists('isUser')) {
    function isUser(): bool {
        return (isset($_SESSION['user']['peran']) && $_SESSION['user']['peran'] === 'user');
    }
}

/**
 * ==========================================================
 * 🔒 PEMBATAS AKSES HALAMAN
 * ==========================================================
 */

// ✅ Cegah akses jika belum login
if (!function_exists('requireLogin')) {
    function requireLogin(): void {
        if (!isLoggedIn()) {
            header("Location: ?route=login&error=unauthorized");
            exit;
        }
    }
}

// ✅ Cegah akses jika bukan admin
if (!function_exists('requireAdmin')) {
    function requireAdmin(): void {
        requireLogin();
        if (!isAdmin()) {
            header("Location: ?route=dashboard&error=forbidden");
            exit;
        }
    }
}

/**
 * ==========================================================
 * 🔐 LOGIN & LOGOUT MANAGEMENT
 * ==========================================================
 */

// ✅ Login user (dipanggil oleh AuthController)
if (!function_exists('loginUser')) {
    function loginUser($user): void {
        $_SESSION['user'] = [
            'id_pengguna'   => $user['id_pengguna'],
            'username'      => $user['username'],
            'peran'         => $user['peran'],
            'session_host'  => $_SERVER['HTTP_HOST'] ?? 'localhost',
            'last_activity' => time()
        ];
    }
}

// ✅ Logout user dengan aman
if (!function_exists('logoutUser')) {
    function logoutUser(): void {
        session_unset();
        session_destroy();

        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params["path"], $params["domain"],
                $params["secure"], $params["httponly"]
            );
        }
    }
}

/**
 * ==========================================================
 * 🔁 REDIRECT PASCA LOGIN
 * ==========================================================
 */
if (!function_exists('redirectAfterLogin')) {
    function redirectAfterLogin(): void {
        if (isAdmin() || isUser()) {
            header("Location: ?route=dashboard");
        } else {
            header("Location: ?route=login");
        }
        exit;
    }
}
