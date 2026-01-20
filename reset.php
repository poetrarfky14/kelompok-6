<?php
include "config/database.php";

$pass = password_hash("123456", PASSWORD_DEFAULT);
mysqli_query($conn, "UPDATE users SET password='$pass' WHERE email='admin@haircare.com'");

echo "Password admin sekarang: 123456";
?>
