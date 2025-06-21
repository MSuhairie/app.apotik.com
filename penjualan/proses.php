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

// get data table di edit
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'get_detail_penjualan') {
    $id = $_POST['id_transaksi_penjualan'];

    $transaksi = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM tb_transaksi_penjualan WHERE id = '$id'"));
    // Ambil data detail + batch + obat
    $query = mysqli_query($koneksi, "
        SELECT 
        td.jumlah, 
        td.harga_satuan, 
        bo.id_supplier,
        td.subtotal,
        bo.kadaluarsa,
        o.id as id_obat,
        o.nama_obat
        FROM tb_detail_penjualan td
        JOIN tb_batch_obat bo ON td.id_batch_obat = bo.id
        JOIN tb_obat o ON bo.id_obat = o.id
        WHERE td.id_transaksi_penjualan = '$id'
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

// proses update data
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update') {
    $id_transaksi_penjualan = (int) $_POST['id_transaksi_penjualan'];
    $id_pelanggan = (int) $_POST['id_pelanggan'];
    $tanggal = mysqli_real_escape_string($koneksi, $_POST['tanggal_transaksi']);
    $total_harga = (float) $_POST['total_harga'];  // asumsi kamu kirim total harga
    $bayar = (float) $_POST['bayar'];              // asumsi kirim bayar
    $kembalian = (float) $_POST['kembalian_bayar']; // asumsi kirim kembalian
    $items = json_decode($_POST['items'], true);

    try {
        if (!is_array($items)) {
            throw new Exception("Data item penjualan tidak valid.");
        }

        // Mulai transaksi
        mysqli_begin_transaction($koneksi);

        // 1. Update data transaksi utama (tb_transaksi_penjualan)
        $sqlUpdateTransaksi = "UPDATE tb_transaksi_penjualan SET 
                                id_pelanggan = $id_pelanggan,
                                tanggal_transaksi = '$tanggal',
                                total_harga = $total_harga,
                                bayar = $bayar,
                                kembalian_bayar = $kembalian
                              WHERE id = $id_transaksi_penjualan";
        if (!mysqli_query($koneksi, $sqlUpdateTransaksi)) {
            throw new Exception("Gagal update transaksi: " . mysqli_error($koneksi));
        }

        // 2. Ambil detail lama untuk rollback jumlah_terjual batch obat
        $sqlDetailLama = "SELECT id_batch_obat, jumlah FROM tb_detail_penjualan WHERE id_transaksi_penjualan = $id_transaksi_penjualan";
        $resultLama = mysqli_query($koneksi, $sqlDetailLama);
        if (!$resultLama) {
            throw new Exception("Gagal ambil detail lama: " . mysqli_error($koneksi));
        }

        while ($row = mysqli_fetch_assoc($resultLama)) {
            $id_batch_lama = (int) $row['id_batch_obat'];
            $jumlah_lama = (int) $row['jumlah'];
            $sqlRollbackStok = "UPDATE tb_batch_obat SET jumlah_terjual = jumlah_terjual - $jumlah_lama WHERE id = $id_batch_lama";
            if (!mysqli_query($koneksi, $sqlRollbackStok)) {
                throw new Exception("Gagal rollback stok batch $id_batch_lama: " . mysqli_error($koneksi));
            }
        }

        // 3. Hapus detail lama (tb_detail_penjualan)
        $sqlHapusDetail = "DELETE FROM tb_detail_penjualan WHERE id_transaksi_penjualan = $id_transaksi_penjualan";
        if (!mysqli_query($koneksi, $sqlHapusDetail)) {
            throw new Exception("Gagal hapus detail lama: " . mysqli_error($koneksi));
        }

        // 4. Tambahkan detail baru dan update jumlah_terjual
        foreach ($items as $item) {
            $id_batch = (int) $item['id_batch_obat'];
            $jumlah = (int) $item['jumlah'];
            $harga = (float) $item['harga_satuan'];
            $subtotal = (float) $item['subtotal'];

            // Cek stok tersedia
            $sqlCekStok = "SELECT jumlah_masuk - jumlah_terjual AS stok_tersedia FROM tb_batch_obat WHERE id = $id_batch";
            $resultStok = mysqli_query($koneksi, $sqlCekStok);
            if (!$resultStok) {
                throw new Exception("Gagal cek stok batch $id_batch: " . mysqli_error($koneksi));
            }

            $dataStok = mysqli_fetch_assoc($resultStok);
            if (!$dataStok) {
                throw new Exception("Batch obat ID $id_batch tidak ditemukan.");
            }

            $stok_tersedia = (int) $dataStok['stok_tersedia'];
            if ($jumlah > $stok_tersedia) {
                throw new Exception("Stok tidak cukup untuk batch $id_batch. Tersedia: $stok_tersedia, Diminta: $jumlah");
            }

            // Insert detail penjualan baru
            $sqlInsertDetail = "INSERT INTO tb_detail_penjualan 
                (id_transaksi_penjualan, id_batch_obat, jumlah, harga_satuan, subtotal, statusenabled) 
                VALUES 
                ($id_transaksi_penjualan, $id_batch, $jumlah, $harga, $subtotal, 'Y')";
            if (!mysqli_query($koneksi, $sqlInsertDetail)) {
                throw new Exception("Gagal insert detail penjualan: " . mysqli_error($koneksi));
            }

            // Update jumlah_terjual batch obat
            $sqlUpdateJumlahTerjual = "UPDATE tb_batch_obat SET jumlah_terjual = jumlah_terjual + $jumlah WHERE id = $id_batch";
            if (!mysqli_query($koneksi, $sqlUpdateJumlahTerjual)) {
                throw new Exception("Gagal update jumlah terjual batch $id_batch: " . mysqli_error($koneksi));
            }
        }

        // Commit transaksi jika semua query berhasil
        mysqli_commit($koneksi);

        echo json_encode(['success' => true]);
    } catch (Exception $e) {
        // Rollback jika ada error
        mysqli_rollback($koneksi);
        echo json_encode([
            'success' => false,
            'message' => $e->getMessage()
        ]);
    }

    exit;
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


