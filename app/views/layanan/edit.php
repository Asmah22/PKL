<?php include __DIR__ . '/../layout/header.php'; ?>

<h3>Edit Layanan</h3>

<form method="post" class="mt-3">
  <div class="mb-3">
    <label class="form-label">Pilih Instansi</label>
    <select name="id_instansi" class="form-select" required>
      <option value="">-- Pilih Instansi --</option>
      <?php foreach($instansi as $i): ?>
        <option value="<?= $i['id_instansi'] ?>" <?= ($item['id_instansi']==$i['id_instansi']) ? 'selected' : '' ?>><?= htmlspecialchars($i['nama_instansi'] . ' — ' . $i['nama_tempat']) ?></option>
      <?php endforeach; ?>
    </select>
  </div>

  <div class="mb-3">
    <label class="form-label">Nama Layanan</label>
    <input type="text" name="nama_layanan" class="form-control" required value="<?= htmlspecialchars($item['nama_layanan']) ?>">
  </div>

  <div class="mb-3">
    <label class="form-label">Deskripsi</label>
    <textarea name="deskripsi" class="form-control" rows="3"><?= htmlspecialchars($item['deskripsi']) ?></textarea>
  </div>

  <div class="mb-3">
    <label class="form-label">Persyaratan</label>
    <textarea name="persyaratan" class="form-control" rows="2"><?= htmlspecialchars($item['persyaratan']) ?></textarea>
  </div>

  <div class="mb-3">
    <label class="form-label">Alur Layanan</label>
    <textarea name="alur_layanan" class="form-control" rows="2"><?= htmlspecialchars($item['alur_layanan']) ?></textarea>
  </div>

  <div class="mb-3">
    <label class="form-label">Link Video (YouTube)</label>
    <input type="text" name="link_video" class="form-control" value="<?= htmlspecialchars($item['link_video']) ?>">
  </div>

  <button class="btn btn-primary">Update</button>
  <a href="?route=layanan" class="btn btn-secondary">Batal</a>
</form>

<?php include __DIR__ . '/../layout/footer.php'; ?>
