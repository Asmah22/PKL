<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Login - Aplikasi Pelayanan Publik</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    body {
      background-color: #f8f9fa;
      background-image: url('public/assets/bg_bjm.png');
      background-size: 45%;
      background-repeat: no-repeat;
      background-attachment: fixed;
      background-position: center center;
      font-family: "Segoe UI", sans-serif;
    }

    .login-container {
      width: 100%;
      max-width: 380px;
      margin: auto;
    }

    .login-card {
      border: none;
      border-radius: 12px;
      overflow: hidden;
      box-shadow: 0 0 20px rgba(0,0,0,0.15);
      background: white;
      animation: fadeInUp 0.8s ease;
    }

    .login-header {
      background: linear-gradient(135deg, #0d6efd, #1e90ff);
      color: white;
      text-align: center;
      padding: 22px 15px;
    }

    .login-header img {
      width: 60px;
      height: 60px;
      margin-bottom: 8px;
      border-radius: 50%;
      border: 2px solid #fff;
      background: rgba(255,255,255,0.1);
      padding: 4px;
    }

    .login-body {
      padding: 25px;
    }

    .form-control {
      border-radius: 10px;
    }

    .btn-primary {
      border-radius: 10px;
      font-weight: 500;
      background: linear-gradient(90deg, #0d6efd, #007bff);
      border: none;
      transition: all 0.3s ease;
    }

    .btn-primary:hover {
      background: linear-gradient(90deg, #007bff, #0056b3);
    }

    @keyframes fadeInUp {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }

    .footer-text {
      text-align: center;
      margin-top: 25px;
      font-size: 0.85rem;
      color: #777;
    }

    .alert {
      animation: fadeIn 0.5s ease-in-out;
      border-radius: 10px;
      font-size: 0.9rem;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(-10px); }
      to { opacity: 1; transform: translateY(0); }
    }
  </style>
</head>

<body class="d-flex justify-content-center align-items-center vh-100">

  <div class="login-container">
    <div class="card login-card">
      <div class="login-header">
        <img src="public/assets/diskominfo.png" alt="Logo Diskominfo">
        <h5 class="fw-bold mb-0">Aplikasi Pelayanan Publik</h5>
        <small>Pemerintah Kota Banjarmasin</small>
      </div>

      <div class="login-body">

        <!-- 🔔 Pesan Notifikasi Login / Logout / Session Expired -->
        <?php
          $message = null;
          $alertType = "danger";

          // ✅ Pesan otomatis dari parameter GET
          if (isset($_GET['expired']) && $_GET['expired'] == 1) {
              $message = "⏰ Sesi Anda telah berakhir. Silakan login kembali.";
              $alertType = "warning";
          } elseif (isset($_GET['loggedout']) && $_GET['loggedout'] == 1) {
              $message = "✅ Anda telah logout dengan aman.";
              $alertType = "success";
          } elseif (!empty($error ?? '')) {
              // Pesan dari controller (misal login gagal)
              $message = $error;
              $alertType = (strpos($error, '✅') !== false) ? 'success' : 'danger';
          }

          if ($message): ?>
            <div class="alert alert-<?= $alertType ?> text-center py-2 shadow-sm">
              <?= htmlspecialchars($message) ?>
            </div>
        <?php endif; ?>

        <!-- 🔐 Form Login -->
        <form method="POST" action="?route=login">
          <div class="mb-3">
            <label for="username" class="form-label fw-semibold">Username</label>
            <input type="text" name="username" id="username" class="form-control"
                   placeholder="Masukkan username" required autofocus>
          </div>
          <div class="mb-3">
            <label for="password" class="form-label fw-semibold">Password</label>
            <input type="password" name="password" id="password" class="form-control"
                   placeholder="Masukkan password" required>
          </div>
          <button type="submit" class="btn btn-primary w-100 mt-2">
            <i class="bi bi-box-arrow-in-right me-1"></i> Login
          </button>
        </form>

      </div>
    </div>

    <div class="footer-text">
      © <?= date('Y') ?> Dinas Komunikasi, Informatika dan Statistik Kota Banjarmasin
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
