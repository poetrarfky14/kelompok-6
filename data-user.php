<?php
session_start();
include "config/database.php";

// Cek role admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
  header("Location: login.php");
  exit;
}

/* ======================
   PROSES CRUD USER
====================== */

// TAMBAH USER
if (isset($_POST['tambah'])) {
  $nama = $_POST['nama'];
  $email = $_POST['email'];
  $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
  $no_hp = $_POST['no_hp'];
  $role = $_POST['role'];
  
  mysqli_query($conn, "INSERT INTO users 
    (nama, email, password, no_hp, role)
    VALUES
    ('$nama', '$email', '$password', '$no_hp', '$role')");
  
  header("Location: data-user.php");
  exit;
}

// UPDATE USER
if (isset($_POST['edit']) && !empty($_POST['id'])) {
  $id = $_POST['id'];
  $nama = $_POST['nama'];
  $email = $_POST['email'];
  $no_hp = $_POST['no_hp'];
  $role = $_POST['role'];
  
  // Cek apakah password diubah
  if (!empty($_POST['password'])) {
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    mysqli_query($conn, "UPDATE users SET
      nama='$nama',
      email='$email',
      password='$password',
      no_hp='$no_hp',
      role='$role'
      WHERE id='$id'");
  } else {
    mysqli_query($conn, "UPDATE users SET
      nama='$nama',
      email='$email',
      no_hp='$no_hp',
      role='$role'
      WHERE id='$id'");
  }
  
  header("Location: data-user.php");
  exit;
}

// HAPUS USER
if (isset($_GET['hapus'])) {
  $id = $_GET['hapus'];
  
  // Cek apakah user ini adalah admin yang sedang login
  if ($id == $_SESSION['user_id']) {
    echo "<script>alert('Tidak dapat menghapus akun sendiri!'); window.location.href='data-user.php';</script>";
    exit;
  }
  
  mysqli_query($conn, "DELETE FROM users WHERE id='$id'");
  header("Location: data-user.php");
  exit;
}

/* =====================
   READ dengan SEARCH
===================== */
$search = isset($_GET['search']) ? $_GET['search'] : '';

if (!empty($search)) {
  $data = mysqli_query($conn, "SELECT * FROM users 
    WHERE nama LIKE '%$search%' 
    OR email LIKE '%$search%' 
    OR no_hp LIKE '%$search%'
    OR role LIKE '%$search%'
    ORDER BY id DESC");
} else {
  $data = mysqli_query($conn, "SELECT * FROM users ORDER BY id DESC");
}

// Hitung statistik
$total_users = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM users WHERE role='user'"));
$total_admin = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM users WHERE role='admin'"));
?>

<!DOCTYPE html>
<html>
<head>
  <title>Admin Dashboard - Data User</title>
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
    <h2>Manajemen User</h2>
    
    <!-- Stats Cards -->
    <div class="stats-grid">
      <div class="stat-card">
        <h3>Total User</h3>
        <p><?= $total_users ?></p>
      </div>
      <div class="stat-card">
        <h3>Total Admin</h3>
        <p style="color: #f97316;"><?= $total_admin ?></p>
      </div>
    </div>

    <!-- Search & Add Button -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; gap: 15px;">
      <form method="GET" style="flex: 1; max-width: 400px;">
        <div style="position: relative;">
          <input 
            type="text" 
            name="search" 
            class="search-input" 
            placeholder="🔍 Cari user (nama, email, no hp, role)..."
            value="<?= isset($_GET['search']) ? htmlspecialchars($_GET['search']) : '' ?>">
          <?php if(isset($_GET['search']) && !empty($_GET['search'])): ?>
            <a href="data-user.php" class="search-clear">✕</a>
          <?php endif; ?>
        </div>
      </form>
      <button class="btn btn-primary" onclick="openAdd()">+ Tambah User</button>
    </div>

    <?php if(isset($_GET['search']) && !empty($_GET['search'])): ?>
      <div class="search-info">
        Menampilkan hasil pencarian: <strong>"<?= htmlspecialchars($_GET['search']) ?>"</strong>
        (<?= mysqli_num_rows($data) ?> user ditemukan)
      </div>
    <?php endif; ?>
    
    <!-- TABLE -->
    <div class="table-box">
      <table>
        <thead>
          <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Email</th>
            <th>No HP</th>
            <th>Role</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php 
          $no = 1; 
          mysqli_data_seek($data, 0);
          while($row = mysqli_fetch_assoc($data)): 
          ?>
          <tr>
            <td><?= $no++ ?></td>
            <td><strong><?= $row['nama'] ?></strong></td>
            <td><?= $row['email'] ?></td>
            <td><?= $row['no_hp'] ?? '-' ?></td>
            <td>
              <?php if($row['role'] == 'admin'): ?>
                <span class="status-badge" style="background: #fef3c7; color: #92400e;">👑 Admin</span>
              <?php else: ?>
                <span class="status-badge" style="background: #e0e7ff; color: #3730a3;">👤 User</span>
              <?php endif; ?>
            </td>
            <td>
              <button
                type="button"
                class="btn btn-warning"
                onclick="openEdit(
                  '<?= $row['id'] ?>',
                  '<?= htmlspecialchars($row['nama'], ENT_QUOTES) ?>',
                  '<?= htmlspecialchars($row['email'], ENT_QUOTES) ?>',
                  '<?= htmlspecialchars($row['no_hp'] ?? '', ENT_QUOTES) ?>',
                  '<?= $row['role'] ?>'
                )">
                Edit
              </button>
              <?php if($row['id'] != $_SESSION['user_id']): ?>
                <a href="?hapus=<?= $row['id'] ?>" class="btn btn-danger" onclick="return confirm('Hapus user ini?')">Hapus</a>
              <?php endif; ?>
            </td>
          </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- MODAL TAMBAH -->
  <div id="addModal" class="modal">
    <div class="modal-box">
      <span class="close" onclick="closeModal()">&times;</span>
      <h3>Tambah User Baru</h3>
      <form method="POST">
        <input class="form-input" name="nama" placeholder="Nama Lengkap" required>
        <input class="form-input" name="email" type="email" placeholder="Email" required>
        <input class="form-input" name="password" type="password" placeholder="Password" required>
        <input class="form-input" name="no_hp" placeholder="No HP (opsional)">
        <select name="role" class="form-input" required>
          <option value="user">User</option>
          <option value="admin">Admin</option>
        </select>
        <button class="form-btn" type="submit" name="tambah">Simpan</button>
      </form>
    </div>
  </div>

  <!-- MODAL EDIT -->
  <div class="modal" id="editModal">
    <div class="modal-box">
      <span class="close" onclick="closeModal()">&times;</span>
      <h3>Edit User</h3>
      <form method="POST">
        <input type="hidden" name="id" id="edit_id">
        <input class="form-input" name="nama" id="edit_nama" placeholder="Nama Lengkap" required>
        <input class="form-input" name="email" id="edit_email" type="email" placeholder="Email" required>
        <input class="form-input" name="password" type="password" placeholder="Password Baru (kosongkan jika tidak diubah)">
        <input class="form-input" name="no_hp" id="edit_no_hp" placeholder="No HP">
        <select name="role" id="edit_role" class="form-input" required>
          <option value="user">User</option>
          <option value="admin">Admin</option>
        </select>
        <button class="form-btn" type="submit" name="edit">Update</button>
      </form>
    </div>
  </div>

</div>

<script>
function openAdd(){
  document.getElementById('addModal').classList.add('show');
}

function openEdit(id, nama, email, no_hp, role){
  document.getElementById('editModal').classList.add('show');
  document.getElementById('edit_id').value = id;
  document.getElementById('edit_nama').value = nama;
  document.getElementById('edit_email').value = email;
  document.getElementById('edit_no_hp').value = no_hp;
  document.getElementById('edit_role').value = role;
}

function closeModal(){
  document.querySelectorAll('.modal').forEach(m => m.classList.remove('show'));
}

window.onclick = function(event) {
  if (event.target.classList.contains('modal')) {
    closeModal();
  }
}

document.addEventListener('keydown', function(event) {
  if (event.key === 'Escape') {
    closeModal();
  }
});

// Auto-submit search
let searchTimeout;
const searchInput = document.querySelector('.search-input');
if (searchInput) {
  searchInput.addEventListener('input', function() {
    clearTimeout(searchTimeout);
    searchTimeout = setTimeout(() => {
      this.form.submit();
    }, 500);
  });
}
</script>
            
</body>
</html>