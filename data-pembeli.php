<?php
session_start();
include "config/database.php";
if (!isset($_SESSION['role']) || $_SESSION['role'] != "admin") {
  header("Location: login.php");
  exit;
}

/* PROSES UPDATE STATUS */
if (isset($_POST['update_status'])) {
  $order_id = $_POST['order_id'];
  $status = $_POST['status'];
  
  mysqli_query($conn, "UPDATE orders SET status='$status' WHERE id='$order_id'");
  header("Location: data-pembeli.php");
  exit;
}

/* PENCARIAN DATA ORDERS */
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';
$filter_status = isset($_GET['status']) ? mysqli_real_escape_string($conn, $_GET['status']) : '';

$query = "SELECT o.*, 
  (SELECT COUNT(*) FROM order_items WHERE order_id = o.id) as total_items
  FROM orders o 
  WHERE 1=1";

// Filter pencarian
if (!empty($search)) {
  $query .= " AND (o.nama_pembeli LIKE '%$search%' 
              OR o.email LIKE '%$search%' 
              OR o.telepon LIKE '%$search%'
              OR o.id LIKE '%$search%')";
}

// Filter status
if (!empty($filter_status)) {
  $query .= " AND o.status = '$filter_status'";
}

$query .= " ORDER BY o.created_at DESC";
$data = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>
  <title>Admin Dashboard</title>
  <link rel="stylesheet" href="assets/css/admin.css">
  <style>
    /* Search Section */
    .search-section {
      background: white;
      padding: 20px 25px;
      border-radius: 16px;
      box-shadow: 0 6px 15px rgba(0,0,0,0.08);
      margin-bottom: 20px;
      display: flex;
      gap: 15px;
      align-items: center;
      flex-wrap: wrap;
    }
    .search-box {
      flex: 1;
      min-width: 250px;
      position: relative;
    }
    .search-input {
      width: 100%;
      padding: 12px 45px 12px 15px;
      border: 2px solid #e5e7eb;
      border-radius: 10px;
      font-size: 14px;
      transition: 0.3s;
    }
    .search-input:focus {
      outline: none;
      border-color: #f97316;
      box-shadow: 0 0 0 3px rgba(249, 115, 22, 0.1);
    }
    .search-btn {
      position: absolute;
      right: 8px;
      top: 50%;
      transform: translateY(-50%);
      background: #f97316;
      color: white;
      border: none;
      padding: 8px 15px;
      border-radius: 8px;
      cursor: pointer;
      font-weight: 600;
      transition: 0.3s;
    }
    .search-btn:hover {
      background: #ea580c;
    }
    .filter-box {
      min-width: 200px;
    }
    .filter-select {
      width: 100%;
      padding: 12px 15px;
      border: 2px solid #e5e7eb;
      border-radius: 10px;
      font-size: 14px;
      background: white;
      cursor: pointer;
      transition: 0.3s;
    }
    .filter-select:focus {
      outline: none;
      border-color: #f97316;
    }
    .reset-btn {
      padding: 12px 20px;
      background: #6b7280;
      color: white;
      border: none;
      border-radius: 10px;
      font-weight: 600;
      cursor: pointer;
      transition: 0.3s;
      white-space: nowrap;
    }
    .reset-btn:hover {
      background: #4b5563;
    }
    .search-info {
      width: 100%;
      padding: 10px;
      background: #eff6ff;
      border-left: 4px solid #3b82f6;
      border-radius: 6px;
      font-size: 14px;
      color: #1e40af;
    }
    
    .badge {
      padding: 6px 12px;
      border-radius: 20px;
      font-size: 12px;
      font-weight: 700;
      display: inline-block;
    }
    .badge-pending {
      background: #fef3c7;
      color: #92400e;
    }
    .badge-diproses {
      background: #dbeafe;
      color: #1e40af;
    }
    .badge-dikirim {
      background: #e0e7ff;
      color: #4338ca;
    }
    .badge-selesai {
      background: #d1fae5;
      color: #065f46;
    }
    .badge-dibatalkan {
      background: #fee2e2;
      color: #991b1b;
    }
    .btn-action {
      padding: 6px 12px;
      border-radius: 6px;
      border: none;
      font-size: 12px;
      font-weight: 600;
      cursor: pointer;
      margin: 2px;
      transition: 0.3s;
    }
    .btn-view {
      background: #3b82f6;
      color: white;
    }
    .btn-view:hover {
      background: #2563eb;
    }
    .btn-status {
      background: #10b981;
      color: white;
    }
    .btn-status:hover {
      background: #059669;
    }
    
    /* Modal Styles */
    .modal {
      position: fixed;
      inset: 0;
      background: rgba(0,0,0,0.5);
      display: none;
      justify-content: center;
      align-items: center;
      z-index: 9999;
    }
    .modal.show {
      display: flex !important;
    }
    .modal-box {
      background: white;
      padding: 30px;
      border-radius: 16px;
      max-width: 600px;
      width: 90%;
      max-height: 80vh;
      overflow-y: auto;
      box-shadow: 0 20px 50px rgba(0,0,0,0.3);
    }
    .modal-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 20px;
      padding-bottom: 15px;
      border-bottom: 2px solid #e5e7eb;
    }
    .close {
      font-size: 28px;
      font-weight: 700;
      color: #6b7280;
      cursor: pointer;
      line-height: 1;
    }
    .close:hover {
      color: #ef4444;
    }
    .detail-row {
      display: flex;
      justify-content: space-between;
      padding: 10px 0;
      border-bottom: 1px solid #f3f4f6;
    }
    .detail-label {
      color: #6b7280;
      font-weight: 600;
    }
    .detail-value {
      color: #111827;
      text-align: right;
    }
    .item-list {
      margin: 20px 0;
      padding: 15px;
      background: #f9fafb;
      border-radius: 8px;
    }
    .item-row {
      padding: 8px 0;
      display: flex;
      justify-content: space-between;
      font-size: 14px;
    }
  </style>
