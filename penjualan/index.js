function toggleInputs() {
  const cekPelanggan = document.getElementById('cek_pelanggan');
  const cekTambahPelanggan = document.getElementById('cek_tambah_pelanggan');
  const groupPelanggan = document.getElementById('group_pelanggan');

  // Auto-uncheck checkbox lainnya
  if (cekPelanggan.checked) {
    cekTambahPelanggan.checked = false;
  }
  if (cekTambahPelanggan.checked) {
    cekPelanggan.checked = false;
  }

  // Tampilkan select2 jika centang pelanggan
  if (cekPelanggan.checked) {
    groupPelanggan.style.display = 'block';
  } else {
    groupPelanggan.style.display = 'none';
    $('#id_pelanggan').val(null).trigger('change'); // reset select2
  }

  // Tampilkan modal jika centang tambah pelanggan
  if (cekTambahPelanggan.checked) {
    $('#modalTambahPelanggan').modal('show');
  } else {
    $('#modalTambahPelanggan').modal('hide');
  }
}

$(document).ready(function() {
    function formatRupiah(angka) {
      return 'Rp. ' + parseInt(angka).toLocaleString('id-ID');
    }

    function formatTanggal(tanggal) {
      const date = new Date(tanggal);
      const day = String(date.getDate()).padStart(2, '0');
      const month = String(date.getMonth() + 1).padStart(2, '0'); // bulan dari 0-11
      const year = date.getFullYear();
      return `${day}-${month}-${year}`;
    }

    function formatTanggalJam(datetime) {
      if (!datetime) return '-';
      const [tanggal, waktu] = datetime.split(' ');
      const [tahun, bulan, hari] = tanggal.split('-');
      const jamMenit = waktu.slice(0, 5); // ambil jam dan menit saja
      return `${hari}-${bulan}-${tahun} ${jamMenit}`;
    }

    function formatRupiahInput(value) {
      const number_string = value.replace(/[^,\d]/g, '').toString();
      const number = parseFloat(number_string);
      if (isNaN(number)) return '';
      return 'Rp. ' + number.toLocaleString('id-ID');
    }

    // penjualan/daftar.php
    function loadData() {
      $.ajax({
        url: 'penjualan/proses.php',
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
            tbody.append('<tr><td colspan="6" class="text-center">Tidak ada data</td></tr>');
          } else {
            $.each(datas, function(index, data) {
              tbody.append(`
                <tr>
                  <td>${data.no_transaksi_penjualan}</td>
                  <td>${data.nama_pelanggan}</td>
                  <td>${formatTanggalJam(data.tanggal_transaksi)}</td>
                  <td>${formatRupiah(data.total_harga)}</td>
                  <td>${formatRupiah(data.bayar)}</td>
                  <td class="text-center">
                    <button class="btn btn-info btn-sm btn-detail mr-1 mb-1" data-id="${data.id_transaksi_penjualan}">
                      <i class="fe fe-eye"></i>
                    </button>
                    <button class="btn btn-sm btn-warning btn-edit mr-1 mb-1" 
                      data-id="${data.id_transaksi_penjualan}" 
                      data-idpelanggan="${data.id_pelanggan}"
                      data-tanggal="${data.tanggal_transaksi}"
                      data-total="${data.total_harga}">
                      <i class="fe fe-edit"></i>
                    </button>
                    <button class="btn btn-sm btn-danger btn-hapus mb-1" data-id="${data.id_transaksi_penjualan}">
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
          $('#dataTable-1 tbody').html('<tr><td colspan="6" class="text-center">Gagal memuat data</td></tr>');
        }
      });
    }

    loadData();

    // Detail
    $(document).on('click', '.btn-detail', function () {
      const id = $(this).data('id');
      $.ajax({
        url: `penjualan/proses.php?id_detail=${id}`,
        method: 'GET',
        dataType: 'json',
        success: function (response) {
          $('#nama_pelanggan').val(response.transaksi.nama_pelanggan);
          $('#detail_tanggal_transaksi').val(response.transaksi.tanggal_transaksi);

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
                <td class="text-center">${formatRupiah(item.harga_satuan)}</td>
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

    // Submit form tambah
    $('#form-tambah-pelanggan').submit(function(e) {
      e.preventDefault();

      let nama_pelanggan = $('#nama_pelanggan').val().trim();
      let notelp = $('#notelp').val().trim();
      let alamat = $('#alamat').val().trim();

      if (!nama_pelanggan || !notelp || !alamat) {
        alert('Semua field harus diisi!');
        return;
      }

      $.ajax({
        url: 'pelanggan/proses.php',
        method: 'POST',
        dataType: 'json',
        data: {
          action: 'create',
          nama_pelanggan: nama_pelanggan,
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
            // Tambahkan pelanggan baru ke select2
            const newOption = new Option(
              response.data.nama_pelanggan + ' - ' + response.data.alamat,
              response.data.id,
              true,  // option dipilih otomatis
              true
            );
            $('#id_pelanggan').append(newOption).trigger('change');

            // Tutup modal dan reset form
            $('#modalTambahPelanggan').modal('hide');
            $('#form-tambah-pelanggan')[0].reset();
          } else {
            alert('Gagal menambahkan: ' + response.error);
          }
        },
        error: function(xhr, status, error) {
          alert('Terjadi kesalahan: ' + error);
        }
      });
    });

    // Klik tombol hapus
    $('#dataTable-1 tbody').on('click', '.btn-hapus', function() {
      let id_transaksi_penjualan  = $(this).data('id');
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
            url: 'penjualan/proses.php',
            method: 'POST',
            dataType: 'json',
            data: {
              action: 'delete',
              id_transaksi_penjualan: id_transaksi_penjualan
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

    // penjualan/index.php
    var batchData = [];
    $('#id_obat').on('change', function () {
        var id_obat = $(this).val();
        if (id_obat) {
            $.ajax({
                url: 'penjualan/proses.php',
                type: 'POST',
                dataType: 'json',
                data: {
                    action: 'get_batch_obat',
                    id_obat: id_obat
                },
                success: function (data) {
                    batchData = data || [];
                    var tbody = $('#table_batch_obat tbody');
                    tbody.empty();

                    if (batchData.length > 0) {
                        $('#table_batch_obat').show();

                        let totalStok = 0;

                        batchData.forEach(function(batch, index) {
                            totalStok += parseInt(batch.stok_tersedia);

                            // Parsing kadaluarsa manual agar kompatibel
                            const parts = batch.kadaluarsa.split('-'); // Asumsikan format 'YYYY-MM-DD'
                            const kadaluarsaDate = new Date(parts[0], parts[1] - 1, parts[2]); // YYYY, MM-1, DD

                            const today = new Date();
                            today.setHours(0, 0, 0, 0); // Hanya bandingkan tanggal, bukan waktu

                            const kadaluarsaDisplay = kadaluarsaDate <= today
                                ? '<span style="color: red; font-weight: bold;">Expired</span>'
                                : formatTanggal(batch.kadaluarsa);

                            tbody.append(`
                              <tr>
                                <td style="text-align: center;">
                                  <input type="radio" name="select_batch" value="${batch.id_batch_obat}" ${index === 0 ? 'checked' : ''}>
                                </td>
                                <td style="text-align: center;">${batch.nama_supplier}</td>
                                <td style="text-align: center;">${formatRupiah(batch.harga_beli)}</td>
                                <td style="text-align: center;">${formatRupiah(batch.harga_jual)}</td>
                                <td style="text-align: center;">${formatTanggalJam(batch.tanggal_masuk)}</td>
                                <td style="text-align: center;">${kadaluarsaDisplay}</td>
                                <td style="text-align: center;">${batch.stok_tersedia}</td>
                              </tr>
                            `);
                        });

                        $('#total_stok').text(totalStok);

                        // Set data ke form dari batch pertama (default selected)
                        setSelectedBatch(batchData[0]);
                    } else {
                        $('#table_batch_obat').hide();
                        clearSelectedBatch();
                        Swal.fire({
                          position: "top-end",
                          icon: "info",
                          text: "Stok tidak tersedia.",
                          showConfirmButton: false,
                          timer: 1500
                        });
                    }
                },
                error: function () {
                    Swal.fire({
                      position: "top-end",
                      icon: "info",
                      text: "Gagal mengambil data batch obat.",
                      showConfirmButton: false,
                      timer: 1500
                    });
                    $('#table_batch_obat').hide();
                    clearSelectedBatch();
                }
            });
        } else {
            $('#table_batch_obat').hide();
            clearSelectedBatch();
        }
    });

    $(document).on('change', 'input[name="select_batch"]', function() {
        var selectedId = $(this).val();
        var selectedBatch = batchData.find(b => b.id_batch_obat == selectedId);
        if (selectedBatch) {
            setSelectedBatch(selectedBatch);
        }
    });

    $('#harga_jual').on('input', function () {
      const val = $(this).val();
      const numeric = val.replace(/[^0-9]/g, '');
      if (!numeric) {
        $(this).val('');
        return;
      }
      $(this).val(formatRupiahInput(val));
    });

    function setSelectedBatch(batch) {
        $('#id_batch_obat').val(batch.id_batch_obat);
        $('#stok').val(batch.stok_tersedia);
        $('#harga_beli_display').val(formatRupiah(batch.harga_beli));
        $('#harga_beli').val(batch.harga_beli);
        $('#kadaluarsa').val(batch.kadaluarsa);
        $('#harga_jual').val(formatRupiah(batch.harga_jual));
    }

    function clearSelectedBatch() {
        $('#id_batch_obat').val('');
        $('#stok').val('');
        $('#harga_beli_display').val('');
        $('#harga_beli').val('');
        $('#kadaluarsa').val('');
        $('#harga_jual').val('');
    }

    let daftarObat = [];
    let currentEditIndex = null; // Untuk menandai apakah sedang edit item

    $('#btn-tambah-item').on('click', function () {
        const idObat = $('#id_obat').val();
        const idBatch = $('input[name="select_batch"]:checked').val();
        const jumlah = parseInt($('#jumlah').val());
        const hargaJual = $('#harga_jual').val().replace(/[^\d]/g, ''); // hilangkan 'Rp.' dan titik
        const stok = parseInt($('#stok').val());
        const kadaluarsa = $('#kadaluarsa').val();

        // Validasi
        const today = new Date();
        const expDate = new Date(kadaluarsa);
        today.setHours(0, 0, 0, 0);
        expDate.setHours(0, 0, 0, 0);

        if (!idObat || !idBatch) {
            Swal.fire({
              position: "top-end",
              icon: "info",
              text: "Silakan lengkapi data dengan benar.",
              showConfirmButton: false,
              timer: 1500
            });
            return;
        }

        if (!jumlah) {
            Swal.fire({
              position: "top-end",
              icon: "info",
              text: "Silakan Massukan Jumlah Obat.",
              showConfirmButton: false,
              timer: 1500
            });
            return;
        }

        if (!hargaJual) {
            Swal.fire({
              position: "top-end",
              icon: "info",
              text: "Silakan Massukan Harga Jual.",
              showConfirmButton: false,
              timer: 1500
            });
            return;
        }

        if (jumlah > stok) {
            Swal.fire({
              position: "top-end",
              icon: "info",
              text: "Stok tidak cukup untuk batch ini.",
              showConfirmButton: false,
              timer: 1500
            });
            return;
        }

        // Kalau sedang edit, skip cek duplikat sendiri
        if (currentEditIndex === null) {
            const duplikat = daftarObat.some(item => item.id_obat === idObat && item.id_batch_obat === idBatch);
            if (duplikat) {
                Swal.fire({
                  position: "top-end",
                  icon: "info",
                  text: "Obat dan batch ini sudah ditambahkan. Silakan edit atau hapus dahulu.",
                  showConfirmButton: false,
                  timer: 1500
                });
                return;
            }
        } else {
            // Jika edit, cek duplikat selain index yang diedit
            const duplikat = daftarObat.some((item, idx) => idx !== currentEditIndex && item.id_obat === idObat && item.id_batch_obat === idBatch);
            if (duplikat) {
                Swal.fire({
                  position: "top-end",
                  icon: "info",
                  text: "Obat dan batch ini sudah ditambahkan pada item lain.",
                  showConfirmButton: false,
                  timer: 1500
                });
                return;
            }
        }

        if (expDate <= today) {
            Swal.fire({
              position: "top-end",
              icon: "info",
              text: "Maaf Obat ini telah Kadaluarsa!",
              showConfirmButton: false,
              timer: 1500
            });
            return;
        }

        const namaObat = $('#id_obat option:selected').text();

        if (currentEditIndex === null) {
            // Tambah baru
            daftarObat.push({
                id_obat: idObat,
                id_batch_obat: idBatch,
                nama_obat: namaObat,
                jumlah: jumlah,
                harga_jual: hargaJual
            });
        } else {
            // Update data lama
            daftarObat[currentEditIndex] = {
                id_obat: idObat,
                id_batch_obat: idBatch,
                nama_obat: namaObat,
                jumlah: jumlah,
                harga_jual: hargaJual
            };
            currentEditIndex = null;
            $('#btn-tambah-item').text('Tambah Item');
        }

        renderDaftarObat();
        resetFormObat();
    });

    function renderDaftarObat() {
        const container = $('.list-group.list-group-flush');
        container.empty();

        let totalSemua = 0;

        daftarObat.forEach((item, index) => {
          const totalItem = item.jumlah * parseInt(item.harga_jual);
          totalSemua += totalItem;

          container.append(`
              <div class="list-group-item">
                <div class="row align-items-center">
                  <div class="col-auto">
                    <span class="fe fe-24 fe-shopping-cart text-muted"></span>
                  </div>
                  <div class="col">
                    <small><strong>${item.nama_obat}</strong></small>
                    <div class="my-0 text-muted small">
                      <span class="badge badge-light text-muted">Jumlah: ${item.jumlah}</span>
                      <span class="badge badge-pill badge-light text-muted">${formatRupiah(item.harga_jual)}</span>
                      <span class="badge badge-pill badge-light text-muted">
                        Total: ${formatRupiah(item.jumlah * parseInt(item.harga_jual))}
                      </span>
                    </div>
                  </div>
                  <div class="col-auto pr-0">
                    <button type="button" class="btn btn-warning btn-sm mr-1" onclick="editItem(${index})"><i class="fe fe-edit"></i></button>
                    <button type="button" class="btn btn-danger btn-sm" onclick="hapusItem(${index})"><i class="fe fe-trash"></i></button>
                  </div>
                </div>
              </div>
          `);
        });

        $('#total-belanja').html(`Grand Total : ${formatRupiah(totalSemua)}`);
    }
    
    window.hapusItem = function(index) {
        Swal.fire({
          title: 'Hapus item ini?',
          text: "Item tidak bisa dikembalikan!",
          icon: 'warning',
          showCancelButton: true,
          confirmButtonColor: '#d33',
          cancelButtonColor: '#6c757d',
          confirmButtonText: 'Ya, hapus!'
        }).then((result) => {
          if (result.isConfirmed) {
            daftarObat.splice(index, 1);
            renderDaftarObat();
            if (currentEditIndex === index) {
                resetFormObat();
                currentEditIndex = null;
                $('#btn-tambah-item').text('Tambah Item');
            }
          }
        });
    }

    window.editItem = function(index) {
        const item = daftarObat[index];
        if (!item) return;

        currentEditIndex = index;

        // Set form dengan data item yang akan diedit
        $('#id_obat').val(item.id_obat).trigger('change');

        // Karena batch mungkin belum load, kita tunggu ajax load selesai
        // lalu pilih batch dan set form lainnya.
        // Cara termudah: simpan id batch untuk nanti dipilih setelah ajax selesai.

        // Set listener sementara untuk batch terload
        let intervalCheckBatch = setInterval(() => {
            if (batchData.length > 0) {
                const batch = batchData.find(b => b.id_batch_obat == item.id_batch_obat);
                if (batch) {
                    $('input[name="select_batch"][value="' + batch.id_batch_obat + '"]').prop('checked', true).trigger('change');
                    clearInterval(intervalCheckBatch);

                    $('#jumlah').val(item.jumlah);
                    $('#harga_jual').val(formatRupiahInput(item.harga_jual));

                    $('#btn-tambah-item').text('Update Item');
                }
            }
        }, 100);

    }

    function resetFormObat() {
        $('#id_obat').val('').trigger('change');
        $('#jumlah').val('');
        $('#harga_jual').val('');
        $('#id_batch_obat').val('');
        $('#stok').val('');
        $('#harga_beli_display').val('');
        $('#harga_beli').val('');
        $('#kadaluarsa').val('');
        $('#table_batch_obat').hide();

        currentEditIndex = null;
        $('#btn-tambah-item').text('Tambah Item');
    }

    $('#btn-bayar').on('click', function () {
      if (daftarObat.length === 0) {
        Swal.fire({
          icon: 'warning',
          title: 'Oops!',
          text: 'Silakan tambahkan minimal 1 item obat sebelum membayar.',
          showConfirmButton: false,
          timer: 2000,
          position: 'top-end'
        });
        return;
      }

      $('#modalBayar').modal('show');
    });

    $('#modalBayar').on('show.bs.modal', function () {
      // Ambil total dari tampilan utama
      const totalText = $('#total-belanja').text().replace(/[^\d]/g, '');
      const total = parseInt(totalText) || 0;

      // Set total ke dalam input modal
      $('#modal-total-belanja').text(`${formatRupiah(total)}`);
      $('#modal-bayar').val('');
      $('#modal-kembalian').text(`Rp. 0`);
    });

    // Saat user mengetik nominal bayar
    $('#modal-bayar').on('input', function () {
      const bayar = parseInt($(this).val().replace(/[^\d]/g, '')) || 0;
      const total = parseInt($('#modal-total-belanja').text().replace(/[^\d]/g, '')) || 0;
      const kembalian = bayar - total;

      $('#modal-kembalian').text(`${formatRupiah(kembalian > 0 ? kembalian : 0)}`);
    });

    $('#modal-bayar').on('input', function () {
      const val = $(this).val();
      const numeric = val.replace(/[^0-9]/g, '');
      if (!numeric) {
        $(this).val('');
        return;
      }
      $(this).val(formatRupiahInput(val));
    });

    $('#form-tambah').on('submit', function (e) {
      e.preventDefault();

      const idPelanggan = $('#id_pelanggan').val();
      const tanggalTransaksi = $('#tanggal_transaksi').val();
      const bayar = parseInt($('#modal-bayar').val().replace(/[^\d]/g, '')) || 0;

      let totalBelanja = 0;
      daftarObat.forEach(item => {
        totalBelanja += item.jumlah * parseInt(item.harga_jual);
      });

      const kembalian = bayar - totalBelanja;

      if (!idPelanggan) {
        Swal.fire({
          position: "top-end",
          icon: "info",
          text: "Pilih Pelanggan..",
          showConfirmButton: false,
          timer: 1500
        });
        return;
      }

      if (!tanggalTransaksi) {
        Swal.fire({
          position: "top-end",
          icon: "info",
          text: "Masukkan Tanggal Transaksi",
          showConfirmButton: false,
          timer: 1500
        });
        return;
      }

      if (daftarObat.length === 0) {
        Swal.fire({
          position: "top-end",
          icon: "info",
          text: "Tambahkan item minimal satu obat.",
          showConfirmButton: false,
          timer: 1500
        });
        return;
      }

      if (bayar == "") {
        Swal.fire({
          position: "top-end",
          icon: "info",
          text: "Massukkan Nominal Bayar!",
          showConfirmButton: false,
          timer: 1500
        });
        return;
      }

      if (bayar < totalBelanja) {
        Swal.fire({
          position: "top-end",
          icon: "info",
          text: "Nominal Bayar Kurang!",
          showConfirmButton: false,
          timer: 1500
        });
        return;
      }

      Swal.fire({
        title: 'Yakin ingin Simpan ?',
        html: "<h4 style='color: red; font-weight: bold'>Kembalian : " + formatRupiah(kembalian) + "</h4>",
        icon: 'success',
        showCancelButton: true,
        confirmButtonColor: '#0c9912',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, Simpan!'
      }).then((result) => {
        if (result.isConfirmed) {
          $.ajax({
            url: 'penjualan/proses.php',
            method: 'POST',
            data: {
              action: 'create',
              id_pelanggan: idPelanggan,
              tanggal_transaksi: tanggalTransaksi,
              total_harga: totalBelanja,
              bayar: bayar,
              kembalian: kembalian,
              detail: JSON.stringify(daftarObat)
            },
            dataType: 'json',
            success: function (res) {
              if (res.success) {
                Swal.fire({
                  icon: 'success',
                  title: 'Success!',
                  text: res.message,
                  showConfirmButton: false,
                  timer: 2000
                });
                location.reload(); // reset halaman
              } else {
                alert('Gagal simpan: ' + res.message);
              }
            },
            error: function () {
              alert('Terjadi kesalahan saat menyimpan.');
            }
          });
        }
      });

      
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
            <td class="text-center">${formatRupiah(item.harga_satuan)}</td>
            <td class="text-center">${formatTanggal(item.kadaluarsa)}</td>
            <td class="text-center">${formatRupiah(item.subtotal)}</td>
            <td class="text-center">
              <button type="button" class="btn btn-warning btn-sm mr-1" onclick="editItemEdit(${index})"><i class="fe fe-edit"></i></button>
              <button type="button" class="btn btn-danger btn-sm text-center" onclick="hapusItemEdit(${index})"><i class="fe fe-trash"></i></button>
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

    window.hapusItemEdit = function(index) {
      daftarObat.splice(index, 1);
      renderTable();
    }

    window.editItemEdit = function(index) {
      const item = daftarObat[index];
      currentEditIndex = index;

      $('#edit_id_obat').val(item.id_obat).trigger('change'); // pastikan select2 update
      $('#edit_jumlah').val(item.jumlah);
      $('#edit_harga_jual').val(formatRupiah(item.harga_satuan));
      $('#edit_kadaluarsa').val(item.kadaluarsa);

      // Jika kamu menyimpan stok dan harga beli, set juga ini:
      $('#edit_stok').val(item.stok || 0);
      $('#edit_harga_beli').val(item.harga_beli || 0);

      // Jika pakai radio button untuk batch, centang ulang yang sesuai:
      if (item.id_batch_obat) {
          $(`input[name="select_batch"][value="${item.id_batch_obat}"]`).prop('checked', true);
      }

      $('#btn-tambah-item-edit').text('Update Item');
    }

    // Event klik tombol Edit
    let daftarObatAwal = [];
    $('#dataTable-1 tbody').on('click', '.btn-edit', function() {
      let btn = $(this);
      const id_transaksi_penjualan = btn.data('id');
      daftarObat = [];
    
      $.ajax({
        url: 'penjualan/proses.php',
        method: 'POST',
        data: {
          action: 'get_detail_penjualan',
          id_transaksi_penjualan: id_transaksi_penjualan
        },
        dataType: 'json',
        success: function(response) {
          if (response.success) {
            const data = response.data;

            // Set form field
            $('#edit_id_pelanggan').val(data.transaksi.id_pelanggan).trigger('change');
            $('#edit_tanggal_transaksi').val(data.transaksi.tanggal_transaksi);
            $('#edit_id_supplier').val(data.transaksi.id_supplier);
            $('#edit-index').val(id_transaksi_penjualan);
    
            // Isi array obat dan simpan salinan awalnya
            daftarObat = data.items.map(item => ({
              id_obat: item.id_obat,
              id_supplier: item.id_supplier,
              nama_obat: item.nama_obat,
              jumlah: parseInt(item.jumlah),
              harga_satuan: parseFloat(item.harga_satuan),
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
          alert('Gagal mengambil data penjualan');
        }
      });
    });

    var batchData = [];
    $('#edit_id_obat').on('change', function () {
        var id_obat = $(this).val();
        if (id_obat) {
            $.ajax({
                url: 'penjualan/proses.php',
                type: 'POST',
                dataType: 'json',
                data: {
                    action: 'get_batch_obat',
                    id_obat: id_obat
                },
                success: function (data) {
                    batchData = data || [];
                    var tbody = $('#table_batch_obat tbody');
                    tbody.empty();

                    if (batchData.length > 0) {
                        $('#table_batch_obat').show();

                        let totalStok = 0;

                        batchData.forEach(function(batch, index) {
                            totalStok += parseInt(batch.stok_tersedia);

                            // Parsing kadaluarsa manual agar kompatibel
                            const parts = batch.kadaluarsa.split('-'); // Asumsikan format 'YYYY-MM-DD'
                            const kadaluarsaDate = new Date(parts[0], parts[1] - 1, parts[2]); // YYYY, MM-1, DD

                            const today = new Date();
                            today.setHours(0, 0, 0, 0); // Hanya bandingkan tanggal, bukan waktu

                            const kadaluarsaDisplay = kadaluarsaDate <= today
                                ? '<span style="color: red; font-weight: bold;">Expired</span>'
                                : formatTanggal(batch.kadaluarsa);

                            tbody.append(`
                              <tr>
                                <td style="text-align: center;">
                                  <input type="radio" name="select_batch" value="${batch.id_batch_obat}" ${index === 0 ? 'checked' : ''}>
                                </td>
                                <td style="text-align: center;">${batch.nama_supplier}</td>
                                <td style="text-align: center;">${formatRupiah(batch.harga_beli)}</td>
                                <td style="text-align: center;">${formatRupiah(batch.harga_jual)}</td>
                                <td style="text-align: center;">${formatTanggalJam(batch.tanggal_masuk)}</td>
                                <td style="text-align: center;">${kadaluarsaDisplay}</td>
                                <td style="text-align: center;">${batch.stok_tersedia}</td>
                              </tr>
                            `);
                        });

                        $('#total_stok').text(totalStok);

                        // Set data ke form dari batch pertama (default selected)
                        setSelectedBatchEdit(batchData[0]);
                    } else {
                        $('#table_batch_obat').hide();
                        clearSelectedBatchEdit();
                        Swal.fire({
                          position: "top-end",
                          icon: "info",
                          text: "Stok tidak tersedia.",
                          showConfirmButton: false,
                          timer: 1500
                        });
                    }
                },
                error: function () {
                    Swal.fire({
                      position: "top-end",
                      icon: "info",
                      text: "Gagal mengambil data batch obat.",
                      showConfirmButton: false,
                      timer: 1500
                    });
                    $('#table_batch_obat').hide();
                    clearSelectedBatchEdit();
                }
            });
        } else {
            $('#table_batch_obat').hide();
            clearSelectedBatchEdit();
        }
    });

    $(document).on('change', 'input[name="select_batch"]', function() {
        var selectedId = $(this).val();
        var selectedBatch = batchData.find(b => b.id_batch_obat == selectedId);
        if (selectedBatch) {
            setSelectedBatchEdit(selectedBatch);
        }
    });

    $('#edit_harga_jual').on('input', function () {
      const val = $(this).val();
      const numeric = val.replace(/[^0-9]/g, '');
      if (!numeric) {
        $(this).val('');
        return;
      }
      $(this).val(formatRupiahInput(val));
    });

    function setSelectedBatchEdit(batch) {
        $('#edit_id_batch_obat').val(batch.id_batch_obat);
        $('#edit_stok').val(batch.stok_tersedia);
        $('#edit_harga_beli_display').val(formatRupiah(batch.harga_beli));
        $('#edit_harga_beli').val(batch.harga_beli);
        $('#edit_kadaluarsa').val(batch.kadaluarsa);
        $('#edit_harga_jual').val(formatRupiah(batch.harga_jual));
    }

    function clearSelectedBatchEdit() {
        $('#edit_id_batch_obat').val('');
        $('#edit_stok').val('');
        $('#edit_harga_beli_display').val('');
        $('#edit_harga_beli').val('');
        $('#edit_kadaluarsa').val('');
        $('#edit_harga_jual').val('');
    }

    function resetFormObatEdit() {
        $('#edit_id_obat').val('').trigger('change');
        $('#edit_jumlah').val('');
        $('#edit_harga_jual').val('');
        $('#edit_id_batch_obat').val('');
        $('#edit_stok').val('');
        $('#edit_harga_beli_display').val('');
        $('#edit_harga_beli').val('');
        $('#edit_kadaluarsa').val('');
        $('#table_batch_obat').hide();

        currentEditIndex = null;
        $('#btn-tambah-item-edit').text('Tambah Item');
    }

    $('#btn-tambah-item-edit').on('click', function () {
        const idObat = $('#edit_id_obat').val();
        const idBatch = $('input[name="select_batch"]:checked').val();
        const jumlah = parseInt($('#edit_jumlah').val());
        const hargaJual = $('#edit_harga_jual').val().replace(/[^\d]/g, ''); // hilangkan 'Rp.' dan titik
        const stok = parseInt($('#edit_stok').val());
        const kadaluarsa = $('#edit_kadaluarsa').val();

        // Validasi
        const today = new Date();
        const expDate = new Date(kadaluarsa);
        today.setHours(0, 0, 0, 0);
        expDate.setHours(0, 0, 0, 0);

        if (!idObat || !idBatch) {
            Swal.fire({
              position: "top-end",
              icon: "info",
              text: "Silakan lengkapi data dengan benar.",
              showConfirmButton: false,
              timer: 1500
            });
            return;
        }

        if (!jumlah) {
            Swal.fire({
              position: "top-end",
              icon: "info",
              text: "Silakan Massukan Jumlah Obat.",
              showConfirmButton: false,
              timer: 1500
            });
            return;
        }

        if (!hargaJual) {
            Swal.fire({
              position: "top-end",
              icon: "info",
              text: "Silakan Massukan Harga Jual.",
              showConfirmButton: false,
              timer: 1500
            });
            return;
        }

        if (jumlah > stok) {
            Swal.fire({
              position: "top-end",
              icon: "info",
              text: "Stok tidak cukup untuk batch ini.",
              showConfirmButton: false,
              timer: 1500
            });
            return;
        }

        // Kalau sedang edit, skip cek duplikat sendiri
        if (currentEditIndex === null) {
            const duplikat = daftarObat.some(item => item.id_obat === idObat && item.id_batch_obat === idBatch);
            if (duplikat) {
                Swal.fire({
                  position: "top-end",
                  icon: "info",
                  text: "Obat dan batch ini sudah ditambahkan. Silakan edit atau hapus dahulu.",
                  showConfirmButton: false,
                  timer: 1500
                });
                return;
            }
        } else {
            // Jika edit, cek duplikat selain index yang diedit
            const duplikat = daftarObat.some((item, idx) => idx !== currentEditIndex && item.id_obat === idObat && item.id_batch_obat === idBatch);
            if (duplikat) {
                Swal.fire({
                  position: "top-end",
                  icon: "info",
                  text: "Obat dan batch ini sudah ditambahkan pada item lain.",
                  showConfirmButton: false,
                  timer: 1500
                });
                return;
            }
        }

        if (expDate <= today) {
            Swal.fire({
              position: "top-end",
              icon: "info",
              text: "Maaf Obat ini telah Kadaluarsa!",
              showConfirmButton: false,
              timer: 1500
            });
            return;
        }

        const namaObat = $('#edit_id_obat option:selected').text();

        if (currentEditIndex === null) {
            // Tambah baru
            daftarObat.push({
                id_obat: idObat,
                id_batch_obat: idBatch,
                nama_obat: namaObat,
                jumlah: jumlah,
                harga_satuan: hargaJual,
                kadaluarsa: kadaluarsa,
                subtotal: jumlah * hargaJual
            });
        } else {
            // Update data lama
            daftarObat[currentEditIndex] = {
                id_obat: idObat,
                id_batch_obat: idBatch,
                nama_obat: namaObat,
                jumlah: jumlah,
                harga_satuan: hargaJual,
                kadaluarsa: kadaluarsa,
                subtotal: jumlah * hargaJual
            };
            currentEditIndex = null;
            $('#btn-tambah-item-edit').text('Tambah Item');
        }

        renderTable();
        resetFormObatEdit();
    });

    function isDaftarObatBerubah(awal, baru) {
      // Simple check: bandingkan stringified JSON
      return JSON.stringify(awal) !== JSON.stringify(baru);
    }

    // Submit form edit
    $('#form-edit').submit(function(e) {
      e.preventDefault();

      const id_transaksi_penjualan = $('#edit-index').val();
      const id_pelanggan = $('#edit_id_pelanggan').val();
      const tanggal_transaksi = $('#edit_tanggal_transaksi').val();

      if (!id_pelanggan || !tanggal_transaksi || daftarObat.length === 0) {
        Swal.fire({
          position: "top-end",
          icon: "info",
          text: "Semua field harus diisi dan minimal 1 obat ditambahkan!",
          showConfirmButton: false,
          timer: 1500
        });
        return;
      }

      // (Optional) Ambil total harga, bayar, kembalian jika ada inputnya
      const total_harga = parseFloat($('#edit_total_harga').val()) || 0;
      const bayar = parseFloat($('#edit_bayar').val()) || 0;
      const kembalian = parseFloat($('#edit_kembalian').val()) || 0;

      // Disable tombol submit selama proses ajax
      const $btnSubmit = $(this).find('button[type=submit]');
      $btnSubmit.prop('disabled', true);

      $.ajax({
        url: 'penjualan/proses.php',
        method: 'POST',
        data: {
          action: 'update',
          id_transaksi_penjualan: id_transaksi_penjualan,
          id_pelanggan: id_pelanggan,
          tanggal_transaksi: tanggal_transaksi,
          total_harga: total_harga,
          bayar: bayar,
          kembalian_bayar: kembalian,
          items: JSON.stringify(daftarObat)
        },
        dataType: 'json',
        cache: false,
        success: function(response) {
          if (response.success) {
            Swal.fire({
              title: "Success",
              text: response.message || "Data berhasil diupdate",
              icon: "success",
              timer: 1500,
              showConfirmButton: false
            });
            $('#modalEdit').modal('hide');
            $('#table-obat tbody').empty();
            loadData();
          } else {
            Swal.fire({
              title: "Error",
              text: response.message || "Update gagal",
              icon: "error"
            });
          }
        },
        error: function(xhr, status, error) {
          Swal.fire({
            title: "Error",
            text: "Terjadi kesalahan saat update data: " + error,
            icon: "error"
          });
        },
        complete: function() {
          $btnSubmit.prop('disabled', false); // Enable tombol submit kembali
        }
      });
    });


});

