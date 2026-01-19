<?php
session_start();
include '../connection.php';
include '../header.php';

// Default
$role = '';
$nama = '';

// Petugas/Admin
if (isset($_SESSION['id_petugas'])) {
    $id_petugas = $_SESSION['id_petugas'];
    $query = mysqli_query($conn, "SELECT tb_petugas.nama_petugas, tb_level.level 
                                  FROM tb_petugas 
                                  INNER JOIN tb_level ON tb_petugas.id_level = tb_level.id_level 
                                  WHERE id_petugas='$id_petugas'");
    if ($query && mysqli_num_rows($query) > 0) {
        $row = mysqli_fetch_assoc($query);
        $nama = $row['nama_petugas'];
        $role = $row['level'];
    }
}
// Masyarakat
elseif (isset($_SESSION['status']) && $_SESSION['status'] == 'masyarakat') {
    $nama = $_SESSION['nama'] ?? '';
    $role = 'masyarakat';
} else {
    // Tidak login
    header("Location: ../Login-Register/login.php");
    exit;
}

// Statistik
$total_petugas = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM tb_petugas"))['total'];
$total_masyarakat = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM tb_masyarakat"))['total'];
$total_barang = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM tb_barang"))['total'];
$total_lelang = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM tb_lelang"))['total'];

if ($role == 'petugas') {
    $total_lelang = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM tb_lelang WHERE id_petugas='$id_petugas'"))['total'];
} else {
    $total_lelang = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM tb_lelang"))['total'];
}



// --- Total Penghasilan Per Petugas --- //
$penghasilan_petugas = [];
$label_petugas = [];
$total_penghasilan = [];

// Ambil petugas + total keuntungan lelang
$q_income = mysqli_query($conn, "
    SELECT p.nama_petugas, 
           SUM(l.harga_akhir) AS total_pendapatan
    FROM tb_lelang l
    INNER JOIN tb_petugas p ON l.id_petugas = p.id_petugas
    WHERE l.status = 'ditutup' OR l.status = 'selesai'
    GROUP BY p.id_petugas
");

while ($row = mysqli_fetch_assoc($q_income)) {
    $label_petugas[] = $row['nama_petugas'];
    $total_penghasilan[] = $row['total_pendapatan'] ?? 0;
}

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
                                Anda login sebagai <b><?= htmlspecialchars($role) ?></b><br>
                                Nama: <b><?= htmlspecialchars($nama) ?></b>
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
    <div class="row g-3 mb-4">

        <?php if ($role == 'administrator'): ?>
        <div class="col-md-4 col-12">
            <a href="../petugas/petugas.php" class="text-decoration-none text-dark">
            <div class="dashboard-card">
                <div class="card-title-top">Total Petugas</div>
                <div class="card-total"><?= $total_petugas ?></div>
            </div>
            </a>
        </div>

        <div class="col-md-4 col-12">
            <a href="../Masyarakat/masyarakat.php" class="text-decoration-none text-dark">
            <div class="dashboard-card">
                <div class="card-title-top">Total Masyarakat</div>
                <div class="card-total"><?= $total_masyarakat ?></div>
            </div>
            </a>
        </div>

        <div class="col-md-4 col-12">
            <a href="../Barang/barang.php" class="text-decoration-none text-dark">
            <div class="dashboard-card">
                <div class="card-title-top">Jumlah Barang</div>
                <div class="card-total"><?= $total_barang ?></div>
            </div>
            </a>
        </div>
        <?php elseif ($role == 'petugas'): ?>
        <div class="col-md-6 col-12">
            <a href="../Barang/barang.php" class="text-decoration-none text-dark">
            <div class="dashboard-card">
                <div class="card-title-top">Jumlah Barang</div>
                <div class="card-total"><?= $total_barang ?></div>
            </div>
            </a>
        </div>

        <div class="col-md-6 col-12">
            <a href="../Lelang/lelang.php" class="text-decoration-none text-dark">
            <div class="dashboard-card">
                <div class="card-title-top">Jumlah Lelang</div>
                <div class="card-total"><?= $total_lelang ?></div>
            </div>
            </a>
        </div>
    <?php endif; ?>
        <?php if ($role == 'administrator'): ?>
            <div class="row g-3 mb-4">
                <div class="col-12">
                    <div class="card shadow-sm">
                        <div class="card-header">
                            <h5 class="mb-0">Grafik Statistik Sistem</h5>
                        </div>
                        <div class="card-body">
                            <canvas id="adminChart" height="120"></canvas>
                        </div>
                    </div>
                </div>
            </div>
     <?php endif; ?>
    <?php if ($role == 'administrator'): ?>
        <div class="row g-3 mb-4">
            <div class="col-12">
                <div class="card shadow-sm">
                    <div class="card-header">
                        <h5 class="mb-0">Penghasilan Per Petugas</h5>
                    </div>
                    <div class="card-body">
                        <!-- Bungkus canvas dengan div ukuran tetap -->
                        <div style="width: 320px; height: 320px; margin: auto;">
                            <canvas id="incomeChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>

    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
<?php if ($role == 'administrator'): ?>
    const ctx = document.getElementById('adminChart').getContext('2d');

    new Chart(ctx, {
    type: 'bar',
    data: {
        labels: ['Petugas', 'Masyarakat', 'Barang'],
        datasets: [{
            label: 'Jumlah Data',
            data: [
                <?= $total_petugas ?>,
                <?= $total_masyarakat ?>,
                <?= $total_barang ?>,
            ],
            backgroundColor: '#136ba2',
            borderColor: '#136ba2',
            borderWidth: 1
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { display: false }
        },
        scales: {
            y: { beginAtZero: true }
        }
    }
});

<?php endif; ?>
</script>
<script>
<?php if ($role == 'administrator'): ?>

const ic = document.getElementById('incomeChart').getContext('2d');

new Chart(ic, {
    type: 'doughnut',
    data: {
        labels: <?= json_encode($label_petugas) ?>,
        datasets: [{
            data: <?= json_encode($total_penghasilan) ?>,
            backgroundColor: [
                '#136ba2', '#1f7bb8', '#2890cf',
                '#5ab4e0', '#87cff5', '#b2e5ff'
            ],
            borderWidth: 1,
            hoverOffset: 10
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false, // biar mengikuti ukuran wrapper
        plugins: {
            legend: {
                position: 'bottom'
            }
        }
    }
});

<?php endif; ?>

</script>

<?php include '../footer.php'; ?>
