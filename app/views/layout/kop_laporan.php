<style>
.kop-laporan {
  display: flex;
  align-items: center;
  justify-content: center;
  border-bottom: 3px solid #000;
  padding-bottom: 8px;
  margin-bottom: 25px;
}

.kop-laporan img {
  width: 65px;            /* lebih kecil agar proporsional */
  height: auto;
  margin-right: 15px;
  margin-left: 10px;
}

.kop-laporan .kop-text {
  text-align: center;
  flex: 1;
}

.kop-laporan .kop-text h5 {
  margin: 0;
  font-weight: bold;
  font-size: 18px;
  text-transform: uppercase;
}

.kop-laporan .kop-text h6 {
  margin: 3px 0;
  font-size: 15px;
  font-weight: bold;
  text-transform: uppercase;
}

.kop-laporan .kop-text p {
  margin: 0;
  font-size: 13px;
  line-height: 1.3;
}
</style>

<div class="kop-laporan">
  <img src="<?= $baseUrl ?? '' ?>public/assets/logo_banjarmasin.png" alt="Logo Pemko Banjarmasin">
  <div class="kop-text">
    <h5>PEMERINTAH KOTA BANJARMASIN</h5>
    <h6>DINAS KOMUNIKASI, INFORMATIKA DAN STATISTIK</h6>
    <p>Jl. R.E Martadinata No.1 Kode Pos 70111 Gedung Blok B Lt. Dasar - Banjarmasin</p>
    <p>Website : diskominfotik.banjarmasinkota.go.id, Email : diskominfotik@banjarmasinkota.go.id</p>
  </div>
</div>
