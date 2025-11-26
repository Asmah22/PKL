<?php include __DIR__ . '/../layout/header.php'; ?>

<h3>Detail Riwayat Video</h3>

<div class="card mb-3">
  <div class="card-body">
    <p><strong>Layanan:</strong> <?= htmlspecialchars($item['nama_layanan']) ?></p>
    <p><strong>Link Video:</strong> 
      <a href="<?= htmlspecialchars($item['link_video']) ?>" target="_blank" class="btn btn-sm btn-outline-primary">Tonton di YouTube</a>
    </p>
    <p><strong>Tanggal:</strong> <?= htmlspecialchars($item['tanggal']) ?></p>
    <p><strong>Deskripsi:</strong><br><?= nl2br(htmlspecialchars($item['deskripsi'])) ?></p>
    <p><strong>Status:</strong> 
      <span class="badge <?= $item['status']=='aktif'?'bg-success':'bg-danger' ?>">
        <?= strtoupper($item['status']) ?>
      </span>
    </p>
  </div>
  <div class="card-footer">
    <a href="?route=riwayat_video" class="btn btn-secondary">Kembali</a>
  </div>
</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>
