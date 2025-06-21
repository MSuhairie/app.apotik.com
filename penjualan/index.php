<main role="main" class="main-content">
  <div class="container-fluid">
    <div class="row justify-content-center">
      <div class="col-12">
        <h2 class="mb-2 page-title">Penjualan Obat</h2>
        <div class="row">
          <div class="col-md-8">
            <div class="card shadow mb-4">
              <div class="card-body">
                <div class="row">
                  <div class="col-md-12">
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
                  <div class="col-md-12">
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
                  <div class="col-md-4">
                    <div class="form-group">
                      <label>Stok</label>
                      <input type="hidden" id="id_batch_obat">
                      <input type="number" class="form-control" id="stok" style="background-color: transparent;" readonly>
                    </div>
                  </div>
                  <div class="col-md-4">
                    <div class="form-group">
                      <label>Harga Beli</label>
                      <input type="text" class="form-control" id="harga_beli_display" style="background-color: transparent;" readonly>
                      <input type="hidden" id="harga_beli">
                    </div>
                  </div>
                  <div class="col-md-4">
                    <div class="form-group">
                      <label>Kadaluarsa</label>
                      <input type="date" class="form-control" id="kadaluarsa" style="background-color: transparent;" readonly>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="form-group">
                      <label>Jumlah</label>
                      <input type="number" class="form-control" id="jumlah" placeholder="Masukkan Jumlah Obat..." required>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="form-group">
                      <label>Harga Jual</label>
                      <input type="text" class="form-control" id="harga_jual">
                    </div>
                  </div>
                </div>
                <div class="row">
                  <div class="col-md-12 text-right">
                    <button type="button" class="btn btn-success btn-sm" id="btn-tambah-item">Tambah Item</button>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="col-md-4">
            <div class="card shadow">
              <div class="card-header">
                <strong class="card-title">Daftar Obat</strong>
               <button type="button" id="btn-bayar" class="btn btn-warning btn-sm float-right">
                  <i class="fe fe-credit-card"></i> Bayar
                </button>
              </div>
              <div class="card-body">
                <div class="list-group list-group-flush my-n3" id="list-obat-jual" style="max-height: 300px; overflow-y: auto;">
                  <!-- item-item obat akan ditambahkan di sini -->
                </div>
              </div>
              <div class="card-header">
                <div id="total-belanja" class="mt text-right font-weight-bold" style="color: white; font-size: medium;"></div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</main>


<!-- Modal Bayar -->
<div class="modal fade" id="modalBayar" tabindex="-1" role="dialog" aria-labelledby="modalBayarLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <form id="form-tambah">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="modalBayarLabel">Bayar</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Tutup">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <div class="row">
            <div class="col-md-6">
              <div class="form-group">
                <div class="row">
                  <div class="col-md-6">
                    <div class="custom-control custom-checkbox">
                      <input type="checkbox" class="custom-control-input" id="cek_pelanggan" onchange="toggleInputs()">
                      <label class="custom-control-label" for="cek_pelanggan">Centang Pelanggan</label>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="custom-control custom-checkbox">
                      <input type="checkbox" class="custom-control-input" id="cek_tambah_pelanggan" onchange="toggleInputs()">
                      <label class="custom-control-label" for="cek_tambah_pelanggan">Tambah Pelanggan</label>
                    </div>
                  </div>
                </div>
              </div>
              <div class="form-group" id="group_pelanggan" style="display: none; margin-top: -8px;">
                <select class="form-control select2" id="id_pelanggan">
                  <option value=""></option>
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
                <input type="datetime-local" class="form-control" id="tanggal_transaksi" value="<?= date('Y-m-d H:i') ?>">
              </div>
            </div>
          </div>
          <div class="row">
            <div class="form-group col-md-6">
              <label>Total Belanja</label>
              <h3 id="modal-total-belanja" class="font-weight-bold" style="color: white;"></h3>
            </div>
            <div class="form-group col-md-6">
              <label>Kembalian</label>
              <h3 id="modal-kembalian" class="font-weight-bold" style="color: white;"></h3>
            </div>
            <div class="form-group col-md-12" style="margin: -15px 0px -5px 0px;">
              <label>Bayar</label>
              <input type="text" id="modal-bayar" class="form-control" placeholder="Masukkan Nominal Bayar">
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

<!-- Modal Tambah Pelanggan -->
<div class="modal fade" id="modalTambahPelanggan" tabindex="-1" role="dialog" aria-labelledby="modalTambahPelangganLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <form id="form-tambah-pelanggan">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="modalTambahPelangganLabel">Tambah Pelanggan</h5>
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


<script src="penjualan/index.js"></script>

