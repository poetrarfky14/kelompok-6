<?php
session_start();
include "config/database.php";

// Cek apakah user sudah login
if (!isset($_SESSION['user_id'])) {
  header("Location: login.php");
  exit;
}

/* AMBIL DATA CAPSTER DARI DATABASE */
$capsters = mysqli_query($conn, "SELECT * FROM capsters ORDER BY rating DESC");

/* HITUNG CART */
$cartCount = isset($_SESSION['cart']) ? array_sum(array_column($_SESSION['cart'], 'qty')) : 0;

// Placeholder foto jika belum ada foto
function getCapsterImage($foto, $nama) {
  if (!empty($foto) && file_exists("assets/img/capsters/" . $foto)) {
    return "assets/img/capsters/" . $foto;
  }
  // Gunakan UI Avatars sebagai placeholder
  return "https://ui-avatars.com/api/?name=" . urlencode($nama) . "&size=400&background=f97316&color=fff&bold=true";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Booking Capster - BrangCut.HS</title>
  <style>
    /* =========================
       GLOBAL RESET
    ========================= */
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
      background: #f9fafb;
      color: #111827;
    }

    /* =========================
       NAVBAR
    ========================= */
    .navbar {
      background: white;
      padding: 16px 40px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      box-shadow: 0 2px 10px rgba(0,0,0,0.05);
      position: sticky;
      top: 0;
      z-index: 100;
    }

    .logo {
      font-size: 24px;
      font-weight: 800;
      color: #f97316;
    }

    .nav-right {
      display: flex;
      align-items: center;
      gap: 25px;
    }

    .nav-link {
      text-decoration: none;
      color: #374151;
      font-weight: 600;
      font-size: 15px;
      transition: color 0.3s;
    }

    .nav-link:hover {
      color: #f97316;
    }

    .cart-icon {
      position: relative;
      font-size: 20px;
    }

    .cart-badge {
      position: absolute;
      top: -8px;
      right: -10px;
      background: #f97316;
      color: white;
      border-radius: 50%;
      font-size: 11px;
      width: 20px;
      height: 20px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-weight: 700;
    }

    /* =========================
       CONTAINER
    ========================= */
    .container {
      max-width: 1400px;
      margin: 0 auto;
      padding: 60px 40px;
    }

    .section-title {
      font-size: 36px;
      font-weight: 800;
      text-align: center;
      color: #111827;
      margin-bottom: 12px;
    }

    .section-subtitle {
      font-size: 16px;
      color: #6b7280;
      text-align: center;
      margin-bottom: 50px;
    }

    /* =========================
       CAPSTER GRID
    ========================= */
    .capster-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(340px, 1fr));
      gap: 30px;
    }

    /* =========================
       CAPSTER CARD
    ========================= */
    .capster-card {
      background: white;
      border-radius: 20px;
      overflow: hidden;
      box-shadow: 0 8px 24px rgba(0,0,0,0.08);
      transition: all 0.3s ease;
      display: flex;
      flex-direction: column;
    }

    .capster-card:hover {
      transform: translateY(-10px);
      box-shadow: 0 16px 40px rgba(249, 115, 22, 0.2);
    }

    .capster-img {
      position: relative;
      width: 100%;
      height: 300px;
      background: linear-gradient(135deg, #fed7aa, #fef3c7);
      overflow: hidden;
    }

    .capster-img img {
      width: 100%;
      height: 100%;
      object-fit: cover;
    }

    .capster-badge {
      position: absolute;
      top: 15px;
      right: 15px;
      z-index: 10;
    }

    .badge-pro {
      background: #f97316;
      color: white;
      padding: 8px 16px;
      border-radius: 25px;
      font-size: 13px;
      font-weight: 700;
      box-shadow: 0 4px 12px rgba(249, 115, 22, 0.4);
    }

    /* =========================
       CAPSTER INFO
    ========================= */
    .capster-info {
      padding: 25px;
      display: flex;
      flex-direction: column;
      flex: 1;
    }

    .capster-name {
      font-size: 24px;
      font-weight: 800;
      color: #111827;
      margin-bottom: 8px;
    }

    .capster-specialty {
      font-size: 14px;
      color: #f97316;
      font-weight: 600;
      margin-bottom: 18px;
    }

    /* =========================
       STATS
    ========================= */
    .capster-stats {
      display: flex;
      gap: 20px;
      margin-bottom: 18px;
      padding-bottom: 18px;
      border-bottom: 2px solid #f3f4f6;
    }

    .stat-item {
      display: flex;
      align-items: center;
      gap: 8px;
    }

    .stat-icon {
      font-size: 18px;
    }

    .stat-value {
      font-size: 15px;
      font-weight: 700;
      color: #374151;
    }

    /* =========================
       BIO
    ========================= */
    .capster-bio {
      font-size: 14px;
      color: #6b7280;
      line-height: 1.7;
      margin-bottom: 18px;
      flex: 1;
    }

    /* =========================
       SCHEDULE
    ========================= */
    .capster-schedule {
      display: flex;
      align-items: center;
      gap: 10px;
      background: #fef3c7;
      padding: 12px 16px;
      border-radius: 12px;
      margin-bottom: 20px;
    }

    .schedule-icon {
      font-size: 18px;
    }

    .capster-schedule span:last-child {
      font-size: 13px;
      font-weight: 600;
      color: #92400e;
    }

    /* =========================
       BUTTON
    ========================= */
    .btn-booking {
      width: 100%;
      padding: 16px;
      background: linear-gradient(135deg, #f97316, #ea580c);
      color: white;
      border: none;
      border-radius: 12px;
      font-size: 16px;
      font-weight: 700;
      cursor: pointer;
      transition: all 0.3s ease;
      box-shadow: 0 4px 16px rgba(249, 115, 22, 0.3);
    }

    .btn-booking:hover {
      transform: translateY(-2px);
      box-shadow: 0 6px 20px rgba(249, 115, 22, 0.5);
    }

    .btn-booking:active {
      transform: translateY(0);
    }

    /* =========================
       FOOTER
    ========================= */
    .footer {
      background: #111827;
      color: #e5e7eb;
      padding: 50px 40px 20px;
      margin-top: 80px;
    }

    .footer-container {
      max-width: 1200px;
      margin: 0 auto;
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
      gap: 40px;
      margin-bottom: 30px;
    }

    .footer-col h3 {
      color: #f97316;
      font-size: 20px;
      margin-bottom: 15px;
    }

    .footer-col h4 {
      color: white;
      font-size: 18px;
      margin-bottom: 15px;
    }

    .footer-col p {
      font-size: 14px;
      color: #d1d5db;
      line-height: 1.8;
      margin-bottom: 8px;
    }

    .footer-col a {
      display: block;
      color: #d1d5db;
      text-decoration: none;
      font-size: 14px;
      margin-bottom: 10px;
      transition: all 0.3s;
    }

    .footer-col a:hover {
      color: #f97316;
      padding-left: 5px;
    }

    .footer-bottom {
      text-align: center;
      padding-top: 20px;
      border-top: 1px solid #374151;
      font-size: 14px;
      color: #9ca3af;
    }

    /* =========================
       WHATSAPP BUTTON
    ========================= */
    .whatsapp-float {
      position: fixed;
      bottom: 30px;
      right: 30px;
      background: #25d366;
      color: white;
      padding: 15px 25px;
      border-radius: 50px;
      text-decoration: none;
      display: flex;
      align-items: center;
      gap: 10px;
      font-weight: 700;
      font-size: 15px;
      box-shadow: 0 8px 20px rgba(37, 211, 102, 0.4);
      z-index: 999;
      transition: all 0.3s;
    }

    .whatsapp-float:hover {
      transform: translateY(-3px);
      box-shadow: 0 12px 28px rgba(37, 211, 102, 0.6);
    }

    .whatsapp-icon {
      font-size: 20px;
    }

    /* =========================
       RESPONSIVE
    ========================= */
    @media (max-width: 768px) {
      .navbar {
        padding: 12px 20px;
      }

      .nav-right {
        gap: 15px;
      }

      .container {
        padding: 40px 20px;
      }

      .section-title {
        font-size: 28px;
      }

      .capster-grid {
        grid-template-columns: 1fr;
        gap: 25px;
      }

      .footer-container {
        grid-template-columns: 1fr;
        gap: 30px;
      }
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

<!-- CAPSTER SECTION -->
<div class="container">
  <h1 class="section-title">Pilih Capster Profesional Kami</h1>
  <p class="section-subtitle">Semua capster kami berpengalaman dan terlatih untuk memberikan hasil terbaik</p>

  <div class="capster-grid">
    <?php while($capster = mysqli_fetch_assoc($capsters)): ?>
      <div class="capster-card">
        <div class="capster-img">
          <img src="<?= getCapsterImage($capster['foto'], $capster['nama']) ?>" alt="<?= $capster['nama'] ?>">
          <?php if($capster['rating'] >= 4.5): ?>
            <div class="capster-badge">
              <span class="badge-pro">⭐ Pro</span>
            </div>
          <?php endif; ?>
        </div>
        
        <div class="capster-info">
          <div class="capster-name"><?= $capster['nama'] ?></div>
          <div class="capster-specialty"><?= $capster['keahlian'] ?></div>
          
          <div class="capster-stats">
            <div class="stat-item">
              <span class="stat-icon">⭐</span>
              <span class="stat-value"><?= $capster['rating'] ?></span>
            </div>
            <div class="stat-item">
              <span class="stat-icon">✂️</span>
              <span class="stat-value"><?= $capster['pengalaman'] ?> tahun</span>
            </div>
          </div>

          <div class="capster-bio"><?= $capster['bio'] ?></div>

          <div class="capster-schedule">
            <span class="schedule-icon">🕒</span>
            <span><?= $capster['jadwal'] ?></span>
          </div>

          <form method="GET" action="detail-booking.php">
            <input type="hidden" name="capster_id" value="<?= $capster['id'] ?>">
            <button type="submit" class="btn-booking">Pilih & Booking</button>
          </form>
        </div>
      </div>
    <?php endwhile; ?>
  </div>
</div>

<!-- FOOTER -->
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
      <p>📞 0815-4568-8580</p>
      <p>✉️ brangcut@email.com</p>
    </div>

    <div class="footer-col">
      <h4>Jam Operasional</h4>
      <p>Senin - Jumat : 09.00 - 21.00</p>
      <p>Sabtu - Minggu : 10.00 - 22.00</p>
    </div>
  </div>

  <div class="footer-bottom">
    © <?php echo date("Y"); ?> BrangCut.HS Barbershop. All rights reserved.
  </div>
</footer>

<!-- WHATSAPP BUTTON -->
<a href="https://wa.me/6281572861389?text=Halo%20saya%20ingin%20booking%20barbershop" 
   class="whatsapp-float" 
   target="_blank">
  <span class="whatsapp-icon">💬</span>
  Chat Konsultasi
</a>

</body>
</html>