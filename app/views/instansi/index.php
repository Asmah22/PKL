<?php include __DIR__ . '/../layout/header.php'; ?>

<!-- Anchor untuk scroll otomatis -->
<div id="daftar-instansi" class="d-flex justify-content-between align-items-center mb-3">
  <h3>Daftar Instansi Pelayanan</h3>
</div>

<!-- 🔍 Input pencarian realtime -->
<div class="mb-3">
  <input type="text" id="searchBox" class="form-control" placeholder="Ketik untuk mencari instansi...">
</div>

<div class="mb-3">
  <?php if (isAdmin()): ?>
    <a href="?route=instansi&action=create" class="btn btn-success">Tambah Instansi</a>
  <?php endif; ?>
</div>

<table class="table table-bordered table-striped">
  <thead class="table-dark">
    <tr> 
      <th>No</th>
      <th>Nama Instansi</th>
      <th>Tempat</th>
      <th>Kontak</th>
      <th>Link Video</th>
      <th>Aksi</th>
    </tr>
  </thead>
  <tbody id="instansiTable">
    <!-- isi tabel dari AJAX -->
  </tbody>
</table>

<!-- Pagination -->
<nav>
  <ul class="pagination justify-content-center" id="paginationAjax"></ul>
</nav>

<?php include __DIR__ . '/../layout/footer.php'; ?>

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
function loadData(page=1, keyword='') {
  $.ajax({
    url: "?route=instansi&action=listAjax",
    method: "GET",
    data: { page: page, q: keyword },
    success: function(res) {
      let rows = "";
      if(res.data.length > 0) {
        let no = (res.currentPage - 1) * 5 + 1;
        res.data.forEach(function(item){
          rows += `<tr>
              <td>${no++}</td>
              <td>${item.nama_instansi}</td>
              <td>${item.nama_tempat}</td>
              <td>${item.kontak ?? '-'}</td>
              <td>${item.link_video ? `<a href="${item.link_video}" target="_blank" class="btn btn-sm btn-outline-primary">Tonton</a>` : '-'}</td>
              <td>`;

          <?php if (isAdmin()): ?>
              rows += `<a class="btn btn-sm btn-primary me-1" href="?route=instansi&action=edit&id=${item.id_instansi}">Edit</a>
                       <a class="btn btn-sm btn-danger me-1" href="?route=instansi&action=delete&id=${item.id_instansi}" onclick="return confirm('Yakin hapus?')">Hapus</a>`;
          <?php endif; ?>

          rows += `<a class="btn btn-sm btn-info" href="?route=instansi&action=show&id=${item.id_instansi}">Detail</a>
              </td>
            </tr>`;
        });
      } else {
        rows = `<tr><td colspan="6" class="text-center">Tidak ada data</td></tr>`;
      }
      $("#instansiTable").html(rows);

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
      console.log("Error:", err.responseText);
    }
  });
}

$(document).ready(function(){
  let keyword = '';
  loadData();

  // realtime search
  $("#searchBox").on("keyup", function(){
    keyword = $(this).val();
    loadData(1, keyword);
  });

  // pagination click
  $(document).on("click", "#paginationAjax a", function(e){
    e.preventDefault();
    let page = $(this).data("page");
    if(page) loadData(page, keyword);
  });
});
</script>
