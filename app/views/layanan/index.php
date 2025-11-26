<?php include __DIR__ . '/../layout/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <h3>Daftar Layanan</h3>
</div>

<div class="mb-3">
  <input type="text" id="searchBox" class="form-control" placeholder="Ketik untuk mencari layanan...">
</div>

<div class="mb-3">
  <?php if (isAdmin()): ?>
    <a href="?route=layanan&action=create" class="btn btn-success">Tambah Layanan</a>
  <?php endif; ?>
</div>

<table class="table table-bordered table-striped">
  <thead class="table-dark">
    <tr>
      <th>No</th> 
      <th>Nama Layanan</th>
      <th>Instansi</th>
      <th>Tempat</th>
      <th>Link Video</th>
      <th>Aksi</th>
    </tr>
  </thead>
  <tbody id="layananTable">
    <!-- diisi via AJAX -->
  </tbody>
</table>

<nav>
  <ul class="pagination justify-content-center" id="paginationAjax"></ul>
</nav>

<?php include __DIR__ . '/../layout/footer.php'; ?>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
function loadData(page=1, keyword='') {
  $.ajax({
    url: "?route=layanan&action=listAjax",
    method: "GET",
    data: { page: page, q: keyword },
    success: function(res) {
      let rows = "";
      if (res.data.length > 0) {
        let no = (res.currentPage - 1) * 5 + 1;
        res.data.forEach(function(item){
          rows += `<tr>
              <td>${no++}</td>
              <td>${item.nama_layanan}</td>
              <td>${item.nama_instansi}</td>
              <td>${item.nama_tempat}</td>
              <td>${item.link_video ? `<a href="${item.link_video}" target="_blank" class="btn btn-sm btn-outline-primary">Tonton</a>` : '-'}</td>
              <td>`;

          <?php if (isAdmin()): ?>
              rows += `<a class="btn btn-sm btn-primary" href="?route=layanan&action=edit&id=${item.id_layanan}">Edit</a>
                       <a class="btn btn-sm btn-danger" href="?route=layanan&action=delete&id=${item.id_layanan}" onclick="return confirm('Yakin hapus?')">Hapus</a>`;
          <?php endif; ?>

          rows += `<a class="btn btn-sm btn-info" href="?route=layanan&action=show&id=${item.id_layanan}">Detail</a>
              </td>
            </tr>`;
        });
      } else {
        rows = `<tr><td colspan="6" class="text-center">Tidak ada data</td></tr>`;
      }
      $("#layananTable").html(rows);

      // pagination
      let pag = "";
      if (res.totalPages > 1) {
        pag += `<li class="page-item ${res.currentPage==1?'disabled':''}">
                  <a class="page-link" href="#" data-page="${res.currentPage-1}">Previous</a>
                </li>`;
        for (let i=1;i<=res.totalPages;i++){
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

  $("#searchBox").on("keyup", function(){
    keyword = $(this).val();
    loadData(1, keyword);
  });

  $(document).on("click", "#paginationAjax a", function(e){
    e.preventDefault();
    let page = $(this).data("page");
    if(page) loadData(page, keyword);
  });
});
</script>
