<?php include __DIR__ . '/../layout/header.php'; ?>

<!-- 🔹 Bagian Halaman Panduan -->
<div class="page-section">
  
  <!-- 🔸 Notifikasi Informasi Versi -->
  <div class="alert alert-info d-flex align-items-center shadow-sm mb-4 p-3" role="alert" style="max-width: 900px;">
    <i class="bi bi-info-circle-fill me-2 fs-5"></i>
    <div>
      <strong>Versi Aplikasi:</strong> v1.2.3 — Diperbarui terakhir pada 
      <strong><?= date('d F Y', strtotime('2025-10-10')) ?></strong>.<br>
      <small class="text-muted">
        Sumber resmi: Dinas Komunikasi dan Informatika Kota Banjarmasin.
      </small>
    </div>
  </div>

  <!-- 🔹 Judul Halaman -->
  <h3 class="mb-2">
    <i class="bi bi-journal-bookmark text-primary me-2"></i> Panduan Penggunaan Aplikasi
  </h3>
  <p class="text-muted mb-4" style="max-width: 800px;">
    Panduan resmi penggunaan sistem pelayanan publik berbasis web untuk memudahkan pengguna dalam mengelola data dan laporan.
  </p>

  <!-- 🔹 Accordion Panduan -->
  <div class="accordion shadow-sm" id="panduanAccordion" style="max-width: 900px;">

    <!-- 🟦 Panduan 1 -->
    <div class="accordion-item">
      <h2 class="accordion-header" id="heading1">
        <button class="accordion-button fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#collapse1" aria-expanded="true">
          <i class="bi bi-person-circle me-2 text-primary"></i> 1️⃣ Cara Login dan Mengakses Menu
        </button>
      </h2>
      <div id="collapse1" class="accordion-collapse collapse show" data-bs-parent="#panduanAccordion">
        <div class="accordion-body">
          <ul class="mb-0">
            <li>Masuk menggunakan <b>username</b> dan <b>password</b> Anda.</li>
            <li>Gunakan <b>menu sidebar kiri</b> untuk berpindah antar fitur.</li>
            <li>Klik tombol <i class="bi bi-list"></i> di pojok kiri atas untuk menyembunyikan atau menampilkan sidebar.</li>
          </ul>
        </div>
      </div>
    </div>

    <!-- 🟨 Panduan 2 -->
    <div class="accordion-item">
      <h2 class="accordion-header" id="heading2">
        <button class="accordion-button collapsed fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#collapse2">
          <i class="bi bi-folder-plus me-2 text-success"></i> 2️⃣ Cara Menambah dan Melihat Data
        </button>
      </h2>
      <div id="collapse2" class="accordion-collapse collapse" data-bs-parent="#panduanAccordion">
        <div class="accordion-body">
          <ul class="mb-0">
            <li>Buka menu <b>Tempat</b>, <b>Instansi</b>, atau <b>Layanan</b>.</li>
            <li>Klik tombol <b>Tambah Data</b> untuk menambahkan informasi baru.</li>
            <li>Gunakan kolom <b>Pencarian</b> di atas tabel untuk menemukan data dengan cepat.</li>
          </ul>
        </div>
      </div>
    </div>

    <!-- 🟥 Panduan 3 -->
    <div class="accordion-item">
      <h2 class="accordion-header" id="heading3">
        <button class="accordion-button collapsed fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#collapse3">
          <i class="bi bi-file-earmark-bar-graph me-2 text-danger"></i> 3️⃣ Cara Mengunduh Laporan
        </button>
      </h2>
      <div id="collapse3" class="accordion-collapse collapse" data-bs-parent="#panduanAccordion">
        <div class="accordion-body">
          <ul class="mb-0">
            <li>Buka menu <b>Laporan</b> di sidebar kiri.</li>
            <li>Pilih jenis laporan sesuai kebutuhan (Tempat, Instansi, Layanan, dll).</li>
            <li>Klik tombol <b>Export PDF</b> atau <b>Export Excel</b> untuk mengunduh laporan.</li>
          </ul>
        </div>
      </div>
    </div>

  </div>

  <!-- 🔹 Informasi Kontak -->
  <div class="alert alert-light border mt-4 shadow-sm p-3" style="max-width: 900px;">
    <i class="bi bi-telephone-fill text-primary me-2"></i>
    Untuk bantuan lebih lanjut, silakan hubungi admin di:
    <b>admin@pelayanan.go.id</b> atau kunjungi kantor 
    <b>Dinas Komunikasi dan Informatika Kota Banjarmasin</b>.
  </div>

</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>
