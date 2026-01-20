<?php
session_start();
include "config/database.php";

// Cek role admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
  header("Location: login.php");
  exit;
}

/* ======================
   PROSES CRUD BOOKING
====================== */

// UPDATE STATUS
if (isset($_POST['update_status'])) {
  $id = $_POST['id'];
  $status = $_POST['status'];
  
  mysqli_query($conn, "UPDATE bookings SET status='$status' WHERE id='$id'");
  
  header("Location: data-booking.php");
  exit;
}

// HAPUS
if (isset($_GET['hapus'])) {
  mysqli_query($conn, "DELETE FROM bookings WHERE id='$_GET[hapus]'");
  header("Location: data-booking.php");
  exit;
}

/* =====================
   READ DATA BOOKING dengan JOIN
===================== */
$query = "SELECT 
    b.id,
    b.nama,
    b.tanggal,
    b.jam,
    b.layanan,
    b.keluhan,
    b.status,
    u.nama as nama_user,
    u.email as email_user,
    c.nama as nama_capster,
    c.keahlian as keahlian_capster
  FROM bookings b
  LEFT JOIN users u ON b.user_id = u.id
  LEFT JOIN capsters c ON b.capster_id = c.id
  ORDER BY b.id DESC";

$data = mysqli_query($conn, $query);

// Hitung statistik
$total_booking = mysqli_num_rows($data);
$pending = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM bookings WHERE status='pending'"));
$selesai = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM bookings WHERE status='selesai'"));
$dibatalkan = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM bookings WHERE status='dibatalkan'"));
?>

<!DOCTYPE html>
<html>
<head>
  <title>Admin Dashboard - Data Booking</title>
  <meta charset="UTF-8">
  <link rel="stylesheet" href="assets/css/data-product.css">
</head>
<body>

