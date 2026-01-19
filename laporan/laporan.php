<?php
session_start();
include '../connection.php';
include '../header.php';

// CEK LOGIN
if(!isset($_SESSION['login']) || $_SESSION['login'] !== true){
    echo "<script>alert('Silakan login terlebih dahulu!'); window.location='../Login-Register/login.php';</script>";
    exit;
}

// AMBIL SESSION
$level = strtolower(trim($_SESSION['level'] ?? ""));
$id_petugas = $_SESSION['id_petugas'] ?? "";
$nama_petugas = $_SESSION['nama_petugas'] ?? "";

// CEK HAK AKSES
if($level == "admin" || $level == "administrator"){ 
    $id_petugas = null;
    $nama_petugas = $_SESSION['nama_petugas'] ?? "Administrator";
} elseif($level == "petugas"){
    $id_petugas = $_SESSION['id_petugas'];
    $nama_petugas = $_SESSION['nama_petugas'];
} else {
    echo "<script>alert('Akses ditolak!'); window.location='../dashboard/dashboard.php';</script>";
    exit;
}

// FILTER PETUGAS
$where = "WHERE 1=1"; 

if ($level == "petugas") {
    $where .= " AND l.id_petugas='$id_petugas'";
} elseif (($level == "admin" || $level == "administrator") && !empty($_GET['id_petugas'])) {
    $where .= " AND l.id_petugas='{$_GET['id_petugas']}'";
}

// FILTER TANGGAL
$dari = $_GET['tgl_dari'] ?? "";
$sampai = $_GET['tgl_sampai'] ?? "";

if (!empty($dari)) $where .= " AND DATE(l.tgl_lelang) >= '$dari'";
if (!empty($sampai)) $where .= " AND DATE(l.tgl_lelang) <= '$sampai'";

// FILTER STATUS
$status = $_GET['status'] ?? "";

if (!empty($status)) {
    if ($status == 'dibuka') $where .= " AND l.status='dibuka'";
    if ($status == 'ditutup') $where .= " AND l.status='ditutup' AND l.id_user IS NULL";
    if ($status == 'selesai') $where .= " AND l.status='ditutup' AND l.id_user IS NOT NULL";
}

// QUERY DATA
$sql = "
    SELECT l.*, b.nama_barang, b.harga_awal, b.gambar,
           m.nama_lengkap AS nama_pemenang,
           p.nama_petugas
    FROM tb_lelang l
    LEFT JOIN tb_barang b ON l.id_barang=b.id_barang
    LEFT JOIN tb_masyarakat m ON l.id_user=m.id_user
    LEFT JOIN tb_petugas p ON l.id_petugas=p.id_petugas
    $where
    ORDER BY l.id_lelang DESC
";

$result = $conn->query($sql);

