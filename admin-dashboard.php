<?php
session_start();
include "config/database.php";
if ($_SESSION['role'] != "admin") header("Location: login.php");

$data = mysqli_query($conn,"SELECT b.*, u.nama FROM bookings b JOIN users u ON b.user_id=u.id");
?>

<!DOCTYPE html>
<html>
<head>
  <title>Admin Dashboard</title>
  <link rel="stylesheet" href="assets/css/admin.css">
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
    <h1>Dashboard</h1>

    <div class="stats-grid">
      <div class="stat-card">
        <h3>Total Booking</h3>
        <p><?= mysqli_num_rows($data); ?></p>
      </div>
      <div class="stat-card">
        <h3>Status Pending</h3>
        <p>
          <?php
          $p = mysqli_query($conn,"SELECT * FROM bookings WHERE status='pending'");
          echo mysqli_num_rows($p);
          ?>
        </p>
      </div>
    </div>

    <div class="table-box">
      <table>
        <tr>
          <th>Nama</th>
          <th>Tanggal</th>
          <th>Jam</th>
          <th>Keluhan</th>
          <th>Status</th>
        </tr>
        <?php while($d=mysqli_fetch_assoc($data)){ ?>
        <tr>
          <td><?= $d['nama']; ?></td>
          <td><?= $d['tanggal']; ?></td>
          <td><?= $d['jam']; ?></td>
          <td><?= $d['keluhan']; ?></td>
          <td class="status-<?= $d['status']; ?>">
            <?= ucfirst($d['status']); ?>
          </td>
        </tr>
        <?php } ?>
      </table>
    </div>

    <!-- <a href="logout.php" class="btn-logout">Logout</a> -->
  </div>

</div>

</body>
</html>
