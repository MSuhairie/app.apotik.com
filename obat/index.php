<main role="main" class="main-content">
  <div class="container-fluid">
    <div class="row justify-content-center">
      <div class="col-12">
        <h2 class="mb-2 page-title">Data Obat</h2>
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
                      <th>Kode Obat</th>
                      <th>Nama Obat</th>
                      <th>Satuan</th>
                      <th>Harga Jual</th>
                      <th>Persen Keuntungan</th>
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
          <h5 class="modal-title" id="modalTambahLabel">Tambah Obat</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Tutup">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <div class="form-group">
            <label>Kode Obat</label>
            <input type="text" class="form-control" id="kode_obat" placeholder="Masukkan Kode Obat..." required>
          </div>
          <div class="custom-control custom-switch" style="margin: -10px 0px 10px 0px;">
            <input type="checkbox" class="custom-control-input" id="customSwitch1">
            <label class="custom-control-label" for="customSwitch1"></label>
          </div>
          <div class="form-group">
            <label>Nama Obat</label>
            <input type="text" class="form-control" id="nama_obat" placeholder="Masukkan Nama Obat..." required>
          </div>
          <div class="form-group">
            <label for="custom-select">Satuan</label>
            <select class="custom-select" id="id_satuan" required>
              <option value="">- Pilih Satuan -</option>
              <?php 
                $query = mysqli_query($koneksi, "SELECT * FROM tb_satuan WHERE statusenabled='t'");
                while($data = mysqli_fetch_array($query)) {
              ?>
                <option value="<?= $data['id'] ?>"><?= $data['nama_satuan'] ?></option>
              <?php } ?>
            </select>
          </div>
          <div class="form-group">
            <div class="row">
              <div class="col-md-3">
                <div class="custom-control custom-checkbox">
                  <input type="checkbox" class="custom-control-input" id="cek_harga_jual" onchange="toggleInputs()">
                  <label class="custom-control-label" for="cek_harga_jual">Harga Jual</label>
                </div>
              </div>
              <div class="col-md-6">
                <div class="custom-control custom-checkbox">
                  <input type="checkbox" class="custom-control-input" id="cek_persen_keuntungan" onchange="toggleInputs()">
                  <label class="custom-control-label" for="cek_persen_keuntungan">Persen Keuntungan</label>
                </div>
              </div>
            </div>
          </div>

          <div class="form-group" id="group_harga_jual" style="display: none;">
            <label>Harga Jual</label>
            <input type="number" class="form-control" id="harga_jual" placeholder="Masukkan Harga Jual...">
          </div>

          <div class="form-group" id="group_persen_keuntungan" style="display: none;">
            <label>Persen Keuntungan</label>
            <input type="number" class="form-control" id="persen_keuntungan" placeholder="Masukkan Persen Keuntungan...">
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
          <h5 class="modal-title" id="modalEditLabel">Edit Obat</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Tutup">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <input type="hidden" id="edit_id_obat">
          <div class="form-group">
            <label>Kode Obat</label>
            <input type="text" class="form-control" id="edit_kode_obat" placeholder="Masukkan Kode Obat...">
          </div>
          <div class="custom-control custom-switch" style="margin: -10px 0px 10px 0px;">
            <input type="checkbox" class="custom-control-input" id="customSwitch2">
            <label class="custom-control-label" for="customSwitch2"></label>
          </div>
          <div class="form-group">
            <label>Nama Obat</label>
            <input type="text" class="form-control" id="edit_nama_obat" placeholder="Masukkan Nama Obat..." required>
          </div>
          <div class="form-group">
            <label for="custom-select">Satuan</label>
            <select class="custom-select" id="edit_id_satuan" required>
              <option value="">- Pilih Satuan -</option>
              <?php 
                $query = mysqli_query($koneksi, "SELECT * FROM tb_satuan WHERE statusenabled='t'");
                while($data = mysqli_fetch_array($query)) {
              ?>
                <option value="<?= $data['id'] ?>"><?= $data['nama_satuan'] ?></option>
              <?php } ?>
            </select>
          </div>
          <div class="form-group">
            <label>Harga Jual</label>
            <input type="number" class="form-control" id="edit_harga_jual" placeholder="Masukkan Harga Jual..." required>
          </div>
          <div class="form-group">
            <label>Persen Keuntungan</label>
            <input type="number" class="form-control" id="edit_persen_keuntungan" placeholder="Masukkan Persen Keuntungan..." required>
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

<script src="obat/index.js"></script>

