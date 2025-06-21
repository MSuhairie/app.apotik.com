<?php
include "../koneksi.php";
header('Content-Type: application/json');

// proses tampil date data
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    // Ambil data user
    $sql = "SELECT *, tu.id AS id_user, tr.id AS id_role FROM tb_user tu JOIN tb_role tr ON tu.id_role = tr.id WHERE tu.statusenabled='t'";
    $result = mysqli_query($koneksi, $sql);
    $users = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $users[] = $row;
    }
    echo json_encode($users);
    exit;
}

// proses tambah data
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'create_user') {
    // Ambil data dari POST
    $nama_lengkap = $_POST['nama_lengkap'];
    $username = $_POST['username'];
    $password = $_POST['password'];
    $id_role = $_POST['id_role'];

    // Insert data user
    $query = "INSERT INTO tb_user (nama_lengkap, username, password, id_role) VALUES ('$nama_lengkap', '$username', '$password', '$id_role')";
    if (mysqli_query($koneksi, $query)) {
        echo json_encode(["success" => true, "message" => "Data berhasil ditambahkan!"]);
    } else {
        echo json_encode(["success" => false, "error" => mysqli_error($koneksi)]);
    }
    exit;
}

// proses update data
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update_user') {
    $id_user = $_POST['id_user'];
    $nama_lengkap = $_POST['nama_lengkap'];
    $username = $_POST['username'];
    $id_role = $_POST['id_role'];
    $password = $_POST['password'];

    if (!empty($password)) {
        // password kalau diubah
        $query = "UPDATE tb_user SET nama_lengkap='$nama_lengkap', username='$username', password='$password', id_role=$id_role WHERE id=$id_user";
    } else {
        // update tanpa password
        $query = "UPDATE tb_user SET nama_lengkap='$nama_lengkap', username='$username', id_role=$id_role WHERE id=$id_user";
    }

    if (mysqli_query($koneksi, $query)) {
        echo json_encode(["success" => true, "message" => "Data berhasil diupdate!"]);
    } else {
        echo json_encode(["success" => false, "error" => mysqli_error($koneksi)]);
    }
    exit;
}

// proses hapus data
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete_user') {
    $id_user = $_POST['id_user'];
    $query = "UPDATE tb_user SET statusenabled='f' WHERE id=$id_user";

    if (mysqli_query($koneksi, $query)) {
        echo json_encode(["success" => true, "message" => "Data berhasil dihapus"]);
    } else {
        echo json_encode(["success" => false, "error" => mysqli_error($koneksi)]);
    }
    exit;
}




