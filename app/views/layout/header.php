<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/../../helpers/auth.php';

$isPdfExport = isset($_GET['action']) && str_starts_with($_GET['action'], 'downloadReport');
if ($isPdfExport) return;

$route = $_GET['route'] ?? 'login';
$action = $_GET['action'] ?? '';
$isLoginPage = ($route === 'login');

$user = $_SESSION['user'] ?? null;
$role = $user['peran'] ?? '-';

if (!function_exists('isActive')) {
  function isActive($menuRoute, $menuAction = '') {
    global $route, $action;
    return $menuRoute === $route && (!$menuAction || $menuAction === $action);
  }
}

// 🔹 Favicon awal
$faviconInitial = $isLoginPage ? 'public/assets/diskominfo.png' : 'public/assets/logo_banjarmasin.png';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $isLoginPage ? 'Login | Diskominfotik Kota Banjarmasin' : 'Aplikasi Pelayanan Publik Terpadu' ?></title>

  <!-- 🧩 Dynamic Favicon -->
  <link id="dynamic-favicon" rel="icon" type="image/png" href="<?= htmlspecialchars($faviconInitial) ?>">

  <!-- 🧱 Library -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    body {
      font-family: "Poppins", sans-serif;
      background-color: #f4f6f9;
      margin: 0;
      overflow-x: hidden;
      display: flex;
      min-height: 100vh;
      padding-top: 60px;
    }

    /* 🔹 NAVBAR */
    .top-navbar {
      position: fixed;
      top: 0; left: 0; right: 0;
      height: 60px;
      background: linear-gradient(90deg, #0056b3, #0d6efd);
      color: #fff;
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 0 20px;
      z-index: 1200;
      box-shadow: 0 2px 6px rgba(0,0,0,0.15);
    }

    .top-navbar .brand-area {
      display: flex;
      align-items: center;
      gap: 10px;
    }
    .top-navbar .brand-area img {
      width: 40px;
      height: 40px;
    }
    .top-navbar .brand-text {
      font-weight: 600;
      font-size: 1rem;
      white-space: nowrap;
    }

    .top-navbar .right-area {
      display: flex;
      align-items: center;
      gap: 18px;
    }

    #navbar-clock {
      display: flex;
      flex-direction: column;
      align-items: flex-end;
      line-height: 1.1;
    }
    #navbar-clock .tanggal {
      font-size: 0.8rem;
      color: #e2e6ea;
    }
    #navbar-clock .waktu {
      font-size: 1rem;
      font-weight: 600;
      color: #ffe066;
    }

    .profile-box {
      display: flex;
      align-items: center;
      gap: 8px;
    }
    .profile-box img {
      width: 38px;
      height: 38px;
      border-radius: 50%;
      border: 2px solid #fff;
    }
    .profile-box span {
      font-weight: 500;
      color: #fff;
      font-size: 0.9rem;
    }

    /* 🔹 SIDEBAR */
    .sidebar {
      position: fixed;
      top: 60px;
      left: 0;
      width: 250px;
      height: calc(100vh - 60px);
      background-color: #1e2329;
      color: #fff;
      display: flex;
      flex-direction: column;
      transition: all 0.3s ease;
      z-index: 1000;
    }

    .sidebar.collapsed { width: 70px; }

    .sidebar .menu-title {
      font-size: 0.75rem;
      text-transform: uppercase;
      color: #adb5bd;
      padding: 10px 20px;
      border-bottom: 1px solid #343a40;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .collapse-toggle {
      background: none;
      border: none;
      color: #adb5bd;
      font-size: 1.1rem;
      cursor: pointer;
    }

    .sidebar .nav-link {
      color: #ccc;
      padding: 11px 20px;
      display: flex;
      align-items: center;
      gap: 10px;
      text-decoration: none;
      transition: 0.3s;
      position: relative;
      white-space: nowrap;
    }

    .sidebar .nav-link:hover {
      background: rgba(255,255,255,0.1);
      color: #fff;
    }

    .sidebar .nav-link.active {
      background-color: rgba(13,110,253,0.2);
      color: #fff;
      font-weight: 600;
    }

    .sidebar .nav-link.active::before {
      content: "";
      position: absolute;
      left: 0;
      top: 0;
      width: 4px;
      height: 100%;
      background: #0d6efd;
      border-radius: 0 2px 2px 0;
    }

    .sidebar.collapsed .sidebar-text,
    .sidebar.collapsed .menu-title span { display: none; }

    .sidebar.collapsed .nav-link { justify-content: center; }

    .submenu .nav-link {
      padding-left: 40px;
      font-size: 0.9rem;
    }

    /* 🔹 Logout Button */
    .logout-btn {
      margin-top: auto;
      padding: 15px 20px;
      border-top: 1px solid #343a40;
    }

    /* 🔹 Content */
    .content {
      margin-left: 250px;
      padding: 25px;
      width: calc(100% - 250px);
      min-height: calc(100vh - 60px);
      background: #f8f9fa;
      transition: all 0.3s ease;
    }

    .content.collapsed {
      margin-left: 70px;
      width: calc(100% - 70px);
    }

    @media (max-width: 992px) {
      .sidebar { left: -250px; }
      .sidebar.active { left: 0; }
      .content { margin-left: 0; width: 100%; }
    }
  </style>
