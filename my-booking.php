<?php
session_start();
include "config/database.php";

// Cek apakah user sudah login
if (!isset($_SESSION['user_id'])) {
  header("Location: login.php");
  exit;
}

$user_id = $_SESSION['user_id'];

/* AMBIL DATA BOOKING USER */
$query = "SELECT 
    b.id,
    b.nama,
    b.tanggal,
    b.jam,
    b.layanan,
    b.keluhan,
    b.status,
    c.nama as nama_capster,
    c.keahlian as keahlian_capster,
    c.foto as foto_capster
  FROM bookings b
  LEFT JOIN capsters c ON b.capster_id = c.id
  WHERE b.user_id = '$user_id'
  ORDER BY b.id DESC";

$bookings = mysqli_query($conn, $query);

/* HITUNG CART */
$cartCount = isset($_SESSION['cart']) ? array_sum(array_column($_SESSION['cart'], 'qty')) : 0;

// Fungsi untuk foto placeholder
function getCapsterImage($foto, $nama) {
  if (!empty($foto) && file_exists("assets/img/capsters/" . $foto)) {
    return "assets/img/capsters/" . $foto;
  }
  return "https://ui-avatars.com/api/?name=" . urlencode($nama) . "&size=200&background=f97316&color=fff&bold=true";
}

