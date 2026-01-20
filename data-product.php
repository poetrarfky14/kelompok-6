<?php
session_start();
include "config/database.php";

/* ======================
   PROSES CRUD
====================== */

// TAMBAH
if (isset($_POST['tambah'])) {
  $nama = mysqli_real_escape_string($conn, $_POST['nama']);
  $harga = mysqli_real_escape_string($conn, $_POST['harga']);
  $stok = mysqli_real_escape_string($conn, $_POST['stok']);
  $rating = mysqli_real_escape_string($conn, $_POST['rating']);
  $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);

  $gambar = $_FILES['gambar']['name'];
  $tmp = $_FILES['gambar']['tmp_name'];
  
  if (!empty($gambar)) {
    // Sanitize filename
    $gambar = preg_replace("/[^a-zA-Z0-9._-]/", "", $gambar);
    move_uploaded_file($tmp, "assets/img/" . $gambar);
  }
    
  mysqli_query($conn, "INSERT INTO products 
    (nama, harga, stok, rating, deskripsi, gambar)
    VALUES
    ('$nama','$harga','$stok','$rating','$deskripsi','$gambar')");
  
  header("Location: data-product.php");
  exit;
}

// UPDATE
if (isset($_POST['edit']) && !empty($_POST['id'])) {
  $id = mysqli_real_escape_string($conn, $_POST['id']);
  $nama = mysqli_real_escape_string($conn, $_POST['nama']);
  $harga = mysqli_real_escape_string($conn, $_POST['harga']);
  $stok = mysqli_real_escape_string($conn, $_POST['stok']);
  $rating = mysqli_real_escape_string($conn, $_POST['rating']);
  $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);

  $tmp = $_FILES['gambar']['tmp_name'];
  $gambar = $_FILES['gambar']['name'];

  // Jika ada gambar baru
  if (!empty($gambar)) {
    // Sanitize filename
    $gambar = preg_replace("/[^a-zA-Z0-9._-]/", "", $gambar);
    move_uploaded_file($tmp, "assets/img/" . $gambar);
    mysqli_query($conn, "UPDATE products SET
      nama='$nama',
      harga='$harga',
      stok='$stok',
      rating='$rating',
      gambar='$gambar',
      deskripsi='$deskripsi'
      WHERE id='$id'");
  } else {
    // Jika tidak ada gambar baru, jangan update field gambar
    mysqli_query($conn, "UPDATE products SET
      nama='$nama',
      harga='$harga',
      stok='$stok',
      rating='$rating',
      deskripsi='$deskripsi'
      WHERE id='$id'");
  }
  
  header("Location: data-product.php");
  exit;
}

// HAPUS
if (isset($_GET['hapus'])) {
  $id = mysqli_real_escape_string($conn, $_GET['hapus']);
  mysqli_query($conn, "DELETE FROM products WHERE id='$id'");
  header("Location: data-product.php");
  exit;
}

/* =====================
   READ dengan SEARCH
===================== */
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';

if (!empty($search)) {
  $data = mysqli_query($conn, "SELECT * FROM products 
    WHERE nama LIKE '%$search%' 
    OR harga LIKE '%$search%' 
    OR stok LIKE '%$search%'
    ORDER BY id DESC");
} else {
  $data = mysqli_query($conn, "SELECT * FROM products ORDER BY id DESC");
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Admin Dashboard - Data Produk</title>
  <meta charset="UTF-8">
  <link rel="stylesheet" href="assets/css/data-product.css">
</head>
<body>

<div class="admin-wrapper">

  <!-- Sidebar -->
  <div class="sidebar">
    <h2>Admin BrangCut.HS ✂️</h2>
    <a href="admin-dashboard.php">Dashboard</a>
    <a href="data-booking.php">Data Booking</a>
    <a href="data-user.php">Data User</a>
    <a href="data-product.php">Data Produk</a>
    <a href="data-pembeli.php">Data Pembeli</a>
    <a href="logout.php">Logout</a>
  </div>

  <!-- Main Content -->
  <div class="main-content">
    <h2>Manajemen Produk</h2>
    <br>
    
    <!-- Search & Add Button -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; gap: 15px;">
      <form method="GET" style="flex: 1; max-width: 400px;">
        <div style="position: relative;">
          <input 
            type="text" 
            name="search" 
            class="search-input" 
            placeholder="🔍 Cari produk (nama, harga, stok)..."
            value="<?= isset($_GET['search']) ? htmlspecialchars($_GET['search']) : '' ?>">
          <?php if(isset($_GET['search']) && !empty($_GET['search'])): ?>
            <a href="data-product.php" class="search-clear">✕</a>
          <?php endif; ?>
        </div>
      </form>
      <button class="btn btn-primary" onclick="openAdd()">+ Tambah Produk</button>
    </div>

    <?php if(isset($_GET['search']) && !empty($_GET['search'])): ?>
      <div class="search-info">
        Menampilkan hasil pencarian: <strong>"<?= htmlspecialchars($_GET['search']) ?>"</strong>
        (<?= mysqli_num_rows($data) ?> produk ditemukan)
      </div>
    <?php endif; ?>
    
    <!-- TABLE -->
    <div class="table-box">
      <table>
        <thead>
          <tr>
            <th>No</th>
            <th>Gambar</th>
            <th>Nama</th>
            <th>Harga</th>
            <th>Stok</th>
            <th>Rating</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php $no=1; while($row=mysqli_fetch_assoc($data)): ?>
          <tr>
            <td><?= $no++ ?></td>
            <td>
                <?php if($row['gambar']): ?>
                  <img src="assets/img/<?= $row['gambar'] ?>" class="product-img" alt="<?= $row['nama'] ?>">
                <?php else: ?>
                  -
                <?php endif; ?>
            </td>
            <td><?= $row['nama'] ?></td>
            <td>Rp<?= number_format($row['harga']) ?></td>
            <td><?= $row['stok'] ?></td>
            <td><?= $row['rating'] ?> ⭐</td>
            <td>
              <button
                type="button"
                class="btn btn-warning"
                onclick="openEdit(
                  '<?= $row['id'] ?>',
                  '<?= htmlspecialchars($row['nama'], ENT_QUOTES) ?>',
                  '<?= $row['harga'] ?>',
                  '<?= $row['stok'] ?>',
                  '<?= htmlspecialchars($row['deskripsi'], ENT_QUOTES) ?>',
                  '<?= $row['rating'] ?>'
                )">
                Edit
              </button>
              <a href="?hapus=<?= $row['id'] ?>" class="btn btn-danger" onclick="return confirm('Hapus produk ini?')">Hapus</a>
            </td>
          </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- MODAL ADD -->
  <div id="addModal" class="modal">
    <div class="modal-box">
      <span class="close" onclick="closeModal()">&times;</span>
      <h3>Tambah Produk Baru</h3>
      <form method="POST" enctype="multipart/form-data">
        <input class="form-input" name="nama" placeholder="Nama Produk" required>
        <input class="form-input" name="harga" type="number" placeholder="Harga" required>
        <input class="form-input" name="stok" type="number" placeholder="Stok" required>
        <input class="form-input" name="rating" type="number" step="0.1" placeholder="Rating (0-5)">
        <textarea class="form-input" name="deskripsi" placeholder="Deskripsi produk..."></textarea>
        <input class="form-input" type="file" name="gambar" accept="image/*" required>
        <button class="form-btn" type="submit" name="tambah">Simpan</button>
      </form>
    </div>
  </div>

  <!-- MODAL EDIT -->
  <div class="modal" id="editModal">
    <div class="modal-box">
      <span class="close" onclick="closeModal()">&times;</span>
      <h3>Edit Produk</h3>
      <form method="POST" enctype="multipart/form-data">
        <input type="hidden" name="id" id="edit_id">
        <input class="form-input" name="nama" id="edit_nama" placeholder="Nama Produk" required>
        <input class="form-input" name="harga" id="edit_harga" type="number" placeholder="Harga" required>
        <input class="form-input" name="stok" id="edit_stok" type="number" placeholder="Stok" required>
        <input class="form-input" name="rating" id="edit_rating" type="number" step="0.1" placeholder="Rating">
        <textarea class="form-input" name="deskripsi" id="edit_deskripsi" placeholder="Deskripsi"></textarea>
        <input type="file" name="gambar" class="form-input" accept="image/*">
        <small style="color: #6b7280; display: block; margin-bottom: 10px;">*Kosongkan jika tidak ingin mengubah gambar</small>
        <button class="form-btn" type="submit" name="edit">Update</button>              
      </form>
    </div>
  </div>

</div>

<script>
function openAdd(){
  document.getElementById('addModal').classList.add('show');
}

function openEdit(id, nama, harga, stok, deskripsi, rating){
  document.getElementById('editModal').classList.add('show');
  document.getElementById('edit_id').value = id;
  document.getElementById('edit_nama').value = nama;
  document.getElementById('edit_harga').value = harga;
  document.getElementById('edit_stok').value = stok;
  document.getElementById('edit_deskripsi').value = deskripsi;
  document.getElementById('edit_rating').value = rating;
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

// Auto-submit search form dengan delay (debounce)
let searchTimeout;
const searchInput = document.querySelector('.search-input');
if (searchInput) {
  searchInput.addEventListener('input', function() {
    clearTimeout(searchTimeout);
    searchTimeout = setTimeout(() => {
      this.form.submit();
    }, 500); // Submit setelah 500ms user berhenti mengetik
  });
}
</script>
            
</body>
</html>