<div class="admin-wrapper">

  <!-- Sidebar -->
  <div class="sidebar">
    <h2>Admin BrangCut.HS ✂</h2>
    <a href="admin-dashboard.php">Dashboard</a>
    <a href="data-booking.php">Data Booking</a>
    <a href="data-capster.php">Data Capster</a>
    <a href="data-user.php">Data User</a>
    <a href="data-product.php">Data Produk</a>
    <a href="data-pembeli.php">Data Pembeli</a>
    <a href="logout.php">Logout</a>
  </div>

  <!-- Main Content -->
  <div class="main-content">
    <h2>Manajemen Booking</h2>
    
    <!-- Stats Cards -->
    <div class="stats-grid">
      <div class="stat-card">
        <h3>Total Booking</h3>
        <p><?= $total_booking ?></p>
      </div>
      <div class="stat-card">
        <h3>Pending</h3>
        <p style="color: #f59e0b;"><?= $pending ?></p>
      </div>
      <div class="stat-card">
        <h3>Selesai</h3>
        <p style="color: #10b981;"><?= $selesai ?></p>
      </div>
      <div class="stat-card">
        <h3>Dibatalkan</h3>
        <p style="color: #ef4444;"><?= $dibatalkan ?></p>
      </div>
    </div>

    <!-- TABLE -->
    <div class="table-box">
      <table>
        <thead>
          <tr>
            <th>No</th>
            <th>Nama Customer</th>
            <th>Capster</th>
            <th>Tanggal</th>
            <th>Jam</th>
            <th>Layanan</th>
            <th>Catatan</th>
            <th>Status</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php 
          $no = 1; 
          mysqli_data_seek($data, 0); // Reset pointer
          while($row = mysqli_fetch_assoc($data)): 
          ?>
          <tr>
            <td><?= $no++ ?></td>
            <td>
              <strong><?= $row['nama'] ?></strong><br>
              <small style="color: #6b7280;">User: <?= $row['nama_user'] ?></small><br>
              <small style="color: #6b7280;"><?= $row['email_user'] ?></small>
            </td>
            <td>
              <strong><?= $row['nama_capster'] ?? '-' ?></strong><br>
              <small style="color: #f97316;"><?= $row['keahlian_capster'] ?? '-' ?></small>
            </td>
            <td><?= date('d/m/Y', strtotime($row['tanggal'])) ?></td>
            <td><?= date('H:i', strtotime($row['jam'])) ?></td>
            <td><?= $row['layanan'] ?? '-' ?></td>
            <td style="max-width: 200px;">
              <?= $row['keluhan'] ? substr($row['keluhan'], 0, 50) . '...' : '-' ?>
            </td>
            <td>
              <?php if($row['status'] == 'pending'): ?>
                <span class="status-badge status-pending">Pending</span>
              <?php elseif($row['status'] == 'selesai'): ?>
                <span class="status-badge status-selesai">Selesai</span>
              <?php else: ?>
                <span class="status-badge status-dibatalkan">Dibatalkan</span>
              <?php endif; ?>
            </td>
            <td>
              <button
                type="button"
                class="btn btn-warning"
                onclick="openEdit(
                  '<?= $row['id'] ?>',
                  '<?= $row['nama'] ?>',
                  '<?= $row['nama_user'] ?>',
                  '<?= $row['nama_capster'] ?? '-' ?>',
                  '<?= date('d/m/Y', strtotime($row['tanggal'])) ?>',
                  '<?= $row['jam'] ?>',
                  '<?= $row['layanan'] ?>',
                  '<?= htmlspecialchars($row['keluhan'], ENT_QUOTES) ?>',
                  '<?= $row['status'] ?>'
                )">
                Detail
              </button>
              <a href="?hapus=<?= $row['id'] ?>" class="btn btn-danger" onclick="return confirm('Hapus booking ini?')">Hapus</a>
            </td>
          </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- MODAL DETAIL & UPDATE STATUS -->
  <div class="modal" id="editModal">
    <div class="modal-box modal-large">
      <span class="close" onclick="closeModal()">&times;</span>
      <h3>Detail Booking</h3>
      
      <div class="booking-detail">
        <div class="detail-row">
          <label>Nama:</label>
          <span id="detail_nama">-</span>
        </div>
        <div class="detail-row">
          <label>User Account:</label>
          <span id="detail_user">-</span>
        </div>
        <div class="detail-row">
          <label>Capster:</label>
          <span id="detail_capster">-</span>
        </div>
        <div class="detail-row">
          <label>Tanggal:</label>
          <span id="detail_tanggal">-</span>
        </div>
        <div class="detail-row">
          <label>Jam:</label>
          <span id="detail_jam">-</span>
        </div>
        <div class="detail-row">
          <label>Layanan:</label>
          <span id="detail_layanan">-</span>
        </div>
        <div class="detail-row">
          <label>Catatan:</label>
          <span id="detail_keluhan">-</span>
        </div>
      </div>

      <form method="POST" style="margin-top: 25px;">
        <input type="hidden" name="id" id="edit_id">
        
        <div class="form-group">
          <label style="font-weight: 700; margin-bottom: 10px; display: block;">Update Status:</label>
          <select name="status" id="edit_status" class="form-input" required>
            <option value="pending">Pending</option>
            <option value="selesai">Selesai</option>
            <option value="dibatalkan">Dibatalkan</option>
          </select>
        </div>

        <button class="form-btn" type="submit" name="update_status">Update Status</button>
      </form>
    </div>
  </div>

</div>

<script>
function openEdit(id, nama, nama_user, capster, tanggal, jam, layanan, keluhan, status){
  document.getElementById('editModal').classList.add('show');
  document.getElementById('edit_id').value = id;
  document.getElementById('detail_nama').textContent = nama;
  document.getElementById('detail_user').textContent = nama_user;
  document.getElementById('detail_capster').textContent = capster;
  document.getElementById('detail_tanggal').textContent = tanggal;
  document.getElementById('detail_jam').textContent = jam;
  document.getElementById('detail_layanan').textContent = layanan;
  document.getElementById('detail_keluhan').textContent = keluhan || '-';
  document.getElementById('edit_status').value = status;
}

function closeModal(){
  document.querySelectorAll('.modal').forEach(m => m.classList.remove('show'));
}

// Close modal when clicking outside
window.onclick = function(event) {
  if (event.target.classList.contains('modal')) {
    closeModal();
  }
}

// Close modal with ESC key
document.addEventListener('keydown', function(event) {
  if (event.key === 'Escape') {
    closeModal();
  }
});
</script>
            
</body>
</html>