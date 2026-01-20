<?php
session_start();

if (isset($_GET['index']) && isset($_GET['change'])) {
  $index = $_GET['index'];
  $change = (int)$_GET['change'];
  
  // Update qty
  if (isset($_SESSION['cart'][$index])) {
    $_SESSION['cart'][$index]['qty'] += $change;
    
    // Jika qty <= 0, hapus item
    if ($_SESSION['cart'][$index]['qty'] <= 0) {
      unset($_SESSION['cart'][$index]);
      $_SESSION['cart'] = array_values($_SESSION['cart']);
    }
  }
}

// Redirect kembali ke cart
header("Location: cart.php");
exit;
?>