<?php
include "config/database.php";

if (isset($_POST['register'])) {
  $nama = $_POST['nama'];
  $email = $_POST['email'];
  $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

  $cek = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
  if (mysqli_num_rows($cek) > 0) {
    $error = "Email sudah terdaftar!";
  } else {
    mysqli_query($conn, "INSERT INTO users VALUES ('','$nama','$email','$password','user')");
    header("Location: login.php");
    exit;
  }
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Register</title>
  <link rel="stylesheet" href="assets/css/login.css">
</head>
<body class="auth-page">

<div class="auth-box">
  <h2>Daftar Akun</h2>
  <?php if (isset($error)) echo "<p style='color:red;text-align:center;'>$error</p>"; ?>

  <form method="POST">
    <input type="text" name="nama" class="auth-input" placeholder="Nama Lengkap" required>
    <input type="email" name="email" class="auth-input" placeholder="Email" required>
    <input type="password" name="password" class="auth-input" placeholder="Password" required>
    <button name="register" class="auth-btn">Daftar</button>
  </form>

  <div class="auth-link">
    Sudah punya akun? <a href="login.php">Login</a>
  </div>
</div>

</body>
</html>
