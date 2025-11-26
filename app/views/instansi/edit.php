<?php include __DIR__ . '/../layout/header.php'; ?>

<h3>Edit Instansi</h3>

<form method="post" class="mt-3">
  <div class="mb-3">
    <label class="form-label">Pilih Tempat</label>
    <select name="id_tempat" class="form-select" required>
      <option value="">-- Pilih Tempat --</option>
      <?php foreach($tempat as $t): ?>
        <option value="<?= $t['id_tempat'] ?>" <?= ($item['id_tempat']==$t['id_tempat'])? 'selected' : '' ?>><?= htmlspecialchars($t['nama_tempat']) ?></option>
      <?php endforeach; ?>
    </select>
  </div>

  <div class="mb-3">
    <label class="form-label">Nama Instansi</label>
    <input type="text" name="nama_instansi" class="form-control" required value="<?= htmlspecialchars($item['nama_instansi']) ?>">
  </div>

  <div class="mb-3">
    <label class="form-label">Deskripsi</label>
    <textarea name="deskripsi" class="form-control" rows="3"><?= htmlspecialchars($item['deskripsi']) ?></textarea>
  </div>

  <div class="mb-3">
    <label class="form-label">Kontak</label>
    <input type="text" name="kontak" class="form-control" value="<?= htmlspecialchars($item['kontak']) ?>">
  </div>

  <div class="mb-3">
    <label class="form-label">Link Video (YouTube)</label>
    <input type="text" name="link_video" class="form-control" value="<?= htmlspecialchars($item['link_video']) ?>">
  </div>

  <button class="btn btn-primary">Update</button>
  <a href="?route=instansi" class="btn btn-secondary">Batal</a>
</form>

<?php include __DIR__ . '/../layout/footer.php'; ?>