</head>

<body>
<?php if (!$isLoginPage && $user): ?>

  <!-- 🔹 NAVBAR -->
  <nav class="top-navbar" id="topNavbar">
    <div class="brand-area">
      <button id="mobileToggle" class="btn btn-sm btn-outline-light d-lg-none me-2"><i class="bi bi-list"></i></button>
      <img src="public/assets/diskominfo.png" alt="Logo Diskominfo">
      <span class="brand-text">Pelayanan Publik</span>
    </div>
    <div class="right-area">
      <div id="navbar-clock">
        <div class="tanggal"></div>
        <div class="waktu"></div>
      </div>
      <div class="profile-box">
        <img src="public/assets/profil.png" alt="Profil">
        <span><?= htmlspecialchars($user['nama'] ?? 'Asmah') ?></span>
      </div>
    </div>
  </nav>

  <!-- 🔹 SIDEBAR -->
  <div class="sidebar" id="sidebar">
    <div class="menu-title">
      <span>Menu Utama</span>
      <button id="toggleSidebar" class="collapse-toggle"><i class="bi bi-list"></i></button>
    </div>

    <ul class="nav flex-column">
      <li><a href="?route=dashboard" class="nav-link <?= isActive('dashboard') ? 'active' : '' ?>"><i class="bi bi-speedometer2"></i><span class="sidebar-text">Dashboard</span></a></li>
      <li><a href="?route=tempat" class="nav-link <?= isActive('tempat') ? 'active' : '' ?>"><i class="bi bi-geo-alt"></i><span class="sidebar-text">Tempat</span></a></li>
      <li><a href="?route=instansi" class="nav-link <?= isActive('instansi') ? 'active' : '' ?>"><i class="bi bi-bank"></i><span class="sidebar-text">Instansi</span></a></li>
      <li><a href="?route=layanan" class="nav-link <?= isActive('layanan') ? 'active' : '' ?>"><i class="bi bi-journal-text"></i><span class="sidebar-text">Layanan</span></a></li>
      <li><a href="?route=riwayat_video" class="nav-link <?= isActive('riwayat_video') ? 'active' : '' ?>"><i class="bi bi-play-btn"></i><span class="sidebar-text">Riwayat Video</span></a></li>

      <?php if ($role === 'admin'): ?>
      <li class="menu-title mt-3"><span>Laporan</span></li>
      <li>
        <a id="submenuReportToggle" class="nav-link d-flex align-items-center" href="#submenuReport" data-bs-toggle="collapse"
           aria-expanded="<?= ($route === 'report') ? 'true' : 'false' ?>" aria-controls="submenuReport">
          <i class="bi bi-bar-chart"></i><span class="sidebar-text">Laporan</span><i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <div class="collapse submenu <?= ($route === 'report') ? 'show' : '' ?>" id="submenuReport">
          <a href="?route=report&action=report1" class="nav-link <?= isActive('report','report1') ? 'active' : '' ?>">Tempat & Instansi</a>
          <a href="?route=report&action=report2" class="nav-link <?= isActive('report','report2') ? 'active' : '' ?>">Layanan Per Instansi</a>
          <a href="?route=report&action=report3" class="nav-link <?= isActive('report','report3') ? 'active' : '' ?>">Riwayat Video</a>
          <a href="?route=report&action=report4" class="nav-link <?= isActive('report','report4') ? 'active' : '' ?>">Aktivitas Pengguna</a>
          <a href="?route=report&action=report5" class="nav-link <?= isActive('report','report5') ? 'active' : '' ?>">Rekap Instansi–Layanan–Video</a>
        </div>
      </li>

      <!-- 🔹 Tambahan menu Pengguna & Pengaturan -->
      <li class="menu-title mt-3"><span>Administratif</span></li>
      <li><a href="?route=pengguna" class="nav-link <?= isActive('pengguna') ? 'active' : '' ?>"><i class="bi bi-person-lines-fill"></i><span class="sidebar-text">Pengguna</span></a></li>
      <li><a href="?route=pengaturan" class="nav-link <?= isActive('pengaturan') ? 'active' : '' ?>"><i class="bi bi-gear"></i><span class="sidebar-text">Pengaturan</span></a></li>
      <?php endif; ?>

      <li class="menu-title mt-3"><span>Informasi</span></li>
      <li><a href="?route=panduan" class="nav-link <?= isActive('panduan') ? 'active' : '' ?>"><i class="bi bi-journal-bookmark"></i><span class="sidebar-text">Panduan</span></a></li>
      <li><a href="?route=tentang_saya" class="nav-link <?= isActive('tentang_saya') ? 'active' : '' ?>"><i class="bi bi-person-badge"></i><span class="sidebar-text">Tentang Saya</span></a></li>
    </ul>

    <div class="logout-btn">
      <form action="?route=logout" method="post">
        <button type="submit" class="btn btn-danger w-100 d-flex align-items-center justify-content-center">
          <i class="bi bi-box-arrow-right me-2"></i><span class="sidebar-text">Logout</span>
        </button>
      </form>
    </div>
  </div>

  <!-- 🔹 KONTEN -->
  <div class="content" id="content">