//  HITUNG TOTAL BID 
$qTotalBid = $conn->query("
    SELECT 
        SUM(l.harga_akhir) AS total_bid
    FROM tb_lelang l
    $where
");



$hasilBid = $qTotalBid->fetch_assoc();
$total_bid = $hasilBid['total_bid'] ?? 0;

?>

<section class="ftco-section">
<div class="container-xxl flex-grow-1 container-p-y">
<h4 class="fw-bold py-3 mb-4 ">
    <span class="text-muted fw-light">Data Laporan  </span> Lelang</h4>

<div class="card shadow-sm mb-4">
    <div class="card-body">
        <?php
        $isAdmin = ($level == 'admin' || $level == 'administrator');
        ?>

        <form method="GET" class="mb-3" style="max-width:550px;">
           <?php if ($isAdmin): ?>
                <label class="form-label fw-bold">Pilih Petugas:</label>
                <select name="id_petugas" class="form-control mb-2">
                    <option value="">-- Semua Petugas --</option>
                    <?php
                    // Tampilkan semua petugas kecuali administrator
                    $q = mysqli_query($conn, "
                        SELECT * FROM tb_petugas 
                        WHERE id_level != '1' 
                        ORDER BY nama_petugas ASC
                    ");

                    while ($p = mysqli_fetch_assoc($q)) {
                        $selected = (isset($_GET['id_petugas']) && $_GET['id_petugas']==$p['id_petugas']) ? "selected" : "";
                        echo "<option value='{$p['id_petugas']}' $selected>{$p['nama_petugas']}</option>";
                    }
                    ?>
                </select>
            <?php else: ?>
                <input type="hidden" name="id_petugas" value="<?= $id_petugas ?>">
                <p>Petugas: <b><?= $nama_petugas ?></b></p>
            <?php endif; ?>

            <div class="row g-2 mt-2">
                <div class="col-12 col-md-4 mb-2">
                    <label class="form-label fw-bold">Tanggal Dari:</label>
                    <input type="date" name="tgl_dari" class="form-control" value="<?= $dari ?>">
                </div>
                <div class="col-12 col-md-4 mb-2">
                    <label class="form-label fw-bold">Tanggal Sampai:</label>
                    <input type="date" name="tgl_sampai" class="form-control" value="<?= $sampai ?>" required>
                </div>
                <div class="col-12 col-md-4 mb-2">
                    <label class="form-label fw-bold">Status:</label>
                    <select name="status" class="form-control">
                        <option value="">-- Semua Status --</option>
                        <option value="dibuka" <?= ($status=='dibuka')?'selected':'' ?>>Dibuka</option>
                        <option value="ditutup" <?= ($status=='ditutup')?'selected':'' ?>>Ditutup</option>
                        <option value="selesai" <?= ($status=='selesai')?'selected':'' ?>>Selesai</option>
                    </select>
                </div>
            </div>
            <button type="submit" class="btn btn-primary mt-3">Tampilkan</button>
        </form>
            <div class="mb-3">
                 <button type="button" id="btnCetak" class="btn btn-success">
                    Cetak Laporan
                </button>
        </div>


        <h5 class="card-title mb-4 text-dark">Laporan Lelang</h5>
        <div>
            <table class="table table-bordered">
                <thead >
                    <tr class="text-dark">
                        <th>No</th>
                        <th>ID Lelang</th>
                        <?php if ($isAdmin): ?><th>Nama Petugas</th><?php endif; ?>
                        <th>Tanggal Lelang</th>
                        <th>Nama Barang</th>
                        <th>Harga Awal</th>
                        <th>Penawaran Tertinggi</th>
                        <th>Pemenang</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody id="tableBody" class="table-border-bottom-0">
                    <?php
                    if ($result->num_rows > 0):
                        $no = 1;
                        while ($row = $result->fetch_assoc()):
                            // Ambil history untuk cek status selesai
                            $id_lelang = $row['id_lelang'];
                            $cek_history = $conn->query("SELECT * FROM tb_history_lelang WHERE id_lelang='$id_lelang'");

                           if ($row['status'] == 'dibuka') {
                            $status_text = '<span class="badge bg-success">Dibuka</span>';
                            $nama_pemenang = '-';
                        } elseif ($row['status'] == 'ditutup') {
                            if (!empty($row['id_user'])) {
                                $status_text = '<span class="badge bg-primary">Selesai</span>';
                                $nama_pemenang = $row['nama_pemenang'] ?: '-';
                            } else {
                                $status_text = '<span class="badge bg-danger">Ditutup</span>';
                                $nama_pemenang = '-';
                            }
                        }

                    ?>
                    <tr>
                        <td><?= $no ?></td>
                        <td><?= $row['id_lelang'] ?></td>
                        <?php if ($isAdmin): ?><td><?= $row['nama_petugas'] ?></td><?php endif; ?>
                        <td><?= $row['tgl_lelang'] ?></td>
                        <td><?= $row['nama_barang'] ?></td>
                        <td>Rp <?= number_format($row['harga_awal'],0,',','.') ?></td>
                        <td>Rp <?= number_format($row['harga_akhir'] ?? 0,0,',','.') ?></td>
                        <td><?= $nama_pemenang ?></td>
                        <td><?= $status_text ?></td>
                    </tr>
                    <?php
                        $no++;
                        endwhile;
                    else:
                        $colspan = ($level=='admin') ? 9 : 8;
                        echo "<tr><td colspan='$colspan' class='text-center text-muted'>Tidak ada data.</td></tr>";
                    endif;
                    ?>
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="<?= ($isAdmin ? 8 : 7) ?>" class="text-end">
                            <b>Total Bid Masuk:</b>
                        </th>
                        <th><b>Rp <?= number_format($total_bid, 0, ',', '.') ?></b></th>
                    </tr>
                </tfoot>
            </table>
            <div class="mt-4" style="text-align: right;"></div>
            <ul class="pagination" id="pagination"></ul>
    </div>
</div>
</div>
</section>
<script>
document.getElementById("btnCetak").addEventListener("click", function () {

    const dari   = document.querySelector("input[name='tgl_dari']").value;
    const sampai = document.querySelector("input[name='tgl_sampai']").value;
    const status = document.querySelector("select[name='status']").value;
    const petugas = document.querySelector("select[name='id_petugas']")?.value;


    if (dari === "" || sampai === "") {
        alert("Silakan isi tanggal terlebih dahulu!");
        return;
    }

    let url = `laporan-print.php?tgl_dari=${dari}&tgl_sampai=${sampai}&status=${status}`;
        if (petugas !== "") url += `&id_petugas=${petugas}`;
        window.open(url, "_blank");

});
</script>

<script>
const tglDari = document.querySelector("input[name='tgl_dari']");
const tglSampai = document.querySelector("input[name='tgl_sampai']");

// Atur min tanggal sampai setiap kali tanggal dari berubah
tglDari.addEventListener("change", function () {
    tglSampai.min = this.value;

    // Jika tanggal sampai < tanggal dari → otomatis disesuaikan
    if (tglSampai.value < this.value) {
        tglSampai.value = this.value;
    }
});
</script>

<?php include '../footer.php'; ?>
