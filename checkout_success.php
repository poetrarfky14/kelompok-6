<?php
session_start();
include "config/database.php";

// Ambil order_id dari URL
$order_id = isset($_GET['order_id']) ? (int)$_GET['order_id'] : 0;

if ($order_id > 0) {
  // Ambil detail order
  $query = "SELECT o.*, 
            (SELECT COUNT(*) FROM order_items WHERE order_id = o.id) as total_items
            FROM orders o 
            WHERE o.id = ?";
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
  $items = mysqli_stmt_get_result($stmt_items);
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Checkout Berhasil</title>
  <link rel="stylesheet" href="assets/css/index.css">
  <style>
    .success-container {
      max-width: 700px;
      margin: 60px auto;
      padding: 40px;
      background: white;
      border-radius: 20px;
      box-shadow: 0 10px 40px rgba(0,0,0,0.1);
      text-align: center;
    }
    .success-icon {
      width: 100px;
      height: 100px;
      background: linear-gradient(135deg, #10b981, #059669);
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      margin: 0 auto 25px;
      font-size: 50px;
      color: white;
    }
    .order-details {
      background: #f9fafb;
      padding: 25px;
      border-radius: 12px;
      margin: 25px 0;
      text-align: left;
    }
    .detail-row {
      display: flex;
      justify-content: space-between;
      padding: 12px 0;
      border-bottom: 1px solid #e5e7eb;
    }
    .detail-row:last-child {
      border-bottom: none;
      font-weight: 700;
      font-size: 18px;
      color: #f97316;
    }
    .item-list {
      margin-top: 20px;
    }
    .item-row {
      display: flex;
      justify-content: space-between;
      padding: 10px 0;
      font-size: 14px;
      color: #6b7280;
    }
  </style>
</head>
<body>

<!-- NAVBAR -->
<div class="navbar">
  <div class="logo">BrangCut.HS ✂</div>
  <div class="nav-right">
    <a href="index.php" class="nav-link">Home</a>
    <a href="products.php" class="nav-link">Product</a>
    <a href="my-orders.php" class="nav-link">Pesanan Saya</a>
  </div>
</div>

<div class="success-container">
  <?php if (isset($order) && $order): ?>
    <div class="success-icon">✓</div>
    <h1 style="color:#10b981; margin-bottom:10px;">Pesanan Berhasil!</h1>
    <p style="color:#6b7280; margin-bottom:30px;">
      Terima kasih telah berbelanja. Pesanan Anda sedang diproses.
    </p>

    <div class="order-details">
      <h3 style="margin-bottom:15px; color:#111827;">📦 Detail Pesanan</h3>
      
      <div class="detail-row">
        <span style="color:#6b7280;">Order ID:</span>
        <span style="font-weight:700;">#<?= str_pad($order['id'], 5, '0', STR_PAD_LEFT) ?></span>
      </div>
      
      <div class="detail-row">
        <span style="color:#6b7280;">Nama:</span>
        <span style="font-weight:600;"><?= $order['nama_pembeli'] ?></span>
      </div>
      
      <div class="detail-row">
        <span style="color:#6b7280;">Email:</span>
        <span><?= $order['email'] ?></span>
      </div>
      
      <div class="detail-row">
        <span style="color:#6b7280;">Telepon:</span>
        <span><?= $order['telepon'] ?></span>
      </div>
      
      <div class="detail-row">
        <span style="color:#6b7280;">Metode Pembayaran:</span>
        <span style="font-weight:600;"><?= $order['metode_pembayaran'] ?></span>
      </div>

      <div class="item-list">
        <h4 style="margin:15px 0 10px; color:#374151;">Produk yang dibeli:</h4>
        <?php while($item = mysqli_fetch_assoc($items)): ?>
          <div class="item-row">
            <span><?= $item['nama_produk'] ?> (x<?= $item['qty'] ?>)</span>
            <span>Rp <?= number_format($item['subtotal'], 0, ",", ".") ?></span>
          </div>
        <?php endwhile; ?>
      </div>
      
      <div class="detail-row">
        <span>Total Pembayaran:</span>
        <span>Rp <?= number_format($order['total_harga'], 0, ",", ".") ?></span>
      </div>
    </div>

    <?php if ($order['metode_pembayaran'] == 'Transfer Bank'): ?>
      <div style="background:#eff6ff; padding:20px; border-radius:12px; margin:20px 0; text-align:left;">
        <h4 style="color:#1e40af; margin-bottom:10px;">💳 Informasi Transfer</h4>
        <p style="font-size:14px; color:#374151; margin-bottom:8px;">
          <strong>Bank BCA</strong><br>
          No. Rek: 1234567890<br>
          a/n: HairCare Barbershop
        </p>
        <p style="font-size:13px; color:#6b7280;">
          Mohon transfer sesuai total pembayaran dan konfirmasi via WhatsApp.
        </p>
      </div>
    <?php endif; ?>

    <div style="margin-top:30px; display:flex; gap:15px; justify-content:center;">
      <a href="index.php" class="detail-btn" style="background:#10b981;">Belanja Lagi</a>
      <a href="https://wa.me/6281572861389?text=Konfirmasi%20Pesanan%20%23<?= $order['id'] ?>" 
         class="detail-btn" 
         target="_blank">
         💬 Konfirmasi WhatsApp
      </a>
    </div>

  <?php else: ?>
    <div class="success-icon" style="background:#ef4444;">✕</div>
    <h1 style="color:#ef4444;">Pesanan Tidak Ditemukan</h1>
    <p style="color:#6b7280; margin:20px 0;">
      Maaf, pesanan yang Anda cari tidak ditemukan.
    </p>
    <a href="index.php" class="detail-btn">Kembali ke Home</a>
  <?php endif; ?>
</div>

<!-- FOOTER -->
<footer class="footer">
  <div class="footer-container">
    <div class="footer-col">
      <h3>HairCare Barbershop</h3>
      <p>Solusi perawatan rambut terbaik dengan layanan profesional dan produk berkualitas premium.</p>
    </div>
  </div>
  <div class="footer-bottom">
    © <?php echo date("Y"); ?> HairCare Barbershop. All rights reserved.
  </div>
</footer>

</body>
</html>