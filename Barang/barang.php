<?php 
session_start();
include '../header.php';
include '../connection.php'; 


if (isset($_POST['tambah'])) {
    $nama_barang = $_POST['nama_barang'];
    $tgl = $_POST['tgl_barang'];
    $harga_awal = $_POST['harga_awal'];
    $deskripsi_barang = $_POST['deskripsi_barang'];

    if ($harga_awal < 0) {
        echo '<div class="alert alert-danger">Harga awal tidak boleh negatif!</div>';
        return;
    }

    $namaBaru = "";
    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] === 0) {
        $foto = $_FILES['gambar']['name'];
        $tmp  = $_FILES['gambar']['tmp_name'];

        if (!is_dir("../uploads")) mkdir("../uploads");

        $namaBaru = time() . "_" . $foto;
        move_uploaded_file($tmp, "../uploads/" . $namaBaru);
    }

    $sql = "INSERT INTO tb_barang 
            (nama_barang, tgl_barang, harga_awal, deskripsi_barang, gambar)
            VALUES ('$nama_barang', '$tgl', '$harga_awal', '$deskripsi_barang', '$namaBaru')";
    $hasilTambah = $conn->query($sql);

    echo $hasilTambah 
        ? '<div class="alert alert-success">Data Barang Berhasil Ditambahkan</div>'
        : '<div class="alert alert-danger">Data Barang Gagal Ditambahkan</div>';
}


if (isset($_POST['update'])) {
    $id_barang   = $_POST['id_barang'];
    $nama_barang = $_POST['nama_barang'];
    $tgl         = $_POST['tgl_barang'];
    $harga_awal  = $_POST['harga_awal'];
    $deskripsi   = $_POST['deskripsi_barang'];

    $foto_lama = $_POST['foto_lama'];
    $foto_final = $foto_lama;

    if (!empty($_FILES['gambar']['name'])) {
        $namaFoto = $_FILES['gambar']['name'];
        $tmpFoto  = $_FILES['gambar']['tmp_name'];
        $ext = pathinfo($namaFoto, PATHINFO_EXTENSION);
        $namaBaru = "barang_" . time() . "." . $ext;

        move_uploaded_file($tmpFoto, "../uploads/" . $namaBaru);

        if (!empty($foto_lama) && file_exists("../uploads/" . $foto_lama)) {
            unlink("../uploads/" . $foto_lama);
        }

        $foto_final = $namaBaru;
    }

    $sql = "UPDATE tb_barang 
            SET nama_barang='$nama_barang',
                tgl_barang='$tgl',
                harga_awal='$harga_awal',
                deskripsi_barang='$deskripsi',
                gambar='$foto_final'
            WHERE id_barang='$id_barang'";

    $hasil = $conn->query($sql);

    echo $hasil
        ? '<div class="alert alert-success">Data Barang Berhasil Diupdate</div>'
        : '<div class="alert alert-danger">Data Barang Gagal Diupdate</div>';
}



