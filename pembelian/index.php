<main role="main" class="main-content">
  <div class="container-fluid">
    <div class="row justify-content-center">
      <div class="col-12">
        <h2 class="mb-2 page-title">Daftar Pembelian Obat</h2>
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
                      <th>No Transaksi</th>
                      <th>Nama Supplier</th>
                      <th>Tanggal Pembelian</th>
                      <th>Total Harga</th>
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
  <div class="modal-dialog modal-xl" role="document">
    <form id="form-tambah">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="modalTambahLabel">Tambah Pembelian Obat</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Tutup">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <div class="row">
            <div class="col-md-6">
              <div class="form-group">
                <label for="simple-select2">Nama Supplier</label>
                <select class="form-control select2" id="id_supplier" required>
                  <option value=""></option>
                  <?php 
                    $query = mysqli_query($koneksi, "SELECT * FROM tb_supplier WHERE statusenabled='t'");
                    while($data = mysqli_fetch_array($query)) {
                  ?>
                    <option value="<?= $data['id'] ?>"><?= $data['nama_supplier'] ?> - <?= $data['alamat'] ?></option>
                  <?php } ?>
                </select>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group">
                <label>Tanggal Pembelian</label>
                <input type="datetime-local" class="form-control" id="tanggal_pembelian" value="<?= date('Y-m-d H:i') ?>">
              </div>
            </div>
          </div>
          <div class="row">
            <div class="col-md-6">
              <div class="form-group">
                <label for="simple-select2">Nama Obat</label>
                <select class="form-control select2" id="id_obat">
                  <option value=""></option>
                  <?php 
                    $query = mysqli_query($koneksi, "SELECT *, tob.id as id_obat FROM tb_obat tob JOIN tb_satuan ts ON tob.id_satuan = ts.id WHERE tob.statusenabled='t'");
                    while($data = mysqli_fetch_array($query)) {
                  ?>
                    <option value="<?= $data['id_obat'] ?>"><?= $data['nama_obat'] ?></option>
                  <?php } ?>
                </select>
              </div>
            </div>
            <div class="col-md-2">
              <div class="form-group">
                <label>Jumlah</label>
                <input type="number" class="form-control" id="jumlah">
              </div>
            </div>
            <div class="col-md-2">
              <div class="form-group">
                <label>Harga Beli</label>
                <input type="number" class="form-control" id="harga_beli">
              </div>
            </div>
            <div class="col-md-2">
              <div class="form-group">
                <label>Kadaluarsa</label>
                <input type="date" class="form-control" id="kadaluarsa">
              </div>
            </div>
            <div class="col-md-12 text-right">
              <button type="button" class="btn btn-success btn-sm" id="btn-tambah-item" style="margin: -5px 0px 5px 0px;"><i class="fe fe-plus"></i> Tambah</button>
            </div>
          </div>
          <div class="row justify-content-center">
            <div class="col-12">
              <div class="row my-2">
                <div class="col-md-12">
                  <div class="card shadow">
                    <div class="card-body">
                      <table class="table datatables" id="table-obat">
                        <thead>
                          <tr>
                            <th>Nama Obat</th>
                            <th class="text-center">Jumlah</th>
                            <th class="text-center">Harga Beli</th>
                            <th class="text-center">Kadaluarsa</th>
                            <th class="text-center">Total</th>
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
  <div class="modal-dialog modal-xl" role="document">
    <form id="form-edit">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="modalEditLabel">Edit Pembelian Obat</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Tutup">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <input type="hidden" id="edit-index">
          <div class="row">
            <div class="col-md-6">
              <div class="form-group">
                <label for="edit_id_supplier">Nama Supplier</label>
                <select class="form-control select2" id="edit_id_supplier">
                  <?php 
                    $query = mysqli_query($koneksi, "SELECT * FROM tb_supplier WHERE statusenabled='t'");
                    while($data = mysqli_fetch_array($query)) {
                  ?>
                    <option value="<?= $data['id'] ?>"><?= $data['nama_supplier'] ?> - <?= $data['alamat'] ?></option>
                  <?php } ?>
                </select>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group">
                <label>Tanggal Pembelian</label>
                <input type="datetime-local" class="form-control" id="edit_tanggal_pembelian">
              </div>
            </div>
          </div>
          <div class="row">
            <div class="col-md-6">
              <div class="form-group">
                <label for="edit_id_obat">Nama Obat</label>
                <select class="form-control select2" id="edit_id_obat">
                  <option value=""></option>
                  <?php 
                    $query = mysqli_query($koneksi, "SELECT *, tob.id as id_obat FROM tb_obat tob JOIN tb_satuan ts ON tob.id_satuan = ts.id WHERE tob.statusenabled='t'");
                    while($data = mysqli_fetch_array($query)) {
                  ?>
                    <option value="<?= $data['id_obat'] ?>"><?= $data['nama_obat'] ?></option>
                  <?php } ?>
                </select>
              </div>
            </div>
            <div class="col-md-2">
              <div class="form-group">
                <label>Jumlah</label>
                <input type="number" class="form-control" id="edit_jumlah">
              </div>
            </div>
            <div class="col-md-2">
              <div class="form-group">
                <label>Harga Beli</label>
                <input type="number" class="form-control" id="edit_harga_beli">
              </div>
            </div>
            <div class="col-md-2">
              <div class="form-group">
                <label>Kadaluarsa</label>
                <input type="date" class="form-control" id="edit_kadaluarsa">
              </div>
            </div>
            <div class="col-md-12 text-right">
              <button type="button" class="btn btn-success btn-sm" id="btn-tambah-item-edit" style="margin: -5px 0px 5px 0px;"><i class="fe fe-plus"></i> Tambah</button>
            </div>
          </div>
          <div class="row justify-content-center">
            <div class="col-12">
              <div class="row my-2">
                <div class="col-md-12">
                  <div class="card shadow">
                    <div class="card-body">
                      <table class="table datatables" id="table-obat">
                        <thead>
                          <tr>
                            <th>Nama Obat</th>
                            <th class="text-center">Jumlah</th>
                            <th class="text-center">Harga Beli</th>
                            <th class="text-center">Kadaluarsa</th>
                            <th class="text-center">Total</th>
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

        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        </div>
      </div>
    </form>
  </div>
</div>

<!-- Modal Detail Obat -->
<div class="modal fade" id="modalDetailObat" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-scrollable" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Detail Obat</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Tutup">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <div class="row">
          <div class="col-md-6">
            <div class="form-group">
              <label for="simple-select2">Nama Supplier</label>
              <input type="text" class="form-control" id="nama_supplier" readonly>
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label>Tanggal Pembelian</label>
              <input type="datetime-local" class="form-control" id="detail_tanggal_pembelian" readonly>
            </div>
          </div>
        </div>
        <div class="row justify-content-center">
          <div class="col-12">
            <div class="row my-2">
              <div class="col-md-12">
                <div class="card shadow">
                  <div class="card-body">
                    <table class="table" id="detailTable">
                      <thead>
                        <tr>
                          <th class="text-center">No</th>
                          <th>Nama Obat</th>
                          <th class="text-center">Jumlah</th>
                          <th class="text-center">Harga Beli</th>
                          <th class="text-center">Kadaluarsa</th>
                          <th class="text-center">Subtotal</th>
                        </tr>
                      </thead>
                      <tbody></tbody>
                    </table>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<script src="pembelian/index.js"></script>

