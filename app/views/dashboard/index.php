<?php include __DIR__ . '/../layout/header.php'; ?>

<style>
/* === DASHBOARD MODERN === */
.content-wrapper {
  margin-top: 10px;
  padding: 0 10px;
}

.dashboard-container {
  background: #fff;
  border-radius: 16px;
  box-shadow: 0 4px 15px rgba(0,0,0,0.08);
  padding: 35px 25px 40px 25px;
  border: none;
  max-width: 96%;
  margin: 0 auto 25px auto;
  animation: fadeIn 0.5s ease-in-out;
}

@keyframes fadeIn {
  from { opacity: 0; transform: translateY(10px); }
  to { opacity: 1; transform: translateY(0); }
}

/* 🔹 Judul dashboard */
.dashboard-title {
  display: flex;
  align-items: center;
  justify-content: center;
  font-weight: 700;
  color: #0d6efd;
  font-size: 24px;
  margin-bottom: 4px;
}
.dashboard-subtitle {
  text-align: center;
  color: #555;
  font-size: 14px;
  margin-bottom: 30px;
}

/* 🔹 Filter area */
.filter-area {
  background: #e9f2ff;
  border: 1px solid #b6d2ff;
  padding: 18px 20px;
  border-radius: 10px;
  margin-bottom: 25px;
  display: flex;
  flex-wrap: wrap;
  justify-content: center;
  gap: 10px;
  transition: box-shadow 0.3s ease;
}
.filter-area:hover {
  box-shadow: 0 3px 8px rgba(13,110,253,0.15);
}
.filter-area label {
  font-weight: 600;
  color: #084298;
}
.filter-area select {
  border-radius: 8px;
  border: 1px solid #b6d2ff;
  box-shadow: none !important;
}
.filter-area button {
  border-radius: 8px;
  transition: 0.3s;
}
.filter-area button:hover {
  background-color: #084298 !important;
}

/* 🔹 Card statistik */
.card-stat {
  border-radius: 14px;
  overflow: hidden;
  box-shadow: 0 2px 10px rgba(0,0,0,0.08);
  position: relative;
  transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.card-stat:hover {
  transform: translateY(-5px);
  box-shadow: 0 6px 18px rgba(13,110,253,0.25);
}
.card-stat .icon-bg {
  position: absolute;
  right: 12px;
  bottom: 10px;
  font-size: 3.5rem;
  opacity: 0.15;
  color: #fff;
}
.card-stat .card-body {
  position: relative;
  z-index: 2;
}

/* 🔹 Grafik area */
.card-chart {
  border-radius: 14px;
  box-shadow: 0 2px 10px rgba(0,0,0,0.08);
  transition: transform 0.3s ease;
}
.card-chart:hover {
  transform: scale(1.02);
}
.card-chart .card-header {
  background: linear-gradient(90deg, #0d6efd 0%, #0b5ed7 100%);
  color: white;
  font-weight: 600;
}
.card-chart canvas {
  max-height: 200px;
}
/* === FIX TINGGI DIAGRAM BATANG === */
#chartLayananPerInstansi {
  height: 240px !important;
}
</style>

<div class="content-wrapper container-fluid">
  <div class="dashboard-container">

    <!-- 🔹 Judul -->
    <div class="dashboard-title">
      <i class="bi bi-speedometer2 me-2"></i> Dashboard Pelayanan Publik
    </div>
    <div class="dashboard-subtitle">
      Menampilkan data rekapitulasi tempat, instansi, dan layanan secara interaktif.
    </div>

    <!-- 🔹 Filter Bulan & Tahun -->
    <form method="get" class="filter-area">
      <input type="hidden" name="route" value="dashboard">
      <div class="d-flex align-items-center gap-2">
        <label class="form-label mb-0">Bulan:</label>
        <select name="bulan" class="form-select">
          <option value="">Semua</option>
          <?php
          $bulanList = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
          ];
          foreach ($bulanList as $num => $nama) {
            $selected = (isset($_GET['bulan']) && $_GET['bulan'] == $num) ? 'selected' : '';
            echo "<option value='$num' $selected>$nama</option>";
          }
          ?>
        </select>
      </div>
      <div class="d-flex align-items-center gap-2">
        <label class="form-label mb-0">Tahun:</label>
        <select name="tahun" class="form-select">
          <option value="">Semua</option>
          <?php if (!empty($data['daftar_tahun'])): ?>
            <?php foreach ($data['daftar_tahun'] as $t): ?>
              <option value="<?= $t ?>" <?= (($_GET['tahun'] ?? '') == $t) ? 'selected' : '' ?>><?= $t ?></option>
            <?php endforeach; ?>
          <?php endif; ?>
        </select>
      </div>
      <button class="btn btn-primary"><i class="bi bi-funnel-fill me-1"></i> Tampilkan</button>
    </form>

    <!-- 🔹 Kartu Statistik -->
    <div class="row g-3 justify-content-center">
      <?php
      $cards = [
        ['title' => 'Total Tempat', 'value' => $data['total_tempat'] ?? 0, 'color' => 'primary', 'icon' => 'geo-alt', 'desc' => 'Lokasi pelayanan publik'],
        ['title' => 'Total Instansi', 'value' => $data['total_instansi'] ?? 0, 'color' => 'success', 'icon' => 'bank', 'desc' => 'Dinas / lembaga terdaftar'],
        ['title' => 'Total Layanan', 'value' => $data['total_layanan'] ?? 0, 'color' => 'info', 'icon' => 'journal-text', 'desc' => 'Jenis layanan aktif'],
      ];
      foreach ($cards as $card): ?>
        <div class="col-lg-4 col-md-6">
          <div class="card card-stat text-white bg-<?= $card['color'] ?> py-3 text-center">
            <div class="card-body">
              <div class="icon-bg"><i class="bi bi-<?= $card['icon'] ?>"></i></div>
              <h6 class="fw-semibold mb-1"><i class="bi bi-<?= $card['icon'] ?> me-1"></i> <?= $card['title'] ?></h6>
              <h3 class="fw-bold mb-0" data-value="<?= $card['value'] ?>">0</h3>
              <small><?= $card['desc'] ?></small>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>

    <!-- 🔹 Diagram -->
    <div class="row g-3 mt-4">
      <div class="col-md-4">
        <div class="card card-chart">
          <div class="card-header">
            <i class="bi bi-graph-up-arrow me-2"></i> Tren Video Layanan per Bulan
          </div>
          <div class="card-body p-2">
            <canvas id="chartLayananPerBulan"></canvas>
          </div>
        </div>
      </div>

      <div class="col-md-4">
        <div class="card card-chart">
          <div class="card-header">
            <i class="bi bi-bar-chart-line me-2"></i> Jumlah Layanan per Instansi
          </div>
          <div class="card-body p-2">
            <canvas id="chartLayananPerInstansi"></canvas>
          </div>
        </div>
      </div>

      <div class="col-md-4">
        <div class="card card-chart">
          <div class="card-header">
            <i class="bi bi-pie-chart-fill me-2"></i> Sebaran Instansi per Tempat
          </div>
          <div class="card-body text-center p-2">
            <canvas id="chartInstansiPerTempat"></canvas>
          </div>
        </div>
      </div>
    </div>

  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// ==== Data dari PHP ====
