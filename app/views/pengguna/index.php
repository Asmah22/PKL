<?php include __DIR__ . '/../layout/header.php'; ?>

<div class="page-section">
  <!-- 🔹 Alert Notifikasi -->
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

  <!-- 🔹 Header Halaman -->
  <div class="d-flex justify-content-between align-items-center mb-3" style="max-width:900px;">
    <h3 class="mb-0">
      <i class="bi bi-people-fill me-2 text-primary"></i> Data Pengguna
    </h3>
  </div>

  <!-- 🔹 Kartu Data Pengguna -->
  <div class="card border-0 shadow-sm" style="max-width:900px;">
    <div class="card-body">

      <!-- 🔍 Form Pencarian Realtime -->
      <div class="input-group mb-3">
        <span class="input-group-text bg-primary text-white"><i class="bi bi-search"></i></span>
        <input 
          type="text" 
          id="searchUser" 
          class="form-control" 
          placeholder="Ketik untuk mencari pengguna..."
          autocomplete="off">
      </div>

      <!-- 🔹 Tabel Data Pengguna -->
      <div class="table-responsive">
        <table class="table table-striped table-bordered align-middle" id="tabelPengguna">
          <thead class="table-dark text-center">
            <tr>
              <th width="5%">No</th>
              <th>Username</th>
              <th>Peran</th>
              <th>Tanggal Daftar</th>
            </tr>
          </thead>
          <tbody id="dataBody">
            <?php if (!empty($data['pengguna'])): ?>
              <?php $no = 1; foreach ($data['pengguna'] as $user): ?>
                <tr>
                  <td class="text-center"><?= $no++ ?></td>
                  <td><?= htmlspecialchars($user['username']) ?></td>
                  <td class="text-center">
                    <span class="badge bg-<?= $user['peran'] === 'admin' ? 'primary' : 'secondary' ?>">
                      <?= htmlspecialchars(ucfirst($user['peran'])) ?>
                    </span>
                  </td>
                  <td class="text-center">
                    <?= !empty($user['created_at']) ? date('d-m-Y', strtotime($user['created_at'])) : '-' ?>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php else: ?>
              <tr>
                <td colspan="4" class="text-center text-muted py-3">
                  <i class="bi bi-info-circle"></i> Belum ada data pengguna.
                </td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>

    </div>
  </div>
</div>

<!-- 🔹 Script Realtime Search -->
<script>
document.addEventListener('DOMContentLoaded', function() {
  const inputSearch = document.getElementById('searchUser');
  const tbody = document.getElementById('dataBody');

  inputSearch.addEventListener('keyup', function() {
    const keyword = this.value.trim();

    fetch(`?route=pengguna&action=searchAjax&keyword=${encodeURIComponent(keyword)}`)
      .then(res => res.text())
      .then(html => {
        tbody.innerHTML = html;
      })
      .catch(err => console.error('Error:', err));
  });
});
</script>

<?php include __DIR__ . '/../layout/footer.php'; ?>
