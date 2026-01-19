<?php 
session_start();
include '../header.php';
include '../connection.php'; 

if(isset($_POST['tambah'])){
    $masyarakat = $_POST['nama_lengkap'];
    $username = $_POST['username'];
    $password = $_POST['password'];
    $alamat = $_POST['alamat'];
    $telp = $_POST['telp'];
    $status = $_POST['status'];

    $query = "INSERT INTO tb_masyarakat VALUES (null,'$masyarakat','$username','$password','$alamat' ,'$telp','$status')";
    $hasiltambah = $conn->query($query);
    if($hasiltambah){
        ?>
        <div class="alert alert-success">Data masyarakat berhasil di tambahkan</div>
        <?php
    }else{
        ?>
        <div class="alert alert-danger">Data masyarakat tidak berhasil di tambahkan</div>
        <?php
    }
}



if (isset($_POST['update']) || isset($_POST['ubah_status'])) {

    $id_user  = $_POST['id_user'];
    $username = $_POST['username'] ?? null;  
    $nama     = $_POST['nama_lengkap'] ?? null;
    $password = $_POST['password'] ?? null;
    $alamat   = $_POST['alamat'] ?? null;
    $telp     = $_POST['telp'] ?? null;
    $status   = $_POST['status'];

    if (isset($_POST['update'])) {
        if (!ctype_digit($username) || strlen($username) !== 16) {
            echo "<div class='alert alert-danger'>NIK harus 16 digit!</div>";
        } elseif (!ctype_digit($telp) || strlen($telp) !== 12) {
            echo "<div class='alert alert-danger'>Nomor telepon harus 12 digit!</div>";
        } else {
            if (empty($password)) {
                $query = "UPDATE tb_masyarakat SET
                            username = '$username',
                            nama_lengkap = '$nama',
                            alamat = '$alamat',
                            telp = '$telp',
                            status = '$status'
                          WHERE id_user = '$id_user'";
            } else {
                $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
                $query = "UPDATE tb_masyarakat SET
                            username = '$username',
                            nama_lengkap = '$nama',
                            password = '$hashedPassword',
                            alamat = '$alamat',
                            telp = '$telp',
                            status = '$status'
                          WHERE id_user = '$id_user'";
            }

            $hasilupdate = $conn->query($query);

            echo $hasilupdate
                ? "<div class='alert alert-success'>Data masyarakat berhasil diperbarui</div>"
                : "<div class='alert alert-danger'>Error: " . $conn->error . "</div>";
        }
    }

    if (isset($_POST['ubah_status'])) {
        $query = "UPDATE tb_masyarakat SET status = '$status' WHERE id_user = '$id_user'";
        $hasilupdate = $conn->query($query);

        echo $hasilupdate
            ? "<div class='alert alert-success'>Status berhasil diperbarui</div>"
            : "<div class='alert alert-danger'>Error: " . $conn->error . "</div>";
    }
}


if (isset($_POST['delete'])) {
    $id_user = $_POST['id_user']; 

    $query = "DELETE FROM tb_masyarakat WHERE id_user = '$id_user'";

    $hasildelete = $conn->query($query); 

    if ($hasildelete) {
        echo "<div class='alert alert-success'>Data masyarakat berhasil dihapus</div>";
    } else {
        echo "<div class='alert alert-danger'>Data masyarakat tidak berhasil dihapus</div>";
    }
}

