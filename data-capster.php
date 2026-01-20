<?php
session_start();
include "config/database.php";

// Cek role admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
  header("Location: login.php");
  exit;
}

/* ======================
   PROSES CRUD CAPSTER
====================== */

// TAMBAH
if (isset($_POST['tambah'])) {
  $nama = $_POST['nama'];
  $keahlian = $_POST['keahlian'];
  $bio = $_POST['bio'];
  $pengalaman = $_POST['pengalaman'];
  $rating = $_POST['rating'];
  $jadwal = $_POST['jadwal'];

  $foto = $_FILES['foto']['name'];
  $tmp = $_FILES['foto']['tmp_name'];
  
  if (!empty($foto)) {
    move_uploaded_file($tmp, "assets/img/capsters/" . $foto);
  }
    
  mysqli_query($conn, "INSERT INTO capsters 
    (nama, keahlian, bio, pengalaman, rating, jadwal, foto)
    VALUES
    ('$nama','$keahlian','$bio','$pengalaman','$rating','$jadwal','$foto')");
  
  header("Location: data-capster.php");
  exit;
}

// UPDATE
if (isset($_POST['edit']) && !empty($_POST['id'])) {
  $id = $_POST['id'];
  $nama = $_POST['nama'];
  $keahlian = $_POST['keahlian'];
  $bio = $_POST['bio'];
  $pengalaman = $_POST['pengalaman'];
  $rating = $_POST['rating'];
  $jadwal = $_POST['jadwal'];

  $tmp = $_FILES['foto']['tmp_name'];
  $foto = $_FILES['foto']['name'];

  if (!empty($foto)) {
    move_uploaded_file($tmp, "assets/img/capsters/" . $foto);
    mysqli_query($conn, "UPDATE capsters SET
      nama='$nama',
      keahlian='$keahlian',
      bio='$bio',
      pengalaman='$pengalaman',
      rating='$rating',
      jadwal='$jadwal',
      foto='$foto'
      WHERE id='$id'");
  } else {
    mysqli_query($conn, "UPDATE capsters SET
      nama='$nama',
      keahlian='$keahlian',
      bio='$bio',
      pengalaman='$pengalaman',
      rating='$rating',
      jadwal='$jadwal'
      WHERE id='$id'");
  }
  
  header("Location: data-capster.php");
  exit;
}

// HAPUS
if (isset($_GET['hapus'])) {
  mysqli_query($conn, "DELETE FROM capsters WHERE id='$_GET[hapus]'");
  header("Location: data-capster.php");
  exit;
}

/* =====================
   READ DATA CAPSTER
===================== */
$data = mysqli_query($conn, "SELECT * FROM capsters ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html>
<head>
  <title>Admin Dashboard - Data Capster</title>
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
    <h2>Manajemen Capster</h2>
    <br>
    <button class="btn btn-primary" onclick="openAdd()">+ Tambah Capster</button>
    
    <!-- TABLE -->
    <div class="table-box">
      <table>
        <thead>
          <tr>
            <th>No</th>
            <th>Foto</th>
            <th>Nama</th>
            <th>Keahlian</th>
            <th>Pengalaman</th>
            <th>Rating</th>
            <th>Jadwal</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php $no=1; while($row=mysqli_fetch_assoc($data)): ?>
          <tr>
            <td><?= $no++ ?></td>
            <td>
                <?php if($row['foto']): ?>
                  <img src="assets/img/capsters/<?= $row['foto'] ?>" class="product-img" alt="<?= $row['nama'] ?>">
                <?php else: ?>
                  -
                <?php endif; ?>
            </td>
            <td><?= $row['nama'] ?></td>
            <td><?= $row['keahlian'] ?></td>
            <td><?= $row['pengalaman'] ?> tahun</td>
            <td><?= $row['rating'] ?> ⭐</td>
            <td><?= $row['jadwal'] ?></td>
            <td>
              <button
                type="button"
                class="btn btn-warning"
                onclick="openEdit(
                  '<?= $row['id'] ?>',
                  '<?= htmlspecialchars($row['nama'], ENT_QUOTES) ?>',
                  '<?= htmlspecialchars($row['keahlian'], ENT_QUOTES) ?>',
                  '<?= htmlspecialchars($row['bio'], ENT_QUOTES) ?>',
                  '<?= $row['pengalaman'] ?>',
                  '<?= $row['rating'] ?>',
                  '<?= htmlspecialchars($row['jadwal'], ENT_QUOTES) ?>'
                )">
                Edit
              </button>
              <a href="?hapus=<?= $row['id'] ?>" class="btn btn-danger" onclick="return confirm('Hapus capster ini?')">Hapus</a>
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
      <h3>Tambah Capster Baru</h3>
      <form method="POST" enctype="multipart/form-data">
        <input class="form-input" name="nama" placeholder="Nama Capster" required>
        <input class="form-input" name="keahlian" placeholder="Keahlian (contoh: Specialist Fade & Undercut)" required>
        <textarea class="form-input" name="bio" placeholder="Bio / Deskripsi singkat" required></textarea>
        <input class="form-input" name="pengalaman" type="number" placeholder="Pengalaman (tahun)" required>
        <input class="form-input" name="rating" type="number" step="0.1" min="0" max="5" placeholder="Rating (0-5)" required>
        <input class="form-input" name="jadwal" placeholder="Jadwal (contoh: Senin - Jumat, 09:00 - 21:00)" required>
        <input class="form-input" type="file" name="foto" accept="image/*" required>
        <button class="form-btn" type="submit" name="tambah">Simpan</button>
      </form>
    </div>
  </div>

  <!-- MODAL EDIT -->
  <div class="modal" id="editModal">
    <div class="modal-box">
      <span class="close" onclick="closeModal()">&times;</span>
      <h3>Edit Capster</h3>
      <form method="POST" enctype="multipart/form-data">
        <input type="hidden" name="id" id="edit_id">
        <input class="form-input" name="nama" id="edit_nama" placeholder="Nama Capster" required>
        <input class="form-input" name="keahlian" id="edit_keahlian" placeholder="Keahlian" required>
        <textarea class="form-input" name="bio" id="edit_bio" placeholder="Bio / Deskripsi"></textarea>
        <input class="form-input" name="pengalaman" id="edit_pengalaman" type="number" placeholder="Pengalaman (tahun)" required>
        <input class="form-input" name="rating" id="edit_rating" type="number" step="0.1" min="0" max="5" placeholder="Rating" required>
        <input class="form-input" name="jadwal" id="edit_jadwal" placeholder="Jadwal" required>
        <input type="file" name="foto" class="form-input" accept="image/*">
        <small style="color: #6b7280; display: block; margin-bottom: 10px;">*Kosongkan jika tidak ingin mengubah foto</small>
        <button class="form-btn" type="submit" name="edit">Update</button>              
      </form>
    </div>
  </div>

</div>

<script>
function openAdd(){
  document.getElementById('addModal').classList.add('show');
}

function openEdit(id, nama, keahlian, bio, pengalaman, rating, jadwal){
  document.getElementById('editModal').classList.add('show');
  document.getElementById('edit_id').value = id;
  document.getElementById('edit_nama').value = nama;
  document.getElementById('edit_keahlian').value = keahlian;
  document.getElementById('edit_bio').value = bio;
  document.getElementById('edit_pengalaman').value = pengalaman;
  document.getElementById('edit_rating').value = rating;
  document.getElementById('edit_jadwal').value = jadwal;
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