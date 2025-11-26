<?php
if (session_status() === PHP_SESSION_NONE) session_start();

// 🔹 Hentikan footer jika sedang ekspor PDF
$isPdfExport = isset($_GET['action']) && str_starts_with($_GET['action'], 'downloadReport');
if ($isPdfExport) return;

// 🔹 Tentukan apakah ini halaman login
$route = $_GET['route'] ?? 'login';
$isLoginPage = ($route === 'login');

// 🔹 Hindari footer duplikat
if (defined('FOOTER_RENDERED')) return;
define('FOOTER_RENDERED', true);
?>

<?php if (!$isLoginPage && isset($_SESSION['user'])): ?>
  </div> <!-- End .content -->

  <!-- 🌊 Garis biru bergelombang -->
  <div class="footer-divider"></div>

  <!-- 🏛️ Footer Resmi -->
  <footer class="footer bg-white border-top py-4 mt-auto shadow-sm">
    <div class="container d-flex flex-column flex-md-row align-items-center justify-content-center gap-3">

      <!-- 🖼️ Logo Diskominfotik -->
      <img src="public/assets/diskominfo.jpg"
           alt="Logo Diskominfotik"
           width="55"
           height="55"
           class="rounded-circle border shadow-sm"
           loading="lazy">

      <!-- 🏙️ Informasi Instansi -->
      <div class="text-center text-md-start">
        <p class="mb-1 fw-semibold text-dark">
          🏛️ Dinas Komunikasi, Informatika, dan Statistik Kota Banjarmasin
        </p>
        <p class="mb-1 text-muted">Aplikasi Pelayanan Publik Terpadu</p>
        <p class="mb-0 small text-secondary">
          &copy; <?= date('Y') ?> Pemerintah Kota Banjarmasin — Semua Hak Dilindungi.
        </p>
      </div>
    </div>
  </footer>

  <style>
    /* 🌈 Garis biru gradient di atas footer */
    .footer-divider {
      height: 8px;
      width: 100%;
      background: linear-gradient(90deg, #0056b3, #0d6efd, #00aaff);
      background-size: 300% 100%;
      animation: waveFlow 10s ease-in-out infinite;
      filter: drop-shadow(0 -1px 3px rgba(0, 86, 179, 0.4));
    }

    @keyframes waveFlow {
      0% { background-position: 0% 50%; }
      50% { background-position: 100% 50%; }
      100% { background-position: 0% 50%; }
    }

    /* ✨ Efek animasi muncul */
    .footer {
      animation: fadeInFooter 1.2s ease-in-out;
    }
    @keyframes fadeInFooter {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }

    /* 🧭 Layout agar footer selalu di bawah */
    html, body {
      height: 100%;
      display: flex;
      flex-direction: column;
    }
    .content {
      flex: 1 0 auto;
      background-color: #f8f9fa;
      transition: all 0.3s ease;
      margin-left: 250px;
      padding: 20px 25px;
    }
    .content.collapsed {
      margin-left: 70px;
    }

    footer.footer {
      flex-shrink: 0;
      width: 100%;
      text-align: center;
    }

    @media (max-width: 992px) {
      .content { margin-left: 70px; }
    }
  </style>

<?php else: ?>
  </div> <!-- End login fullscreen container -->
<?php endif; ?>


<!-- 🔹 Ekspor & PDF -->
<script src="https://cdn.jsdelivr.net/npm/xlsx@0.18.5/dist/xlsx.full.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.25/jspdf.plugin.autotable.min.js"></script>

<!-- 🔹 AOS Animation -->
<link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
<script>
AOS.init({
  duration: 900,
  once: true,
  easing: 'ease-out-cubic'
});
</script>

<!-- 🔹 Loader Fix -->
<script>
document.addEventListener("DOMContentLoaded", function () {
  const contentArea = document.querySelector('.content');
  const menuLinks = document.querySelectorAll('[data-route]');
  const faviconEl = document.getElementById('dynamic-favicon');
  const loginFavicon = 'public/assets/diskominfo.png';
  const dashboardFavicon = 'public/assets/logo_banjarmasin.png';

  // 🔹 Live Favicon Changer (sinkron dengan header)
  function setFavicon(src) {
    if (faviconEl) faviconEl.href = src;
  }

  function updateFavicon() {
    if (window.location.search.includes('route=login')) {
      setFavicon(loginFavicon);
    } else {
      setFavicon(dashboardFavicon);
    }
  }
  updateFavicon();
  window.addEventListener('popstate', updateFavicon);

  // 🔹 Loader konten
  if (!contentArea) return;
  menuLinks.forEach(link => {
    link.addEventListener('click', async (e) => {
      e.preventDefault();
      const route = link.getAttribute('data-route');
      if (!route) return;
      contentArea.innerHTML = '<div class="text-center p-5 text-muted">⏳ Memuat...</div>';
      try {
        const res = await fetch(`?route=${route}`);
        if (!res.ok) throw new Error(res.statusText);
        const html = await res.text();
        contentArea.innerHTML = html;
        AOS.refresh();
        updateFavicon();
      } catch (err) {
        contentArea.innerHTML = `<div class="alert alert-danger m-5">
          ❌ Gagal memuat halaman <b>${route}</b><br>
          Periksa koneksi atau file route-nya.
        </div>`;
      }
    });
  });
});
</script>

</body>
</html>
