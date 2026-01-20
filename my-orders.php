<?php
session_start();
include "config/database.php";

// Cek apakah user sudah login
if (!isset($_SESSION['user_id'])) {
  header("Location: login.php");
  exit;
}

$user_id = $_SESSION['user_id'];

// Ambil data pesanan user (jika ada user_id di orders)
// Jika tidak ada user_id, tampilkan semua pesanan dengan email user
$user_email = isset($_SESSION['email']) ? $_SESSION['email'] : '';

$query = "SELECT o.*, 
  (SELECT COUNT(*) FROM order_items WHERE order_id = o.id) as total_items
  FROM orders o 
  WHERE ";

// Filter berdasarkan user_id atau email
if (!empty($user_id)) {
  $query .= "o.user_id = '$user_id'";
} else if (!empty($user_email)) {
  $query .= "o.email = '$user_email'";
} else {
  $query .= "1=0"; // Tidak ada data
}

$query .= " ORDER BY o.created_at DESC";
$data = mysqli_query($conn, $query);

/* HITUNG CART */
$cartCount = isset($_SESSION['cart']) ? array_sum(array_column($_SESSION['cart'], 'qty')) : 0;
?>
<!DOCTYPE html>
<html>
<head>
  <title>Pesanan Saya</title>
  <link rel="stylesheet" href="assets/css/index.css">
  <style>
    .orders-container {
      max-width: 1100px;
      margin: 60px auto;
      padding: 40px;
    }
    .page-title {
      font-size: 32px;
      font-weight: 800;
      margin-bottom: 30px;
      color: #111827;
    }
    .order-card {
      background: white;
      border-radius: 16px;
      padding: 25px;
      box-shadow: 0 8px 20px rgba(0,0,0,0.06);
      margin-bottom: 20px;
      transition: 0.3s;
    }
    .order-card:hover {
      box-shadow: 0 12px 30px rgba(0,0,0,0.1);
      transform: translateY(-2px);
    }
    .order-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 20px;
      padding-bottom: 15px;
      border-bottom: 2px solid #f3f4f6;
    }
    .order-id {
      font-size: 18px;
      font-weight: 700;
      color: #111827;
    }
    .order-date {
      font-size: 14px;
      color: #6b7280;
    }
    .order-body {
      display: grid;
      grid-template-columns: 1fr 1fr 1fr;
      gap: 20px;
      margin-bottom: 15px;
    }
    .order-info {
      display: flex;
      flex-direction: column;
      gap: 5px;
    }
    .order-label {
      font-size: 12px;
      color: #6b7280;
      text-transform: uppercase;
      font-weight: 600;
    }
    .order-value {
      font-size: 15px;
      color: #111827;
      font-weight: 600;
    }
    .order-footer {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding-top: 15px;
      border-top: 2px solid #f3f4f6;
    }
    .order-total {
      font-size: 18px;
      font-weight: 800;
      color: #f97316;
    }
    .badge {
      padding: 8px 16px;
      border-radius: 20px;
      font-size: 13px;
      font-weight: 700;
      display: inline-block;
    }
    .badge-pending {
      background: #fef3c7;
      color: #92400e;
    }
    .badge-diproses {
      background: #dbeafe;
      color: #1e40af;
    }
    .badge-dikirim {
      background: #e0e7ff;
      color: #4338ca;
    }
    .badge-selesai {
      background: #d1fae5;
      color: #065f46;
    }
    .badge-dibatalkan {
      background: #fee2e2;
      color: #991b1b;
    }
    .btn-detail {
      padding: 10px 20px;
      background: #3b82f6;
      color: white;
      border: none;
      border-radius: 10px;
      font-weight: 600;
      cursor: pointer;
      text-decoration: none;
      display: inline-block;
      transition: 0.3s;
    }
    .btn-detail:hover {
      background: #2563eb;
    }
    .empty-state {
      text-align: center;
      padding: 80px 20px;
      background: white;
      border-radius: 16px;
      box-shadow: 0 8px 20px rgba(0,0,0,0.06);
    }
    .empty-icon {
      font-size: 80px;
      margin-bottom: 20px;
    }
    .order-items {
      margin-top: 15px;
      padding: 15px;
      background: #f9fafb;
      border-radius: 10px;
    }
    .item-row {
      display: flex;
      justify-content: space-between;
      padding: 8px 0;
      font-size: 14px;
      color: #374151;
    }
    
    /* Modal */
    .modal {
      position: fixed;
      inset: 0;
      background: rgba(0,0,0,0.5);
      display: none;
      justify-content: center;
      align-items: center;
      z-index: 9999;
    }
    .modal.show {
      display: flex !important;
    }
    .modal-box {
      background: white;
      padding: 30px;
      border-radius: 16px;
      max-width: 600px;
      width: 90%;
      max-height: 80vh;
      overflow-y: auto;
      box-shadow: 0 20px 50px rgba(0,0,0,0.3);
    }
    .modal-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 20px;
      padding-bottom: 15px;
      border-bottom: 2px solid #e5e7eb;
    }
    .close {
      font-size: 28px;
      font-weight: 700;
      color: #6b7280;
      cursor: pointer;
      line-height: 1;
    }
    .close:hover {
      color: #ef4444;
    }
    .detail-row {
      display: flex;
      justify-content: space-between;
      padding: 10px 0;
      border-bottom: 1px solid #f3f4f6;
    }
    .detail-label {
      color: #6b7280;
      font-weight: 600;
    }
    .detail-value {
      color: #111827;
      text-align: right;
    }
  </style>
