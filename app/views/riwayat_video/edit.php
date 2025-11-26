<?php include __DIR__ . '/../layout/header.php'; ?>

<h3>Edit Riwayat Video</h3>

<form method="post" class="mt-3">
  <div class="mb-3">
    <label class="form-label">Pilih Layanan</label>
    <select name="id_layanan" class="form-select" required>
      <option value="">-- Pilih Layanan --</option>
      <?php foreach($layanan as $l): ?>
        <option value="<?= $l['id_layanan'] ?>" <?= ($item['id_layanan']==$l['id_layanan']) ? 'selected' : '' ?>>
          <?= htmlspecialchars($l['nama_layanan']) ?>
        </option>
      <?php endforeach; ?>
    </select>
  </div>

  <div class="mb-3">
    <label class="form-label">Link Video (YouTube)</label>
    <input type="url" name="link_video" class="form-control" required value="<?= htmlspecialchars($item['link_video']) ?>">
  </div>

  <div class="mb-3">
    <label class="form-label">Tanggal</label>
    <input type="date" name="tanggal" class="form-control" required value="<?= htmlspecialchars($item['tanggal']) ?>">
  </div>

  <div class="mb-3">
    <label class="form-label">Deskripsi</label>
    <textarea name="deskripsi" class="form-control" rows="3"><?= htmlspecialchars($item['deskripsi']) ?></textarea>
  </div>

  <div class="mb-3">
    <label class="form-label">Status</label>
    <select name="status" class="form-select">
      <option value="aktif" <?= $item['status']=='aktif'?'selected':'' ?>>AKTIF</option>
      <option value="nonaktif" <?= $item['status']=='nonaktif'?'selected':'' ?>>NONAKTIF</option>
    </select>
  </div>


  <button type="submit" class="btn btn-primary">Update</button>
  <a href="?route=riwayat_video" class="btn btn-secondary">Batal</a>
</form>

<?php include __DIR__ . '/../layout/footer.php'; ?>
