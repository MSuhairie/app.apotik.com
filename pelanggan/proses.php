<?php
include "../koneksi.php";
header('Content-Type: application/json');

// proses tampil date data
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    // Ambil data user
    $sql = "SELECT *, id as id_pelanggan FROM tb_pelanggan WHERE statusenabled='t'";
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
    $nama_pelanggan = $_POST['nama_pelanggan'];
    $notelp = $_POST['notelp'];
    $alamat = $_POST['alamat'];

    // Insert data user
    $query = "INSERT INTO tb_pelanggan (nama_pelanggan, notelp, alamat) VALUES ('$nama_pelanggan', '$notelp', '$alamat')";
    if (mysqli_query($koneksi, $query)) {
        $id_baru = mysqli_insert_id($koneksi); // Ambil ID terakhir
        echo json_encode([
            "success" => true,
            "message" => "Data berhasil ditambahkan!",
            "data" => [
                "id" => $id_baru,
                "nama_pelanggan" => $nama_pelanggan,
                "alamat" => $alamat
            ]
        ]);
    } else {
        echo json_encode(["success" => false, "error" => mysqli_error($koneksi)]);
    }
    exit;
}

// proses update data
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update') {
    $id_pelanggan = $_POST['id_pelanggan'];
    $nama_pelanggan = $_POST['nama_pelanggan'];
    $notelp = $_POST['notelp'];
    $alamat = $_POST['alamat'];

    $query = "UPDATE tb_pelanggan SET nama_pelanggan='$nama_pelanggan', notelp='$notelp', alamat='$alamat' WHERE id=$id_pelanggan";

    if (mysqli_query($koneksi, $query)) {
        echo json_encode(["success" => true, "message" => "Data berhasil diupdate!"]);
    } else {
        echo json_encode(["success" => false, "error" => mysqli_error($koneksi)]);
    }
    exit;
}

// proses hapus data
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete') {
    $id_pelanggan = $_POST['id_pelanggan'];
    $query = "UPDATE tb_pelanggan SET statusenabled='f' WHERE id=$id_pelanggan";

    if (mysqli_query($koneksi, $query)) {
        echo json_encode(["success" => true, "message" => "Data berhasil dihapus"]);
    } else {
        echo json_encode(["success" => false, "error" => mysqli_error($koneksi)]);
    }
    exit;
}




