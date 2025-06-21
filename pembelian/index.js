$(document).ready(function() {
    function formatRupiah(angka) {
      return 'Rp. ' + parseInt(angka).toLocaleString('id-ID');
    }
    function formatTanggalJam(datetime) {
      if (!datetime) return '-';
      const [tanggal, waktu] = datetime.split(' ');
      const [tahun, bulan, hari] = tanggal.split('-');
      return `${hari}-${bulan}-${tahun} ${waktu}`;
    }
    function formatTanggal(tanggal) {
      const date = new Date(tanggal);
      const day = String(date.getDate()).padStart(2, '0');
      const month = String(date.getMonth() + 1).padStart(2, '0'); // bulan dari 0-11
      const year = date.getFullYear();
      return `${day}-${month}-${year}`;
    }
    function loadData() {
      $.ajax({
        url: 'pembelian/proses.php',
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
                  <td>${data.no_transaksi_pembelian}</td>
                  <td>${data.nama_supplier}</td>
                  <td>${formatTanggalJam(data.tanggal_pembelian)}</td>
                  <td>${formatRupiah(data.total_harga)}</td>
                  <td class="text-center">
                    <button class="btn btn-info btn-sm btn-detail mr-1 mb-1" data-id="${data.id_transaksi_pembelian}">
                      <i class="fe fe-eye"></i>
                    </button>
                    <button class="btn btn-sm btn-warning btn-edit mr-1 mb-1" 
                      data-id="${data.id_transaksi_pembelian}" 
                      data-idsupplier="${data.id_supplier}"
                      data-tanggal="${data.tanggal_pembelian}"
                      data-total="${data.total_harga}">
                      <i class="fe fe-edit"></i>
                    </button>
                    <button class="btn btn-sm btn-danger btn-hapus mb-1" data-id="${data.id_transaksi_pembelian}">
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

    let daftarObat = [];
    // Tombol Tambah Item ke Tabel
    function tambahItem(prefix) {
      let id_obat = $(`#${prefix}id_obat`).val();
      let nama_obat = $(`#${prefix}id_obat option:selected`).text();
      let jumlah = parseInt($(`#${prefix}jumlah`).val());
      let harga_beli = parseFloat($(`#${prefix}harga_beli`).val());
      let kadaluarsa = $(`#${prefix}kadaluarsa`).val();

      if (!id_obat || !jumlah || !harga_beli || !kadaluarsa) {
        Swal.fire({
          position: "top-end",
          icon: "info",
          text: "Semua field wajib diisi!",
          showConfirmButton: false,
          timer: 1500
        });
        return;
      }

      let subtotal = jumlah * harga_beli;

      daftarObat.push({
        id_obat,
        nama_obat,
        jumlah,
        harga_beli,
        kadaluarsa,
        subtotal
      });

      renderTable();

      // reset form input
      $(`#${prefix}id_obat`).val('').trigger('change');
      $(`#${prefix}jumlah`).val('');
      $(`#${prefix}harga_beli`).val('');
      $(`#${prefix}kadaluarsa`).val('');
    }

    $('#btn-tambah-item').click(function () {
      tambahItem('');  // kalau elemen id tanpa prefix seperti 'id_obat', 'jumlah'
    });

    $('#btn-tambah-item-edit').click(function () {
      tambahItem('edit_');  // untuk elemen id seperti 'edit_id_obat', 'edit_jumlah'
    });

    // Render ulang tabel dari array daftarObat
    function renderTable() {
      let tbody = $('#table-obat tbody');
      let totalHarga = 0;
      tbody.empty();
      daftarObat.forEach((item, index) => {
        totalHarga += parseFloat(item.subtotal);
        tbody.append(`
          <tr>
            <td>${item.nama_obat}</td>
            <td class="text-center">${item.jumlah}</td>
            <td class="text-center">${formatRupiah(item.harga_beli)}</td>
            <td class="text-center">${formatTanggal(item.kadaluarsa)}</td>
            <td class="text-center">${formatRupiah(item.subtotal)}</td>
            <td class="text-center">
              <button type="button" class="btn btn-warning btn-sm mr-1" onclick="editItem(${index})"><i class="fe fe-edit"></i></button>
              <button type="button" class="btn btn-danger btn-sm text-center" onclick="hapusItem(${index})"><i class="fe fe-trash"></i></button>
            </td>
          </tr>
        `);
      });

      tbody.append(`
        <tr>
          <td colspan="4" class="text-right font-weight-bold">Total Harga</td>
          <td class="text-center font-weight-bold">${formatRupiah(totalHarga)}</td>
          <td colspan="1"></td>
        </tr>
      `);
    }

    // Hapus item dari array
    window.hapusItem = function (index) {
      daftarObat.splice(index, 1);
      renderTable();
    }

    window.editItem = function(index) {
      const item = daftarObat[index];

      // Isi ulang form input
      $('#id_obat').val(item.id_obat).trigger('change');
      $('#jumlah').val(item.jumlah);
      $('#harga_beli').val(item.harga_beli);
      $('#kadaluarsa').val(item.kadaluarsa);

      $('#edit_id_obat').val(item.id_obat).trigger('change');
      $('#edit_jumlah').val(item.jumlah);
      $('#edit_harga_beli').val(item.harga_beli);
      $('#edit_kadaluarsa').val(item.kadaluarsa);

      // Hapus item lama dari array
      daftarObat.splice(index, 1);
      renderTable();
    }

    // Submit form tambah
    $('#form-tambah').submit(function(e) {
      e.preventDefault();

      let id_supplier = $('#id_supplier').val();
      let tanggal_pembelian = $('#tanggal_pembelian').val();
      let total_harga = daftarObat.reduce((sum, item) => sum + item.subtotal, 0);

      console.log({ id_supplier, tanggal_pembelian, daftarObat });

      if (!id_supplier || !tanggal_pembelian || daftarObat.length === 0) {
        Swal.fire({
          position: "top-end",
          icon: "info",
          text: "Semua field harus diisi dan minimal 1 obat ditambahkan!",
          showConfirmButton: false,
          timer: 1500
        });
        return;
      }

      $.ajax({
        url: 'pembelian/proses.php',
        method: 'POST',
        dataType: 'json',
        data: {
          action: 'create',
          id_supplier,
          tanggal_pembelian,
          total_harga,
          daftarObat: JSON.stringify(daftarObat)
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
            $('#table-obat tbody').empty();
            daftarObat = [];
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

    // Event klik tombol Edit
    let daftarObatAwal = [];
    $('#dataTable-1 tbody').on('click', '.btn-edit', function() {
      let btn = $(this);
      const id_transaksi_pembelian = btn.data('id');
      daftarObat = [];
    
      $.ajax({
        url: 'pembelian/proses.php',
        method: 'POST',
        data: {
          action: 'get_detail_pembelian',
          id_transaksi_pembelian: id_transaksi_pembelian
        },
        dataType: 'json',
        success: function(response) {
          if (response.success) {
            const data = response.data;

            // Set form field
            $('#edit_id_supplier').val(data.transaksi.id_supplier).trigger('change');
            $('#edit_tanggal_pembelian').val(data.transaksi.tanggal_pembelian);
            $('#edit-index').val(id_transaksi_pembelian);
    
            // Isi array obat dan simpan salinan awalnya
            daftarObat = data.items.map(item => ({
              id_obat: item.id_obat,
              nama_obat: item.nama_obat,
              jumlah: parseInt(item.jumlah),
              harga_beli: parseFloat(item.harga_beli),
              kadaluarsa: item.kadaluarsa,
              subtotal: parseFloat(item.subtotal)
            }));
    
            // Salin ke daftarObatAwal (deep copy)
            daftarObatAwal = JSON.parse(JSON.stringify(daftarObat));
    
            renderTable(); // tampilkan data di tabel modal edit
            $('#modalEdit').modal('show');
          } else {
            alert('Data tidak ditemukan');
          }
        },
        error: function() {
          alert('Gagal mengambil data pembelian');
        }
      });
    });

    function isDaftarObatBerubah(awal, baru) {
      // Simple check: bandingkan stringified JSON
      return JSON.stringify(awal) !== JSON.stringify(baru);
    }

    // Submit form edit
    $('#form-edit').submit(function(e) {
      e.preventDefault();

      const id_transaksi_pembelian = $('#edit-index').val();
      const id_supplier = $('#edit_id_supplier').val();
      const tanggal_pembelian = $('#edit_tanggal_pembelian').val();
      const total_harga = daftarObat.reduce((sum, item) => sum + item.subtotal, 0);

      if (!id_supplier || !tanggal_pembelian || daftarObat.length === 0) {
        Swal.fire({
          position: "top-end",
          icon: "info",
          text: "Semua field harus diisi dan minimal 1 obat ditambahkan!",
          showConfirmButton: false,
          timer: 1500
        });
        return;
      }
      
      // Cek perubahan daftar obat
      const ubah_item = isDaftarObatBerubah(daftarObatAwal, daftarObat) ? 1 : 0;

      $.ajax({
        url: 'pembelian/proses.php',
        method: 'POST',
        data: {
          action: 'update',
          id_transaksi_pembelian: id_transaksi_pembelian,
          id_supplier: id_supplier,
          tanggal_pembelian: tanggal_pembelian,
          total_harga: total_harga,
          daftarObat: JSON.stringify(daftarObat),
          ubah_item: ubah_item
        },
        dataType: 'json',
        success: function(response) {
          if (response.success) {
            Swal.fire({
                title: "Success",
                text: response.message,
                icon: "success",
                timer: 1500
            });
            $('#modalEdit').modal('hide');
            $('#table-obat tbody').empty();
            loadData();
          } else {
            alert('Update gagal: ' + response.error);
          }
        },
        error: function() {
          alert('Terjadi kesalahan saat update data');
        }
      });
    });

    // Untuk mengosongkan daftarObat saat tombol Batal diklik di halaman edit
    $('#modalEdit').on('hidden.bs.modal', function () {
      daftarObat = [];
      $('#table-obat tbody').empty();
    });

    // Klik tombol hapus
    $('#dataTable-1 tbody').on('click', '.btn-hapus', function() {
      let id_transaksi_pembelian  = $(this).data('id');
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
            url: 'pembelian/proses.php',
            method: 'POST',
            dataType: 'json',
            data: {
              action: 'delete',
              id_transaksi_pembelian: id_transaksi_pembelian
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

    // Detail
    $(document).on('click', '.btn-detail', function () {
      const id = $(this).data('id');
      $.ajax({
        url: `pembelian/proses.php?id_detail=${id}`,
        method: 'GET',
        dataType: 'json',
        success: function (response) {
          $('#nama_supplier').val(response.transaksi.nama_supplier);
          $('#detail_tanggal_pembelian').val(response.transaksi.tanggal_pembelian);

          // Tampilkan detail obat di tabel
          let tbody = $('#detailTable tbody');
          tbody.empty();
          let total = 0;

          response.items.forEach((item, i) => {
            total += parseFloat(item.subtotal);
            tbody.append(`
              <tr>
                <td class="text-center">${i + 1}</td>
                <td>${item.nama_obat}</td>
                <td class="text-center">${item.jumlah}</td>
                <td class="text-center">${formatRupiah(item.harga_beli)}</td>
                <td class="text-center">${formatTanggal(item.kadaluarsa)}</td>
                <td class="text-center">${formatRupiah(item.subtotal)}</td>
              </tr>
            `);
          });

          tbody.append(`
            <tr>
              <td colspan="5" class="text-right font-weight-bold">Total</td>
              <td class="text-center font-weight-bold">${formatRupiah(total)}</td>
            </tr>
          `);

          // Tampilkan modal setelah isi data
          $('#modalDetailObat').modal('show');
        }
      });
    });

});