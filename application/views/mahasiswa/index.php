<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<div class="container mt-5" style="max-width:480px">
  <h3 class="mb-4 fw-bold">Pencari Mahasiswa</h3>

  <div class="input-group mb-2">
    <input type="text" id="cari_id" class="form-control" placeholder="Masukkan ID mahasiswa">
    <button type="button" id="btn_cari" class="btn btn-primary">Cari</button>
  </div>

  <div id="info_mahasiswa" class="mb-3"></div>

  <input type="hidden" id="id">

  <div class="mb-2">
    <input type="text" id="nim" class="form-control" placeholder="NIM">
  </div>
  <div class="mb-2">
    <input type="text" id="nama" class="form-control" placeholder="Nama">
  </div>
  <div class="mb-3">
    <input type="text" id="email" class="form-control" placeholder="Email">
  </div>

  <button type="button" id="btn_simpan" class="btn btn-success w-100">Simpan Perubahan</button>
  <button type="button" id="btn_tutup" class="btn btn-outline-secondary w-100 mt-2 d-none">Tutup</button>
</div>


<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<script>
  $(function() {
    var URL_GET    = <?php echo json_encode(site_url('mahasiswa/get_mahasiswa')); ?>;
    var URL_UPDATE = <?php echo json_encode(site_url('mahasiswa/update')); ?>;
    var CSRF_ACTIVE = <?php echo $this->config->item('csrf_protection') ? 'true' : 'false'; ?>;
    var CSRF_NAME   = <?php echo json_encode($this->security->get_csrf_token_name()); ?>;
    var CSRF_HASH   = <?php echo json_encode($this->security->get_csrf_hash()); ?>;

  function tampilPesan(teks, tipe) {
    $('#info_mahasiswa').html(
      '<div class="alert alert-' + tipe + ' py-2 mb-0">' + teks + '</div>'
    );
  }

  function resetFormKeAwal() {
    $('#cari_id, #id, #nim, #nama, #email').val('');
    $('#info_mahasiswa').empty();
    $('#btn_tutup').addClass('d-none');
  }
  
  // 1. Cari mahasiswa via AJAX
  $('#btn_cari').on('click', function() {
    var id = $.trim($('#cari_id').val());
    if (!id) {
      $('#btn_tutup').addClass('d-none');
      tampilPesan('Masukkan ID mahasiswa terlebih dahulu.', 'warning');
      return;
    }

    $.ajax({
      url: URL_GET + '/' + encodeURIComponent(id),
      method: 'GET',
      dataType: 'json',
      success: function(data) {
        if (data.error) {
          $('#id, #nim, #nama, #email').val('');
          $('#btn_tutup').addClass('d-none');
          tampilPesan(data.error, 'danger');
          return;
        }

        $('#id').val(data.id);
        $('#nim').val(data.nim);
        $('#nama').val(data.nama);
        $('#email').val(data.email);
        $('#btn_tutup').removeClass('d-none');
        tampilPesan('Data mahasiswa ditemukan.', 'info');
      },
      error: function(xhr) {
        var res = xhr.responseJSON;
        $('#id, #nim, #nama, #email').val('');
        $('#btn_tutup').addClass('d-none');
        tampilPesan((res && res.error) ? res.error : 'Request gagal (HTTP ' + xhr.status + ').', 'danger');
      }
    });
  });

  function syncCsrf(res) {
    if (res && res.csrf_hash) {
      CSRF_HASH = res.csrf_hash;
    }
    if (res && res.csrf_name) {
      CSRF_NAME = res.csrf_name;
    }
  }

  // 2. Simpan perubahan via AJAX (tidak mengubah visibilitas tombol Tutup)
  $('#btn_simpan').on('click', function() {
    var id = $.trim($('#id').val());
    if (!id) {
      tampilPesan('Cari data mahasiswa dulu sebelum menyimpan.', 'warning');
      return;
    }

    var payload = {
      id: id,
      nim: $.trim($('#nim').val()),
      nama: $.trim($('#nama').val()),
      email: $.trim($('#email').val())
    };

    if (CSRF_ACTIVE) {
      payload[CSRF_NAME] = CSRF_HASH;
    }

    $.ajax({
      url: URL_UPDATE,
      method: 'POST',
      dataType: 'json',
      data: payload,
      success: function(res) {
        syncCsrf(res);
        tampilPesan(res.pesan, res.status ? 'success' : 'danger');
      },
      error: function(xhr) {
        var res = xhr.responseJSON;
        syncCsrf(res);
        var msg = (res && res.pesan) ? res.pesan : ('Request gagal (HTTP ' + xhr.status + ').');
        tampilPesan(msg, 'danger');
      }
    });
  });

// 3. Tutup / kosongkan bar hasil pencarian
  $('#btn_tutup').on('click', function() {
    resetFormKeAwal();
  });
});

</script>
