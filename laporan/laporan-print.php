<?php
session_start();
include '../connection.php';

// CEK LOGIN
if(!isset($_SESSION['login']) || $_SESSION['login'] !== true){
    echo "<script>alert('Silakan login terlebih dahulu!'); window.close();</script>";
    exit;
}

// AMBIL SESSION
$level = strtolower(trim($_SESSION['level'] ?? ""));
$id_petugas = $_SESSION['id_petugas'] ?? "";
$nama_petugas = $_SESSION['nama_petugas'] ?? "";
$isAdmin = ($level == 'admin' || $level == 'administrator');

// AMBIL FILTER DARI URL
$dari = $_GET['tgl_dari'] ?? "";
$sampai = $_GET['tgl_sampai'] ?? "";
$status = $_GET['status'] ?? "";
$id_filter_petugas = $_GET['id_petugas'] ?? "";

// BUILD QUERY
$where = "WHERE 1=1";

if (!$isAdmin) {
    $where .= " AND l.id_petugas='$id_petugas'";
} elseif ($isAdmin && !empty($id_filter_petugas)) {
    $where .= " AND l.id_petugas='$id_filter_petugas'";
}

if (!empty($dari)) $where .= " AND DATE(l.tgl_lelang) >= '$dari'";
if (!empty($sampai)) $where .= " AND DATE(l.tgl_lelang) <= '$sampai'";

if (!empty($status)) {
    if ($status == 'dibuka') $where .= " AND l.status='dibuka'";
    if ($status == 'ditutup') $where .= " AND l.status='ditutup' AND l.id_user IS NULL";
    if ($status == 'selesai') $where .= " AND l.status='ditutup' AND l.id_user IS NOT NULL";
}

// QUERY DATA
$sql = "
    SELECT l.*, b.nama_barang, b.harga_awal, b.gambar,
           m.nama_lengkap AS nama_pemenang,
           p.nama_petugas,
           (SELECT MAX(h.penawaran_harga) FROM tb_history_lelang h WHERE h.id_lelang=l.id_lelang) AS penawaran_tertinggi
    FROM tb_lelang l
    LEFT JOIN tb_barang b ON l.id_barang=b.id_barang
    LEFT JOIN tb_masyarakat m ON l.id_user=m.id_user
    LEFT JOIN tb_petugas p ON l.id_petugas=p.id_petugas
    $where
    ORDER BY l.tgl_lelang ASC
";
$result = $conn->query($sql);

// JUDUL LAPORAN
$judul = "Laporan Lelang";
if($dari && $sampai){
    $judul .= " ({$dari} s/d {$sampai})";
} elseif($dari){
    $judul .= " (Dari: {$dari})";
} elseif($sampai){
    $judul .= " (Sampai: {$sampai})";
}

