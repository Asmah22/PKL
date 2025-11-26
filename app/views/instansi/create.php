<?php include __DIR__ . '/../layout/header.php'; ?>

<h3>Tambah Instansi</h3>

<form method="post" class="mt-3">
  <div class="mb-3">
    <label class="form-label">Pilih Tempat</label>
    <select name="id_tempat" class="form-select" required>
      <option value="">-- Pilih Tempat --</option>
      <?php foreach($tempat as $t): ?>
        <option value="<?= $t['id_tempat'] ?>"><?= htmlspecialchars($t['nama_tempat']) ?></option>
      <?php endforeach; ?>
    </select>
  </div>

  <div class="mb-3">
    <label class="form-label">Nama Instansi</label>
    <input type="text" name="nama_instansi" class="form-control" required>
  </div>

  <div class="mb-3">
    <label class="form-label">Deskripsi</label>
    <textarea name="deskripsi" class="form-control" rows="3"></textarea>
  </div>

  <div class="mb-3">
    <label class="form-label">Kontak</label>
    <input type="text" name="kontak" class="form-control">
  </div>

  <div class="mb-3">
    <label class="form-label">Link Video (YouTube)</label>
    <input type="text" name="link_video" class="form-control" placeholder="https://youtu.be/xxxxx">
  </div>

  <button class="btn btn-primary">Simpan</button>
  <a href="?route=instansi" class="btn btn-secondary">Batal</a>
</form>

<?php include __DIR__ . '/../layout/footer.php'; ?>