</head>
<body>

<div class="admin-wrapper">

  <!-- Sidebar -->
  <div class="sidebar">
    <h2>Admin BrangCut.HS ✂ </h2>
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
    <h1>Data Pembeli</h1>
    
    <!-- SEARCH SECTION -->
    <div class="search-section">
      <form method="GET" style="display:contents;">
        <div class="search-box">
          <input 
            type="text" 
            name="search" 
            class="search-input" 
            placeholder="🔍 Cari nama, email, telepon, atau Order ID..."
            value="<?= isset($_GET['search']) ? htmlspecialchars($_GET['search']) : '' ?>">
          <button type="submit" class="search-btn">Cari</button>
        </div>
        
        <div class="filter-box">
          <select name="status" class="filter-select" onchange="this.form.submit()">
            <option value="">Semua Status</option>
            <option value="pending" <?= $filter_status == 'pending' ? 'selected' : '' ?>>Pending</option>
            <option value="diproses" <?= $filter_status == 'diproses' ? 'selected' : '' ?>>Diproses</option>
            <option value="dikirim" <?= $filter_status == 'dikirim' ? 'selected' : '' ?>>Dikirim</option>
            <option value="selesai" <?= $filter_status == 'selesai' ? 'selected' : '' ?>>Selesai</option>
            <option value="dibatalkan" <?= $filter_status == 'dibatalkan' ? 'selected' : '' ?>>Dibatalkan</option>
          </select>
        </div>
        
        <?php if (!empty($search) || !empty($filter_status)): ?>
          <a href="data-pembeli.php" class="reset-btn">🔄 Reset</a>
        <?php endif; ?>
      </form>
      
      <?php if (!empty($search) || !empty($filter_status)): ?>
        <div class="search-info">
          📊 Menampilkan hasil pencarian: 
          <?php if (!empty($search)): ?>
            <strong>"<?= htmlspecialchars($search) ?>"</strong>
          <?php endif; ?>
          <?php if (!empty($filter_status)): ?>
            | Status: <strong><?= ucfirst($filter_status) ?></strong>
          <?php endif; ?>
          | Ditemukan: <strong><?= mysqli_num_rows($data) ?> data</strong>
        </div>
      <?php endif; ?>
    </div>
    
    <div class="table-box">
      <table>
        <thead>
          <tr>
            <th>No</th>
            <th>Order ID</th>
            <th>Nama Pembeli</th>
            <th>Telepon</th>
            <th>Total Items</th>
            <th>Total Harga</th>
            <th>Metode Bayar</th>
            <th>Status</th>
            <th>Tanggal</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php if (mysqli_num_rows($data) > 0): ?>
            <?php $no = 1; ?>
            <?php while($d = mysqli_fetch_assoc($data)): ?>
            <tr>
              <td><?= $no++ ?></td>
              <td><strong>#<?= str_pad($d['id'], 5, '0', STR_PAD_LEFT) ?></strong></td>
              <td><?= $d['nama_pembeli'] ?></td>
              <td><?= $d['telepon'] ?></td>
              <td><?= $d['total_items'] ?> item</td>
              <td><strong>Rp <?= number_format($d['total_harga'], 0, ",", ".") ?></strong></td>
              <td><?= $d['metode_pembayaran'] ?></td>
              <td>
                <span class="badge badge-<?= $d['status'] ?>">
                  <?= ucfirst($d['status']) ?>
                </span>
              </td>
              <td><?= date('d M Y', strtotime($d['created_at'])) ?></td>
              <td>
                <button class="btn-action btn-view" onclick="viewDetail(<?= $d['id'] ?>)">
                  👁️ Detail
                </button>
                <button class="btn-action btn-status" onclick="openStatusModal(<?= $d['id'] ?>, '<?= $d['status'] ?>')">
                  ✏️ Status
                </button>
              </td>
            </tr>
            <?php endwhile; ?>
          <?php else: ?>
            <tr>
              <td colspan="10" style="text-align:center; padding:40px; color:#6b7280;">
                <?php if (!empty($search) || !empty($filter_status)): ?>
                  <div style="font-size:50px; margin-bottom:15px;">🔍</div>
                  <strong>Tidak ada data yang ditemukan</strong>
                  <p style="margin:10px 0; font-size:14px;">Coba ubah kata kunci pencarian atau filter</p>
                  <a href="data-pembeli.php" style="color:#f97316; font-weight:600;">Tampilkan semua data</a>
                <?php else: ?>
                  <div style="font-size:50px; margin-bottom:15px;">📦</div>
                  Belum ada data pembeli
                <?php endif; ?>
              </td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>

