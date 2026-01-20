<?php
session_start();

if (isset($_GET['index'])) {
  $index = $_GET['index'];
  
  // Hapus item dari cart berdasarkan index
  if (isset($_SESSION['cart'][$index])) {
    unset($_SESSION['cart'][$index]);
    
    // Re-index array agar tidak ada gap
    $_SESSION['cart'] = array_values($_SESSION['cart']);
  }
}

// Redirect kembali ke halaman cart
header("Location: cart.php");
exit;
?>