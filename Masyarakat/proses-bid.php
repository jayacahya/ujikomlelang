<?php
session_start();

// CEK APAKAH USER SUDAH LOGIN
if (!isset($_SESSION['id_user'])) {
    echo "<script>alert('Silakan login terlebih dahulu!'); window.location='../Login-Register/login.php';</script>";
    exit;
}

include '../connection.php';
include '../header.php';

// Ambil data dari form
$id_lelang = $_POST['id_lelang'];
$harga_input = str_replace(['.', ','], '', $_POST['harga_akhir']); // Hapus titik/komer
$harga = (int)$harga_input;
$id_user = $_SESSION['id_user'];

// Ambil data lelang
$cek = mysqli_query($conn, "SELECT id_barang, harga_akhir FROM tb_lelang WHERE id_lelang='$id_lelang'");
if (!$cek || mysqli_num_rows($cek) == 0) {
    echo "<script>alert('Data lelang tidak ditemukan!'); window.location='../Masyarakat/lelang-masyarakat.php';</script>";
    exit;
}

$data = mysqli_fetch_assoc($cek);
$id_barang = $data['id_barang'];

// Ambil harga awal dari tb_barang
$cek_barang = mysqli_query($conn, "SELECT harga_awal FROM tb_barang WHERE id_barang='$id_barang'");
$data_barang = mysqli_fetch_assoc($cek_barang);
$harga_awal = (int)$data_barang['harga_awal'];

// Tentukan harga tertinggi saat ini
$harga_tertinggi = !empty($data['harga_akhir']) ? (int)$data['harga_akhir'] : $harga_awal;

// Cek apakah penawaran lebih tinggi
if ($harga <= $harga_tertinggi) {
    echo "<script>
        alert('Penawaran harus lebih tinggi dari harga saat ini Rp " . number_format($harga_tertinggi,0,',','.') . "!'); 
        window.location='../Masyarakat/lelang-masyarakat.php?id=$id_lelang';
    </script>";
    exit;
}


// UPDATE harga tertinggi di tb_lelang
$update = mysqli_query($conn, "
    UPDATE tb_lelang 
    SET harga_akhir = '$harga',
        id_user = '$id_user'
    WHERE id_lelang = '$id_lelang'
");

// Cek apakah update berhasil
if (!$update) {
    echo "<script>
        alert('Gagal memperbarui harga tertinggi: " . $conn->error . "');
        window.location='../Masyarakat/bid.php?id=$id_lelang';
    </script>";
    exit;
}

// INSERT ke history lelang
$insert = mysqli_query($conn, "
    INSERT INTO tb_history_lelang (id_lelang, id_barang, id_user, penawaran_harga)
    VALUES ('$id_lelang', '$id_barang', '$id_user', '$harga')
");

// Cek apakah insert history berhasil
if (!$insert) {
    echo "<script>
        alert('Gagal menyimpan history lelang: " . $conn->error . "');
        window.location='../Masyarakat/bid.php?id=$id_lelang';
    </script>";
    exit;
}

// Sukses
echo "<script>
    alert('Penawaran berhasil! Harga saat ini Rp " . number_format($harga,0,',','.') . "');
    window.location='../Masyarakat/lelang-masyarakat.php';
</script>";
?>
