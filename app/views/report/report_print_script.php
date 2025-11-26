<script>
function printReport(title, tableId) {
  const printWindow = window.open('', '_blank');
  const kopHTML = `
    <div class="text-center mb-4">
      <img src="public/assets/logo_banjarmasin.png" style="width:80px; height:80px;">
      <h5 class="mt-2 mb-0">PEMERINTAH KOTA BANJARMASIN</h5>
      <h6 class="mb-0">DINAS KOMUNIKASI, INFORMATIKA DAN STATISTIK</h6>
      <p class="mb-1">Jl. RE Martadinata No.1, Banjarmasin – Kalimantan Selatan</p>
      <p>Email: diskominfotik@banjarmasinkota.go.id | Telp. (0511) 123456</p>
      <hr style="border:2px solid black; margin-top:10px;">
    </div>`;
  const table = document.getElementById(tableId).outerHTML;

  printWindow.document.write(`
    <html>
      <head>
        <title>${title}</title>
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
      </head>
      <body class="p-4">
        ${kopHTML}
        <h4 class="text-center mb-3">${title}</h4>
        ${table}
      </body>
    </html>
  `);
  printWindow.document.close();
  printWindow.print();
}
</script>
