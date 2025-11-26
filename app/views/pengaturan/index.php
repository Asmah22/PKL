<?php include __DIR__ . '/../layout/header.php'; ?>

<!-- 🔹 Seksi Halaman -->
<div class="page-section">

  <!-- 🔸 Alert Notifikasi (opsional dari session) -->
  <?php if (!empty($_SESSION['message'])): ?>
    <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert" style="max-width:900px;">
      <i class="bi bi-check-circle me-2"></i> <?= htmlspecialchars($_SESSION['message']) ?>
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php unset($_SESSION['message']); ?>
  <?php elseif (!empty($_SESSION['error'])): ?>
    <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert" style="max-width:900px;">
      <i class="bi bi-exclamation-triangle me-2"></i> <?= htmlspecialchars($_SESSION['error']) ?>
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php unset($_SESSION['error']); ?>
  <?php endif; ?>

  <!-- 🔸 Judul & Deskripsi -->
  <h3 class="mb-2">
    <i class="bi bi-gear-fill text-primary me-2"></i> Pengaturan Aplikasi
  </h3>
  <p class="text-muted mb-4" style="max-width:900px;">
    Kelola informasi sistem dan ubah keamanan akun Anda untuk menjaga integritas aplikasi pelayanan publik.
  </p>

  <!-- 🔹 Grid 2 Kolom -->
  <div class="row g-4" style="max-width: 900px;">

    <!-- 🟦 Kartu Pengaturan Sistem -->
    <div class="col-md-6">
      <div class="card shadow-sm border-0 h-100">
        <div class="card-header bg-primary text-white fw-semibold">
          <i class="bi bi-building me-2"></i> Pengaturan Sistem
        </div>
        <div class="card-body">
          <form method="post" action="?route=pengaturan&action=simpan">
            <div class="mb-3">
              <label class="form-label fw-semibold">Nama Aplikasi</label>
              <input 
                type="text" 
                name="app_name" 
                class="form-control" 
                value="<?= htmlspecialchars($data['app_name'] ?? 'Aplikasi Pelayanan Publik') ?>"
              >
            </div>
            <div class="mb-3">
              <label class="form-label fw-semibold">Email Admin</label>
              <input 
                type="email" 
                name="admin_email" 
                class="form-control" 
                value="<?= htmlspecialchars($data['admin_email'] ?? 'admin@pelayanan.go.id') ?>"
              >
            </div>
            <button type="submit" class="btn btn-primary px-3">
              <i class="bi bi-save me-1"></i> Simpan Pengaturan
            </button>
          </form>
        </div>
      </div>
    </div>

    <!-- 🟨 Kartu Ubah Password -->
    <div class="col-md-6">
      <div class="card shadow-sm border-0 h-100">
        <div class="card-header bg-secondary text-white fw-semibold">
          <i class="bi bi-person-lock me-2"></i> Ubah Password Akun
        </div>
        <div class="card-body">
          <form method="post" action="?route=pengaturan&action=ubahPassword">
            <div class="mb-3">
              <label class="form-label fw-semibold">Password Lama</label>
              <input type="password" name="password_lama" class="form-control" required>
            </div>
            <div class="mb-3">
              <label class="form-label fw-semibold">Password Baru</label>
              <input type="password" name="password_baru" class="form-control" required>
            </div>
            <div class="mb-3">
              <label class="form-label fw-semibold">Ulangi Password Baru</label>
              <input type="password" name="password_konfirmasi" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-success px-3">
              <i class="bi bi-check-circle me-1"></i> Simpan Perubahan
            </button>
          </form>
        </div>
      </div>
    </div>

  </div>
</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>
