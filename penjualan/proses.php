<?php
include "../koneksi.php";
header('Content-Type: application/json');

// Detail
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['id_detail'])) {
    $id = $_GET['id_detail'];

    // Ambil data transaksi + pelanggan
    $transaksi = mysqli_fetch_assoc(mysqli_query($koneksi, "
        SELECT tp.*, ts.nama_pelanggan 
        FROM tb_transaksi_penjualan tp
        LEFT JOIN tb_pelanggan ts ON tp.id_pelanggan = ts.id
        WHERE tp.id = '$id'
    "));
    $sql = "SELECT 
                tdp.id, 
                tdp.jumlah, 
                tdp.harga_satuan, 
                tdp.subtotal, 
                tbo.nama_obat, 
                tbb.kadaluarsa 
            FROM tb_detail_penjualan tdp
            JOIN tb_batch_obat tbb ON tdp.id_batch_obat = tbb.id
            JOIN tb_obat tbo ON tbb.id_obat = tbo.id
            WHERE tdp.id_transaksi_penjualan = '$id' AND tdp.statusenabled = 't'";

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

// proses tampil data
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $sql = "SELECT *, ttp.id as id_transaksi_penjualan FROM tb_transaksi_penjualan ttp
    LEFT JOIN tb_pelanggan tp ON ttp.id_pelanggan = tp.id
    WHERE ttp.statusenabled='t'";
    $result = mysqli_query($koneksi, $sql);
    $datas = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $datas[] = $row;
    }
    echo json_encode($datas);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'get_batch_obat') {
    $id_obat = $_POST['id_obat'];

    $query = mysqli_query($koneksi, "
        SELECT 
            b.id AS id_batch_obat, 
            b.harga_beli, 
            b.kadaluarsa, 
            b.tanggal_masuk, 
            (b.jumlah_masuk - b.jumlah_terjual) AS stok_tersedia, 
            o.harga_jual AS harga_jual_db,
            o.persen_keuntungan,
            ts.nama_supplier
        FROM tb_batch_obat b
        JOIN tb_obat o ON b.id_obat = o.id
        JOIN tb_supplier ts ON b.id_supplier = ts.id
        WHERE b.id_obat = '$id_obat' 
          AND b.statusenabled = 't' 
          AND (b.jumlah_masuk - b.jumlah_terjual) > 0
        ORDER BY b.kadaluarsa ASC
    ");

    $batches = [];
    while ($data = mysqli_fetch_assoc($query)) {
        $harga_beli = (float) $data['harga_beli'];
        $persen = isset($data['persen_keuntungan']) ? (float) $data['persen_keuntungan'] : 0;
        $harga_jual_db = isset($data['harga_jual_db']) ? (float) $data['harga_jual_db'] : 0;

        // Hitung harga jual
        if ($persen > 0) {
            $harga_jual = $harga_beli + ($harga_beli * $persen / 100);
        } elseif ($harga_jual_db > 0) {
            $harga_jual = $harga_jual_db;
        } else {
            $harga_jual = 0;
        }

        $data['harga_jual'] = round($harga_jual, 2);
        $batches[] = $data;
    }

    echo json_encode($batches);
}

// proses tambah data
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'create') {
    $id_pelanggan = $_POST['id_pelanggan'];
    $tanggal = $_POST['tanggal_transaksi'];
    $total = $_POST['total_harga'];
    $bayar = $_POST['bayar'];
    $kembalian = $_POST['kembalian'];
    $no_transaksi_penjualan = 'INV-' . time();
    $detail = json_decode($_POST['detail'], true);

    mysqli_begin_transaction($koneksi);

    try {
        $insertTransaksi = mysqli_query($koneksi, "INSERT INTO tb_transaksi_penjualan 
            (id_pelanggan, tanggal_transaksi, total_harga, bayar, kembalian_bayar, no_transaksi_penjualan) 
            VALUES ('$id_pelanggan', '$tanggal', '$total', '$bayar', '$kembalian', '$no_transaksi_penjualan')");
        
        if (!$insertTransaksi) throw new Exception(mysqli_error($koneksi));

        $id_transaksi = mysqli_insert_id($koneksi);

        foreach ($detail as $item) {
            $id_batch = $item['id_batch_obat'];
            $jumlah = $item['jumlah'];
            $harga = $item['harga_jual'];
            $subtotal = $jumlah * $harga;

            $insertDetail = mysqli_query($koneksi, "INSERT INTO tb_detail_penjualan 
                (id_transaksi_penjualan, id_batch_obat, jumlah, harga_satuan, subtotal) 
                VALUES ('$id_transaksi', '$id_batch', '$jumlah', '$harga', '$subtotal')");
            if (!$insertDetail) throw new Exception(mysqli_error($koneksi));

            $updateStok = mysqli_query($koneksi, "UPDATE tb_batch_obat 
                SET jumlah_terjual = jumlah_terjual + $jumlah 
                WHERE id = '$id_batch'");
            if (!$updateStok) throw new Exception(mysqli_error($koneksi));
        }

        mysqli_commit($koneksi);
        echo json_encode(['success' => true, 'message' => 'Transaksi berhasil disimpan']);

    } catch (Exception $e) {
        mysqli_rollback($koneksi);
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
}

// proses hapus data
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete') {
  $id = $_POST['id_transaksi_penjualan'];

  mysqli_begin_transaction($koneksi);

  try {
    // Ambil data detail penjualan (id_batch_obat dan jumlah)
    $result = mysqli_query($koneksi, "SELECT id_batch_obat, jumlah FROM tb_detail_penjualan WHERE id_transaksi_penjualan = '$id'");
    $updateSuccess = true;

    while ($row = mysqli_fetch_assoc($result)) {
        $id_batch_obat = $row['id_batch_obat'];
        $jumlah_penjualan = $row['jumlah'];

        // Kurangi jumlah_terjual di tb_batch_obat
        $update = mysqli_query($koneksi, "
            UPDATE tb_batch_obat 
            SET jumlah_terjual = jumlah_terjual - $jumlah_penjualan 
            WHERE id = $id_batch_obat
        ");

        if (!$update) {
            $updateSuccess = false;
            throw new Exception("Gagal update jumlah_terjual: " . mysqli_error($koneksi));
        }
    }

    // Setelah stok dikembalikan, baru hapus detail penjualan
    if ($updateSuccess) {
        $deleteDetail = mysqli_query($koneksi, "DELETE FROM tb_detail_penjualan WHERE id_transaksi_penjualan = '$id'");
        if (!$deleteDetail) throw new Exception("Gagal hapus detail: " . mysqli_error($koneksi));
    }

    // Hapus transaksi penjualan
    $deleteTransaksi = mysqli_query($koneksi, "DELETE FROM tb_transaksi_penjualan WHERE id = '$id'");
    if (!$deleteTransaksi) throw new Exception(mysqli_error($koneksi));

    mysqli_commit($koneksi);
    echo json_encode(["success" => true, "message" => "Data berhasil dihapus"]);
  } catch (Exception $e) {
    mysqli_rollback($koneksi);
    echo json_encode(["success" => false, "error" => $e->getMessage()]);
  }

  exit;
}


