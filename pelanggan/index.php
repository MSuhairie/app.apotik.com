<main role="main" class="main-content">
  <div class="container-fluid">
    <div class="row justify-content-center">
      <div class="col-12">
        <h2 class="mb-2 page-title">Data Pelanggan</h2>
        <div class="text-right">
          <button class="btn btn-success" data-toggle="modal" data-target="#modalTambah">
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
                      <th>Nama Pelanggan</th>
                      <th>Notelp</th>
                      <th>Alamat</th>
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

<!-- Modal Tambah -->
<div class="modal fade" id="modalTambah" tabindex="-1" role="dialog" aria-labelledby="modalTambahLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <form id="form-tambah">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="modalTambahLabel">Tambah Pelanggan</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Tutup">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <div class="form-group">
            <label>Nama Pelanggan</label>
            <input type="text" class="form-control" id="nama_pelanggan" placeholder="Masukkan Nama Pelanggan..." required>
          </div>
          <div class="form-group">
            <label>No Telp</label>
            <input type="number" class="form-control" id="notelp" placeholder="Masukkan No Telp..." required>
          </div>
          <div class="form-group">
            <label>Alamat</label>
            <input type="text" class="form-control" id="alamat" placeholder="Masukkan Alamat..." required>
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

<!-- Modal Edit -->
<div class="modal fade" id="modalEdit" tabindex="-1" role="dialog" aria-labelledby="modalEditLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <form id="form-edit">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="modalEditLabel">Edit Pelanggan</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Tutup">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <input type="hidden" id="edit_id_pelanggan">
          <div class="form-group">
            <label>Nama Pelanggan</label>
            <input type="text" class="form-control" id="edit_nama_pelanggan" placeholder="Masukkan Nama Pelanggan..." required>
          </div>
          <div class="form-group">
            <label>No Telp</label>
            <input type="number" class="form-control" id="edit_notelp" placeholder="Masukkan No Telp..." required>
          </div>
          <div class="form-group">
            <label>Alamat</label>
            <input type="text" class="form-control" id="edit_alamat" placeholder="Masukkan Alamat..." required>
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

<script src="pelanggan/index.js"></script>

