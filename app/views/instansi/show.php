<?php include __DIR__ . '/../layout/header.php'; ?>

<h3>Detail Instansi</h3>

<div class="card mb-3">
  <div class="card-body">
    <h5 class="card-title"><?= htmlspecialchars($item['nama_instansi']) ?></h5>
    <p><strong>Tempat:</strong> <?= htmlspecialchars($item['nama_tempat']) ?></p>
    <p><strong>Deskripsi:</strong><br><?= nl2br(htmlspecialchars($item['deskripsi'])) ?></p>
    <p><strong>Kontak:</strong> <?= htmlspecialchars($item['kontak'] ?? '-') ?></p>
    <p>
      <strong>Video:</strong>
      <?php if(!empty($item['link_video'])): ?>
        <a href="<?= htmlspecialchars($item['link_video']) ?>" target="_blank" class="btn btn-sm btn-outline-primary">Tonton di YouTube</a>
      <?php else: ?>
        <span class="text-muted">-</span>
      <?php endif; ?>
    </p>
  </div>
  <div class="card-footer">
    <a href="?route=instansi" class="btn btn-secondary">Kembali</a>
  </div>
</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>
