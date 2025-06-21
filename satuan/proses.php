<?php
include "../koneksi.php";
header('Content-Type: application/json');

// proses tampil date data
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    // Ambil data user
    $sql = "SELECT *, id as id_satuan FROM tb_satuan WHERE statusenabled='t'";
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
    $nama_satuan = $_POST['nama_satuan'];

    // Insert data user
    $query = "INSERT INTO tb_satuan (nama_satuan) VALUES ('$nama_satuan')";
    if (mysqli_query($koneksi, $query)) {
        echo json_encode(["success" => true, "message" => "Data berhasil ditambahkan!"]);
    } else {
        echo json_encode(["success" => false, "error" => mysqli_error($koneksi)]);
    }
    exit;
}

// proses update data
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update') {
    $id_satuan = $_POST['id_satuan'];
    $nama_satuan = $_POST['nama_satuan'];

    $query = "UPDATE tb_satuan SET nama_satuan='$nama_satuan' WHERE id=$id_satuan";

    if (mysqli_query($koneksi, $query)) {
        echo json_encode(["success" => true, "message" => "Data berhasil diupdate!"]);
    } else {
        echo json_encode(["success" => false, "error" => mysqli_error($koneksi)]);
    }
    exit;
}

// proses hapus data
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete') {
    $id_satuan = $_POST['id_satuan'];
    $query = "UPDATE tb_satuan SET statusenabled='f' WHERE id=$id_satuan";

    if (mysqli_query($koneksi, $query)) {
        echo json_encode(["success" => true, "message" => "Data berhasil dihapus"]);
    } else {
        echo json_encode(["success" => false, "error" => mysqli_error($koneksi)]);
    }
    exit;
}