// Fungsi status badge
function getStatusBadge($status) {
  $badges = [
    'pending' => ['text' => 'Menunggu Konfirmasi', 'class' => 'status-pending', 'icon' => '⏳'],
    'selesai' => ['text' => 'Selesai', 'class' => 'status-selesai', 'icon' => '✅'],
    'dibatalkan' => ['text' => 'Dibatalkan', 'class' => 'status-dibatalkan', 'icon' => '❌']
  ];
  
  return $badges[$status] ?? $badges['pending'];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>My Orders - BrangCut.HS</title>
  <style>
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

    /* NAVBAR */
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

    /* CONTAINER */
    .container {
      max-width: 1200px;
      margin: 0 auto;
      padding: 60px 40px;
    }

    .page-title {
      font-size: 36px;
      font-weight: 800;
      color: #111827;
      margin-bottom: 10px;
    }

    .page-subtitle {
      font-size: 16px;
      color: #6b7280;
      margin-bottom: 40px;
    }

    /* EMPTY STATE */
    .empty-state {
      text-align: center;
      padding: 80px 20px;
    }

    .empty-state-icon {
      font-size: 80px;
      margin-bottom: 20px;
    }

    .empty-state h3 {
      font-size: 24px;
      color: #374151;
      margin-bottom: 10px;
    }

    .empty-state p {
      color: #6b7280;
      margin-bottom: 30px;
    }

    .btn-primary {
      display: inline-block;
      padding: 14px 28px;
      background: linear-gradient(135deg, #f97316, #ea580c);
      color: white;
      text-decoration: none;
      border-radius: 12px;
      font-weight: 700;
      transition: all 0.3s;
      box-shadow: 0 4px 15px rgba(249, 115, 22, 0.3);
    }

    .btn-primary:hover {
      transform: translateY(-2px);
      box-shadow: 0 6px 20px rgba(249, 115, 22, 0.4);
    }

    /* BOOKING CARDS */
    .bookings-grid {
      display: grid;
      gap: 25px;
    }

    .booking-card {
      background: white;
      border-radius: 20px;
      box-shadow: 0 8px 24px rgba(0,0,0,0.08);
      overflow: hidden;
      transition: all 0.3s;
    }

    .booking-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 12px 32px rgba(249, 115, 22, 0.15);
    }

    .booking-header {
      background: linear-gradient(135deg, #fef3c7, #fed7aa);
      padding: 20px 25px;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .booking-id {
      font-size: 14px;
      font-weight: 700;
      color: #92400e;
    }

    .status-badge {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      padding: 8px 16px;
      border-radius: 20px;
      font-size: 13px;
      font-weight: 700;
    }

    .status-pending {
      background: #fef3c7;
      color: #92400e;
    }

    .status-selesai {
      background: #d1fae5;
      color: #065f46;
    }

    .status-dibatalkan {
      background: #fee2e2;
      color: #991b1b;
    }

    .booking-body {
      padding: 25px;
      display: grid;
      grid-template-columns: 140px 1fr;
      gap: 25px;
    }

    .capster-photo {
      width: 140px;
      height: 140px;
      border-radius: 16px;
      overflow: hidden;
      background: linear-gradient(135deg, #fed7aa, #fef3c7);
    }

    .capster-photo img {
      width: 100%;
      height: 100%;
      object-fit: cover;
    }

    .booking-details {
      display: flex;
      flex-direction: column;
      gap: 12px;
    }

    .detail-item {
      display: flex;
      align-items: flex-start;
      gap: 12px;
    }

    .detail-icon {
      font-size: 20px;
      width: 24px;
      flex-shrink: 0;
    }

    .detail-content {
      flex: 1;
    }

    .detail-label {
      font-size: 12px;
      color: #6b7280;
      margin-bottom: 2px;
      text-transform: uppercase;
      font-weight: 600;
    }

    .detail-value {
      font-size: 15px;
      color: #111827;
      font-weight: 600;
    }

    .capster-specialty {
      color: #f97316;
      font-size: 14px;
    }

    .booking-note {
      background: #f9fafb;
      padding: 15px;
      border-radius: 12px;
      margin-top: 10px;
    }

    .booking-note p {
      font-size: 14px;
      color: #6b7280;
      line-height: 1.6;
    }

    /* FOOTER */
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

    /* WHATSAPP BUTTON */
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

    /* RESPONSIVE */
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

      .page-title {
        font-size: 28px;
      }

      .booking-body {
        grid-template-columns: 1fr;
      }

      .capster-photo {
        width: 100%;
        height: 200px;
      }

      .footer-container {
        grid-template-columns: 1fr;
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

<!-- CONTAINER -->
<div class="container">
  <h1 class="page-title">Riwayat Booking Saya</h1>
  <p class="page-subtitle">Lihat semua booking dan status layanan Anda</p>

  <?php if(mysqli_num_rows($bookings) == 0): ?>
    <!-- EMPTY STATE -->
    <div class="empty-state">
      <div class="empty-state-icon">📋</div>
      <h3>Belum Ada Booking</h3>
      <p>Anda belum memiliki riwayat booking. Mulai booking sekarang untuk mendapatkan layanan terbaik!</p>
      <a href="booking.php" class="btn-primary">Booking Sekarang</a>
    </div>
  <?php else: ?>
    <!-- BOOKING CARDS -->
    <div class="bookings-grid">
      <?php while($booking = mysqli_fetch_assoc($bookings)): 
        $status = getStatusBadge($booking['status']);
      ?>
        <div class="booking-card">
          <!-- Header -->
          <div class="booking-header">
            <span class="booking-id">Booking #<?= str_pad($booking['id'], 4, '0', STR_PAD_LEFT) ?></span>
            <span class="status-badge <?= $status['class'] ?>">
              <?= $status['icon'] ?> <?= $status['text'] ?>
            </span>
          </div>

          <!-- Body -->
          <div class="booking-body">
            <!-- Capster Photo -->
            <div class="capster-photo">
              <img src="<?= getCapsterImage($booking['foto_capster'], $booking['nama_capster']) ?>" 
                   alt="<?= $booking['nama_capster'] ?>">
            </div>

            <!-- Details -->
            <div class="booking-details">
              <div class="detail-item">
                <div class="detail-icon">👤</div>
                <div class="detail-content">
                  <div class="detail-label">Nama</div>
                  <div class="detail-value"><?= $booking['nama'] ?></div>
                </div>
              </div>

              <div class="detail-item">
                <div class="detail-icon">✂️</div>
                <div class="detail-content">
                  <div class="detail-label">Capster</div>
                  <div class="detail-value"><?= $booking['nama_capster'] ?></div>
                  <div class="capster-specialty"><?= $booking['keahlian_capster'] ?></div>
                </div>
              </div>

              <div class="detail-item">
                <div class="detail-icon">📅</div>
                <div class="detail-content">
                  <div class="detail-label">Tanggal & Jam</div>
                  <div class="detail-value">
                    <?= date('d F Y', strtotime($booking['tanggal'])) ?> • <?= date('H:i', strtotime($booking['jam'])) ?>
                  </div>
                </div>
              </div>

              <div class="detail-item">
                <div class="detail-icon">💈</div>
                <div class="detail-content">
                  <div class="detail-label">Layanan</div>
                  <div class="detail-value"><?= $booking['layanan'] ?></div>
                </div>
              </div>

              <?php if($booking['keluhan']): ?>
                <div class="booking-note">
                  <div class="detail-label" style="margin-bottom: 8px;">📝 Catatan</div>
                  <p><?= $booking['keluhan'] ?></p>
                </div>
              <?php endif; ?>
            </div>
          </div>
        </div>
      <?php endwhile; ?>
    </div>
  <?php endif; ?>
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
<a href="https://wa.me/6281572861389?text=Halo%20saya%20ingin%20bertanya%20tentang%20booking"
   class="whatsapp-float" 
   target="_blank">
  <span>💬</span>
  Chat Konsultasi
</a>

</body>
</html>