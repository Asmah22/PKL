<?php include __DIR__ . '/../layout/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <h3>Daftar Riwayat Video</h3>
</div>

<!-- Input pencarian realtime -->
<div class="mb-3">
  <input type="text" id="searchBox" class="form-control" placeholder="Ketik untuk mencari video...">
</div>

<div class="mb-3">
  <?php if (isAdmin()): ?>
    <a href="?route=riwayat_video&action=create" class="btn btn-success">Tambah Video</a>
  <?php endif; ?>
</div>

<table class="table table-bordered table-striped">
  <thead class="table-dark">
    <tr>
      <th>No</th>
      <th>Layanan</th>
      <th>Link Video</th>
      <th>Tanggal</th>
      <th>Status</th>
      <th>Aksi</th> 
    </tr>
  </thead>
  <tbody id="videoTable">
    <!-- data diisi lewat AJAX -->
  </tbody>
</table>

<!-- Pagination -->
<nav>
  <ul class="pagination justify-content-center" id="paginationAjax"></ul>
</nav>

<?php include __DIR__ . '/../layout/footer.php'; ?>

<!-- jQuery untuk AJAX -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
function loadData(page=1, keyword='') {
  $.ajax({
    url: "?route=riwayat_video&action=listAjax",
    method: "GET",
    data: { page: page, q: keyword },
    success: function(res) {
      let rows = "";
      if(res.data.length > 0) {
        let no = (res.currentPage - 1) * 5 + 1;
        res.data.forEach(function(item){
          rows += `<tr>
              <td>${no++}</td>
              <td>${item.nama_layanan}</td>
              <td>${item.link_video ? `<a href="${item.link_video}" target="_blank" class="btn btn-sm btn-outline-primary">Tonton</a>` : '-'}</td>
              <td>${item.tanggal}</td>
              <td>
                <span class="badge ${item.status=='aktif'?'bg-success':'bg-danger'}">
                  ${item.status.toUpperCase()}
                </span>
              </td>
              <td>`;

          <?php if (isAdmin()): ?>
              rows += `<a class="btn btn-sm btn-primary" href="?route=riwayat_video&action=edit&id=${item.id_riwayat}">Edit</a>
                       <a class="btn btn-sm btn-danger" href="?route=riwayat_video&action=delete&id=${item.id_riwayat}" onclick="return confirm('Yakin hapus video ini?')">Hapus</a>`;
          <?php endif; ?>

          rows += `<a class="btn btn-sm btn-info" href="?route=riwayat_video&action=show&id=${item.id_riwayat}">Detail</a>
              </td>
            </tr>`;
        });
      } else {
        rows = `<tr><td colspan="6" class="text-center">Tidak ada data</td></tr>`;
      }
      $("#videoTable").html(rows);

      // render pagination
      let pag = "";
      if(res.totalPages > 1) {
        pag += `<li class="page-item ${res.currentPage==1?'disabled':''}">
                  <a class="page-link" href="#" data-page="${res.currentPage-1}">Previous</a>
                </li>`;
        for(let i=1; i<=res.totalPages; i++){
          pag += `<li class="page-item ${res.currentPage==i?'active':''}">
                    <a class="page-link" href="#" data-page="${i}">${i}</a>
                  </li>`;
        }
        pag += `<li class="page-item ${res.currentPage==res.totalPages?'disabled':''}">
                  <a class="page-link" href="#" data-page="${res.currentPage+1}">Next</a>
                </li>`;
      }
      $("#paginationAjax").html(pag);
    },
    error: function(err){
      console.error("Error:", err.responseText);
    } 
  });
}

$(document).ready(function(){
  let keyword = '';
  loadData(); // load awal

  // Realtime search
  $("#searchBox").on("keyup", function(){
    keyword = $(this).val();
    loadData(1, keyword);
  });

  // Pagination click
  $(document).on("click", "#paginationAjax a", function(e){
    e.preventDefault();
    let page = $(this).data("page");
    if(page) loadData(page, keyword);
  });
});
</script>
