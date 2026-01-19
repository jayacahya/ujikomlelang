<?php
session_start();
include '../header.php';
include '../connection.php';

$nama = $_SESSION['nama'] ?? '';
$id_user = $_SESSION['id_user'] ?? 0;


// Hitung jumlah lelang yang diikuti user
$q_total_lelang = mysqli_query($conn, "
    SELECT COUNT(DISTINCT id_lelang) AS total_lelang
    FROM tb_history_lelang
    WHERE id_user = '$id_user'
");
$total_lelang = mysqli_fetch_assoc($q_total_lelang)['total_lelang'];


?>

<style>
/* Card container */
.dashboard-card {
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    margin-bottom: 20px;
}

/* Hover effect
.dashboard-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 20px rgba(0,0,0,0.2);
} */

/* Judul di atas */
.card-title-top {
    background-color: #136ba2;
    color: #fff;
    padding: 15px;
    font-weight: bold;
    text-align: center;
    font-size: 16px;
}

/* Total di bawah */
.card-total {
    background-color: #fff;
    color: #136ba2;
    padding: 25px 0;
    text-align: center;
    font-size: 28px;
    font-weight: bold;
}
</style>

<div class="container-xxl flex-grow-1 container-p-y">
     

    <!-- Selamat Datang -->
    <div class="row g-3 mb-3">
        <div class="col-12">
            <div class="card h-100 shadow-sm">
                <div class="row align-items-center g-0 ">
                    <div class="col-sm-7">
                        <div class="card-body">
                            <h4 class="card-title text-primary mb-2" style="font-size: 20px;">Selamat Datang</h4>
                            <p class="mb-3" style="font-size: 20px;">
                                Anda login sebagai <b><?= htmlspecialchars($nama) ?></b>
                            </p>
                        </div>
                    </div>
                    <div class="col-sm-5 text-center">
                        <img src="../assets/img/bg.png" class="img-fluid p-2" height="900px" width="900px">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistik Cards -->
    <div class="row g-3 mb-4 justify-content-center">
        <div class="col-md-3 col-12">
            <div class="dashboard-card">
                <div class="card-title-top">Jumlah Lelang Yang Diikuti</div>
                <div class="card-total"><?= $total_lelang ?></div>
            </div>
        </div>
    </div>

</div>

<?php include '../footer.php'; ?>
