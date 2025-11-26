<?php include __DIR__ . '/../layout/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <h3>Daftar Tempat Pelayanan Publik</h3>
</div>

<div class="mb-3">
  <input type="text" id="searchBox" class="form-control" placeholder="Ketik untuk mencari tempat pelayanan publik...">
</div>

<?php if (isAdmin()): ?>
  <div class="mb-3">
    <a href="?route=tempat&action=create" class="btn btn-success shadow-sm">
      <i class="bi bi-plus-circle"></i> Tambah Tempat
    </a>
  </div>
<?php endif; ?>

<div class="table-responsive">
  <table class="table table-bordered table-striped align-middle">
    <thead class="table-dark text-center">
      <tr>
        <th>No</th>
        <th>Nama Tempat</th>
        <th>Alamat</th>
        <th>Jam Operasional</th>
        <th>Deskripsi</th>
        <th>Link Maps</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody id="tempatTable"></tbody>
  </table>
</div>

<nav>
  <ul class="pagination justify-content-center" id="paginationAjax"></ul>
</nav>

<?php include __DIR__ . '/../layout/footer.php'; ?>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
function loadData(page = 1, keyword = '') {
  $.ajax({
    url: '?route=tempat&action=listAjax',
    method: 'GET',
    data: { page: page, q: keyword },
    success: function(res) {
      if (!res || !res.data) {
        $("#tempatTable").html('<tr><td colspan="7" class="text-center text-danger">Terjadi kesalahan saat memuat data</td></tr>');
        return;
      }

      let rows = "";
      if (res.data.length > 0) {
        let no = (res.currentPage - 1) * 5 + 1;
        res.data.forEach(item => {
          rows += `
            <tr>
              <td class="text-center">${no++}</td>
              <td>${item.nama_tempat}</td>
              <td>${item.alamat ?? '-'}</td>
              <td>${item.jam_operasional ?? '-'}</td>
              <td>${item.deskripsi ?? '-'}</td>
              <td class="text-center">
                ${item.link_maps 
                  ? `<a href="${item.link_maps}" target="_blank" class="btn btn-sm btn-outline-primary">Lihat Maps</a>` 
                  : '-'}
              </td>
              <td class="text-center">
                ${<?php echo isAdmin() ? 'true' : 'false'; ?> ? `
                  <a href="?route=tempat&action=edit&id=${item.id_tempat}" class="btn btn-sm btn-primary">Edit</a>
                  <a href="?route=tempat&action=delete&id=${item.id_tempat}" class="btn btn-sm btn-danger" onclick="return confirm('Hapus data ini?')">Hapus</a>` : ''}
                <a href="?route=tempat&action=show&id=${item.id_tempat}" class="btn btn-sm btn-info">Detail</a>
              </td>
            </tr>`;
        });
      } else {
        rows = '<tr><td colspan="7" class="text-center text-muted">Tidak ada data ditemukan</td></tr>';
      }
      $("#tempatTable").html(rows);

      // Pagination
      let pag = "";
      for (let i = 1; i <= res.totalPages; i++) {
        pag += `<li class="page-item ${res.currentPage == i ? 'active' : ''}">
                  <a class="page-link" href="#" data-page="${i}">${i}</a>
                </li>`;
      }
      $("#paginationAjax").html(pag);
    },
    error: function(xhr) {
      $("#tempatTable").html('<tr><td colspan="7" class="text-center text-danger">Terjadi kesalahan saat memuat data</td></tr>');
      console.error(xhr.responseText);
    }
  });
}

$(document).ready(() => {
  loadData();
  $('#searchBox').on('keyup', function() {
    loadData(1, $(this).val());
  });
  $(document).on('click', '#paginationAjax a', function(e) {
    e.preventDefault();
    loadData($(this).data('page'));
  });
});
</script>