// ===================== HITUNG TOTAL BID =====================
$qTotalBid = $conn->query("
    SELECT 
        SUM(
            CASE 
                WHEN l.harga_akhir > 0 THEN l.harga_akhir
                ELSE 0
            END
        ) AS total_bid
    FROM tb_lelang l
    LEFT JOIN tb_barang b ON l.id_barang = b.id_barang
    $where
");



$hasilBid = $qTotalBid->fetch_assoc();
$total_bid = $hasilBid['total_bid'] ?? 0;


?>

<!DOCTYPE html>
<html>
<head>
    <title><?= $judul ?></title>
<style>
/* ====== STYLE UMUM UNTUK LAYAR ====== */
/* ====== STYLE UMUM UNTUK LAYAR ====== */
body {
    font-family: Arial, sans-serif;
    background: #f8f9fa;
    margin: 20px;
}

.logo {
    text-align: center;
    margin-bottom: 5px;
}

.logo img {
    width: 130px;
    height: 130px;
}

h3 {
    text-align: center;
    margin-bottom: 20px;
    text-transform: uppercase;
}

/* TABEL */
table {
    width: 100%;
    border-collapse: collapse; /* penting agar tfoot menyatu */
    margin-top: 15px;
    font-size: 14px;
    background: #fff;
}

table thead th {
    background: #136ba2; /* header jelas terlihat */
    color: white;
    text-align: center;
    font-weight: bold;
    border: 1px solid #000;
    padding: 10px;
}

table tbody td {
    border: 1px solid #000;
    padding: 8px;
    vertical-align: middle;
    text-align: center;
    background: #fff;
}

/* Kolom uang rata kanan */
td.text-right, th.text-right {
    text-align: right;
}

/* FOOTER */
.footer {
    text-align: center;
    margin-top: 20px;
    font-size: 12px;
    color: #555;
}

/* TFOOT (Total bid) */
tfoot th {
    background: #e9ecef; /* sama seperti header */
    border: 1px solid #000;
    padding: 10px;
    text-align: right;
}

tfoot th:last-child {
    text-align: center; /* total bid */
}

/* ====== STYLE KHUSUS PRINT ====== */
@media print {

    /* Hilangkan elemen yang tidak diperlukan saat print */
    form,
    #btnCetak,
    .navbar,
    .breadcrumb,
    .btn,
    .card-header {
        display: none !important;
    }

    body {
        background: #fff !important;
        margin: 20px;
    }

    /* Card dan container bersih */
    .card,
    .card-body {
        box-shadow: none !important;
        border: none !important;
        padding: 0;
        margin: 0;
    }

    /* Badge diganti teks biasa */
    .badge {
        background: none !important;
        color: #000 !important;
        padding: 0 !important;
        font-weight: bold;
    }

    /* FOOTER tetap muncul */
    .footer {
        display: block;
        text-align: center;
        margin-top: 20px;
        font-size: 12px;
        color: #000;
    }

    /* Pastikan tfoot tetap menyatu dengan tabel */
    tfoot {
        display: table-row-group !important;
    }

    tfoot th {
        background: white !important;
        border: 1px solid #000 !important;
        padding: 10px !important;
        text-align: right !important;
    }

    tfoot th:last-child {
        text-align: center !important;
    }
}

    @media print {
    .ttd-print {
        display: block !important;
        margin-top: 60px;
        text-align: right;
        margin-right: 30px;
        font-size: 14px;
    }
}

    .ttd-print {
    display: none;
}


</style>


</head>
<body>
<div class="logo">
    <img src="../assets/img/b.png" alt="Logo" onerror="this.style.display='none'">
</div>
<center>
    <p>Jl. H. Gofur No.20, RT.2/RW.2, Gadobangkong <br>
    Kec. Ngamprah, Kabupaten Bandung Barat <br>
    Jawa Barat 40552</p>
</center>
<h3><?= $judul ?></h3>
<table class="table table-bordered" id="dataTable">
    <thead>
        <tr>
            <th>No</th>
            <th>ID Lelang</th>
            <?php if($isAdmin): ?><th>Petugas</th><?php endif; ?>
            <th>Tanggal</th>
            <th>Nama Barang</th>
            <th>Harga Awal</th>
            <th>Penawaran Tertinggi</th>
            <th>Pemenang</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody id="tableBody" class="table-border-bottom-0">
        <?php
        if($result->num_rows > 0){
            $no = 1;
            while($row = $result->fetch_assoc()){
                if($row['status']=='dibuka'){
                    $status_text='Dibuka';
                    $nama_pemenang='-';
                } elseif($row['status']=='ditutup' && !empty($row['id_user'])){
                    $status_text='Selesai';
                    $nama_pemenang=$row['nama_pemenang'] ?: '-';
                } else {
                    $status_text='Ditutup';
                    $nama_pemenang='-';
                }
                echo "<tr>
                    <td>{$no}</td>
                    <td>{$row['id_lelang']}</td>";
                if($isAdmin) echo "<td>{$row['nama_petugas']}</td>";
                echo "<td>{$row['tgl_lelang']}</td>
                    <td>{$row['nama_barang']}</td>
                    <td>Rp ".number_format($row['harga_awal'],0,',','.')."</td>
                    <td>Rp ".number_format($row['penawaran_tertinggi'] ?? 0,0,',','.')."</td>
                    <td>{$nama_pemenang}</td>
                    <td>{$status_text}</td>
                </tr>";
                $no++;
            }
        } else {
            $colspan = $isAdmin ? 9 : 8;
            echo "<tr><td colspan='$colspan' style='text-align:center;'>Tidak ada data.</td></tr>";
        }
        ?>
        </tbody>
             <tfoot>
                    <tr>
                        <th colspan="<?= ($isAdmin ? 8 : 7) ?>" class="text-end">
                            <b>Total :</b>
                        </th>
                        <th><b>Rp <?= number_format($total_bid, 0, ',', '.') ?></b></th>
                    </tr>
                </tfoot>        
            </table>
            <div class="ttd-print">
                <?php if ($level == 'petugas'): ?>
                    <p>Petugas</p>
                    <br><br><br>
                    <div style="border-top: 1px solid #000; width:150px; float:right;"></div>
                    <p><?= $nama_petugas ?></p>
                <?php else: ?>
                    <p>Administrator</p>
                    <br><br><br>
                    <div style="border-top: 1px solid #000; width:150px; float:right;"></div>
                    <p><?= $nama_petugas ?></p>
                <?php endif; ?>
            </div>


</body>
<script>
    window.onload = function() {
    setTimeout(() => {
        window.print();
    }, 500); 
}

</script>
</html>
