<?php 
session_start();
include '../header.php';
include '../connection.php'; 

if (isset($_POST['tambah'])) {
    $id_barang   = $_POST['id_barang'];
    $tgl_lelang  = $_POST['tgl_lelang'];
    $status      = $_POST['status'];
    $harga_akhir = 0;
    $id_petugas  = $_SESSION['id_petugas'];

    // cek petugas
    $cekPetugas = $conn->query("SELECT * FROM tb_petugas WHERE id_petugas='$id_petugas'");
    if ($cekPetugas->num_rows == 0) {
        die('<div class="alert alert-danger">Error: id_petugas tidak ditemukan di database.</div>');
    }

    // Insert tanpa id_user
    $sql = "INSERT INTO tb_lelang (id_barang, tgl_lelang, harga_akhir, id_user, id_petugas, status)
            VALUES ('$id_barang', '$tgl_lelang', '$harga_akhir', NULL, '$id_petugas', '$status')";

    if ($conn->query($sql)) {
        echo "<script>alert('Data lelang berhasil ditambahkan!'); window.location='lelang.php';</script>";
    } else {
        echo '<div class="alert alert-danger">Gagal menambahkan lelang: ' . $conn->error . '</div>';
    }
}

if (isset($_POST['update'])) {
    $id_lelang   = $_POST['id_lelang'];
    $id_barang   = $_POST['id_barang'];
    $tgl_lelang  = $_POST['tgl_lelang'];
    $status      = $_POST['status'];
    $folder      = "../asset/img/";

        $cek = $conn->query("
        SELECT status 
        FROM tb_lelang 
        WHERE id_lelang='".$_POST['id_lelang']."' ")->fetch_assoc();

    if ($cek['status'] == 'selesai') {
        echo "<script>
            alert('Lelang sudah selesai! Tidak bisa diedit lagi.');
            window.location='lelang.php';
        </script>";
        exit;
    }

    // Foto lama
    $foto_lama = $_POST['foto_lama'];


    // UPLOAD GAMBAR
    if (!empty($_FILES['gambar']['name'])) {
        $nama_foto = uniqid() . "_" . $_FILES['gambar']['name'];
        $target = $folder . $nama_foto;

        if (move_uploaded_file($_FILES['gambar']['tmp_name'], $target)) {
            if (file_exists($folder . $foto_lama)) {
                unlink($folder . $foto_lama);
            }

            $conn->query("UPDATE tb_barang SET gambar='$nama_foto' WHERE id_barang='$id_barang'");
        }
    }

    // JIKA STATUS DITUTUP, CEK APA ADA PENAWAR
    $id_pemenang = "NULL";
    $harga_akhir = 0;

    if ($status == "ditutup") {

        $q = $conn->query("
            SELECT id_user, penawaran_harga
            FROM tb_history_lelang
            WHERE id_lelang='$id_lelang'
            ORDER BY penawaran_harga DESC LIMIT 1
        ");

        if ($q->num_rows > 0) {
            // ADA PEMENANG
            $row = $q->fetch_assoc();
            $id_pemenang = $row['id_user'];
            $harga_akhir = $row['penawaran_harga'];
        }
    }


    // UPDATE TB_LELANG
            $sql = "
            UPDATE tb_lelang SET 
                id_barang='$id_barang',
                tgl_lelang='$tgl_lelang',
                status='$status',        -- 
                id_user=$id_pemenang    -- 
            WHERE id_lelang='$id_lelang'
        ";

    if ($conn->query($sql)) {
        echo "<script>alert('Data berhasil diperbarui!'); window.location='lelang.php';</script>";
    } else {
        echo "<div class='alert alert-danger'>Gagal: ".$conn->error."</div>";
    }
}

if (isset($_POST['delete'])) {
    $id_lelang = $_POST['id_lelang']; 

    // hapus history lelang nya
    $conn->query("DELETE FROM tb_history_lelang WHERE id_lelang = '$id_lelang'");

    // hapus lelang nya
    $hasildelete = $conn->query("DELETE FROM tb_lelang WHERE id_lelang = '$id_lelang'"); 

    if ($hasildelete) {
        echo "<div class='alert alert-success'>Data lelang berhasil dihapus</div>";
    } else {
        echo "<div class='alert alert-danger'>Data lelang tidak berhasil dihapus</div>";
    }
}


?>

<style>
.search-select { position: relative; }
.search-result {
    position: absolute;
    width: 100%;
    background: #fff;
    border: 1px solid #ddd;
    max-height: 200px;
    overflow-y: auto;
    z-index: 9999;
    display: none;
}
.search-item {
    padding: 8px;
    cursor: pointer;
}
.search-item:hover {
    background: #e8e8e8;
}
</style>


<section class="ftco-section">
    <div class="container-xxl flex-grow-1 container-p-y">

        <h4 class="fw-bold py-3 mb-4">
            <span class="text-muted fw-light">Data Master / </span> Lelang
        </h4>

 

                    <div class="card shadow-sm mb-4">
                        <div class="card-body">

                            <h5 class="card-title mb-4">Data Lelang</h5>

                            <!-- Tombol Tambah Lelang -->
                            <a href="#" class="btn btn-primary m-2" data-bs-toggle="modal" data-bs-target="#tambahModal">
                                <i class="bx bx-plus"></i> Tambah Lelang
                            </a>

                            <div class="card">
                                <h5 class="card-header">Data Lelang</h5>

                                <div class="table-responsive text-nowrap">

                                    <table class="table table-bordered" id="dataTable">
                                        <thead>
                                            <tr>
                                                <th>No</th>
                                                <th>Nama Barang</th>
                                                <th>Gambar</th>
                                                <th>Tanggal Lelang</th>
                                                <th>Harga Awal</th>
                                                <th>Harga Akhir</th>
                                                <th>status</th>
                                                <th>Aksi</th>
                                            </tr>
                                        </thead>

                                        <tbody id="tableBody" class="table-border-bottom-0">
                                            <?php
                                            $no = 1;
                                           $id_petugas = $_SESSION['id_petugas'];
                                            $q = mysqli_query($conn, "SELECT tb_lelang.*, tb_barang.nama_barang, tb_barang.gambar, tb_barang.harga_awal 
                                            FROM tb_lelang 
                                            INNER JOIN tb_barang ON tb_lelang.id_barang = tb_barang.id_barang
                                            WHERE tb_lelang.id_petugas = '$id_petugas'
                                            ORDER BY tb_lelang.id_lelang DESC"
                                            );


                                            while ($row = mysqli_fetch_assoc($q)) {
                                            ?>
                                                <tr>
                                                    <td><?= $no ?></td>
                                                    <td><?= htmlspecialchars($row['nama_barang']) ?></td>
                                                    <td>
                                                        <?php if (!empty($row['gambar'])): ?>
                                                            <img src="../uploads/<?= $row['gambar'] ?>" width="70">
                                                        <?php else: ?>
                                                            <span class="text-muted">Tidak ada gambar</span>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td><?= htmlspecialchars($row['tgl_lelang']) ?></td>
                                                    <td>Rp <?= number_format($row['harga_awal']) ?></td>
                                                    <td>Rp <?= number_format($row['harga_akhir']) ?></td>
                                                    <td>
                                                       <?php 
                                                        // jadi ini logika tampilan
                                                        if ($row['status'] == 'dibuka') {
                                                            echo '<span class="badge bg-success">Dibuka</span>';

                                                        } elseif ($row['status'] == 'ditutup' && !empty($row['id_user'])) {
                                                            echo '<span class="badge bg-primary">Selesai</span>'; // pemenang dalam bid

                                                        } elseif ($row['status'] == 'ditutup') {
                                                            echo '<span class="badge bg-danger">Ditutup</span>'; // tidak ada pemenang
                                                        }
                                                        ?>

                                                    </td>
                                                    <td>
                                                       <a href="#" class="btn btn-outline-primary btn-sm editBtn"

                                                        <?= ($row['status'] == 'ditutup' && !empty($row['id_user'])) 
                                                            ? 'style="pointer-events:none; opacity:0.5;"' 
                                                            : '' ?>

                                                        <?php if (!($row['status'] == 'ditutup' && !empty($row['id_user']))): ?>
                                                            data-bs-toggle="modal"
                                                            data-bs-target="#editmodal"
                                                        <?php endif; ?>

                                                        data-id="<?= $row['id_lelang'] ?>"
                                                        data-id_barang="<?= $row['id_barang'] ?>"
                                                        data-nama_barang="<?= htmlspecialchars($row['nama_barang']) ?>"
                                                        data-gambar="<?= htmlspecialchars($row['gambar']) ?>"
                                                        data-tgl_lelang="<?= htmlspecialchars($row['tgl_lelang']) ?>"
                                                        data-harga_awal="<?= htmlspecialchars($row['harga_awal']) ?>"
                                                        data-status="<?= htmlspecialchars($row['status']); ?>"
                                                    >
                                                        <i class="bx bx-edit"></i>
                                                    </a>



                                                            <a href="#" class="btn btn-outline-danger btn-sm deleteBtn"
                                                                data-id="<?= $row['id_lelang'] ?>"
                                                                data-nama="<?= htmlspecialchars($row['nama_barang']) ?>"
                                                                data-bs-toggle="modal" 
                                                                data-bs-target="#deletemodal">
                                                                <i class="bx bx-trash"></i>
                                                        </a>
                                                    </td>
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
                            <hr>
                        </div>
                    </div>
 
    </div>
</section>
<!-- Modal Tambah Lelang -->
<div class="modal fade" id="tambahModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <h5 class="modal-title text-white">Tambah Lelang</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="formTambahLelang" method="post" action="../Lelang/lelang.php">
                    <div class="mb-3">
                        <label>Pilih Barang</label>
                        <div class="search-select">
                            <input type="text" id="searchBarang" class="form-control" placeholder="Cari barang...">
                            <div class="search-result" id="resultBarang"></div>
                        </div>

                        <input type="hidden" name="id_barang" id="selectBarangValue" required>
                    </div>

                    <!-- <div class="mb-3">
                        <label>Nama Barang</label>
                        <input type="text" name="nama_barang" id="nama_barang" class="form-control" readonly>
                    </div> -->

                    <div class="mb-3">
                        <label>Harga Awal</label>
                        <input type="number" name="harga_awal" id="harga_awal" class="form-control" readonly>
                    </div>

                    <div class="mb-3">
                        <label>Gambar Barang</label><br>
                        <img id="preview_gambar" src="" width="150" class="mb-2 border p-1" alt="">
                    </div>

                    <div class="mb-3">
                        <label>Deskripsi</label>
                        <textarea name="deskripsi_barang" id="deskripsi_barang" class="form-control" rows="3" readonly></textarea>
                    </div>

                    <div class="mb-3">
                        <label>Tanggal Lelang</label>
                        <input type="date" name="tgl_lelang" class="form-control" required min="<?= date('Y-m-d') ?>">
                    </div>

                    <div class="mb-3">
                        <label>Status Lelang</label>
                        <select name="status" class="form-control" required>
                            <option value="">-- Pilih status --</option>
                            <option value="dibuka">Dibuka</option>
                            <option value="ditutup">Ditutup</option>
                        </select>
                    </div>

                    <input type="hidden" name="harga_akhir" value="0">

                    <div class="mt-3 text-end">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" name="tambah" class="btn btn-primary">Tambah Lelang</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<!--edit-->
<div class="modal fade" id="editmodal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <h5 class="modal-title text-white">Edit Data Lelang</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form action="../Lelang/lelang.php" method="post" enctype="multipart/form-data">
                    <input type="hidden" name="id_lelang" id="edit_id">
                    <input type="hidden" name="foto_lama" id="foto_lama">

                    <div class="mb-2">
                        <label>Barang</label>
                        <input type="text" id="edit_barang" class="form-control" readonly>
                        <input type="hidden" name="id_barang" id="edit_id_barang">
                    </div>

                    <div class="mb-2">
                        <label>Gambar</label><br>
                        <img id="preview_foto_lama" src="" width="100" class="mb-2" alt="Preview" readonly>
                        <!-- <input type="file" name="gambar" id="edit_gambar" class="form-control" readonly> -->
                    </div>

                    <div class="mb-2">
                        <label>Tanggal Lelang</label>
                        <input type="date" name="tgl_lelang" id="edit_tgl" class="form-control" required min="<?= date('Y-m-d') ?>">
                    </div>


                    <div class="mb-2">
                        <label>Harga Awal</label>
                        <input type="number" name="harga_awal" id="edit_harga_awal" class="form-control" readonly>
                    </div>
                    
                    <!-- <div class="mb-2">
                        <label>Harga Akhir</label>
                        <input type="number" name="harga_akhir" value="0" id="edit_harga_akhir" class="form-control" readonly>
                    </div> -->

                    <div class="mb-3">
                        <label>Status Lelang</label>
                        <select name="status" id="edit_status" class="form-control" required>
                            <option value="">-- Pilih status --</option>
                            <option value="dibuka">dibuka</option>
                            <option value="ditutup">ditutup</option>
                        </select>
                    </div>

                    <div class="mt-3 text-end">
                        <button class="btn btn-primary" type="button" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" name="update" class="btn btn-primary">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="deletemodal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-danger">
                <h5 class="modal-title text-white">Hapus Data Lelang</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form action="../Lelang/lelang.php" method="post">
                    <input type="hidden" name="id_lelang" id="delete_id">
                    <p>Yakin ingin menghapus data ini?</p>
                    <p>Data Barang <strong id="delete_nama"></strong> yang dihapus tidak dapat dikembalikan</p>
                    <div class="mt-3 text-end">
                        <button class="btn btn-danger" type="button" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" name="delete" class="btn btn-danger">Hapus</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<script>
document.addEventListener("DOMContentLoaded", function () {
    document.querySelectorAll(".editBtn").forEach(button => {
        button.addEventListener("click", function () {

            document.getElementById("edit_id").value = this.dataset.id; 

            document.getElementById("edit_barang").value = this.dataset.nama_barang;
            document.getElementById("edit_id_barang").value = this.dataset.id_barang;
            document.getElementById("foto_lama").value = this.dataset.gambar;
            document.getElementById("preview_foto_lama").src =
                this.dataset.gambar ? "../uploads/" + this.dataset.gambar : "";
            document.getElementById("edit_tgl").value = this.dataset.tgl_lelang;
            document.getElementById("edit_harga_awal").value = this.dataset.harga_awal;
            document.getElementById("edit_status").value = this.dataset.status;
        });
    });

    document.querySelectorAll(".deleteBtn").forEach(btn => {
        btn.addEventListener("click", () => {
            document.getElementById("delete_id").value = btn.dataset.id;
            document.getElementById("delete_nama").innerText = btn.dataset.nama;
        });
    });
});
</script>
<script>
document.addEventListener("DOMContentLoaded", function() {
    const selectBarang = document.getElementById('selectBarang');

    selectBarang.addEventListener('change', function() {
        const selected = selectBarang.options[selectBarang.selectedIndex];

        // document.getElementById('nama_barang').value = selected.dataset.nama || '';
        document.getElementById('harga_awal').value = selected.dataset.harga || '';
        document.getElementById('deskripsi_barang').value = selected.dataset.deskripsi || '';

        // Preview gambar
        const gambar = selected.dataset.gambar;
        document.getElementById('preview_gambar').src = gambar ? "../uploads/" + gambar : "";
    });
});

</script>
<script>
document.addEventListener("DOMContentLoaded", function () {
    const searchInput = document.getElementById("searchBarang");
    const resultBox  = document.getElementById("resultBarang");
    const hiddenId   = document.getElementById("selectBarangValue");

    // Data barang 
    const barang = [
        <?php
        $barangQuery = mysqli_query($conn, "SELECT * FROM tb_barang ORDER BY nama_barang ASC");
        while ($b = mysqli_fetch_assoc($barangQuery)) {
            echo "{
                id: '{$b['id_barang']}',
                nama: '{$b['nama_barang']}',
                harga: '{$b['harga_awal']}',
                gambar: '{$b['gambar']}',
                deskripsi: `{$b['deskripsi_barang']}`
            },";
        }
        ?>
    ];

    // Saat user mengetik
    searchInput.addEventListener("input", function () {
        const keyword = this.value.toLowerCase();
        resultBox.innerHTML = "";
        
        if (keyword.length === 0) {
            resultBox.style.display = "none";
            return;
        }

        const filtered = barang.filter(item => item.nama.toLowerCase().includes(keyword));

        if (filtered.length === 0) {
            resultBox.innerHTML = "<div class='search-item text-muted'>Tidak ditemukan</div>";
            resultBox.style.display = "block";
            return;
        }

        filtered.forEach(item => {
            const div = document.createElement("div");
            div.classList.add("search-item");
            div.textContent = item.nama;

            div.addEventListener("click", function () {
                searchInput.value = item.nama;
                hiddenId.value = item.id;
                resultBox.style.display = "none";

                // Set detail barang
                document.getElementById("harga_awal").value = item.harga;
                document.getElementById("deskripsi_barang").value = item.deskripsi;
                document.getElementById("preview_gambar").src =
                    item.gambar ? "../uploads/" + item.gambar : "";
            });

            resultBox.appendChild(div);
            resultBox.style.display = "block";
        });
    });
});
</script>

<?php include '../footer.php'; ?>
