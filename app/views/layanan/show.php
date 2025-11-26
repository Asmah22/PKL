<?php include __DIR__ . '/../layout/header.php'; ?>

<h3>Detail Layanan</h3>

<div class="card mb-3">
  <div class="card-body">
    <h5 class="card-title"><?= htmlspecialchars($item['nama_layanan']) ?></h5>
    <p><strong>Instansi:</strong> <?= htmlspecialchars($item['nama_instansi']) ?></p>
    <p><strong>Tempat:</strong> <?= htmlspecialchars($item['nama_tempat']) ?></p>
    <p><strong>Deskripsi:</strong><br><?= nl2br(htmlspecialchars($item['deskripsi'])) ?></p>
    <p><strong>Persyaratan:</strong><br><?= nl2br(htmlspecialchars($item['persyaratan'] ?? '-')) ?></p>
    <p><strong>Alur Layanan:</strong><br><?= nl2br(htmlspecialchars($item['alur_layanan'] ?? '-')) ?></p>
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
    <a href="?route=layanan" class="btn btn-secondary">Kembali</a>
  </div>
</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>
