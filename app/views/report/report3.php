<?php include __DIR__ . '/../layout/header.php'; ?>
<?php include __DIR__ . '/../layout/kop_laporan.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <h3 class="fw-bold"><?= htmlspecialchars($judul ?? 'Laporan Riwayat Video Layanan') ?></h3>

  <div class="d-flex gap-2">
    <!-- 🔹 Tombol Download PDF -->
    <button class="btn btn-danger btn-sm" onclick="downloadPDF()">
      <i class="bi bi-file-earmark-pdf"></i> Download PDF
    </button>

    <!-- 🔹 Tombol Cetak -->
    <button class="btn btn-primary btn-sm" onclick="viewPDF()">
      <i class="bi bi-printer"></i> Cetak
    </button>
  </div>
</div>

<div class="table-responsive shadow-sm rounded">
  <table class="table table-bordered table-striped align-middle" id="report3Table">
    <thead class="table-dark text-center">
      <tr>
        <th style="width:50px;">No</th>
        <th>Nama Instansi</th>
        <th>Nama Layanan</th>
        <th>Deskripsi</th>
        <th>Link Video</th>
        <th>Tanggal Upload</th>
        <th>Status</th>
      </tr>
    </thead>
    <tbody>
      <?php if (!empty($data)): ?>
        <?php $no = 1; foreach ($data as $row): ?>
          <tr>
            <td class="text-center"><?= $no++ ?></td>
            <td><?= htmlspecialchars($row['nama_instansi'] ?? '-') ?></td>
            <td><?= htmlspecialchars($row['nama_layanan'] ?? '-') ?></td>
            <td><?= htmlspecialchars($row['deskripsi'] ?? '-') ?></td>
            <td class="text-center">
              <?php if (!empty($row['link_video'])): ?>
                <a href="<?= htmlspecialchars($row['link_video']) ?>" 
                   target="_blank" 
                   class="btn btn-outline-primary btn-sm">
                  Tonton
                </a>
              <?php else: ?>
                <span class="text-muted">-</span>
              <?php endif; ?>
            </td>
            <td><?= htmlspecialchars($row['tanggal_upload'] ?? '-') ?></td>
            <td><?= htmlspecialchars($row['status'] ?? '-') ?></td>
          </tr>
        <?php endforeach; ?>
      <?php else: ?>
        <tr>
          <td colspan="7" class="text-center text-muted py-3">Tidak ada data ditemukan.</td>
        </tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>

<!-- 🔹 Modal Pratinjau PDF -->
<div class="modal fade" id="pdfModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title"><i class="bi bi-printer"></i> Pratinjau PDF</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body p-0 text-center">
        <div id="pdfLoader" class="py-4 text-muted">Memuat PDF, harap tunggu...</div>
        <iframe id="pdfFrame" style="width:100%; height:80vh; border:none; display:none;"></iframe>
      </div>
      <div class="modal-footer">
        <button class="btn btn-secondary" data-bs-dismiss="modal">
          <i class="bi bi-x-circle"></i> Tutup
        </button>
        <button class="btn btn-success" onclick="printFromFrame()">
          <i class="bi bi-printer"></i> Cetak Sekarang
        </button>
      </div>
    </div>
  </div>
</div>

<script>
const baseUrl = '<?= rtrim(BASE_URL, "/") ?>';

/**
 * 🔹 Download PDF tanpa trigger IDM (via Base64 JSON)
 */
function downloadPDF() {
  const btn = event.currentTarget;
  btn.disabled = true;
  btn.innerHTML = '<i class="bi bi-hourglass-split"></i> Mengunduh...';

  fetch(`${baseUrl}/index.php?route=report&action=downloadReport&report=3`, {
    method: 'GET',
    headers: { 'X-Requested-With': 'XMLHttpRequest', 'Cache-Control': 'no-cache' },
    credentials: 'same-origin'
  })
  .then(res => res.json())
  .then(data => {
    if (!data.ok) throw new Error('Gagal membuat PDF.');

    const byteChars = atob(data.pdf_base64);
    const byteNumbers = Array.from(byteChars, c => c.charCodeAt(0));
    const blob = new Blob([new Uint8Array(byteNumbers)], { type: 'application/pdf' });
    const blobUrl = URL.createObjectURL(blob);

    const a = document.createElement('a');
    a.href = blobUrl;
    a.download = data.filename;
    document.body.appendChild(a);
    a.click();
    document.body.removeChild(a);
    URL.revokeObjectURL(blobUrl);
  })
  .catch(err => alert('❌ Kesalahan: ' + err.message))
  .finally(() => {
    btn.disabled = false;
    btn.innerHTML = '<i class="bi bi-file-earmark-pdf"></i> Download PDF';
  });
}

/**
 * 🔹 Pratinjau PDF di modal (tanpa trigger IDM)
 */
function viewPDF() {
  const modal = new bootstrap.Modal(document.getElementById('pdfModal'));
  const iframe = document.getElementById('pdfFrame');
  const loader = document.getElementById('pdfLoader');

  loader.style.display = 'block';
  iframe.style.display = 'none';
  modal.show();

  fetch(`${baseUrl}/index.php?route=report&action=downloadReport&report=3`, {
    method: 'GET',
    headers: { 'X-Requested-With': 'XMLHttpRequest' }
  })
  .then(res => res.json())
  .then(data => {
    if (!data.ok) throw new Error('Gagal memuat PDF.');

    const byteChars = atob(data.pdf_base64);
    const byteNumbers = Array.from(byteChars, c => c.charCodeAt(0));
    const blob = new Blob([new Uint8Array(byteNumbers)], { type: 'application/pdf' });
    const blobUrl = URL.createObjectURL(blob);

    iframe.src = blobUrl;
    loader.style.display = 'none';
    iframe.style.display = 'block';
  })
  .catch(err => {
    loader.innerText = '❌ Gagal memuat PDF: ' + err.message;
  });
}

/**
 * 🔹 Cetak langsung dari iframe
 */
function printFromFrame() {
  const frame = document.getElementById('pdfFrame');
  if (frame && frame.contentWindow) {
    frame.contentWindow.focus();
    frame.contentWindow.print();
  }
}
</script>

<?php include __DIR__ . '/../layout/footer.php'; ?>
