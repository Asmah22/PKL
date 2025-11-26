<!-- Library Export -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.29/jspdf.plugin.autotable.min.js"></script>

<script>
// 🟢 TEMPLATE KOP LAPORAN (HTML & TEXT)
const kopHTML = `
  <div style="display:flex;align-items:center;border-bottom:3px solid #000;padding-bottom:10px;margin-bottom:20px;">
    <img src="public/assets/logo_banjarmasin.png" style="width:80px;height:80px;margin-right:20px;">
    <div style="text-align:center;flex-grow:1;">
      <h4 style="margin:0;font-weight:bold;">PEMERINTAH KOTA BANJARMASIN</h4>
      <h4 style="margin:0;font-weight:bold;">DINAS KOMUNIKASI, INFORMATIKA DAN STATISTIK</h4>
      <p style="margin:0;font-size:13px;">Jl. RE Martadinata No.1, Banjarmasin – Kalimantan Selatan</p>
      <p style="margin:0;font-size:12px;">Email: diskominfotik@banjarmasinkota.go.id | Telp. (0511) 123456</p>
    </div>
  </div>
`;

const kopText = "PEMERINTAH KOTA BANJARMASIN\nDINAS KOMUNIKASI, INFORMATIKA DAN STATISTIK\nJl. RE Martadinata No.1, Banjarmasin – Kalimantan Selatan\n";

// 🟡 Tampilkan preview sebelum download
function previewExport(type, tableId, title) {
  const modal = new bootstrap.Modal(document.getElementById('previewModal'));
  const previewContent = document.getElementById('previewContent');
  const downloadLink = document.getElementById('downloadLink');

  previewContent.innerHTML = `<div class='text-center text-secondary p-5'>Memuat preview ${type.toUpperCase()}...</div>`;
  downloadLink.style.display = 'none';

  setTimeout(() => {
    if (type === 'excel') {
      // Convert tabel ke HTML Excel
      const table = document.getElementById(tableId).outerHTML;
      const html = `
        <html><head><meta charset='UTF-8'></head>
        <body>${kopHTML}<h4>${title}</h4>${table}</body></html>`;
      previewContent.innerHTML = html;
      downloadLink.style.display = 'inline-block';
      downloadLink.onclick = () => exportExcel(tableId, title);
    } else if (type === 'pdf') {
      // Generate PDF ke dalam preview (gambar base64)
      const { jsPDF } = window.jspdf;
      const doc = new jsPDF('p', 'pt', 'a4');
      doc.setFontSize(11);
      doc.text(kopText, 40, 40);
      doc.text(title, 40, 120);
      doc.autoTable({ html: `#${tableId}`, startY: 140 });
      const pdfData = doc.output('datauristring');
      previewContent.innerHTML = `<iframe src="${pdfData}" width="100%" height="600px"></iframe>`;
      downloadLink.style.display = 'inline-block';
      downloadLink.onclick = () => exportPDF(tableId, title);
    }
  }, 700);

  modal.show();
}

// 🟢 Export ke Excel (dengan kop)
function exportExcel(tableId, title) {
  const wb = XLSX.utils.book_new();
  const ws_data = [[
    "PEMERINTAH KOTA BANJARMASIN",
    "DINAS KOMUNIKASI, INFORMATIKA DAN STATISTIK",
    "Jl. RE Martadinata No.1, Banjarmasin – Kalimantan Selatan",
    "Email: diskominfotik@banjarmasinkota.go.id | Telp. (0511) 123456",
    ""
  ]];
  const table = document.getElementById(tableId);
  const ws_table = XLSX.utils.table_to_sheet(table);
  XLSX.utils.sheet_add_aoa(ws_table, ws_data, { origin: "A1" });
  XLSX.utils.book_append_sheet(wb, ws_table, "Report");
  XLSX.writeFile(wb, `${title.replace(/\s+/g, '_')}.xlsx`);
}

// 🟢 Export ke PDF (dengan kop)
function exportPDF(tableId, title) {
  const { jsPDF } = window.jspdf;
  const doc = new jsPDF('p', 'pt', 'a4');
  doc.setFontSize(11);
  doc.text(kopText, 40, 40);
  doc.text(title, 40, 120);
  doc.autoTable({ html: `#${tableId}`, startY: 140 });
  doc.save(`${title.replace(/\s+/g, '_')}.pdf`);
}
</script>
