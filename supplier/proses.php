<?php
include "../koneksi.php";
header('Content-Type: application/json');

// proses tampil date data
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    // Ambil data user
    $sql = "SELECT *, id as id_supplier FROM tb_supplier WHERE statusenabled='t'";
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
    $nama_supplier = $_POST['nama_supplier'];
    $notelp = $_POST['notelp'];
    $alamat = $_POST['alamat'];

    // Insert data user
    $query = "INSERT INTO tb_supplier (nama_supplier, notelp, alamat) VALUES ('$nama_supplier', '$notelp', '$alamat')";
    if (mysqli_query($koneksi, $query)) {
        echo json_encode(["success" => true, "message" => "Data berhasil ditambahkan!"]);
    } else {
        echo json_encode(["success" => false, "error" => mysqli_error($koneksi)]);
    }
    exit;
}

// proses update data
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update') {
    $id_supplier = $_POST['id_supplier'];
    $nama_supplier = $_POST['nama_supplier'];
    $notelp = $_POST['notelp'];
    $alamat = $_POST['alamat'];

    $query = "UPDATE tb_supplier SET nama_supplier='$nama_supplier', notelp='$notelp', alamat='$alamat' WHERE id=$id_supplier";

    if (mysqli_query($koneksi, $query)) {
        echo json_encode(["success" => true, "message" => "Data berhasil diupdate!"]);
    } else {
        echo json_encode(["success" => false, "error" => mysqli_error($koneksi)]);
    }
    exit;
}

// proses hapus data
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete') {
    $id_supplier = $_POST['id_supplier'];
    $query = "UPDATE tb_supplier SET statusenabled='f' WHERE id=$id_supplier";

    if (mysqli_query($koneksi, $query)) {
        echo json_encode(["success" => true, "message" => "Data berhasil dihapus"]);
    } else {
        echo json_encode(["success" => false, "error" => mysqli_error($koneksi)]);
    }
    exit;
}




