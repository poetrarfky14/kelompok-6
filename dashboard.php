<?php
session_start();
if (!isset($_SESSION['login'])) header("Location: login.php");
?>

<h2>Dashboard User</h2>
<p>Selamat datang <?= $_SESSION['nama']; ?></p>
<a href="booking.php">Booking Konsultasi</a><br>
<a href="logout.php">Logout</a>