const layananPerBulan = <?= json_encode($data['layanan_per_bulan'] ?? []) ?>;
const layananPerInstansi = <?= json_encode($data['layanan_per_instansi'] ?? []) ?>;
const instansiPerTempat = <?= json_encode($data['instansi_per_tempat'] ?? []) ?>;

// ==== Line Chart ====
new Chart(document.getElementById("chartLayananPerBulan"), {
  type: 'line',
  data: {
    labels: layananPerBulan.map(d => d.bulan),
    datasets: [{
      label: 'Jumlah Video Layanan',
      data: layananPerBulan.map(d => d.total),
      borderColor: '#0d6efd',
      backgroundColor: 'rgba(13,110,253,0.15)',
      fill: true,
      tension: 0.4,
      pointRadius: 4,
      pointBackgroundColor: '#0d6efd'
    }]
  },
  options: { responsive: true, scales: { y: { beginAtZero: true } } }
});

// ==== Bar Chart (Dengan Nama Dipendekkan) ====
const labelsPendek = layananPerInstansi.map(d =>
  d.nama_instansi.length > 20
    ? d.nama_instansi.substring(0, 20) + "..."
    : d.nama_instansi
);

new Chart(document.getElementById("chartLayananPerInstansi"), {
  type: 'bar',
  data: {
    labels: labelsPendek,
    datasets: [{
      label: 'Jumlah Layanan',
      data: layananPerInstansi.map(d => d.total_layanan),
      backgroundColor: 'rgba(25,135,84,0.85)',
      borderRadius: 6
    }]
  },
  options: {
    responsive: true,
    scales: {
      y: { beginAtZero: true },
      x: {
        ticks: {
          autoSkip: false,
          maxRotation: 30,
          minRotation: 30,
          font: { size: 9 }
        }
      }
    }
  }
});



// ==== Pie Chart ====
new Chart(document.getElementById("chartInstansiPerTempat"), {
  type: 'pie',
  data: {
    labels: instansiPerTempat.map(d => d.nama_tempat),
    datasets: [{
      data: instansiPerTempat.map(d => d.total_instansi),
      backgroundColor: ['#0d6efd','#20c997','#6610f2','#ffc107','#dc3545','#198754','#6f42c1','#fd7e14']
    }]
  },
  options: { responsive: true, plugins: { legend: { position: 'bottom' } } }
});

// ==== Counter animasi angka ====
document.querySelectorAll(".card-stat h3[data-value]").forEach(el => {
  const target = +el.dataset.value;
  let count = 0;
  const step = Math.ceil(target / 50);
  const interval = setInterval(() => {
    count += step;
    el.textContent = count.toLocaleString("id-ID");
    if (count >= target) {
      el.textContent = target.toLocaleString("id-ID");
      clearInterval(interval);
    }
  }, 20);
});
</script>

<?php include __DIR__ . '/../layout/footer.php'; ?>
