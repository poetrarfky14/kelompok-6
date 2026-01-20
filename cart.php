<?php
session_start();
include "config/database.php";

/* AMBIL DATA CART DARI SESSION */
$cart = $_SESSION['cart'] ?? [];
$total = 0;

/* HITUNG CART COUNT */
$cartCount = isset($_SESSION['cart']) ? array_sum(array_column($_SESSION['cart'], 'qty')) : 0;
?>
<!DOCTYPE html>
<html>
<head>
  <title>Keranjang</title>
  <link rel="stylesheet" href="assets/css/index.css">
  <style>
    .qty-control {
      display: flex;
      align-items: center;
      gap: 10px;
      background: #f3f4f6;
      padding: 5px 10px;
      border-radius: 8px;
    }
    .qty-btn {
      width: 30px;
      height: 30px;
      border: none;
      background: #f97316;
      color: white;
      border-radius: 6px;
      font-weight: 700;
      cursor: pointer;
      transition: 0.3s;
    }
    .qty-btn:hover {
      background: #ea580c;
    }
    .qty-number {
      font-weight: 700;
      min-width: 30px;
      text-align: center;
    }
    .checkout-section {
      background: white;
      padding: 30px;
      border-radius: 16px;
      box-shadow: 0 8px 20px rgba(0,0,0,0.06);
      margin-top: 30px;
    }
    .form-group {
      margin-bottom: 20px;
    }
    .form-group label {
      display: block;
      font-weight: 600;
      margin-bottom: 8px;
      color: #374151;
    }
    .form-input {
      width: 100%;
      padding: 12px;
      border: 1px solid #d1d5db;
      border-radius: 10px;
      font-size: 14px;
    }
    .form-input:focus {
      outline: none;
      border-color: #f97316;
      box-shadow: 0 0 0 3px rgba(249, 115, 22, 0.1);
    }
    .payment-options {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
      gap: 15px;
      margin-top: 10px;
    }
    .payment-option {
      position: relative;
    }
    .payment-option input[type="radio"] {
      position: absolute;
      opacity: 0;
    }
    .payment-label {
      display: block;
      padding: 15px;
      border: 2px solid #e5e7eb;
      border-radius: 10px;
      text-align: center;
      font-weight: 600;
      cursor: pointer;
      transition: 0.3s;
    }
    .payment-option input[type="radio"]:checked + .payment-label {
      border-color: #f97316;
      background: #fff7ed;
      color: #f97316;
    }
    .payment-label:hover {
      border-color: #f97316;
    }
    .checkout-btn {
      width: 100%;
      padding: 16px;
      background: linear-gradient(135deg, #f97316, #ea580c);
      color: white;
      border: none;
      border-radius: 12px;
      font-size: 16px;
      font-weight: 700;
      cursor: pointer;
      transition: 0.3s;
    }
    .checkout-btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 10px 25px rgba(249, 115, 22, 0.4);
    }
    .checkout-btn:disabled {
      background: #d1d5db;
      cursor: not-allowed;
      transform: none;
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
    <a href="my-orders.php" class="nav-link">My Order</a>
    <a href="my-booking.php" class="nav-link">My Booking</a>
    <a href="cart.php" class="nav-link cart-icon">
      🛒
      <span class="cart-badge"><?= $cartCount ?></span>
    </a>
    <a href="logout.php" class="nav-link">Logout</a>
  </div>
</div>

<!-- ================= CART CONTAINER ================= -->
<div class="cart-container">
  <div class="cart-title">🛒 Keranjang Belanja</div>

  <?php if (empty($cart)): ?>
    <div style="text-align:center; padding:60px 20px;">
      <div style="font-size:80px; margin-bottom:20px;">🛒</div>
      <h3 style="color:#6b7280; margin-bottom:10px;">Keranjang Belanja Kosong</h3>
      <p style="color:#9ca3af; margin-bottom:25px;">Yuk, mulai belanja produk perawatan rambut terbaik!</p>
      <a href="index.php" class="detail-btn">Belanja Sekarang</a>
    </div>
  <?php else: ?>
    <!-- CART ITEMS -->
    <?php foreach ($cart as $index => $item):
      $subtotal = $item['harga'] * $item['qty'];
      $total += $subtotal;
    ?>
      <div class="cart-item">
        <img src="assets/img/<?= $item['gambar'] ?>" alt="<?= $item['nama'] ?>">
        <div class="cart-name"><?= $item['nama'] ?></div>
        
        <!-- QTY CONTROL -->
        <div class="qty-control">
          <button class="qty-btn" onclick="updateQty(<?= $index ?>, -1)">-</button>
          <span class="qty-number"><?= $item['qty'] ?></span>
          <button class="qty-btn" onclick="updateQty(<?= $index ?>, 1)">+</button>
        </div>
        
        <div class="cart-price">Rp <?= number_format($subtotal,0,",",".") ?></div>
        <a href="remove_cart.php?index=<?= $index ?>" class="cart-remove" onclick="return confirm('Hapus produk dari keranjang?')">Hapus</a>
      </div>
    <?php endforeach; ?>

    <!-- TOTAL -->
    <div class="cart-total">
      <div style="display:flex; justify-content:space-between; align-items:center;">
        <span style="font-size:20px; font-weight:700;">Total Pembayaran:</span>
        <span style="font-size:28px; color:#f97316; font-weight:800;">Rp <?= number_format($total,0,",",".") ?></span>
      </div>
    </div>

    <!-- CHECKOUT FORM -->
    <div class="checkout-section">
      <h3 style="margin-bottom:25px; font-size:20px;">📋 Informasi Pengiriman</h3>
      
      <form method="POST" action="process_checkout.php" id="checkoutForm">
        <div class="form-group">
          <label>Nama Lengkap *</label>
          <input type="text" name="nama" class="form-input" placeholder="Masukkan nama lengkap" required>
        </div>

        <div class="form-group">
          <label>Email *</label>
          <input type="email" name="email" class="form-input" placeholder="email@example.com" required>
        </div>

        <div class="form-group">
          <label>Nomor Telepon *</label>
          <input type="tel" name="telepon" class="form-input" placeholder="08xxxxxxxxxx" required>
        </div>

        <div class="form-group">
          <label>Alamat Lengkap *</label>
          <textarea name="alamat" class="form-input" rows="3" placeholder="Jalan, RT/RW, Kelurahan, Kecamatan, Kota" required></textarea>
        </div>

        <div class="form-group">
          <label>Metode Pembayaran *</label>
          <div class="payment-options">
            <div class="payment-option">
              <input type="radio" name="metode_pembayaran" id="cod" value="COD" required>
              <label for="cod" class="payment-label">
                💵 COD<br><small style="font-size:11px;">Bayar di Tempat</small>
              </label>
            </div>
            <div class="payment-option">
              <input type="radio" name="metode_pembayaran" id="transfer" value="Transfer Bank">
              <label for="transfer" class="payment-label">
                🏦 Transfer<br><small style="font-size:11px;">Bank Transfer</small>
              </label>
            </div>
            <div class="payment-option">
              <input type="radio" name="metode_pembayaran" id="ewallet" value="E-Wallet">
              <label for="ewallet" class="payment-label">
                📱 E-Wallet<br><small style="font-size:11px;">OVO/GoPay/Dana</small>
              </label>
            </div>
            <div class="payment-option">
              <input type="radio" name="metode_pembayaran" id="qris" value="QRIS">
              <label for="qris" class="payment-label">
                📲 QRIS<br><small style="font-size:11px;">Scan & Pay</small>
              </label>
            </div>
          </div>
        </div>

        <input type="hidden" name="total" value="<?= $total ?>">

        <button type="submit" class="checkout-btn">
          🛍️ Checkout Sekarang - Rp <?= number_format($total,0,",",".") ?>
        </button>
      </form>
    </div>
  <?php endif; ?>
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
  href="https://wa.me/6281572861389?text=Halo%20saya%20ingin%20booking%20barbershop"
  class="whatsapp-float"
  target="_blank">
  <span class="whatsapp-icon">💬</span> Chat WhatsApp
</a>

<script>
function updateQty(index, change) {
  window.location.href = `update_cart.php?index=${index}&change=${change}`;
}
</script>

</body>
</html>