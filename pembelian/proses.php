<?php
include "../koneksi.php";
header('Content-Type: application/json');

// Detail obat per pembelian
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['id_detail'])) {
    $id = $_GET['id_detail'];

    // Ambil data transaksi + supplier
    $transaksi = mysqli_fetch_assoc(mysqli_query($koneksi, "
        SELECT tp.*, ts.nama_supplier 
        FROM tb_transaksi_pembelian tp
        JOIN tb_supplier ts ON tp.id_supplier = ts.id
        WHERE tp.id = '$id'
    "));
    $sql = "SELECT 
                tdp.id, 
                tdp.jumlah, 
                tdp.harga_beli, 
                tdp.subtotal, 
                tbo.nama_obat, 
                tbb.kadaluarsa 
            FROM tb_detail_pembelian tdp
            JOIN tb_batch_obat tbb ON tdp.id_batch_obat = tbb.id
            JOIN tb_obat tbo ON tbb.id_obat = tbo.id
            WHERE tdp.id_transaksi_pembelian = '$id' AND tdp.statusenabled = 't'";

    $result = mysqli_query($koneksi, $sql);
    $datas = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $datas[] = $row;
    }
    $response = [
        'transaksi' => $transaksi,
        'items' => $datas
    ];
    echo json_encode($response);
    exit;
}

// get data table di edit
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'get_detail_pembelian') {
    $id = $_POST['id_transaksi_pembelian'];

    $transaksi = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM tb_transaksi_pembelian WHERE id = '$id'"));
    // Ambil data detail + batch + obat
    $query = mysqli_query($koneksi, "
        SELECT 
        td.jumlah, 
        td.harga_beli, 
        td.subtotal,
        bo.kadaluarsa,
        o.id as id_obat,
        o.nama_obat
        FROM tb_detail_pembelian td
        JOIN tb_batch_obat bo ON td.id_batch_obat = bo.id
        JOIN tb_obat o ON bo.id_obat = o.id
        WHERE td.id_transaksi_pembelian = '$id'
    ");

    $items = [];
    while($row = mysqli_fetch_assoc($query)) {
        $items[] = $row;
    }

    echo json_encode([
        'success' => true,
        'data' => [
            'transaksi' => $transaksi,
            'items' => $items
        ]
    ]);
    exit;
}

// proses tampil data
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    // Ambil data user
    $sql = "SELECT *, ttp.id as id_transaksi_pembelian FROM tb_transaksi_pembelian ttp
    JOIN tb_supplier ts ON ttp.id_supplier = ts.id
    WHERE ttp.statusenabled='t'";
    $result = mysqli_query($koneksi, $sql);
    $datas = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $datas[] = $row;
    }
    echo json_encode($datas);
    exit;
}

// proses tambah data
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'create') {
    $id_supplier = $_POST['id_supplier'];
    $tanggal_pembelian = $_POST['tanggal_pembelian'];
    $total_harga = $_POST['total_harga'];
    $items = json_decode($_POST['daftarObat'], true);
    $no_transaksi_pembelian = 'SUP-' . time();

    mysqli_begin_transaction($koneksi);

    try {
        $insertPembelian = mysqli_query($koneksi, "INSERT INTO tb_transaksi_pembelian (no_transaksi_pembelian, id_supplier, tanggal_pembelian, total_harga) VALUES ('$no_transaksi_pembelian', '$id_supplier', '$tanggal_pembelian', '$total_harga')");
        if (!$insertPembelian) throw new Exception(mysqli_error($koneksi));

        $id_transaksi_pembelian = mysqli_insert_id($koneksi);

        foreach ($items as $item) {
            $id_obat = $item['id_obat'];
            $harga_beli = $item['harga_beli'];
            $jumlah = $item['jumlah'];
            $subtotal = $item['subtotal'];
            $kadaluarsa = $item['kadaluarsa'];

            $insertBatch = mysqli_query($koneksi, "INSERT INTO tb_batch_obat (id_obat, id_supplier, harga_beli, jumlah_masuk, jumlah_terjual, tanggal_masuk, kadaluarsa) VALUES ('$id_obat', '$id_supplier', '$harga_beli', '$jumlah', 0, '$tanggal_pembelian', '$kadaluarsa')");
            if (!$insertBatch) throw new Exception(mysqli_error($koneksi));

            $id_batch_obat = mysqli_insert_id($koneksi);

            $insertDetail = mysqli_query($koneksi, "INSERT INTO tb_detail_pembelian (id_transaksi_pembelian, id_batch_obat, jumlah, harga_beli, subtotal) VALUES ('$id_transaksi_pembelian', '$id_batch_obat', '$jumlah', '$harga_beli', '$subtotal')");
            if (!$insertDetail) throw new Exception(mysqli_error($koneksi));
        }

        mysqli_commit($koneksi);
        echo json_encode(["success" => true, "message" => "Data berhasil ditambahkan!"]);
    } catch (Exception $e) {
        mysqli_rollback($koneksi);
        echo json_encode(["success" => false, "error" => $e->getMessage()]);
    }

    exit;
}