</head>
<body>

<!-- ================= NAVBAR ================= -->
<div class="navbar">
  <div class="logo">BrangCut.HS ✂</div>
  <div class="nav-right">
    <a href="index.php" class="nav-link">Home</a>
    <a href="products.php" class="nav-link">Product</a>
    <a href="booking.php" class="nav-link">Booking</a>
    <a href="my-orders.php" class="nav-link" style="color:#f97316; font-weight:700;">My Order</a>
    <a href="my-booking.php" class="nav-link">My Booking</a>
    <a href="cart.php" class="nav-link cart-icon">
      🛒
      <span class="cart-badge"><?= $cartCount ?></span>
    </a>
    <a href="logout.php" class="nav-link">Logout</a>
  </div>
</div>

<!-- ================= ORDERS CONTAINER ================= -->
<div class="orders-container">
  <div class="page-title">📦 Pesanan Saya</div>

  <?php if (mysqli_num_rows($data) > 0): ?>
    <?php while($order = mysqli_fetch_assoc($data)): ?>
      <div class="order-card">
        <div class="order-header">
          <div>
            <div class="order-id">Order #<?= str_pad($order['id'], 5, '0', STR_PAD_LEFT) ?></div>
            <div class="order-date">📅 <?= date('d M Y, H:i', strtotime($order['created_at'])) ?></div>
          </div>
          <span class="badge badge-<?= $order['status'] ?>">
            <?= ucfirst($order['status']) ?>
          </span>
        </div>

        <div class="order-body">
          <div class="order-info">
            <div class="order-label">Total Items</div>
            <div class="order-value"><?= $order['total_items'] ?> Produk</div>
          </div>
          <div class="order-info">
            <div class="order-label">Metode Pembayaran</div>
            <div class="order-value"><?= $order['metode_pembayaran'] ?></div>
          </div>
          <div class="order-info">
            <div class="order-label">Alamat Pengiriman</div>
            <div class="order-value" style="font-size:13px; font-weight:400;">
              <?= substr($order['alamat'], 0, 50) ?>...
            </div>
          </div>
        </div>

        <div class="order-footer">
          <div class="order-total">
            Total: Rp <?= number_format($order['total_harga'], 0, ",", ".") ?>
          </div>
          <button class="btn-detail" onclick="viewDetail(<?= $order['id'] ?>)">
            👁️ Lihat Detail
          </button>
        </div>
      </div>
    <?php endwhile; ?>
  <?php else: ?>
    <div class="empty-state">
      <div class="empty-icon">📦</div>
      <h3 style="color:#6b7280; margin-bottom:10px;">Belum Ada Pesanan</h3>
      <p style="color:#9ca3af; margin-bottom:25px;">
        Anda belum memiliki pesanan. Yuk, mulai belanja!
      </p>
      <a href="index.php" class="detail-btn">Belanja Sekarang</a>
    </div>
  <?php endif; ?>
</div>

<!-- MODAL DETAIL -->
<div id="detailModal" class="modal">
  <div class="modal-box">
    <div class="modal-header">
      <h3>📋 Detail Pesanan</h3>
      <span class="close" onclick="closeModal()">&times;</span>
    </div>
    <div id="detailContent">
      <!-- Content akan diisi via JavaScript -->
    </div>
  </div>
