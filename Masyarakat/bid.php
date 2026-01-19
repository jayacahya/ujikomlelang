<?php
session_start();
include '../connection.php';
include '../header.php';

if (!isset($_GET['id'])) {
    echo "<div class='alert alert-danger'>ID lelang tidak ditemukan.</div>";
    exit;
}

$id = $_GET['id'];

$q = mysqli_query($conn, "
    SELECT tb_lelang.id_lelang, tb_barang.nama_barang,tb_barang.gambar,tb_barang.harga_awal, tb_lelang.harga_akhir 
    FROM tb_lelang 
    JOIN tb_barang ON tb_lelang.id_barang = tb_barang.id_barang
    WHERE tb_lelang.id_lelang = '$id'
");

$data = mysqli_fetch_assoc($q);


?>
<!-- Modal -->
<div class="modal fade" id="bidModal" tabindex="-1" aria-labelledby="bidModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered"> <!-- modal-dialog-centered agar muncul di tengah layar -->
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="bidModalLabel">Masukkan Penawaran</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <div class="modal-body">
        <!-- Gambar Barang -->
        <div class="text-center mb-3">
            <img src="../uploads/<?= $data['gambar'] ?>" 
                 alt="<?= $data['nama_barang'] ?>" 
                 class="img-fluid rounded" 
                 style="max-height: 200px; object-fit: contain;">
        </div>

        <!-- Info Barang -->
        <p>Nama Barang: <b><?= $data['nama_barang'] ?></b></p>
        <p>Harga Awal: <b>Rp <?= number_format($data['harga_awal'],0,',','.') ?></b></p>
        <p>Harga Tertinggi Sekarang: 
            <b class="text-success">
                Rp <?= number_format($data['harga_akhir'] ?? $data['harga_awal'],0,',','.') ?>
            </b>
        </p>

        <!-- Form Penawaran -->
        <form action="../Masyarakat/proses-bid.php" method="post">
            <input type="hidden" name="id_lelang" value="<?= $data['id_lelang'] ?>">
            
            <label>Masukkan Harga Penawaran</label>
            <input type="number" name="harga_akhir" 
                   min="<?= ($data['harga_akhir'] ?? $data['harga_awal']) + 1 ?>" 
                   class="form-control mb-3" required>
            
            <button class="btn btn-success w-100">Kirim Penawaran</button>
        </form>
      </div>
    </div>
  </div>

<?php include "../footer.php"; ?>
