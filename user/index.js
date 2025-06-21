$(document).ready(function() {
    function loadData() {
      $.ajax({
        url: 'user/proses.php',
        method: 'GET',
        dataType: 'json',
        success: function(users) {
          let table = $('#dataTable-1');

          // Destroy DataTable jika sudah terinisialisasi
          if (users.length > 0 && $.fn.DataTable.isDataTable('#dataTable-1')) {
            table.DataTable().clear().destroy();
          }

          let tbody = table.find('tbody');
          tbody.empty();

          if (users.length === 0) {
            tbody.append('<tr><td colspan="5" class="text-center">Tidak ada data user</td></tr>');
          } else {
            $.each(users, function(index, user) {
              tbody.append(`
                <tr>
                  <td>${index + 1}</td>
                  <td>${user.nama_lengkap}</td>
                  <td>${user.username}</td>
                  <td>${user.nama_role}</td>
                  <td class="text-center">
                    <a href="?page=user/detail&id_user=${user.id_user}" class="btn btn-sm btn-info btn-detail mr-1"><i class="fe fe-eye"></i></a>
                    <button class="btn btn-sm btn-warning btn-edit mr-1" 
                      data-id="${user.id_user}" 
                      data-nama="${user.nama_lengkap}" 
                      data-role="${user.id_role}" 
                      data-username="${user.username}" 
                      data-password="${user.password}">
                      <i class="fe fe-edit"></i>
                    </button>
                    <button class="btn btn-sm btn-danger btn-hapus" data-id="${user.id_user}">
                      <i class="fe fe-trash"></i>
                    </button>
                  </td>
                </tr>
              `);
            });
          }

          // Inisialisasi DataTable ulang
          if (users.length > 0) {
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
    $('#form-tambah-user').submit(function(e) {
      e.preventDefault();

      let nama_lengkap = $('#nama_lengkap').val().trim();
      let id_role = $('#id_role').val().trim();
      let username = $('#username').val().trim();
      let password = $('#password').val().trim();

      if (!nama_lengkap || !username || !password) {
        alert('Semua field harus diisi!');
        return;
      }

      $.ajax({
        url: 'user/proses.php',
        method: 'POST',
        dataType: 'json',
        data: {
          action: 'create_user',
          nama_lengkap: nama_lengkap,
          id_role: id_role,
          username: username,
          password: password
        },
        success: function(response) {
          if (response.success) {
            Swal.fire({
                title: "Success",
                text: response.message,
                icon: "success",
                timer: 1500
            });
            $('#modalTambahUser').modal('hide');
            $('#form-tambah-user')[0].reset();
            loadData(); // reload data tanpa double
          } else {
            alert('Gagal menambahkan user: ' + response.error);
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

      $('#edit_id_user').val(btn.data('id'));
      $('#edit_nama_lengkap').val(btn.data('nama'));
      $('#edit_id_role').val(btn.data('role'));
      $('#edit_username').val(btn.data('username'));
      $('#edit_password').val(''); // kosongkan password (isi hanya kalau mau ganti)
      $('#modalEditUser').modal('show');
    });

    // Submit form edit
    $('#form-edit-user').submit(function(e) {
      e.preventDefault();

      let id_user = $('#edit_id_user').val();
      let nama_lengkap = $('#edit_nama_lengkap').val().trim();
      let id_role = $('#edit_id_role').val().trim();
      let username = $('#edit_username').val().trim();
      let password = $('#edit_password').val().trim();

      if (!nama_lengkap || !username) {
        alert('Nama lengkap dan username harus diisi!');
        return;
      }

      $.ajax({
        url: 'user/proses.php',
        method: 'POST',
        dataType: 'json',
        data: {
          action: 'update_user',
          id_user: id_user,
          nama_lengkap: nama_lengkap,
          id_role: id_role,
          username: username,
          password: password
        },
        success: function(response) {
          if (response.success) {
            Swal.fire({
                title: "Success",
                text: response.message,
                icon: "success",
                timer: 1500
            });
            $('#modalEditUser').modal('hide');
            loadData();
          } else {
            alert('Gagal update user: ' + response.error);
          }
        },
        error: function(xhr, status, error) {
          alert('Terjadi kesalahan: ' + error);
        }
      });
    });

    // Klik tombol hapus
    $('#dataTable-1 tbody').on('click', '.btn-hapus', function() {
      let id_user = $(this).data('id');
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
            url: 'user/proses.php',
            method: 'POST',
            dataType: 'json',
            data: {
              action: 'delete_user',
              id_user: id_user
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