$(document).ready(function() {
    function loadData() {
      $.ajax({
        url: 'satuan/proses.php',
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
            tbody.append('<tr><td colspan="3" class="text-center">Tidak ada data</td></tr>');
          } else {
            $.each(datas, function(index, data) {
              tbody.append(`
                <tr>
                  <td>${index + 1}</td>
                  <td>${data.nama_satuan}</td>
                  <td class="text-center">
                    <button class="btn btn-sm btn-warning btn-edit mr-1" 
                      data-id="${data.id_satuan}" 
                      data-nama="${data.nama_satuan}">
                      <i class="fe fe-edit"></i>
                    </button>
                    <button class="btn btn-sm btn-danger btn-hapus" data-id="${data.id_satuan}">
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
          $('#dataTable-1 tbody').html('<tr><td colspan="3" class="text-center">Gagal memuat data</td></tr>');
        }
      });
    }

    loadData();

    // Submit form tambah
    $('#form-tambah').submit(function(e) {
      e.preventDefault();

      let nama_satuan = $('#nama_satuan').val().trim();

      if (!nama_satuan) {
        alert('Semua field harus diisi!');
        return;
      }

      $.ajax({
        url: 'satuan/proses.php',
        method: 'POST',
        dataType: 'json',
        data: {
          action: 'create',
          nama_satuan: nama_satuan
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
            loadData(); // reload data tanpa double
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

      $('#edit_id_satuan').val(btn.data('id'));
      $('#edit_nama_satuan').val(btn.data('nama'));
      $('#modalEdit').modal('show');
    });

    // Submit form edit
    $('#form-edit').submit(function(e) {
      e.preventDefault();

      let id_satuan = $('#edit_id_satuan').val();
      let nama_satuan = $('#edit_nama_satuan').val().trim();

      if (!nama_satuan) {
        alert('Semua field harus diisi!');
        return;
      }

      $.ajax({
        url: 'satuan/proses.php',
        method: 'POST',
        dataType: 'json',
        data: {
          action: 'update',
          id_satuan: id_satuan,
          nama_satuan: nama_satuan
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
      let id_satuan = $(this).data('id');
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
            url: 'satuan/proses.php',
            method: 'POST',
            dataType: 'json',
            data: {
              action: 'delete',
              id_satuan: id_satuan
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