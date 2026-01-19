<?php
session_start();
include '../connection.php';
include '../header.php';

// Pastikan user masyarakat
if($hak != 'masyarakat'){
    echo "<div class='alert alert-danger'>Akses Ditolak</div>";
    exit;
}


$query = mysqli_query($conn, "
    SELECT 
        tb_lelang.id_lelang, 
        tb_barang.nama_barang, 
        tb_barang.harga_awal, 
        tb_barang.gambar, 
        tb_lelang.harga_akhir, 
        tb_lelang.tgl_lelang,
        tb_masyarakat.nama_lengkap AS penawar
    FROM tb_lelang 
    INNER JOIN tb_barang 
        ON tb_lelang.id_barang = tb_barang.id_barang
    LEFT JOIN tb_masyarakat 
        ON tb_lelang.id_user = tb_masyarakat.id_user
    WHERE tb_lelang.status='dibuka'
    ORDER BY tb_lelang.tgl_lelang ASC
");

if(!$query){
    die("Query Error: ".mysqli_error($conn));
}
?>
<section class="ftco-section" >
    <div class="container-xxl flex-grow-1 container-p-y">

        <h4 class="fw-bold py-3 mb-4">
            <span class="text-muted fw-light"><strong>Daftar Lelang</strong></span>
        </h4>
        <!-- <div class="mb-4">
            <input type="text" id="searchInput" class="form-control" 
                placeholder="Cari barang...">
        </div> -->

        <div class="row">
        <?php if(mysqli_num_rows($query) > 0): ?>
            <?php while($row = mysqli_fetch_assoc($query)): ?>
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card shadow-sm h-100 border-0">
                    <img src="../uploads/<?= htmlspecialchars($row['gambar']) ?>" class="card-img-top" style="height: 350px; object-fit: cover;">
                    <div class="card-body">
                        <h5 class="fw-bold"><?= htmlspecialchars($row['nama_barang']) ?></h5>
                        <p>Harga Awal: Rp <?= number_format($row['harga_awal'],0,',','.') ?></p>
                        <p class="text-muted mb-1">
                            Harga Tertinggi:
                        <span class="fw-bold <?= $row['harga_akhir'] ? 'text-success' : 'text-danger' ?>">
                        <?php if($row['harga_akhir']): ?>
                            Rp <?= number_format($row['harga_akhir'],0,',','.') ?>
                        <?php else: ?>
                            Belum Ada Penawaran
                        <?php endif; ?>
                        </span>
                        </p>
                        <!-- Penawar Tertinggi -->
                        <?php if($row['harga_akhir']): ?>
                        <p class="text-muted mb-1">
                            Penawar Tertinggi:
                        <span class="fw-bold text-primary"><?= htmlspecialchars($row['penawar']) ?></span>
                        </p>
                        <?php endif; ?>
                        <p class="text-muted">
                            Tanggal Lelang:
                        <span class="fw-bold text-dark"> <?= date('d-m-Y', strtotime($row['tgl_lelang'])) ?></span>
                        </p>
                        <button type="button" class="btn btn-primary w-100 mt-2" style="background-color: #136ba2; color: #fff;" 
                                data-bs-toggle="modal" data-bs-target="#bidModal<?= $row['id_lelang'] ?>">
                            BID SEKARANG
                        </button>
                    </div>
                </div>
            </div>

        <!-- Modal khusus untuk barang ini -->
    <div class="modal fade" id="bidModal<?= $row['id_lelang'] ?>" tabindex="-1" aria-labelledby="bidModalLabel<?= $row['id_lelang'] ?>" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="bidModalLabel<?= $row['id_lelang'] ?>">Masukkan Penawaran</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                <img src="../uploads/<?= htmlspecialchars($row['gambar']) ?>" 
                    alt="<?= htmlspecialchars($row['nama_barang']) ?>" 
                    class="img-fluid rounded mb-3" style="max-height: 200px; object-fit: contain;">
                <p>Nama Barang: <b><?= htmlspecialchars($row['nama_barang']) ?></b></p>
                <p>Harga Awal: <b>Rp <?= number_format($row['harga_awal'],0,',','.') ?></b></p>
                <p>Harga Tertinggi: <b class="text-success">
                    <?= $row['harga_akhir'] ? 'Rp '.number_format($row['harga_akhir'],0,',','.') : 'Belum Ada Penawaran' ?>
                </b></p>
                <p class="text-muted">
                Tanggal Lelang:
                <span class="fw-bold text-dark"> <?= date('d-m-Y', strtotime($row['tgl_lelang'])) ?></span>
                </p>
                <form action="../Masyarakat/proses-bid.php" method="post">
                    <input type="hidden" name="id_lelang" value="<?= $row['id_lelang'] ?>">
                    <label>Masukkan Harga Penawaran</label>
                    <input type="number" name="harga_akhir" 
                        min="<?= ($row['harga_akhir'] ?? $row['harga_awal']) + 1 ?>" 
                        class="form-control mb-3" required>
                    <button class="btn btn-success w-100">Kirim Penawaran</button>
                </form>
            </div>
            </div>
        </div>
    </div>
        <?php endwhile; ?>

        <?php else: ?>

            <div class="col-12 text-center">
                <p class="text-muted">Belum ada lelang yang dibuka.</p>
            </div>

        <?php endif; ?>
        </div>

    </div>
    <!-- <script>
document.getElementById("searchInput").addEventListener("keyup", function() {
    let value = this.value.toLowerCase();
    let cards = document.querySelectorAll(".row .col-lg-4, .row .col-md-6");


    cards.forEach(function(card){
        let nama = card.querySelector(".card-body h5").innerText.toLowerCase();
        card.style.display = nama.includes(value) ? "" : "none";
    });
});
</script> -->


</section>

<?php include "../footer.php"; ?>
