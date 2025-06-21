<?php
include "../koneksi.php";
header('Content-Type: application/json');

// proses tampil date data
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    // Ambil data user
    $sql = "SELECT *, tob.id as id_obat FROM tb_obat tob JOIN tb_satuan ts ON tob.id_satuan = ts.id WHERE tob.statusenabled='t'";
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
    // Ambil data dari POST
    $nama_obat = $_POST['nama_obat'];
    $id_satuan = $_POST['id_satuan'];
    $harga_jual = $_POST['harga_jual'];
    $persen_keuntungan = $_POST['persen_keuntungan'];
    
    $cek = mysqli_query($koneksi, "SELECT kode_obat FROM tb_obat ORDER BY kode_obat DESC LIMIT 1");
    $data = mysqli_fetch_array($cek);

    if ($_POST['kode_obat'] == "") {
        $prefix = date('ymd'); // Tahun(2 digit) Bulan Tanggal, contoh 250531
        if ($data && isset($data['kode_obat'])) {
            // Ambil nomor urut dari kode_obat yang terakhir (misal 250531005 -> ambil 005)
            $lastNumber = (int)substr($data['kode_obat'], 6); 
            $newNumber = $lastNumber + 1;
            // Format nomor urut dengan 3 digit, misal 001, 002, 003
            $kode_obat = $prefix . str_pad($newNumber, 3, "0", STR_PAD_LEFT);
        } else {
            // Kalau belum ada data dengan prefix hari ini, mulai dari 001
            $kode_obat = $prefix . "001";
        }
    } else {
        $kode_obat = $_POST['kode_obat'];
    }

    $cek1 = mysqli_query($koneksi, "SELECT * FROM tb_obat WHERE kode_obat = '$kode_obat'");

    if(mysqli_num_rows($cek1) > 0) {
        echo json_encode(["success" => false, "error" => "Kode Obat Telah Ada!"]);
    } else {
        // Insert data user
        $query = "INSERT INTO tb_obat (kode_obat, nama_obat, id_satuan, harga_jual, persen_keuntungan) VALUES ('$kode_obat', '$nama_obat', '$id_satuan', '$harga_jual', '$persen_keuntungan')";
        if (mysqli_query($koneksi, $query)) {
            echo json_encode(["success" => true, "message" => "Data berhasil ditambahkan!"]);
        } else {
            echo json_encode(["success" => false, "error" => mysqli_error($koneksi)]);
        }
        exit;
    }

}

// proses update data
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update') {
    $id_obat = $_POST['id_obat'];
    $kode_obat = $_POST['kode_obat'];
    $nama_obat = $_POST['nama_obat'];
    $id_satuan = $_POST['id_satuan'];
    $harga_jual = $_POST['harga_jual'];
    $persen_keuntungan = $_POST['persen_keuntungan'];

    $query = "UPDATE tb_obat SET kode_obat='$kode_obat', nama_obat='$nama_obat', id_satuan=$id_satuan, harga_jual=$harga_jual, persen_keuntungan=$persen_keuntungan WHERE id=$id_obat";

    if (mysqli_query($koneksi, $query)) {
        echo json_encode(["success" => true, "message" => "Data berhasil diupdate!"]);
    } else {
        echo json_encode(["success" => false, "error" => mysqli_error($koneksi)]);
    }
    exit;
}

// proses hapus data
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete') {
    $id_obat = $_POST['id_obat'];
    $query = "UPDATE tb_obat SET statusenabled='f' WHERE id=$id_obat";

    if (mysqli_query($koneksi, $query)) {
        echo json_encode(["success" => true, "message" => "Data berhasil dihapus"]);
    } else {
        echo json_encode(["success" => false, "error" => mysqli_error($koneksi)]);
    }
    exit;
}




