<?php
// app/views/report/index.php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/../../config/config.php'; // ambil BASE_URL jika ada
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>📊 Daftar Laporan</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    body { background-color: #f4f6f9; font-family: 'Segoe UI', sans-serif; }
    .container { max-width: 950px; margin-top: 60px; }
    .card { border: none; border-radius: 15px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); }
    .card-header {
      background: linear-gradient(90deg, #007bff, #0056b3);
      color: white; border-radius: 15px 15px 0 0;
    }
    .btn-report { min-width: 130px; border-radius: 30px; }
    .table tr td:first-child { width: 50px; text-align: center; }
    .table th { text-align: center; vertical-align: middle; }
    .table td { vertical-align: middle; }
    .footer-text { font-size: 0.85rem; color: #888; text-align: center; margin-top: 25px; }
  </style>
</head>
<body>

<div class="container">
  <div class="card">
    <div class="card-header text-center py-3">
      <h4 class="mb-0">📑 Daftar Laporan Sistem Pelayanan Publik</h4>
      <small>Versi Profesional - Pemerintah Kota Banjarmasin</small>
    </div>

    <div class="card-body">
      <p class="text-muted text-center mb-4">
        Pilih salah satu laporan untuk melihat data atau mencetak dalam bentuk PDF.
      </p>

      <table class="table table-bordered table-hover align-middle">
        <thead class="table-light">
          <tr>
            <th>#</th>
            <th>Nama Laporan</th>
            <th width="280">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $reports = [
            1 => 'Data Tempat & Instansi',
            2 => 'Data Layanan per Instansi',
            3 => 'Data Riwayat Video Layanan',
            4 => 'Data Aktivitas Pengguna',
            5 => 'Rekap Instansi – Layanan – Video'
          ];
          foreach ($reports as $num => $name): ?>
            <tr>
              <td><?= $num ?></td>
              <td><?= htmlspecialchars($name) ?></td>
              <td class="text-center">
                <a href="<?= BASE_URL ?>/?route=report&action=report<?= $num ?>" 
                   class="btn btn-sm btn-outline-primary btn-report me-1">🔍 Lihat Data</a>
                <a href="<?= BASE_URL ?>/?route=report&action=downloadReport&report=<?= $num ?>" 
                   target="_blank" class="btn btn-sm btn-success btn-report">⬇ Download PDF</a>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>

      <div class="text-center mt-4">
        <a href="<?= BASE_URL ?>/?route=tempat" class="btn btn-secondary px-4">⬅ Kembali ke Dashboard</a>
      </div>
    </div>
  </div>

  <div class="footer-text">
    © <?= date('Y') ?> Dinas Komunikasi, Informatika, dan Statistik Kota Banjarmasin
  </div>
</div>

</body>
</html>
