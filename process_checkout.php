<?php
session_start();
include "config/database.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  // Ambil data form
  $nama = mysqli_real_escape_string($conn, $_POST['nama']);
  $email = mysqli_real_escape_string($conn, $_POST['email']);
  $telepon = mysqli_real_escape_string($conn, $_POST['telepon']);
  $alamat = mysqli_real_escape_string($conn, $_POST['alamat']);
  $metode_pembayaran = mysqli_real_escape_string($conn, $_POST['metode_pembayaran']);
  $total = (int)$_POST['total'];
  
  // Ambil user_id dari session jika ada
  $user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : NULL;
  
  // Validasi cart tidak kosong
  if (empty($_SESSION['cart'])) {
    header("Location: cart.php");
    exit;
  }
  
  // Start transaction
  mysqli_begin_transaction($conn);
  
  try {
    // Insert ke tabel orders
    $query = "INSERT INTO orders 
              (user_id, nama_pembeli, email, telepon, alamat, metode_pembayaran, total_harga, status) 
              VALUES 
              (?, ?, ?, ?, ?, ?, ?, 'pending')";
    
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "isssssi", $user_id, $nama, $email, $telepon, $alamat, $metode_pembayaran, $total);
    mysqli_stmt_execute($stmt);
    
    // Ambil order_id yang baru dibuat
    $order_id = mysqli_insert_id($conn);
    
    // Insert ke tabel order_items
    foreach ($_SESSION['cart'] as $item) {
      $subtotal = $item['harga'] * $item['qty'];
      
      $query_item = "INSERT INTO order_items 
                     (order_id, product_id, nama_produk, harga, qty, subtotal) 
                     VALUES 
                     (?, ?, ?, ?, ?, ?)";
      
      $stmt_item = mysqli_prepare($conn, $query_item);
      mysqli_stmt_bind_param($stmt_item, "iisiii", 
        $order_id, 
        $item['id'], 
        $item['nama'], 
        $item['harga'], 
        $item['qty'], 
        $subtotal
      );
      mysqli_stmt_execute($stmt_item);
      
      // Update stok produk (kurangi stok)
      $update_stok = "UPDATE products SET stok = stok - ? WHERE id = ?";
      $stmt_stok = mysqli_prepare($conn, $update_stok);
      mysqli_stmt_bind_param($stmt_stok, "ii", $item['qty'], $item['id']);
      mysqli_stmt_execute($stmt_stok);
    }
    
    // Commit transaction
    mysqli_commit($conn);
    
    // Hapus cart dari session
    unset($_SESSION['cart']);
    
    // Redirect ke halaman sukses
    header("Location: checkout_success.php?order_id=" . $order_id);
    exit;
    
  } catch (Exception $e) {
    // Rollback jika ada error
    mysqli_rollback($conn);
    
    // Redirect dengan error
    header("Location: cart.php?error=checkout_failed");
    exit;
  }
  
} else {
  header("Location: cart.php");
  exit;
}
?>