if (isset($_POST['delete'])) {
    $id_barang = $_POST['id_barang'];

    $q = mysqli_query($conn, "SELECT gambar FROM tb_barang WHERE id_barang='$id_barang'");
    $data = mysqli_fetch_assoc($q);
    $gambar = $data['gambar'] ?? '';

    // Hapus history lelang terkait barang
    $conn->query("DELETE h 
                  FROM tb_history_lelang h 
                  INNER JOIN tb_lelang l ON h.id_lelang = l.id_lelang 
                  WHERE l.id_barang = '$id_barang'");

    // Hapus terkait barang
    $conn->query("DELETE FROM tb_lelang WHERE id_barang='$id_barang'");

    // Hapus gambar jika ada
    if (!empty($gambar) && file_exists("../uploads/" . $gambar)) {
        unlink("../uploads/" . $gambar);
    }

    // Hapus barang
    $sql = "DELETE FROM tb_barang WHERE id_barang='$id_barang'";
    $hasil = $conn->query($sql);

    $notif = $hasil
        ? '<div class="alert alert-success">Data Barang Berhasil Dihapus</div>'
        : '<div class="alert alert-danger">Data Barang Tidak Berhasil Dihapus</div>';
}





?>
<section class="ftco-section">
<?php if (!empty($notif)) echo $notif; ?>
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="fw-bold py-3 mb-4">
        <span class="text-muted fw-light">Data Master / </span> Barang
    </h4>
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <h5 class="card-title mb-4">Data Barang</h5>
            <a href="../barang/create-barang.php" class="btn btn-primary m-2">
                <i class="bx bx-plus"></i> Tambah data
            </a>

            <div class="card">
                <div class="table-responsive text-nowrap">
                    <table class="table table-bordered" id="dataTable">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Barang</th>
                                <th>Gambar</th>
                                <th>Tanggal Barang</th>
                                <th>Harga Awal</th>
                                <th>Deskripsi Barang</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="tableBody" class="table-border-bottom-0">
                            <?php
                            $no = 1;
                            $q = mysqli_query($conn, "SELECT * FROM tb_barang ORDER BY id_barang DESC");
                            while ($row = mysqli_fetch_assoc($q)):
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
                                <td><?= htmlspecialchars($row['tgl_barang']) ?></td>
                                <td>Rp <?= number_format($row['harga_awal']) ?></td>
                                <td> <?= htmlspecialchars($row['deskripsi_barang']) ?></td>
                                <td>
                                    <a href="#" class="btn btn-outline-primary btn-sm editBtn"
                                        data-id="<?= $row['id_barang'] ?>"
                                        data-nama="<?= htmlspecialchars($row['nama_barang']) ?>"
                                        data-gambar="<?= htmlspecialchars($row['gambar']) ?>"
                                        data-tgl="<?= htmlspecialchars($row['tgl_barang']) ?>"
                                        data-harga="<?= $row['harga_awal'] ?>"
                                        data-deskripsi="<?= htmlspecialchars($row['deskripsi_barang']) ?>"
                                        data-bs-toggle="modal" 
                                        data-bs-target="#editmodal">
                                        <i class="bx bx-edit"></i>
                                    </a>
                                    <a href="#" class="btn btn-outline-danger btn-sm deleteBtn"
                                        data-id="<?= $row['id_barang'] ?>"
                                        data-nama="<?= htmlspecialchars($row['nama_barang']) ?>"
                                        data-bs-toggle="modal" 
                                        data-bs-target="#deletemodal">
                                        <i class="bx bx-trash"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php $no++; endwhile; ?>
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

<div class="modal fade" id="editmodal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <h5 class="modal-title text-white">Edit Data Barang</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form action="../Barang/barang.php" method="post" enctype="multipart/form-data">
                    <input type="hidden" name="id_barang" id="edit_id">
                    <input type="hidden" name="foto_lama" id="foto_lama">

                    <div class="mb-2">
                        <label>Nama Barang</label>
                        <input type="text" name="nama_barang" id="edit_nama" class="form-control" required>
                    </div>

                    <div class="mb-2">
                        <label>Gambar lama</label><br>
                        <img id="preview_foto_lama" src="" width="100" class="mb-2" alt="">
                        <input type="file" name="gambar" id="edit_gambar" class="form-control" >
                    </div>

                    <div class="mb-2">
                        <label>Tanggal Barang</label>
                        <input type="date" name="tgl_barang" id="edit_tgl" required min="<?= date('Y-m-d') ?>" class="form-control" required>
                    </div>

                    <div class="mb-2">
                        <label>Harga Awal</label>
                        <input type="number" name="harga_awal" id="edit_harga" class="form-control" min="1" required>
                    </div>

                    <div class="mb-2">
                        <label>Deskripsi Barang</label>
                        <textarea name="deskripsi_barang" id="edit_deskripsi" rows="3" class="form-control" required>
                        </textarea>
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
                <h5 class="modal-title text-white">Hapus Data Barang</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form action="../Barang/barang.php" method="post">
                    <input type="hidden" name="id_barang" id="delete_id">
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
            document.getElementById("edit_nama").value = this.dataset.nama;
            document.getElementById("foto_lama").value = this.dataset.gambar;
            document.getElementById("preview_foto_lama").src = this.dataset.gambar ? "../uploads/" + this.dataset.gambar : "";
            document.getElementById("edit_tgl").value = this.dataset.tgl;
            document.getElementById("edit_harga").value = this.dataset.harga;
            document.getElementById("edit_deskripsi").value = this.dataset.deskripsi;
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

<?php include '../footer.php'; ?>
