<?php 
session_start();
include '../connection.php';
include '../header.php';

// Tentukan role
$role = "";
$id   = "";

if (isset($_SESSION['id_user'])) {
    $role = "user";
    $id = $_SESSION['id_user'];
} elseif (isset($_SESSION['id_petugas'])) {
    $role = "petugas";
    $id = $_SESSION['id_petugas'];
} else {
    echo "<script>alert('Silakan login terlebih dahulu!'); window.location='../Login-Register/login.php';</script>";
    exit;
}
?>

<section class="ftco-section">
<div class="container-xxl flex-grow-1 container-p-y">

<h4 class="fw-bold py-3 mb-4">
    <span class="text-muted fw-light">Data Master / </span> History Lelang
</h4>

<div class="card shadow-sm mb-4">
    <div class="card-body">

        <h5 class="card-title mb-4">Data History Lelang</h5>

        <div class="card">
            <div class="table-responsive text-nowrap">

                <!-- FILTER USER  -->
                <?php if ($role == 'user'): ?>
                    <form id="formUser" method="GET" class="mb-3" style="max-width:250px;">
                        <label class="form-label fw-bold">Status:</label>
                        <select name="status" class="form-control" onchange="this.form.submit()">
                            <option value="">Semua</option>
                            <option value="dibuka" <?= (isset($_GET['status']) && $_GET['status']=="dibuka") ? "selected" : "" ?>>Sedang Penawaran</option>
                            <option value="menang" <?= (isset($_GET['status']) && $_GET['status']=="menang") ? "selected" : "" ?>>Menang</option>
                            <option value="kalah" <?= (isset($_GET['status']) && $_GET['status']=="kalah") ? "selected" : "" ?>>Kalah</option>
                        </select>
                    </form>
                <?php endif; ?>

                <!-- =================== FILTER PETUGAS =================== -->
                <?php if ($role == 'petugas'): ?>
                    <form id="formPetugas" method="GET" class="mb-3" style="max-width:400px;">
                        <label class="form-label fw-bold">FILTER TANGGAL:</label>
                        <div class="row g-2">
                            <div class="col"><label class="form-label">Dari</label></div>
                            <div class="col"><label class="form-label">Sampai</label></div>
                        </div>
                        <div class="row g-2">
                            <div class="col">
                                <input type="date" id="dari" name="dari" class="form-control" value="<?= isset($_GET['dari']) ? $_GET['dari'] : '' ?>">
                            </div>
                            <div class="col">
                                <input type="date" id="sampai" name="sampai" class="form-control" value="<?= isset($_GET['sampai']) ? $_GET['sampai'] : '' ?>">
                            </div>
                        </div>
                        <button class="btn btn-primary btn-sm mt-2" type="submit">Filter</button>
                    </form>
                <?php endif; ?> 
                <table class="table table-bordered" id="dataTable">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Tanggal Lelang</th>
                            <th>Gambar</th>
                            <th>Nama Barang</th>
                            <?php if ($role == 'petugas'): ?><th>Nama Masyarakat</th><?php endif; ?>
                            <th>Harga Awal</th>
                            <th>Penawaran Harga</th>
                            <th>Status</th>
                            <?php if ($role == 'petugas'): ?><th>Aksi</th><?php endif; ?>
                        </tr>
                    </thead>
                    <tbody id="tableBody" class="table-border-bottom-0">
                    <?php
                    $no = 1;

                    if ($role == 'user') {
                        // Filter status user
                        $filter = "";
                        if (isset($_GET['status']) && $_GET['status'] != "") {
                            if ($_GET['status'] == "dibuka") {
                                $filter = " AND l.status = 'dibuka' ";
                            } elseif ($_GET['status'] == "menang") {
                                $filter = "
                                    AND l.status = 'ditutup'
                                    AND h.penawaran_harga = (
                                        SELECT MAX(penawaran_harga)
                                        FROM tb_history_lelang
                                        WHERE id_lelang = h.id_lelang
                                    )
                                ";
                            }   
                        elseif ($_GET['status'] == "kalah") {
                                $filter = "
                                    AND l.status = 'ditutup'
                                    AND h.penawaran_harga <> (
                                        SELECT MAX(penawaran_harga)
                                        FROM tb_history_lelang
                                        WHERE id_lelang = h.id_lelang
                                    )
                                ";
                            }

                        }

                        $q = mysqli_query($conn,"
                            SELECT h.*, l.tgl_lelang, l.status AS status_lelang,
                                   b.nama_barang, b.gambar, b.harga_awal,
                                   (SELECT MAX(penawaran_harga) FROM tb_history_lelang h2 WHERE h2.id_lelang = h.id_lelang) AS harga_tertinggi
                            FROM tb_history_lelang h
                            INNER JOIN tb_lelang l ON h.id_lelang = l.id_lelang
                            INNER JOIN tb_barang b ON h.id_barang = b.id_barang
                            WHERE h.id_user = '$id' $filter
                            ORDER BY h.id_history DESC
                        ");
                    } else {
                        // Petugas filter tanggal
                        $filterTanggal = "";
                        if (!empty($_GET['dari']) && !empty($_GET['sampai'])) {
                            $dari = $_GET['dari'];
                            $sampai = $_GET['sampai'];
                            if ($sampai < $dari) {
                                echo "<div class='alert alert-danger'>Tanggal sampai tidak boleh mundur.</div>";
                            } else {
                                $filterTanggal = " AND DATE(l.tgl_lelang) BETWEEN '$dari' AND '$sampai' ";
                            }
                        }

                        $q = mysqli_query($conn, "
                            SELECT h.*, l.tgl_lelang, l.status AS status_lelang,
                                   b.nama_barang, b.gambar, b.harga_awal, m.nama_lengkap,
                                   (SELECT MAX(penawaran_harga) FROM tb_history_lelang h2 WHERE h2.id_lelang = h.id_lelang) AS harga_tertinggi
                            FROM tb_history_lelang h
                            INNER JOIN tb_lelang l ON h.id_lelang = l.id_lelang
                            INNER JOIN tb_barang b ON l.id_barang = b.id_barang
                            INNER JOIN tb_masyarakat m ON h.id_user = m.id_user
                            WHERE l.id_petugas = '$id' $filterTanggal
                              AND h.penawaran_harga = (SELECT MAX(penawaran_harga) FROM tb_history_lelang WHERE id_lelang = h.id_lelang)
                            ORDER BY h.id_history DESC
                        ");
                    }

                    while ($row = mysqli_fetch_assoc($q)) {
                        if ($row['status_lelang'] == 'dibuka') {
                            $status = "<span class='badge bg-warning'>Sedang Penawaran</span>";
                        } else {
                            if ($row['penawaran_harga'] == $row['harga_tertinggi']) {
                                $status = "<span class='badge bg-success'>Menang</span>";
                            } else {
                                $status = "<span class='badge bg-danger'>Kalah</span>";
                            }
                        }
                    ?>
                        <tr>
                            <td><?= $no ?></td>
                            <td><?= $row['tgl_lelang'] ?></td>
                            <td>
                                <?php if (!empty($row['gambar'])): ?>
                                    <img src="../uploads/<?= $row['gambar'] ?>" width="70">
                                <?php else: ?>
                                    <span class="text-muted">Tidak ada gambar</span>
                                <?php endif; ?>
                            </td>
                            <td><?= htmlspecialchars($row['nama_barang']) ?></td>
                            <?php if ($role == 'petugas'): ?>
                                <td><?= htmlspecialchars($row['nama_lengkap']) ?></td>
                            <?php endif; ?>
                            <td>Rp <?= number_format($row['harga_awal']) ?></td>
                            <td>Rp <?= number_format($row['penawaran_harga']) ?></td>
                            <td><?= $status ?></td>
                            <?php if ($role == 'petugas'): ?>
                            <td>
                                <button class="btn btn-info btn-sm btnDetail"
                                    data-id="<?= $row['id_lelang'] ?>"
                                    data-bs-toggle="modal"
                                    data-bs-target="#detailModal">
                                    Lihat BID
                                </button>
                            </td>
                            <?php endif; ?>
                        </tr>
                    <?php
                        $no++;
                    }
                    ?>
                    </tbody>
                </table>
                <div class="mt-4" style="text-align: right;"></div>
                <ul class="pagination" id="pagination"></ul>
            </div>
        </div>
    </div>
</div>
</div>
</section>
   <!-- MODAL DETAIL -->
<div class="modal fade" id="detailModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">

            <div class="modal-header bg-info text-white">
                <h5 class="modal-title text-white">Penawaran Harga</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <h5><strong>Barang:</strong> <span id="nama_barang"></span></h5>
                <p><strong>Petugas:</strong> <span id="nama_petugas"></span></p>
                <p><strong>Tanggal Lelang:</strong> <span id="tgl_lelang"></span></p>

                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Masyarakat</th>
                            <th>Penawaran Harga</th>
                        </tr>
                    </thead>
                    <tbody id="detail_table"></tbody>
                </table>
            </div>
        </div>
    </div>
</div>


<script>
document.addEventListener("DOMContentLoaded", function () {
    const dari = document.getElementById("dari");
    const sampai = document.getElementById("sampai");
    const formPetugas = document.getElementById("formPetugas"); 

    if (!dari || !sampai) return; 

    if (dari.value) {
        sampai.min = dari.value;
        if (sampai.value && sampai.value < dari.value) {
            sampai.value = dari.value;
        }
    }

    dari.addEventListener("change", function () {
        sampai.min = this.value;
        if (sampai.value && sampai.value < this.value) {
            sampai.value = this.value;
        }
    });

    sampai.addEventListener("change", function () {
        if (!dari.value) return;
        if (this.value < dari.value) {
            this.value = dari.value;
            alert("Tanggal 'Sampai' tidak boleh lebih kecil dari tanggal 'Dari'.");
        }
    });

    if (formPetugas) {
        formPetugas.addEventListener("submit", function (e) {
            if (dari.value && sampai.value && sampai.value < dari.value) {
                e.preventDefault();
                alert("Tanggal 'Sampai' tidak boleh lebih kecil dari tanggal 'Dari'.");
            }
        });
    }
});
</script>
<script>
    document.querySelectorAll(".btnDetail").forEach(button => {
    button.addEventListener("click", function () {
        const id_lelang = this.dataset.id;

        // Reset modal
        document.getElementById("detail_table").innerHTML = "";
        document.getElementById("nama_barang").textContent = "";
        document.getElementById("nama_petugas").textContent = "";
        document.getElementById("tgl_lelang").textContent = "";

        // Ambil data via AJAX
        fetch(`get.php?id_lelang=${id_lelang}`)
            .then(response => response.json())
            .then(data => {
                const tbody = document.getElementById("detail_table");

                data.forEach((bid, index) => {
                    const tr = document.createElement("tr");
                    tr.innerHTML = `
                        <td>${index + 1}</td>
                        <td>${bid.nama_lengkap}</td>
                        <td>Rp ${parseInt(bid.penawaran_harga).toLocaleString()}</td>
                    `;
                    tbody.appendChild(tr);
                });

                // Bisa tambahkan info barang & petugas jika mau
                const row = data[0]; // ambil data pertama untuk info umum (opsional)
                document.getElementById("nama_barang").textContent = row.nama_barang;
                document.getElementById("nama_petugas").textContent = row.nama_petugas;
                document.getElementById("tgl_lelang").textContent = row.tgl_lelang;
            });
    });
});

</script>



<?php include '../footer.php'; ?>