</div>

<!-- MODAL DETAIL ORDER -->
<div id="detailModal" class="modal">
  <div class="modal-box">
    <div class="modal-header">
      <h3>📋 Detail Pesanan</h3>
      <span class="close" onclick="closeModal()">&times;</span>
    </div>
    <div id="detailContent">
      <!-- Content akan diisi via JavaScript -->
    </div>
  </div>
</div>

<!-- MODAL UPDATE STATUS -->
<div id="statusModal" class="modal">
  <div class="modal-box">
    <div class="modal-header">
      <h3>🔄 Update Status Pesanan</h3>
      <span class="close" onclick="closeModal()">&times;</span>
    </div>
    <form method="POST">
      <input type="hidden" name="order_id" id="status_order_id">
      <div class="form-group">
        <label>Status Pesanan:</label>
        <select name="status" class="form-input" id="status_select" required>
          <option value="pending">Pending - Menunggu Konfirmasi</option>
          <option value="diproses">Diproses - Sedang Dikemas</option>
          <option value="dikirim">Dikirim - Dalam Pengiriman</option>
          <option value="selesai">Selesai - Pesanan Diterima</option>
          <option value="dibatalkan">Dibatalkan - Pesanan Batal</option>
        </select>
      </div>
      <button type="submit" name="update_status" class="form-btn">
        💾 Update Status
      </button>
    </form>
  </div>
</div>

<script>
function viewDetail(orderId) {
  // Fetch detail order via AJAX
  fetch(`get_order_detail.php?id=${orderId}`)
    .then(response => response.json())
    .then(data => {
      let html = `
        <div class="detail-row">
          <span class="detail-label">Order ID:</span>
          <span class="detail-value">#${String(data.order.id).padStart(5, '0')}</span>
        </div>
        <div class="detail-row">
          <span class="detail-label">Nama Pembeli:</span>
          <span class="detail-value">${data.order.nama_pembeli}</span>
        </div>
        <div class="detail-row">
          <span class="detail-label">Email:</span>
          <span class="detail-value">${data.order.email}</span>
        </div>
        <div class="detail-row">
          <span class="detail-label">Telepon:</span>
          <span class="detail-value">${data.order.telepon}</span>
        </div>
        <div class="detail-row">
          <span class="detail-label">Alamat:</span>
          <span class="detail-value">${data.order.alamat}</span>
        </div>
        <div class="detail-row">
          <span class="detail-label">Metode Pembayaran:</span>
          <span class="detail-value">${data.order.metode_pembayaran}</span>
        </div>
        <div class="item-list">
          <h4 style="margin:0 0 10px; color:#111827;">Produk yang Dibeli:</h4>
      `;
      
      data.items.forEach(item => {
        html += `
          <div class="item-row">
            <span>${item.nama_produk} (x${item.qty})</span>
            <span>Rp ${parseInt(item.subtotal).toLocaleString('id-ID')}</span>
          </div>
        `;
      });
      
      html += `
        </div>
        <div class="detail-row" style="border-top:2px solid #e5e7eb; margin-top:10px; padding-top:15px; font-size:16px; font-weight:700;">
          <span class="detail-label">Total Pembayaran:</span>
          <span class="detail-value" style="color:#f97316; font-size:18px;">Rp ${parseInt(data.order.total_harga).toLocaleString('id-ID')}</span>
        </div>
      `;
      
      document.getElementById('detailContent').innerHTML = html;
      document.getElementById('detailModal').classList.add('show');
    })
    .catch(error => {
      alert('Error loading detail');
      console.error(error);
    });
}

function openStatusModal(orderId, currentStatus) {
  document.getElementById('status_order_id').value = orderId;
  document.getElementById('status_select').value = currentStatus;
  document.getElementById('statusModal').classList.add('show');
}

function closeModal() {
  document.querySelectorAll('.modal').forEach(m => m.classList.remove('show'));
}

// Close modal when clicking outside
window.onclick = function(event) {
  if (event.target.classList.contains('modal')) {
    closeModal();
  }
}
</script>

</body>
</html>