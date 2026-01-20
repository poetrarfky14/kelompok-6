<?php
session_start();
include "config/database.php";

if (isset($_POST['login'])) {
  $email = $_POST['email'];
  $pass = $_POST['password'];

  $q = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
  $u = mysqli_fetch_assoc($q);

  if ($u && password_verify($pass, $u['password'])) {
    $_SESSION['login'] = true;
    $_SESSION['user_id'] = $u['id'];
    $_SESSION['nama'] = $u['nama'];
    $_SESSION['role'] = $u['role'];

    if ($u['role'] == "admin") {
      header("Location: admin-dashboard.php");
    } else {
      header("Location: index.php");
    }
    exit;
  } else {
    $error = "Email atau password salah!";
  }
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Login</title>
  <link rel="stylesheet" href="assets/css/login.css">
</head>
<body class="auth-page">

<div class="auth-box">
  <h2>Login</h2>
  <?php if (isset($error)) echo "<p style='color:red;text-align:center;'>$error</p>"; ?>

  <form method="POST">
    <input type="email" name="email" class="auth-input" placeholder="Email" required>
    <input type="password" name="password" class="auth-input" placeholder="Password" required>
    <button name="login" class="auth-btn">Login</button>
  </form>

  <div class="auth-link">
    Belum punya akun? <a href="register.php">Daftar</a>
  </div>
</div>

</body>
</html>
