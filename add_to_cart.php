<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $id = $_POST['id'];
  $nama = $_POST['nama'];
  $harga = $_POST['harga'];
  $gambar = $_POST['gambar'];
  
  // Inisialisasi cart jika belum ada
  if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
  }
  
  // Cek apakah produk sudah ada di cart
  $found = false;
  foreach ($_SESSION['cart'] as &$item) {
    if ($item['id'] == $id) {
      $item['qty'] += 1;
      $found = true;
      break;
    }
  }
  
  // Jika produk belum ada, tambahkan baru
  if (!$found) {
    $_SESSION['cart'][] = [
      'id' => $id,
      'nama' => $nama,
      'harga' => $harga,
      'gambar' => $gambar,
      'qty' => 1
    ];
  }
  
  // Redirect kembali ke halaman sebelumnya
  header("Location: " . $_SERVER['HTTP_REFERER']);
  exit;
}
?>