function toggleInputs() {
  const cekHargaJual = document.getElementById('cek_harga_jual').checked;
  const cekPersenKeuntungan = document.getElementById('cek_persen_keuntungan').checked;

  document.getElementById('group_harga_jual').style.display = cekHargaJual ? 'block' : 'none';
  document.getElementById('group_persen_keuntungan').style.display = cekPersenKeuntungan ? 'block' : 'none';
}

$(document).ready(function() {
    function formatRupiah(angka) {
      return 'Rp. ' + parseInt(angka).toLocaleString('id-ID');
    }
    function formatPersen(nilai) {
      return parseFloat(nilai) + '%';
    }
    
    function loadData() {
      $.ajax({
        url: 'obat/proses.php',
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
            tbody.append('<tr><td colspan="7" class="text-center">Tidak ada data</td></tr>');
          } else {
            $.each(datas, function(index, data) {
              tbody.append(`
                <tr>
                  <td>${index + 1}</td>
                  <td>${data.kode_obat}</td>
                  <td>${data.nama_obat}</td>
                  <td>${data.nama_satuan}</td>
                  <td>${formatRupiah(data.harga_jual)}</td>
                  <td>${formatPersen(data.persen_keuntungan)}</td>
                  <td class="text-center">
                    <button class="btn btn-sm btn-warning btn-edit mr-1" 
                      data-id="${data.id_obat}" 
                      data-kode="${data.kode_obat}" 
                      data-satuan="${data.id_satuan}" 
                      data-obat="${data.nama_obat}"
                      data-persen="${data.persen_keuntungan}"
                      data-harga="${data.harga_jual}">
                      <i class="fe fe-edit"></i>
                    </button>
                    <button class="btn btn-sm btn-danger btn-hapus" data-id="${data.id_obat}">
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
          $('#dataTable-1 tbody').html('<tr><td colspan="7" class="text-center">Gagal memuat data</td></tr>');
        }
      });
    }

    loadData();

    $('#customSwitch1').on('change', function () {
      if ($(this).is(':checked')) {
        $('#kode_obat').prop('readonly', true)
        .removeAttr('required');
      } else {
        $('#kode_obat').attr('placeholder', 'Masukkan Kode Obat...')
        .prop('readonly', false)
        .attr('required', true);
      }
    });

    // Modal dibuka: langsung aktifkan toggle dan ubah placeholder
    $('#modalTambah').on('show.bs.modal', function () {
      $('#customSwitch1').prop('checked', true).trigger('change');
      $('#kode_obat').val('');
    });

    // Submit form tambah
    $('#form-tambah').submit(function(e) {
      e.preventDefault();

      let kode_obat = $('#kode_obat').val().trim();
      let id_satuan = $('#id_satuan').val().trim();
      let nama_obat = $('#nama_obat').val().trim();
      let harga_jual = $('#harga_jual').val().trim();
      let persen_keuntungan = $('#persen_keuntungan').val().trim();

      if (!nama_obat || !id_satuan) {
        alert('Nama Obat dan Satuan harus diisi!');
        return;
      }

      // Validasi wajib pilih checkbox harga jual atau persen keuntungan
      let cekHargaJual = $('#cek_harga_jual').is(':checked');
      let cekPersenKeuntungan = $('#cek_persen_keuntungan').is(':checked');

      if (!cekHargaJual && !cekPersenKeuntungan) {
        alert('Silakan pilih minimal satu: Harga Jual atau Persen Keuntungan.');
        return;
      }

      // Kalau checkbox harga jual dipilih, harga_jual wajib diisi
      if (cekHargaJual && !harga_jual) {
        alert('Harga Jual harus diisi jika dipilih.');
        return;
      }

      // Kalau checkbox persen keuntungan dipilih, persen_keuntungan wajib diisi
      if (cekPersenKeuntungan && !persen_keuntungan) {
        alert('Persen Keuntungan harus diisi jika dipilih.');
        return;
      }

      $.ajax({
        url: 'obat/proses.php',
        method: 'POST',
        dataType: 'json',
        data: {
          action: 'create',
          kode_obat: kode_obat,
          nama_obat: nama_obat,
          id_satuan: id_satuan,
          harga_jual: harga_jual,
          persen_keuntungan: persen_keuntungan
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

      $('#edit_id_obat').val(btn.data('id'));
      $('#edit_kode_obat').val(btn.data('kode'));
      $('#edit_id_satuan').val(btn.data('satuan'));
      $('#edit_nama_obat').val(btn.data('obat'));
      $('#edit_harga_jual').val(btn.data('harga'));
      $('#edit_persen_keuntungan').val(btn.data('persen'));
      $('#modalEdit').modal('show');
    });

    $('#customSwitch2').on('change', function () {
      if ($(this).is(':checked')) {
        $('#edit_kode_obat').prop('readonly', true)
        .removeAttr('required');
      } else {
        $('#edit_kode_obat').prop('readonly', false)
        .attr('required', true);
      }
    });

    // Modal dibuka: langsung aktifkan toggle
    $('#modalEdit').on('show.bs.modal', function () {
      $('#customSwitch2').prop('checked', true).trigger('change');
      $('#edit_kode_obat').val();
    });

    // Submit form edit
    $('#form-edit').submit(function(e) {
      e.preventDefault();

      let id_obat = $('#edit_id_obat').val();
      let kode_obat = $('#edit_kode_obat').val().trim();
      let id_satuan = $('#edit_id_satuan').val().trim();
      let nama_obat = $('#edit_nama_obat').val().trim();
      let harga_jual = $('#edit_harga_jual').val().trim();
      let persen_keuntungan = $('#edit_persen_keuntungan').val().trim();

      if (!kode_obat || !nama_obat || !harga_jual) {
        alert('Semua field harus diisi!');
        return;
      }

      $.ajax({
        url: 'obat/proses.php',
        method: 'POST',
        dataType: 'json',
        data: {
          action: 'update',
          id_obat: id_obat,
          kode_obat: kode_obat,
          id_satuan: id_satuan,
          nama_obat: nama_obat,
          harga_jual: harga_jual,
          persen_keuntungan: persen_keuntungan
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
      let id_obat = $(this).data('id');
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
            url: 'obat/proses.php',
            method: 'POST',
            dataType: 'json',
            data: {
              action: 'delete',
              id_obat: id_obat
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