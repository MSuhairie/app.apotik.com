<?php
$pages = [
  'home' => 'home.php',
  'user/index' => 'user/index.php',
  'user/detail' => 'user/detail.php',
  'obat/index' => 'obat/index.php',
  'satuan/index' => 'satuan/index.php',
  'supplier/index' => 'supplier/index.php',
  'pelanggan/index' => 'pelanggan/index.php',
  'pembelian/index' => 'pembelian/index.php',
  'penjualan/index' => 'penjualan/index.php',
  'penjualan/daftar' => 'penjualan/daftar.php',
];

$page = $_GET['page'] ?? 'home';

if (array_key_exists($page, $pages) && file_exists($pages[$page])) {
    include $pages[$page];
} else {
    include "layout/404.php";
}
