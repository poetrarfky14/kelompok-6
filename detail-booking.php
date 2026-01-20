<?php
session_start();
include "config/database.php";

// Cek apakah user sudah login
if (!isset($_SESSION['user_id'])) {
  header("Location: login.php");
  exit;
}

// Ambil ID capster
$capster_id = $_GET['capster_id'] ?? 0;

// Ambil data capster
$result = mysqli_query($conn, "SELECT * FROM capsters WHERE id='$capster_id'");
$capster = mysqli_fetch_assoc($result);

if (!$capster) {
  header("Location: booking.php");
  exit;
}

// Proses booking
if (isset($_POST['booking'])) {
  $user_id = $_SESSION['user_id'];
  $nama = $_POST['nama'];
  $tanggal = $_POST['tanggal'];
  $jam = $_POST['jam'];
  $layanan = $_POST['layanan'];
  $keluhan = $_POST['keluhan'];

  // Insert ke database
  $insert = mysqli_query($conn, "INSERT INTO bookings 
    (user_id, capster_id, nama, tanggal, jam, layanan, keluhan, status) 
    VALUES 
    ('$user_id', '$capster_id', '$nama', '$tanggal', '$jam', '$layanan', '$keluhan', 'pending')");

  if ($insert) {
    // Redirect dengan pesan sukses
    echo "<script>
      alert('Booking berhasil! Silakan tunggu konfirmasi dari admin.');
      window.location.href = 'my-orders.php';
    </script>";
    exit;
  } else {
    echo "<script>
      alert('Booking gagal! Silakan coba lagi.');
    </script>";
  }
}

/* HITUNG CART */
$cartCount = isset($_SESSION['cart']) ? array_sum(array_column($_SESSION['cart'], 'qty')) : 0;

// Jam tersedia
$available_times = [
  "09:00", "10:00", "11:00", "12:00", "13:00", 
  "14:00", "15:00", "16:00", "17:00", "18:00", 
  "19:00", "20:00"
];

// Layanan tersedia
$services = [
  ["name" => "Haircut Regular", "price" => 35000],
  ["name" => "Haircut Premium", "price" => 50000],
  ["name" => "Haircut + Styling", "price" => 65000],
  ["name" => "Hair Coloring", "price" => 150000],
  ["name" => "Hair Treatment", "price" => 80000],
];

// Placeholder foto
function getCapsterImage($foto, $nama) {
  if (!empty($foto) && file_exists("assets/img/capsters/" . $foto)) {
    return "assets/img/capsters/" . $foto;
  }
  return "https://ui-avatars.com/api/?name=" . urlencode($nama) . "&size=400&background=f97316&color=fff&bold=true";
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Booking - <?= $capster['nama'] ?></title>
  <meta charset="UTF-8">
  <link rel="stylesheet" href="assets/css/detail-booking.css">
</head>
<body>

<!-- ================= NAVBAR ================= -->
<div class="navbar">
  <div class="logo">BrangCut.HS ✂️</div>
  <div class="nav-right">
    <a href="index.php" class="nav-link">Home</a>
    <a href="products.php" class="nav-link">Product</a>
    <a href="booking.php" class="nav-link">Booking</a>
    <a href="my-orders.php" class="nav-link">My orders</a>
    <a href="cart.php" class="nav-link cart-icon">
      🛒
      <span class="cart-badge"><?= $cartCount ?></span>
    </a>
    <a href="logout.php" class="nav-link">Logout</a>
  </div>
</div>

<!-- ================= BOOKING DETAIL ================= -->
<div class="booking-container">
  
  <!-- Capster Info Card -->
  <div class="capster-summary">
    <div class="summary-img">
      <img src="<?= getCapsterImage($capster['foto'], $capster['nama']) ?>" alt="<?= $capster['nama'] ?>">
    </div>
    <div class="summary-info">
      <h2><?= $capster['nama'] ?></h2>
      <p class="summary-specialty"><?= $capster['keahlian'] ?></p>
      <div class="summary-stats">
        <span>⭐ <?= $capster['rating'] ?></span>
        <span>✂️ <?= $capster['pengalaman'] ?> tahun</span>
      </div>
      <p class="summary-bio"><?= $capster['bio'] ?></p>
      <p class="summary-schedule">🕒 <?= $capster['jadwal'] ?></p>
    </div>
  </div>

  <!-- Booking Form -->
  <div class="booking-form-card">
    <h3>Form Booking</h3>
    <form method="POST">
      
      <!-- Input Nama -->
      <div class="form-group">
        <label>Nama Lengkap</label>
        <input type="text" name="nama" class="form-input" 
               placeholder="Masukkan nama Anda" required>
      </div>

      <!-- Pilih Tanggal -->
      <div class="form-group">
        <label>Pilih Tanggal</label>
        <input type="date" name="tanggal" class="form-input" 
               min="<?= date('Y-m-d') ?>" required>
      </div>

      <!-- Pilih Jam -->
      <div class="form-group">
        <label>Pilih Jam</label>
        <div class="time-slots">
          <?php foreach($available_times as $time): ?>
            <label class="time-slot">
              <input type="radio" name="jam" value="<?= $time ?>" required>
              <span><?= $time ?></span>
            </label>
          <?php endforeach; ?>
        </div>
      </div>

      <!-- Pilih Layanan -->
      <div class="form-group">
        <label>Pilih Layanan</label>
        <select name="layanan" class="form-input" required>
          <option value="">-- Pilih Layanan --</option>
          <?php foreach($services as $service): ?>
            <option value="<?= $service['name'] ?>">
              <?= $service['name'] ?> - Rp <?= number_format($service['price']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>

      <!-- Keluhan / Catatan -->
      <div class="form-group">
        <label>Catatan / Request Khusus</label>
        <textarea name="keluhan" class="form-input" rows="4" 
                  placeholder="Contoh: Saya ingin model undercut dengan fade..."></textarea>
      </div>

      <button type="submit" name="booking" class="btn-submit">
        Konfirmasi Booking
      </button>

      <a href="booking.php" class="btn-back">Kembali</a>
    </form>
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
      <a href="booking.php">Booking</a>
      <a href="products.php">Products</a>
      <a href="cart.php">Keranjang</a>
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

</body>
</html>