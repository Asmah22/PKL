<?php
if (ob_get_length()) ob_end_clean();
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title><?= htmlspecialchars($judul ?? 'Laporan Data') ?></title>

<style>
body {
    font-family: DejaVu Sans, sans-serif;
    font-size: 10.5pt;
    margin: 25px 30px;
    color: #000;
}

/* ========================== 🔹 KOP SURAT ========================== */
.kop {
    border-bottom: 2px solid #000;
    padding-bottom: 8px;
    margin-bottom: 20px;
}

.kop-tabel {
    width: 100%;
    border-collapse: collapse;
    border: none; /* 🚫 Hilangkan kotak */
}

.kop-tabel td {
    border: none; /* 🚫 Hilangkan garis antar sel */
}

.logo-cell {
    width: 90px;
    text-align: right;
    vertical-align: middle;
    padding-right: 10px;
}

.logo-cell img {
    width: 70px;
    height: auto;
}

.text-cell {
    text-align: center;
    vertical-align: middle;
    line-height: 1.4;
}

.text-cell h2 {
    font-size: 14pt;
    font-weight: bold;
    text-transform: uppercase;
    margin: 0;
}

.text-cell h4 {
    font-size: 11pt;
    font-weight: bold;
    margin: 3px 0;
}

.text-cell p {
    font-size: 9.5pt;
    margin: 1px 0;
}

/* ========================== 🔹 JUDUL LAPORAN ========================== */
h3 {
    text-align: center;
    margin: 15px 0;
    text-transform: uppercase;
    font-size: 12pt;
    font-weight: bold;
}

/* ========================== 🔹 TABEL LAPORAN ========================== */
table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 10px;
    page-break-inside: avoid;
}

th, td {
    border: 1px solid #000;
    padding: 5px 7px;
    font-size: 9.5pt;
}

th {
    background-color: #f2f2f2;
    text-align: center;
    font-weight: bold;
}

.text-center { text-align: center; }
.text-end { text-align: right; }

/* ========================== 🔹 FOOTER / TANDA TANGAN ========================== */
.footer {
    margin-top: 40px;
    width: 100%;
    page-break-inside: avoid;
}

.footer td {
    border: none;
    vertical-align: top;
    font-size: 10pt;
}

.footer .tanggal {
    text-align: right;
    font-style: italic;
    padding-bottom: 10px;
}

.ttd {
    text-align: center;
    line-height: 1.4;
    padding-top: 50px;
}

.ttd .garis-ttd {
    display: inline-block;
    border-bottom: 1.3px dotted #000;
    width: 220px;
    margin-bottom: 5px;
}

@page { margin: 25px 30px; }
</style>
</head>
<body>

<?php
// ✅ Path logo dari folder public/assets/
$logoPath = realpath(__DIR__ . '/../../../public/assets/logo_banjarmasin.png');
$logoBase64 = '';

if ($logoPath && file_exists($logoPath)) {
    $ext = strtolower(pathinfo($logoPath, PATHINFO_EXTENSION));
    $mime = ($ext === 'jpg' || $ext === 'jpeg') ? 'image/jpeg' : 'image/png';
    $dataImg = @file_get_contents($logoPath);
    if ($dataImg !== false) {
        $logoBase64 = 'data:' . $mime . ';base64,' . base64_encode($dataImg);
    }
}
?>

<!-- ========================== 🔹 KOP SURAT ========================== -->
<div class="kop">
    <table class="kop-tabel">
        <tr>
            <td class="logo-cell">
                <?php if ($logoBase64): ?>
                    <img src="<?= $logoBase64 ?>" alt="Logo Kota Banjarmasin">
                <?php endif; ?>
            </td>
            <td class="text-cell">
                <h2>PEMERINTAH KOTA BANJARMASIN</h2>
                <h4>DINAS KOMUNIKASI, INFORMATIKA DAN STATISTIK</h4>
                <p>Jl. R.E Martadinata No.1 Kode Pos 70111 Gedung Blok B Lt. Dasar - Banjarmasin</p>
                <p>Website : diskominfotik.banjarmasinkota.go.id, Email : diskominfotik@banjarmasinkota.go.id</p>
            </td>
        </tr>
    </table>
</div>

<!-- ========================== 🔹 JUDUL LAPORAN ========================== -->
<h3><?= htmlspecialchars($judul ?? 'Laporan Data') ?></h3>

<!-- ========================== 🔹 TABEL DATA ========================== -->
<?php if (!empty($data) && is_array($data)): ?>
<table style="width:100%; border-collapse:collapse; margin-top:10px; table-layout:fixed;">
    <thead style="display: table-header-group;">
        <tr>
            <?php foreach (array_keys($data[0]) as $col): ?>
                <th style="
                    border:1px solid #000;
                    padding:6px 8px;
                    background-color:#f2f2f2;
                    text-align:center;
                    font-weight:bold;
                    font-size:9.5pt;
                    word-wrap:break-word;
                    overflow-wrap:break-word;
                    white-space:normal;
                ">
                    <?= ucwords(str_replace('_', ' ', $col)) ?>
                </th>
            <?php endforeach; ?>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($data as $row): ?>
            <tr style="page-break-inside: avoid;">
                <?php foreach ($row as $val): ?>
                    <td style="
                        border:1px solid #000;
                        padding:6px 8px;
                        font-size:9.5pt;
                        vertical-align:top;
                        word-wrap:break-word;
                        overflow-wrap:break-word;
                        white-space:normal;
                    ">
                        <?= htmlspecialchars($val ?? '-') ?>
                    </td>
                <?php endforeach; ?>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<?php else: ?>
<p class="text-center"><em>Data tidak tersedia untuk laporan ini.</em></p>
<?php endif; ?>


<!-- ========================== 🔹 FOOTER / TANDA TANGAN ========================== -->
<table class="footer">
    <tr>
        <td class="tanggal" colspan="2">
            Dicetak pada: <?= date('d F Y, H:i') ?>
        </td>
    </tr>
    <tr>
        <td style="width: 55%;"></td>
        <td class="ttd">
            <strong>Banjarmasin, <?= date('d F Y') ?></strong><br><br><br><br>
            <span class="garis-ttd"></span><br>
            <em>Tanda Tangan & Stempel Resmi</em>
        </td>
    </tr>
</table>

</body>
</html>
