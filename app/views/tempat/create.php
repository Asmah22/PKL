<?php include __DIR__ . '/../layout/header.php'; ?>

<h3>Tambah Tempat Pelayanan</h3>

<form method="post" class="mt-3">
  <div class="mb-3">
    <label class="form-label">Nama Tempat</label>
    <input type="text" name="nama_tempat" class="form-control" required>
  </div>
  <div class="mb-3">
    <label class="form-label">Alamat</label>
    <input type="text" name="alamat" class="form-control">
  </div>
  <div class="mb-3">
    <label class="form-label">Jam Operasional</label>
    <input type="text" name="jam_operasional" class="form-control">
  </div>
  <div class="mb-3">
    <label class="form-label">Deskripsi</label>
    <textarea name="deskripsi" class="form-control" rows="3"></textarea>
  </div>
  <div class="mb-3">
    <label class="form-label">Link Maps</label>
    <input type="text" name="link_maps" class="form-control">
  </div>
  <button class="btn btn-primary">Simpan</button>
  <a href="?route=tempat" class="btn btn-secondary">Batal</a>
</form>

<?php include __DIR__ . '/../layout/footer.php'; ?>
