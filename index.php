<?php
session_start();
include "config/database.php";

/* AMBIL DATA PRODUK DARI DATABASE */
$query = mysqli_query($conn, "SELECT * FROM products ORDER BY created_at DESC LIMIT 4");
$products = [];
while($row = mysqli_fetch_assoc($query)) {
  $products[] = $row;
}

/* HITUNG CART */
$cartCount = isset($_SESSION['cart']) ? array_sum(array_column($_SESSION['cart'], 'qty')) : 0;
?>
<!DOCTYPE html>
<html>
<head>
  <title>HairCare Store</title>
  <link rel="stylesheet" href="assets/css/index.css">
</head>
<body>

<!-- ================= NAVBAR ================= -->
<div class="navbar">
  <div class="logo">BrangCut.HS ✂</div>
  <div class="nav-right">
    <a href="index.php" class="nav-link">Home</a>
    <a href="products.php" class="nav-link">Product</a>
    <a href="booking.php" class="nav-link">Booking</a>
    <a href="my-orders.php" class="nav-link">My orders</a>
    <a href="my-booking.php" class="nav-link">My Booking</a>
    <a href="cart.php" class="nav-link cart-icon">
      🛒
      <span class="cart-badge"><?= $cartCount ?></span>
    </a>
    <a href="logout.php" class="nav-link">Logout</a>
  </div>
</div>

<!-- ================= HERO ================= -->
<div class="hero">
  <div class="hero-text">
    <h1>Healthy Hair Starts Here</h1>
    <p>Produk perawatan rambut premium untuk rambut sehat, kuat, dan berkilau.</p>
    <button class="hero-btn" onclick="document.getElementById('products').scrollIntoView({behavior:'smooth'})">
      Belanja Sekarang
    </button>
  </div>
   <div class="hero-img">
    <img src="assets/img/login-side.jpg">
  </div>
</div>

<!-- ================= PRODUCTS ================= -->
<div class="container" id="products">
  <div class="section-title">Produk Terlaris</div>

  <div class="product-grid">
    <?php if(count($products) > 0): ?>
      <?php foreach ($products as $p): ?>
        <div class="product-card">
          <div class="product-img">
            <?php if(!empty($p['gambar'])): ?>
              <img src="assets/img/<?= $p['gambar'] ?>" alt="<?= $p['nama'] ?>">
            <?php else: ?>
              <img src="assets/img/default-product.jpg" alt="No Image">
            <?php endif; ?>
          </div>
          <div class="product-info">
            <div class="product-name"><?= $p['nama'] ?></div>
            <div class="product-rating">
              <?= str_repeat("⭐", (int)$p['rating']) ?>
            </div>
            <div class="product-price">Rp <?= number_format($p['harga'],0,",",".") ?></div>

            <div class="product-actions">
              <form method="POST" action="add_to_cart.php">
                <input type="hidden" name="id" value="<?= $p['id'] ?>">
                <input type="hidden" name="nama" value="<?= $p['nama'] ?>">
                <input type="hidden" name="harga" value="<?= $p['harga'] ?>">
                <input type="hidden" name="gambar" value="<?= $p['gambar'] ?>">
                <button type="submit" class="product-btn btn-cart">Keranjang</button>
              </form>

              <form method="GET" action="product-detail.php">
                <input type="hidden" name="id" value="<?= $p['id'] ?>">
                <!-- <button type="submit" class="product-btn btn-detail">Detail</button> -->
              </form>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    <?php else: ?>
      <p style="grid-column: 1/-1; text-align:center; color:#6b7280;">Belum ada produk tersedia</p>
    <?php endif; ?>
  </div>
</div>

<!-- ================= LOCATION MAP ================= -->
<div class="map-section">
  <div class="map-title">Lokasi Barbershop Kami</div>

  <a href="https://maps.app.goo.gl/giNCDGrRcuLzUEoS7" target="_blank" style="text-decoration:none;">
    <div class="map-container">
      <iframe 
        src="https://www.google.com/maps?q=-6.200000,106.816666&output=embed"
        width="100%"
        height="350"
        style="border:0;"
        loading="lazy">
      </iframe>
    </div>
  </a>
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
  <span class="whatsapp-icon">💬</span> Chat Konsultasi
</a>

</body>
</html>