// proses update data
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update') {
  $id_transaksi_pembelian = $_POST['id_transaksi_pembelian'];
  $id_supplier = $_POST['id_supplier'];
  $tanggal_pembelian = $_POST['tanggal_pembelian'];
  $total_harga = $_POST['total_harga'];
  $daftarObat = json_decode($_POST['daftarObat'], true);
  $ubah_item = $_POST['ubah_item'] ?? 1;

  mysqli_begin_transaction($koneksi);

  try {
    // Update transaksi pembelian
    $updatePembelian = mysqli_query($koneksi, "
      UPDATE tb_transaksi_pembelian 
      SET id_supplier = '$id_supplier', tanggal_pembelian = '$tanggal_pembelian', total_harga = '$total_harga' 
      WHERE id = '$id_transaksi_pembelian'
    ");
    if (!$updatePembelian) throw new Exception(mysqli_error($koneksi));

    if ($ubah_item == 1) {
      // Hapus data detail dan batch obat lama
      // Ambil semua batch obat dulu
      $result = mysqli_query($koneksi, "SELECT id_batch_obat FROM tb_detail_pembelian WHERE id_transaksi_pembelian = '$id_transaksi_pembelian'");
      $batch_ids = [];
      while ($row = mysqli_fetch_assoc($result)) {
        $batch_ids[] = $row['id_batch_obat'];
      }
      if (!empty($batch_ids)) {
        $batch_ids_str = implode(',', $batch_ids);
        mysqli_query($koneksi, "DELETE FROM tb_detail_pembelian WHERE id_transaksi_pembelian = '$id_transaksi_pembelian'");
        mysqli_query($koneksi, "DELETE FROM tb_batch_obat WHERE id IN ($batch_ids_str)");
      }

      // Insert batch dan detail pembelian baru
      foreach ($daftarObat as $item) {
        $id_obat = $item['id_obat'];
        $harga_beli = $item['harga_beli'];
        $jumlah = $item['jumlah'];
        $subtotal = $item['subtotal'];
        $kadaluarsa = $item['kadaluarsa'];

        $insertBatch = mysqli_query($koneksi, "INSERT INTO tb_batch_obat (id_obat, id_supplier, harga_beli, jumlah_masuk, jumlah_terjual, tanggal_masuk, kadaluarsa) VALUES ('$id_obat', '$id_supplier', '$harga_beli', '$jumlah', 0, '$tanggal_pembelian', '$kadaluarsa')");
        if (!$insertBatch) throw new Exception(mysqli_error($koneksi));
        $id_batch_obat = mysqli_insert_id($koneksi);

        $insertDetail = mysqli_query($koneksi, "INSERT INTO tb_detail_pembelian (id_transaksi_pembelian, id_batch_obat, jumlah, harga_beli, subtotal) VALUES ('$id_transaksi_pembelian', '$id_batch_obat', '$jumlah', '$harga_beli', '$subtotal')");
        if (!$insertDetail) throw new Exception(mysqli_error($koneksi));
      }
    } else {
      // Kalau tidak ubah obat, mungkin perlu update tanggal_masuk batch lama kalau tanggal pembelian berubah
      $result = mysqli_query($koneksi, "SELECT id_batch_obat FROM tb_detail_pembelian WHERE id_transaksi_pembelian = '$id_transaksi_pembelian'");
      while ($row = mysqli_fetch_assoc($result)) {
        $id_batch = $row['id_batch_obat'];
        mysqli_query($koneksi, "UPDATE tb_batch_obat SET tanggal_masuk = '$tanggal_pembelian' WHERE id = '$id_batch'");
      }
    }

    mysqli_commit($koneksi);
    echo json_encode(["success" => true, "message" => "Data berhasil diupdate!"]);
  } catch (Exception $e) {
    mysqli_rollback($koneksi);
    echo json_encode(["success" => false, "error" => $e->getMessage()]);
  }

  exit;
}

// proses hapus data
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete') {
  $id = $_POST['id_transaksi_pembelian'];

  mysqli_begin_transaction($koneksi);

  try {
    // Ambil id_batch_obat yang terkait
    $result = mysqli_query($koneksi, "SELECT id_batch_obat FROM tb_detail_pembelian WHERE id_transaksi_pembelian = '$id'");
    $batch_ids = [];
    while ($row = mysqli_fetch_assoc($result)) {
      $batch_ids[] = $row['id_batch_obat'];
    }

    // Hapus detail pembelian
    $deleteDetail = mysqli_query($koneksi, "DELETE FROM tb_detail_pembelian WHERE id_transaksi_pembelian = '$id'");
    if (!$deleteDetail) throw new Exception(mysqli_error($koneksi));

    // Hapus batch obat jika ada
    if (!empty($batch_ids)) {
      $batch_ids_str = implode(',', $batch_ids);
      $deleteBatch = mysqli_query($koneksi, "DELETE FROM tb_batch_obat WHERE id IN ($batch_ids_str)");
      if (!$deleteBatch) throw new Exception(mysqli_error($koneksi));
    }

    // Hapus transaksi pembelian
    $deleteTransaksi = mysqli_query($koneksi, "DELETE FROM tb_transaksi_pembelian WHERE id = '$id'");
    if (!$deleteTransaksi) throw new Exception(mysqli_error($koneksi));

    mysqli_commit($koneksi);
    echo json_encode(["success" => true, "message" => "Data berhasil dihapus"]);
  } catch (Exception $e) {
    mysqli_rollback($koneksi);
    echo json_encode(["success" => false, "error" => $e->getMessage()]);
  }

  exit;
}