</div>

<!-- ================= FOOTER ================= -->
<footer class="footer">
  <div class="footer-container">
    <div class="footer-col">
      <h3>BrangCut.HS Barbershop</h3>
      <p>Solusi perawatan rambut terbaik dengan layanan profesional dan produk berkualitas premium.</p>
    </div>
    <div class="footer-col">
      <h4>Menu</h4>
      <a href="index.php">Home</a>
      <a href="products.php">Product</a>
      <a href="booking.php">Booking</a>
      <a href="my-orders.php">My Orders</a>
      <a href="my-booking.php">My Booking</a>
      <a href="cart.php">Keranjang</a>
      <a href="login.php">Login</a>
    </div>
    <div class="footer-col">
      <h4>Kontak</h4>
      <p>📍 Bandung, Indonesia</p>
      <p>📞 0812-3456-7890</p>
      <p>✉️ haircare@email.com</p>
    </div>
    <div class="footer-col">
      <h4>Jam Operasional</h4>
      <p>Senin - Jumat : 09.00 - 21.00</p>
      <p>Sabtu - Minggu : 10.00 - 22.00</p>
    </div>
  </div>
  <div class="footer-bottom">
    © <?php echo date("Y"); ?> HairCare Barbershop. All rights reserved.
  </div>
</footer>

<!-- ================= WHATSAPP FLOAT BUTTON ================= -->
<a 
  href="https://wa.me/6281572861389?text=Halo%20saya%20ingin%20konsultasi"
  class="whatsapp-float"
  target="_blank">
  <span class="whatsapp-icon">💬</span> Chat WhatsApp
</a>

<script>
function viewDetail(orderId) {
  fetch(`get_order_detail.php?id=${orderId}`)
    .then(response => response.json())
    .then(data => {
      let html = `
        <div class="detail-row">
          <span class="detail-label">Order ID:</span>
          <span class="detail-value">#${String(data.order.id).padStart(5, '0')}</span>
        </div>
        <div class="detail-row">
          <span class="detail-label">Status:</span>
          <span class="detail-value">
            <span class="badge badge-${data.order.status}">
              ${data.order.status.charAt(0).toUpperCase() + data.order.status.slice(1)}
            </span>
          </span>
        </div>
        <div class="detail-row">
          <span class="detail-label">Nama Pembeli:</span>
          <span class="detail-value">${data.order.nama_pembeli}</span>
        </div>
        <div class="detail-row">
          <span class="detail-label">Email:</span>
          <span class="detail-value">${data.order.email}</span>
        </div>
        <div class="detail-row">
          <span class="detail-label">Telepon:</span>
          <span class="detail-value">${data.order.telepon}</span>
        </div>
        <div class="detail-row">
          <span class="detail-label">Alamat:</span>
          <span class="detail-value">${data.order.alamat}</span>
        </div>
        <div class="detail-row">
          <span class="detail-label">Metode Pembayaran:</span>
          <span class="detail-value">${data.order.metode_pembayaran}</span>
        </div>
        <div class="order-items">
          <h4 style="margin:0 0 10px; color:#111827;">Produk yang Dibeli:</h4>
      `;
      
      data.items.forEach(item => {
        html += `
          <div class="item-row">
            <span>${item.nama_produk} (x${item.qty})</span>
            <span>Rp ${parseInt(item.subtotal).toLocaleString('id-ID')}</span>
          </div>
        `;
      });
      
      html += `
        </div>
        <div class="detail-row" style="border-top:2px solid #e5e7eb; margin-top:10px; padding-top:15px; font-size:16px; font-weight:700;">
          <span class="detail-label">Total Pembayaran:</span>
          <span class="detail-value" style="color:#f97316; font-size:18px;">Rp ${parseInt(data.order.total_harga).toLocaleString('id-ID')}</span>
        </div>
      `;
      
      document.getElementById('detailContent').innerHTML = html;
      document.getElementById('detailModal').classList.add('show');
    })
    .catch(error => {
      alert('Error loading detail');
      console.error(error);
    });
}

function closeModal() {
  document.querySelectorAll('.modal').forEach(m => m.classList.remove('show'));
}

window.onclick = function(event) {
  if (event.target.classList.contains('modal')) {
    closeModal();
  }
}
</script>

</body>
</html>