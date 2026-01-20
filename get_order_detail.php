<?php
session_start();
include "config/database.php";

header('Content-Type: application/json');

// Cek admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != "admin") {
  echo json_encode(['error' => 'Unauthorized']);
  exit;
}

$order_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($order_id > 0) {
  // Ambil data order
  $query = "SELECT * FROM orders WHERE id = ?";
  $stmt = mysqli_prepare($conn, $query);
  mysqli_stmt_bind_param($stmt, "i", $order_id);
  mysqli_stmt_execute($stmt);
  $result = mysqli_stmt_get_result($stmt);
  $order = mysqli_fetch_assoc($result);
  
  // Ambil items
  $query_items = "SELECT * FROM order_items WHERE order_id = ?";
  $stmt_items = mysqli_prepare($conn, $query_items);
  mysqli_stmt_bind_param($stmt_items, "i", $order_id);
  mysqli_stmt_execute($stmt_items);
  $result_items = mysqli_stmt_get_result($stmt_items);
  
  $items = [];
  while ($item = mysqli_fetch_assoc($result_items)) {
    $items[] = $item;
  }
  
  // Return JSON
  echo json_encode([
    'order' => $order,
    'items' => $items
  ]);
} else {
  echo json_encode(['error' => 'Invalid order ID']);
}
?>