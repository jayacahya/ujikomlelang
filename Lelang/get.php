<?php
include '../connection.php';

$id_lelang = $_GET['id_lelang'] ?? 0;
$id_lelang = mysqli_real_escape_string($conn, $id_lelang);

// Ambil semua bid + info barang & petugas
$q = mysqli_query($conn, "
    SELECT h.penawaran_harga, m.nama_lengkap,
           b.nama_barang, p.nama_petugas, l.tgl_lelang
    FROM tb_history_lelang h
    INNER JOIN tb_masyarakat m ON h.id_user = m.id_user
    INNER JOIN tb_lelang l ON h.id_lelang = l.id_lelang
    INNER JOIN tb_barang b ON l.id_barang = b.id_barang
    INNER JOIN tb_petugas p ON l.id_petugas = p.id_petugas
    WHERE h.id_lelang = '$id_lelang'
    ORDER BY h.penawaran_harga DESC
");

$data = [];
while($row = mysqli_fetch_assoc($q)){
    $data[] = $row;
}

echo json_encode($data);