<?php else: ?>
  <div class="d-flex justify-content-center align-items-center vh-100 w-100 bg-light">
<?php endif; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener("DOMContentLoaded", () => {
  const sidebar = document.getElementById("sidebar");
  const content = document.getElementById("content");
  const toggleBtn = document.getElementById("toggleSidebar");
  const mobileToggle = document.getElementById("mobileToggle");

  if (toggleBtn) toggleBtn.addEventListener("click", () => {
    sidebar.classList.toggle("collapsed");
    content.classList.toggle("collapsed");
  });

  if (mobileToggle) mobileToggle.addEventListener("click", () => {
    sidebar.classList.toggle("active");
  });

  // 🔹 Perbaikan submenu laporan
  const laporanToggle = document.getElementById("submenuReportToggle");
  const laporanMenu = document.getElementById("submenuReport");
  if (laporanToggle && laporanMenu) {
    const collapse = new bootstrap.Collapse(laporanMenu, { toggle: false });
    laporanToggle.addEventListener("click", (e) => {
      e.preventDefault();
      collapse.toggle();
    });
  }

  // 🔹 Jam & tanggal real-time
  const tanggalEl = document.querySelector('#navbar-clock .tanggal');
  const waktuEl = document.querySelector('#navbar-clock .waktu');
  function updateClock() {
    const now = new Date();
    const hari = now.toLocaleDateString('id-ID', { weekday: 'long' });
    const tanggal = now.toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' });
    const waktu = now.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit', second: '2-digit' });
    if (tanggalEl) tanggalEl.textContent = `${hari}, ${tanggal}`;
    if (waktuEl) waktuEl.textContent = waktu;
  }
  updateClock();
  setInterval(updateClock, 1000);

  // 🔹 Dynamic favicon (login/logout tanpa reload)
  const faviconEl = document.getElementById('dynamic-favicon');
  const loginFavicon = 'public/assets/diskominfo.png';
  const dashboardFavicon = 'public/assets/logo_banjarmasin.png';
  function setFavicon(src) { if (faviconEl) faviconEl.href = src; }

  const updateFavicon = () => {
    if (window.location.search.includes('route=login')) {
      setFavicon(loginFavicon);
    } else {
      setFavicon(dashboardFavicon);
    }
  };
  updateFavicon();
  window.addEventListener('popstate', updateFavicon);
});
</script>
