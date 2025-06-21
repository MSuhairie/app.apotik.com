<main role="main" class="main-content">
  <div class="container-fluid">
    <div class="row justify-content-center">
      <div class="col-12">
        <h2 class="mb-2 page-title">Data User</h2>
        <div class="text-right">
          <button class="btn btn-success" data-toggle="modal" data-target="#modalTambahUser">
            <i class="fe fe-plus"></i> Tambah Data
          </button>
        </div>

        <div class="row my-2">
          <div class="col-md-12">
            <div class="card shadow">
              <div class="card-body">
                <table class="table datatables" id="dataTable-1">
                  <thead>
                    <tr>
                      <th>No</th>
                      <th>Nama Lengkap</th>
                      <th>Username</th>
                      <th>Role</th>
                      <th class="text-center">Action</th>
                    </tr>
                  </thead>
                  <tbody>
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</main>

<!-- Modal Tambah User -->
<div class="modal fade" id="modalTambahUser" tabindex="-1" role="dialog" aria-labelledby="modalTambahUserLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <form id="form-tambah-user">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="modalTambahUserLabel">Tambah User</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Tutup">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <div class="form-group">
            <label>Nama Lengkap</label>
            <input type="text" class="form-control" id="nama_lengkap" placeholder="Masukkan Nama Lengkap..." required>
          </div>
          <div class="form-group">
            <label>Username</label>
            <input type="text" class="form-control" id="username" placeholder="Masukkan Username..." required>
          </div>
          <div class="form-group">
            <label>Password</label>
            <input type="text" class="form-control" id="password" placeholder="Masukkan Password..." required>
          </div>
          <div class="form-group">
            <label for="custom-select">Role</label>
            <select class="custom-select" id="id_role" required>
              <option value="">- Pilih Role -</option>
              <?php 
                $query = mysqli_query($koneksi, "SELECT * FROM tb_role WHERE statusenabled='t'");
                while($data = mysqli_fetch_array($query)) {
              ?>
                <option value="<?= $data['id'] ?>"><?= $data['nama_role'] ?></option>
              <?php } ?>
            </select>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-primary">Simpan</button>
        </div>
      </div>
    </form>
  </div>
</div>

<!-- Modal Edit User -->
<div class="modal fade" id="modalEditUser" tabindex="-1" role="dialog" aria-labelledby="modalEditUserLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <form id="form-edit-user">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="modalEditUserLabel">Edit User</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Tutup">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <input type="hidden" id="edit_id_user">
          <div class="form-group">
            <label>Nama Lengkap</label>
            <input type="text" class="form-control" id="edit_nama_lengkap" placeholder="Masukkan Nama Lengkap..." required>
          </div>
          <div class="form-group">
            <label>Username</label>
            <input type="text" class="form-control" id="edit_username" placeholder="Masukkan Username..." required>
          </div>
          <div class="form-group">
            <label>Password (isi jika ingin ganti)</label>
            <input type="text" class="form-control" id="edit_password" placeholder="Masukkan Password (isi jika ingin ganti)...">
          </div>
          <div class="form-group">
            <label for="custom-select">Roles</label>
            <select class="custom-select" id="edit_id_role" required>
              <option value="">- Pilih Role -</option>
              <?php 
                $query = mysqli_query($koneksi, "SELECT * FROM tb_role WHERE statusenabled='t'");
                while($data = mysqli_fetch_array($query)) {
              ?>
                <option value="<?= $data['id'] ?>"><?= $data['nama_role'] ?></option>
              <?php } ?>
            </select>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-primary">Update</button>
        </div>
      </div>
    </form>
  </div>
</div>

<script src="user/index.js"></script>

