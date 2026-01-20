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
$id = $_GET['id'];
$p = $products[$id];
?>
?>

<!DOCTYPE html>
<html>
<head>
  <title><?= $p['name'] ?></title>
  <link rel="stylesheet" href="assets/css/index.css">
</head>
<body>

<div class="navbar">
  <div class="logo">HairCare</div>
  <div class="nav-right">
    <a href="index.php" class="nav-link">Home</a>
    <a href="cart.php" class="nav-link cart-icon">🛒</a>
  </div>
</div>

<div class="detail-container">
  <div class="detail-img">
    <?php if(!empty($p['gambar'])): ?>
              <img src="assets/img/<?= $p['gambar'] ?>" alt="<?= $p['nama'] ?>">
            <?php else: ?>
              <img src="assets/img/default-product.jpg" alt="No Image">
            <?php endif; ?>
  </div>

  <div class="detail-info">
    <h2><?= $p['name'] ?></h2>
    <div class="detail-rating"><?= str_repeat("⭐", $p['rating']) ?></div>
    <div class="detail-price">Rp <?= number_format($p['price'],0,",",".") ?></div>
    <div class="detail-desc"><?= $p['desc'] ?></div>

    <form method="POST" action="add_to_cart.php">
      <input type="hidden" name="id" value="<?= $id ?>">
      <button class="detail-btn">Tambah ke Keranjang</button>
    </form>
  </div>
</div>

<!-- footer -->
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
  <span class="whatsapp-icon">💬</span> Konsultasi
</a>
</body>
</html>
