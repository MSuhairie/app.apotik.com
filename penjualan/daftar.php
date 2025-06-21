<main role="main" class="main-content">
  <div class="container-fluid">
    <div class="row justify-content-center">
      <div class="col-12">
        <h2 class="mb-2 page-title">Daftar Penjualan Obat</h2>
        <div class="row my-2">
          <div class="col-md-12">
            <div class="card shadow">
              <div class="card-body">
                <table class="table datatables" id="dataTable-1">
                  <thead>
                    <tr>
                      <th>No Transaksi</th>
                      <th>Nama Pelanggan</th>
                      <th>Tanggal Transaksi</th>
                      <th>Total Harga</th>
                      <th>Bayar</th>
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
          <h5 class="modal-title" id="modalEditLabel">Edit Penjualan Obat</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Tutup">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <input type="hidden" id="edit-index">
          <div class="row">
            <div class="col-md-6">
              <div class="form-group">
                <label for="edit_id_pelanggan">Nama Pelanggan</label>
                <select class="form-control select2" id="edit_id_pelanggan">
                  <?php 
                    $query = mysqli_query($koneksi, "SELECT * FROM tb_pelanggan WHERE statusenabled='t'");
                    while($data = mysqli_fetch_array($query)) {
                  ?>
                    <option value="<?= $data['id'] ?>"><?= $data['nama_pelanggan'] ?> - <?= $data['alamat'] ?></option>
                  <?php } ?>
                </select>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group">
                <label>Tanggal Transaksi</label>
                <input type="datetime-local" class="form-control" id="edit_tanggal_transaksi">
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
                <label>Stok</label>
                <input type="hidden" id="edit_id_batch_obat">
                <input type="number" class="form-control" id="edit_stok" readonly>
              </div>
            </div>
            <div class="col-md-2">
              <div class="form-group">
                <label>Harga Beli</label>
                <input type="text" class="form-control" id="edit_harga_beli_display" readonly>
                <input type="hidden" id="edit_harga_beli">
              </div>
            </div>
            <div class="col-md-2">
              <div class="form-group">
                <label>Kadaluarsa</label>
                <input type="date" class="form-control" id="edit_kadaluarsa" readonly>
              </div>
            </div>
            <div class="col-md-6">
              <table class="table table-bordered" id="table_batch_obat" style="display:none;">
                <thead>
                  <tr>
                    <th style="text-align: center;">Pilih</th>
                    <th style="text-align: center;">Supplier</th>
                    <th style="text-align: center;">Harga Beli</th>
                    <th style="text-align: center;">Harga Jual</th>
                    <th style="text-align: center;">Tgl Masuk</th>
                    <th style="text-align: center;">Kadaluarsa</th>
                    <th style="text-align: center;">Stok</th>
                  </tr>
                </thead>
                <tbody>
                  <!-- isi AJAX -->
                </tbody>
                <tfoot>
                  <tr>
                    <th colspan="6" style="text-align:right;">Total Stok</th>
                    <th id="total_stok" style="text-align: center;"></th>
                  </tr>
                </tfoot>
              </table>
            </div>
            <div class="col-md-2">
              <div class="form-group">
                <label>Jumlah</label>
                <input type="number" class="form-control" id="edit_jumlah">
              </div>
            </div>
            <div class="col-md-2">
              <div class="form-group">
                <label>Harga Jual</label>
                <input type="text" class="form-control" id="edit_harga_jual">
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
                            <th class="text-center">Harga Jual</th>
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
              <label for="simple-select2">Nama Pelanggan</label>
              <input type="text" class="form-control" id="nama_pelanggan" readonly>
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label>Tanggal Transaksi</label>
              <input type="datetime-local" class="form-control" id="detail_tanggal_transaksi" readonly>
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
                          <th class="text-center">Harga Jual</th>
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

<script src="penjualan/index.js"></script>

