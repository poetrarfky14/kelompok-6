<?php
session_start();
include "config/database.php";

/* ======================
   PROSES CRUD
====================== */

// TAMBAH
if (isset($_POST['tambah'])) {
  $nama = $_POST['nama'];
  $harga = $_POST['harga'];
  $stok = $_POST['stok'];
  $rating = $_POST['rating'];
  $deskripsi = $_POST['deskripsi'];

  $gambar = $_FILES['gambar']['name'];
  $tmp = $_FILES['gambar']['tmp_name'];

  if (!empty($gambar)) {
    move_uploaded_file($tmp, "assets/img/" . $gambar);
  }

  mysqli_query($conn, "INSERT INTO products 
    (nama, harga, stok, rating, deskripsi, gambar)
    VALUES
    ('$nama','$harga','$stok','$rating','$deskripsi','$gambar')");
}

// UPDATE
if (isset($_POST['edit'])) {
  $id = $_POST['id'];
  $nama = $_POST['nama'];
  $harga = $_POST['harga'];
  $stok = $_POST['stok'];
  $rating = $_POST['rating'];
  $deskripsi = $_POST['deskripsi'];

  mysqli_query($conn, "UPDATE products SET
    nama='$nama',
    harga='$harga',
    stok='$stok',
    rating='$rating',
    deskripsi='$deskripsi'
    WHERE id='$id'");
}

// HAPUS
if (isset($_GET['hapus'])) {
  mysqli_query($conn, "DELETE FROM products WHERE id='$_GET[hapus]'");
  header("Location: data-product.php");
  exit;
}

/* =====================
   READ
===================== */
$data = mysqli_query($conn, "SELECT * FROM products ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html>
<head>
  <title>Admin Dashboard</title>
  <link rel="stylesheet" href="assets/css/data-product.css">
</head>
<body>

<div class="admin-wrapper">

  <!-- Sidebar -->
  <div class="sidebar">
    <h2>Admin BrangCut.HS ✂ </h2>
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
    <button class="btn btn-primary" onclick="openAdd()">+ Tambah Produk</button>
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
            <td><img src="uploads/products/<?= $row['gambar'] ?>" class="product-img"></td>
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
              <a href="?delete=<?= $row['id'] ?>" class="btn btn-danger" onclick="return confirm('Hapus produk ini?')">Hapus</a>
            </td>
          </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- ========== MODAL ADD ========== -->
  <div class="modal-bg" id="addModal">
  <div class="modal">
    <h3>Tambah Produk</h3>
    <form method="POST" enctype="multipart/form-data">
      <div class="form-group">
        <label>Nama Produk</label>
        <input type="text" name="nama" class="form-input" required>
      </div>

      <div class="form-group">
        <label>Harga</label>
        <input type="number" name="harga" class="form-input" required>
      </div>

      <div class="form-group">
        <label>Stok Produk</label>
        <input type="number" name="stok" class="form-input" required min="0">
      </div>

      <div class="form-group">
        <label>Rating</label>
        <input type="number" name="rating" min="1" max="5" step="0.1" class="form-input" required>
      </div>

      <div class="form-group">
        <label>Deskripsi</label>
        <textarea name="deskripsi" class="form-input" rows="3"></textarea>
      </div>

      <div class="form-group">
        <label>Gambar Produk</label>
        <input type="file" name="gambar" class="form-input" required>
      </div>

      <button name="add_product" class="form-btn">Simpan</button>
    </form>
  </div>

  <!-- ========== MODAL EDIT ========== -->
<div class="modal-bg" id="editModal">
  <div class="modal">
    <h3>Edit Produk</h3>
    <form method="POST" enctype="multipart/form-data">
      <input type="hidden" name="id" id="edit_id">

      <div class="form-group">
        <label>Nama </label>
        <input type="text" name="nama" id="edit_nama" class="form-input" required>
      </div>

      <div class="form-group">
        <label>Harga</label>
        <input type="number" name="harga" id="edit_harga" class="form-input" required>
      </div>

       <div class="form-group">
        <label>Stok Produk</label>
        <input type="number" name="stok" class="form-input" required min="0">
      </div>

      <div class="form-group">
        <label>Rating</label>
        <input type="number" name="rating" id="edit_rating" min="1" max="5" step="0.1" class="form-input" required>
      </div>

      <div class="form-group">
        <label>Deskripsi</label>
        <textarea name="deskripsi" id="edit_deskripsi" class="form-input" rows="3"></textarea>
      </div>

      <div class="form-group">
        <label>Ganti Gambar (opsional)</label>
        <input type="file" name="gambar" class="form-input">
      </div>

      <button name="update_product" class="form-btn">Update</button>
    </form>
  </div>
</div>
</div>
</div>
<script>
function openAdd(){
  document.getElementById('addModal').classList.add('show');
}

function openEdit(id,nama,harga,stok,deskripsi,rating){
  document.getElementById('editModal').classList.add('show');
  edit_id.value=id;
  edit_nama.value=nama;
  edit_harga.value=harga;
  edit_stok.value=stok;
  edit_deskripsi.value=deskripsi;
  edit_rating.value=rating;
}

function closeModal(){
  document.querySelectorAll('.modal').forEach(m => m.classList.remove('show'));
}
</script>
            
</body>
</html>
