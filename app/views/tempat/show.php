<?php include __DIR__ . '/../layout/header.php'; ?>

<div class="card">
  <div class="card-header">
    <h4>Detail Tempat</h4>
  </div>
  <div class="card-body">
    <p><strong>Nama Tempat:</strong> <?= htmlspecialchars($item['nama_tempat']) ?></p>
    <p><strong>Alamat:</strong> <?= htmlspecialchars($item['alamat']) ?></p>
    <p><strong>Jam Operasional:</strong> <?= htmlspecialchars($item['jam_operasional']) ?></p>
    <p><strong>Deskripsi:</strong> <?= htmlspecialchars($item['deskripsi']) ?></p>
    <p><strong>Link Maps:</strong> 
      <?php if(!empty($item['link_maps'])): ?>
        <a href="<?= htmlspecialchars($item['link_maps']) ?>" target="_blank" class="btn btn-sm btn-outline-primary">Lihat Maps</a>
      <?php else: ?>
        <span class="text-muted">-</span>
      <?php endif; ?>
    </p>
  </div>
  <div class="card-footer">
    <!-- 🔙 Tombol kembali -->
    <a href="?route=tempat" class="btn btn-secondary">Kembali</a>
  </div>
</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>