?>
<section class="ftco-section">
    <div class="container-xxl flex-grow-1 container-p-y">

        <h4 class="fw-bold py-3 mb-4">
            <span class="text-muted fw-light">Data Master / </span> masyarakat
        </h4>

        <!-- <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-12"> -->

                    <div class="card shadow-sm mb-4">
                        <div class="card-body">

                            <h5 class="card-title mb-4">Data masyarakat</h5>
                            <!-- Tombol Tambah
                            <a href="../Masyarakat/create-masyarakat.php"class="btn btn-primary m-2"><i class="bx bx-plus"></i>Tambah data </a> -->
                            <div class="card">

                            <div class="card">
                                <div class="table-responsive text-nowrap">
                                    <table class="table table-bordered" id="dataTable">
                                        <thead>
                                            <tr>
                                                <th>No</th>
                                                <th>Nama masyarakat</th>
                                                <th>NIK</th>
                                                <th>Alamat</th>
                                                <th>Telepon</th>
                                                <th>status</th>
                                                <th>Aksi</th>
                                            </tr>
                                        </thead>

                                        <tbody id="tableBody" class="table-border-bottom-0">
                                            <?php
                                            $no = 1;
                                            $q = mysqli_query($conn, " SELECT * FROM tb_masyarakat 
                                            ORDER BY tb_masyarakat.id_user DESC
                                            
                                            ");

                                            while ($row = mysqli_fetch_assoc($q)) {
                                            ?>
                                            <tr>
                                            <td><?= $no ?></td>
                                            <td><?= htmlspecialchars($row['nama_lengkap']) ?></td>
                                            <td><?= htmlspecialchars($row['username']) ?></td>
                                            <td><?= htmlspecialchars($row['alamat']) ?></td>
                                            <td><?= htmlspecialchars($row['telp']) ?></td>

                                            <td>
                                                <?php if ($row['status'] === 'aktif'): ?>
                                                    <span class="badge bg-success"><?= htmlspecialchars($row['status']) ?></span>
                                                <?php elseif ($row['status'] === 'diblokir'): ?>
                                                    <span class="badge bg-danger"><?= htmlspecialchars($row['status']) ?></span>
                                                <?php else: ?>
                                                    <span class="badge bg-secondary"><?= htmlspecialchars($row['status']) ?></span>
                                                <?php endif; ?>
                                            </td>

                                            <td>
                                                <!-- tombol edit -->
                                                <a href="#" class="btn btn-outline-primary btn-sm editBtn" 
                                                    data-id="<?= $row['id_user'] ?>"
                                                    data-nama="<?= htmlspecialchars($row['nama_lengkap']) ?>"
                                                    data-username="<?= htmlspecialchars($row['username']) ?>"
                                                    data-alamat="<?= htmlspecialchars($row['alamat']) ?>"
                                                    data-telp="<?= htmlspecialchars($row['telp']) ?>"
                                                    data-status="<?= htmlspecialchars($row['status']) ?>"
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#editmodal">
                                                    <i class="bx bx-edit"></i>
                                                </a>

                                                <!-- tombol hapus -->
                                                <a href="#" class="btn btn-outline-danger btn-sm deleteBtn"
                                                    data-id="<?= $row['id_user'] ?>"
                                                    data-nama="<?= htmlspecialchars($row['nama_lengkap']) ?>"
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

                <!-- </div>
            </div>
        </div> -->

    </div>
</section>
<!-- edit Modal -->
<div class="modal fade" id="editmodal" tabindex="-1" aria-labelledby="editmodalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
        
            <div class="modal-header bg-primary">
                <h5 class="modal-title text-white" id="editmodalLabel">Edit Data User</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="../Masyarakat/masyarakat.php" method="post">
                    <input type="hidden" name="id_user" id="edit_id">

                        <input type="text" name="nama_lengkap" id="edit_nama" class="form-control mb-2" required>

                        <input type="text" name="username" id="edit_username" class="form-control mb-2" maxlength="16" required>

                        <input type="text" name="password" id="edit_password" class="form-control mb-2" placeholder="Jika tidak ingin merubah password kosongkan saja">

                        <input type="text" name="alamat" id="edit_alamat" class="form-control mb-2" required>

                        <input type="number" name="telp" id="edit_telp" class="form-control mb-2" required maxlength="12" pattern="\d{12}" title="Nomor telepon harus 12 digit">

                        <select class="form-select" id="edit_status" name="status" required>
                            <option value="aktif">Aktif</option>
                            <option value="diblokir">Diblokir</option>
                        </select>

                    <div class="mt-2"></div>                        

                    <div class="mt-4" style="text-align: right;">
                        <button class="btn btn-primary" type="button" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" name="update" id="update" value="update" class="btn btn-primary">Simpan Perubahan</button>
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
                <h5 class="modal-title text-white">Hapus Data Masyarakat</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <form action="../Masyarakat/masyarakat.php" method="post">
                    <input type="hidden" name="id_user" id="delete_id">
                    <p>Yakin ingin menghapus data ini?</p>
                    <p>Data Masyarakat <strong id="delete_nama"></strong> yang dihapus tidak dapat dikembalikan</p>
                    <div class="mt-4 text-end">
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
            document.getElementById("edit_username").value = this.dataset.username;

            // password sengaja dikosongkan agar user isi baru
            document.getElementById("edit_password").value = "";

            document.getElementById("edit_alamat").value = this.dataset.alamat;

            document.getElementById("edit_telp").value = this.dataset.telp;


            // status
            document.getElementById("edit_status").value = this.dataset.status;
        });
    });     
              // Tombol DELETE
    document.querySelectorAll(".deleteBtn").forEach(btn => {
        btn.addEventListener("click", () => {
            document.getElementById("delete_id").value = btn.dataset.id;
            document.getElementById("delete_nama").innerText = btn.dataset.nama;
        });
    });
});
</script>

<?php include '../footer.php'; ?>
