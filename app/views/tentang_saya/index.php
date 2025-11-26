<?php include __DIR__ . '/../layout/header.php'; ?>

<!-- 🔹 Halaman Tentang Saya -->
<div class="page-section d-flex flex-column align-items-center mt-4">

  <!-- 🔸 Notifikasi Info Aplikasi -->
  <div class="alert alert-info d-flex align-items-center shadow-sm mb-4 p-3" 
       role="alert" style="max-width: 900px; width: 100%;">
    <i class="bi bi-info-circle-fill me-2 fs-5"></i>
    <div>
      <strong>Tentang Aplikasi:</strong> Pelayanan Publik Terpadu Kota Banjarmasin<br>
      <small class="text-muted">
        Aplikasi ini dikembangkan untuk membantu masyarakat dalam memperoleh informasi terkait tempat, instansi, layanan, dan video sosialisasi pelayanan publik di Kota Banjarmasin. 
        Sistem ini mendukung <b>transparansi</b> dan <b>efisiensi</b> pelayanan publik berbasis digital.
      </small>
    </div>
  </div>

  <!-- 🔹 Kartu Profil Pembuat Aplikasi -->
  <div class="card shadow-lg border-0 mb-4" style="max-width: 900px; width: 100%;">
    <div class="card-body p-4">
      <div class="row align-items-center g-4">
        <div class="col-md-4 text-center">
          <img src="public/assets/profil.png" 
               alt="Foto Profil Asmah" 
               class="rounded-circle shadow-sm border" 
               style="width: 160px; height: 160px; object-fit: cover;">
        </div>
        <div class="col-md-8">
          <h4 class="fw-bold text-primary mb-3">
            <i class="bi bi-person-badge me-2"></i> Profil Pembuat Aplikasi
          </h4>
          <ul class="list-unstyled mb-0">
            <li><i class="bi bi-person-fill me-2 text-secondary"></i><b>Nama:</b> Asmah</li>
            <li><i class="bi bi-card-text me-2 text-secondary"></i><b>NPM:</b> 2210020001</li>
            <li><i class="bi bi-book-half me-2 text-secondary"></i><b>Program Studi:</b> Sistem Informasi</li>
            <li><i class="bi bi-mortarboard me-2 text-secondary"></i><b>Universitas:</b> Universitas Islam Kalimantan Muhammad Arsyad Al Banjari Banjarmasin</li>
            <li><i class="bi bi-building me-2 text-secondary"></i><b>Instansi Tempat PKL:</b> Dinas Komunikasi, Informatika, dan Statistik</li>
            <li><i class="bi bi-calendar3 me-2 text-secondary"></i><b>Periode PKL:</b> 15 September – 14 November 2025</li>
            <li><i class="bi bi-telephone-fill me-2 text-secondary"></i><b>Kontak:</b> 085332928662</li>
            <li><i class="bi bi-envelope-fill me-2 text-secondary"></i><b>Email:</b> 
              <a href="mailto:asmahasmah2204@gmail.com" class="text-decoration-none text-dark">
                asmahasmah2204@gmail.com
              </a>
            </li>
          </ul>
        </div>
      </div>
    </div>
  </div>

  <!-- 🔹 Kartu Tujuan Pengembangan -->
  <div class="card shadow-sm border-0 mb-4" style="max-width: 900px; width: 100%;">
    <div class="card-body p-4">
      <h5 class="fw-bold text-success mb-3">
        <i class="bi bi-lightbulb me-2"></i> Tujuan Pengembangan Aplikasi
      </h5>
      <p class="text-muted mb-0" style="text-align: justify;">
        Aplikasi ini dirancang untuk membantu masyarakat dan pemerintah daerah dalam meningkatkan kualitas layanan publik
        dengan sistem informasi yang terintegrasi dan mudah diakses oleh semua kalangan. 
        Diharapkan sistem ini dapat mendukung pelayanan publik yang <b>transparan</b>, <b>cepat</b>, dan <b>efisien</b> 
        di lingkungan Pemerintah Kota Banjarmasin.
      </p>
    </div>
  </div>

  <!-- 🔹 Tombol Kembali -->
  <div class="text-center mb-5" style="max-width: 900px; width: 100%;">
    <a href="?route=dashboard" class="btn btn-primary px-4 shadow-sm">
      <i class="bi bi-arrow-left-circle me-2"></i> Kembali ke Dashboard
    </a>
  </div>

</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>
