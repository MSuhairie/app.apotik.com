$(document).ready(function() {
    function loadData() {
      $.ajax({
        url: 'supplier/proses.php',
        method: 'GET',
        dataType: 'json',
        success: function(datas) {
          let table = $('#dataTable-1');
          
          // Destroy DataTable jika sudah terinisialisasi
          if (datas.length > 0 && $.fn.DataTable.isDataTable('#dataTable-1')) {
            table.DataTable().clear().destroy();
          }

          let tbody = table.find('tbody');
          tbody.empty();

          if (datas.length === 0) {
            tbody.append('<tr><td colspan="5" class="text-center">Tidak ada data</td></tr>');
          } else {
            $.each(datas, function(index, data) {
              tbody.append(`
                <tr>
                  <td>${index + 1}</td>
                  <td>${data.nama_supplier}</td>
                  <td>${data.notelp}</td>
                  <td>${data.alamat}</td>
                  <td class="text-center">
                    <button class="btn btn-sm btn-warning btn-edit mr-1" 
                      data-id="${data.id_supplier}" 
                      data-nama="${data.nama_supplier}" 
                      data-notelp="${data.notelp}" 
                      data-alamat="${data.alamat}">
                      <i class="fe fe-edit"></i>
                    </button>
                    <button class="btn btn-sm btn-danger btn-hapus" data-id="${data.id_supplier}">
                      <i class="fe fe-trash"></i>
                    </button>
                  </td>
                </tr>
              `);
            });
          }

          // Inisialisasi DataTable ulang
          if (datas.length > 0) {
            table.DataTable({
              autoWidth: true,
              lengthMenu: [
                [10, 50, 100, -1],
                [10, 50, 100, "All"]
              ]
            });
          }
        },
        error: function(xhr, status, error) {
          console.error('Error fetching data:', error);
          $('#dataTable-1 tbody').html('<tr><td colspan="5" class="text-center">Gagal memuat data</td></tr>');
        }
      });
    }

    loadData();

    // Submit form tambah
    $('#form-tambah').submit(function(e) {
      e.preventDefault();

      let nama_supplier = $('#nama_supplier').val().trim();
      let alamat = $('#alamat').val().trim();
      let notelp = $('#notelp').val().trim();

      if (!nama_supplier || !notelp || !alamat) {
        alert('Semua field harus diisi!');
        return;
      }

      $.ajax({
        url: 'supplier/proses.php',
        method: 'POST',
        dataType: 'json',
        data: {
          action: 'create',
          nama_supplier: nama_supplier,
          notelp: notelp,
          alamat: alamat
        },
        success: function(response) {
          if (response.success) {
            Swal.fire({
                title: "Success",
                text: response.message,
                icon: "success",
                timer: 1500
            });
            $('#modalTambah').modal('hide');
            $('#form-tambah')[0].reset();
            loadData();
          } else {
            alert('Gagal menambahkan: ' + response.error);
          }
        },
        error: function(xhr, status, error) {
          alert('Terjadi kesalahan: ' + error);
        }
      });
    });

    // Event klik tombol Edit (dengan event delegation)
    $('#dataTable-1 tbody').on('click', '.btn-edit', function() {
      let btn = $(this);

      $('#edit_id_supplier').val(btn.data('id'));
      $('#edit_nama_supplier').val(btn.data('nama'));
      $('#edit_alamat').val(btn.data('alamat'));
      $('#edit_notelp').val(btn.data('notelp'));
      $('#modalEdit').modal('show');
    });

    // Submit form edit
    $('#form-edit').submit(function(e) {
      e.preventDefault();

      let id_supplier = $('#edit_id_supplier').val();
      let nama_supplier = $('#edit_nama_supplier').val().trim();
      let alamat = $('#edit_alamat').val().trim();
      let notelp = $('#edit_notelp').val().trim();

      if (!nama_supplier || !notelp || !alamat) {
        alert('Semua field harus diisi!');
        return;
      }

      $.ajax({
        url: 'supplier/proses.php',
        method: 'POST',
        dataType: 'json',
        data: {
          action: 'update',
          id_supplier: id_supplier,
          nama_supplier: nama_supplier,
          alamat: alamat,
          notelp: notelp
        },
        success: function(response) {
          if (response.success) {
            Swal.fire({
                title: "Success",
                text: response.message,
                icon: "success",
                timer: 1500
            });
            $('#modalEdit').modal('hide');
            loadData();
          } else {
            alert('Gagal update: ' + response.error);
          }
        },
        error: function(xhr, status, error) {
          alert('Terjadi kesalahan: ' + error);
        }
      });
    });

    // Klik tombol hapus
    $('#dataTable-1 tbody').on('click', '.btn-hapus', function() {
      let id_supplier = $(this).data('id');
      Swal.fire({
        title: 'Yakin ingin menghapus?',
        text: "Data tidak bisa dikembalikan!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, hapus!'
      }).then((result) => {
        if (result.isConfirmed) {
          $.ajax({
            url: 'supplier/proses.php',
            method: 'POST',
            dataType: 'json',
            data: {
              action: 'delete',
              id_supplier: id_supplier
            },
            success: function(response) {
              if (response.success) {
                Swal.fire({
                  icon: 'success',
                  title: 'Terhapus!',
                  text: response.message,
                  showConfirmButton: false,
                  timer: 1500
                });
                loadData();
              } else {
                Swal.fire('Gagal', response.error, 'error');
              }
            },
            error: function(xhr, status, error) {
              Swal.fire('Error', error, 'error');
            }
          });
        }
      });
    });
});