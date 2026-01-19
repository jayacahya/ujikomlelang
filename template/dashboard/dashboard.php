<?php
session_start();
include '../header.php';
include '../connection.php';

$nama = $_SESSION['nama'];
$role = $_SESSION['hak'];

// Statistik Hari Ini
$tgl_hari_ini = date('Y-m-d');

// Total Pembayaran Hari Ini
$qOrder = mysqli_query($conn, "
    SELECT COUNT(*) AS total 
    FROM tpembayaran 
    WHERE DATE(tgl_bayar) = '$tgl_hari_ini'
");
$order_hari_ini = mysqli_fetch_assoc($qOrder)['total'] ?? 0;

// Total Nominal Pembayaran Hari Ini
$qPenjualan = mysqli_query($conn, "
    SELECT SUM(jumlah_bayar) AS total 
    FROM tpembayaran 
    WHERE DATE(tgl_bayar) = '$tgl_hari_ini'
");
$penjualan_hari_ini = mysqli_fetch_assoc($qPenjualan)['total'] ?? 0;

// Jumlah Transaksi Hari Ini
$qTransaksiCount = mysqli_query($conn, "
    SELECT COUNT(*) AS total 
    FROM tpembayaran 
    WHERE DATE(tgl_bayar) = '$tgl_hari_ini'
");
$transaksi_hari_ini = mysqli_fetch_assoc($qTransaksiCount)['total'] ?? 0;

// Jumlah Siswa
$qSiswa = mysqli_query($conn, "SELECT COUNT(*) AS total FROM tsiswa");
$jumlah_siswa = mysqli_fetch_assoc($qSiswa)['total'] ?? 0;

// Riwayat Transaksi (10 terbaru)
$qTransaksi = mysqli_query($conn, "
    SELECT 
        tpembayaran.id_pembayaran,
        tpembayaran.tgl_bayar,
        tpembayaran.bulan_dibayar,
        tpembayaran.tahun_dibayar,
        tpembayaran.jumlah_bayar,
        tsiswa.nama AS nama_siswa
    FROM tpembayaran
    INNER JOIN tsiswa ON tpembayaran.nisn = tsiswa.nisn
    WHERE DATE(tpembayaran.tgl_bayar) = '$tgl_hari_ini'
    ORDER BY tpembayaran.tgl_bayar DESC
    LIMIT 10
");
?>

<style>
  .dashboard-card {
      border-radius: 14px;
      border: none;
  }
  .dashboard-card img {
      opacity: 0.9;
  }
  .riwayat-container {
      max-height: 320px;
      overflow-y: auto;
  }
  .riwayat-container::-webkit-scrollbar {
      width: 6px;
  }
  .riwayat-container::-webkit-scrollbar-thumb {
      background: #cfd3d7;
      border-radius: 5px;
  }
</style>

<div class="content-wrapper">
  <div class="container-xxl flex-grow-1 container-p-y">

<!-- Selamat Datang -->
<div class="row g-3 mb-3">
  <div class="col-12">
    <div class="card h-100 shadow-sm dashboard-card">
      <div class="row align-items-center g-0">
        <div class="col-sm-7">
          <div class="card-body">
            <h4 class="card-title text-primary mb-2">Selamat Datang 👋</h4>
            <p class="mb-3">
              Anda login sebagai <b><?= $role ?></b><br>
              Nama: <b><?= $nama ?></b>
            </p>
            <a href="../pembayaran/form-pembayaran.php" class="btn btn-sm btn-outline-primary">
              Bayar SPP
            </a>
          </div>
        </div>
        <div class="col-sm-5 text-center">
          <img src="../assets/img/illustrations/Desain tanpa judul.png"
            class="img-fluid p-2" height="300px" width="300px">
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Statistik Cards -->
<div class="row g-3 mb-4">

  <!-- Total Transaksi -->
  <div class="col-md-3 col-12">
    <div class="card h-100 shadow-sm dashboard-card text-center">
      <div class="card-body">
        <img src="../assets/img/icons/unicons/chart-success.png" width="38" class="mb-2">
        <h6 class="text-muted mb-1">Transaksi Hari Ini</h6>
        <h3 class="fw-bold mb-1"><?= $order_hari_ini ?></h3>
      </div>
    </div>
  </div>

  <!-- Total Pembayaran -->
  <div class="col-md-3 col-12">
    <div class="card h-100 shadow-sm dashboard-card text-center">
      <div class="card-body">
        <img src="../assets/img/icons/unicons/wallet-info.png" width="38" class="mb-2">
        <h6 class="text-muted mb-1">Total Pembayaran</h6>
        <h3 class="fw-bold mb-1">Rp <?= number_format($penjualan_hari_ini, 0, ",", ".") ?></h3>
      </div>
    </div>
  </div>

  <!-- Jumlah Transaksi -->
  <div class="col-md-3 col-12">
    <div class="card h-100 shadow-sm dashboard-card text-center">
      <div class="card-body">
        <img src="../assets/img/icons/unicons/cc-primary.png" width="38" class="mb-2">
        <h6 class="text-muted mb-1">Jumlah Transaksi</h6>
        <h3 class="fw-bold mb-1"><?= $transaksi_hari_ini ?></h3>
      </div>
    </div>
  </div>

  <!-- Jumlah Siswa -->
  <div class="col-md-3 col-12">
    <div class="card h-100 shadow-sm dashboard-card text-center">
      <div class="card-body">
        <img src="../assets/img/icons/unicons/student.png" width="38" class="mb-2">
        <h6 class="text-muted mb-1">Jumlah Siswa</h6>
        <h3 class="fw-bold mb-1"><?= $jumlah_siswa ?></h3>
      </div>
    </div>
  </div>

</div>

<!-- Riwayat Transaksi -->
<div class="row g-3">
  <div class="col-12">
    <div class="card shadow-sm dashboard-card">
      <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="card-title mb-0">Riwayat Pembayaran Hari Ini</h5>
      </div>

      <div class="card-body riwayat-container">
        <ul class="p-0 m-0">

          <?php if (mysqli_num_rows($qTransaksi) > 0): ?>
            <?php while ($trx = mysqli_fetch_assoc($qTransaksi)): ?>
              <li class="d-flex mb-4 pb-1">

                <div class="avatar flex-shrink-0 me-3">
                  <img src="../assets/img/icons/unicons/wallet-info.png"
                    style="width: 50px; height: 40px; object-fit: contain;">
                </div>

                <div class="d-flex w-100 flex-wrap align-items-center justify-content-between">
                  <div class="me-2">
                    <small class="text-muted d-block mb-1">
                      <?= $trx['bulan_dibayar'] ?> <?= $trx['tahun_dibayar'] ?>
                    </small>

                    <h6 class="mb-0">
                      Pembayaran #<?= str_pad($trx['id_pembayaran'], 4, '0', STR_PAD_LEFT) ?>
                      - <?= htmlspecialchars($trx['nama_siswa']) ?>
                    </h6>
                  </div>

                  <div class="user-progress d-flex align-items-center gap-1">
                    <h6 class="mb-0">
                      Rp <?= number_format($trx['jumlah_bayar'], 0, ",", ".") ?>
                    </h6>
                    <span class="text-success">Sukses</span>
                  </div>
                </div>
              </li>
            <?php endwhile; ?>

          <?php else: ?>
            <li class="text-muted text-center">Belum ada pembayaran hari ini</li>
          <?php endif; ?>

        </ul>
      </div>

    </div>
  </div>
</div>

  </div>
</div>

<?php include '../footer.php'; ?>
