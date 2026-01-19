<?php 
session_start();
include '../header.php';
include '../connection.php'; 

if(isset($_POST['tambah'])){
    $petugas = trim($_POST['nama_petugas']);
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $level = $_POST['level'];

    // Cek apakah username 
    $cek = $conn->query("SELECT * FROM tb_petugas WHERE username = '$username'");
    if($cek->num_rows > 0){
        echo "<div class='alert alert-info'>Username <strong>$username</strong> sudah digunakan. Silakan gunakan username lain.</div>";
    } else {
        $password_hashed = password_hash($password, PASSWORD_DEFAULT);
        $query = "INSERT INTO tb_petugas VALUES (null, '$petugas','$username','$password_hashed','$level')";
        $hasiltambah = $conn->query($query);
        if($hasiltambah){
            echo "<div class='alert alert-success'>Data petugas berhasil ditambahkan</div>";
        } else {
            echo "<div class='alert alert-danger'>Data petugas tidak berhasil ditambahkan: " . $conn->error . "</div>";
        }
    }
}

?>
<?php
$alert = ""; 

if (isset($_POST['update'])) {

    $id_petugas = $_POST['id_petugas'];  
    $petugas    = $_POST['nama_petugas'];
    $username   = $_POST['username'];
    $password   = $_POST['password']; 
    $level_baru = $_POST['level'];  

    // CEK USERNAME SUDAH DIPAKAI OLEH PETUGAS LAIN
    $cekUser = mysqli_query($conn,
        "SELECT * FROM tb_petugas 
         WHERE username = '$username' 
         AND id_petugas != '$id_petugas'"
    );

    if (mysqli_num_rows($cekUser) > 0) {
        $alert = "<div class='alert alert-danger'>
                    Username sudah digunakan petugas lain!
                  </div>";

    } else {

        // CEK apakah petugas sudah dipakai di tb_lelang
        $cek = mysqli_query($conn, 
            "SELECT * FROM tb_lelang WHERE id_petugas = '$id_petugas'"
        );
        $punya_tanggungjawab = mysqli_num_rows($cek) > 0;

        // Level tidak boleh diubah jika punya tanggung jawab
        if ($punya_tanggungjawab) {
            $getLevel = mysqli_query($conn, 
                "SELECT id_level FROM tb_petugas WHERE id_petugas = '$id_petugas'"
            );
            $row = mysqli_fetch_assoc($getLevel);
            $level_final = $row['id_level'];
        } else {
            $level_final = $level_baru;
        }


        //  QUERY UPDATE
        if (!empty($password)) {
            $password_hashed = password_hash($password, PASSWORD_DEFAULT);

            $query = "UPDATE tb_petugas 
                      SET nama_petugas = '$petugas',
                          username = '$username',
                          password = '$password_hashed',
                          id_level = '$level_final'
                      WHERE id_petugas = '$id_petugas'";
        } else {

            $query = "UPDATE tb_petugas 
                      SET nama_petugas = '$petugas',
                          username = '$username',
                          id_level = '$level_final'
                      WHERE id_petugas = '$id_petugas'";
        }

        $hasilupdate = $conn->query($query);

        if ($hasilupdate) {

            if ($punya_tanggungjawab) {
                $alert = "<div class='alert alert-info'>
                            Data petugas berhasil diperbarui, tetapi level tidak bisa.
                          </div>";
            } else {
                $alert = "<div class='alert alert-success'>
                            Data petugas berhasil diperbarui.
                          </div>";
            }

        } else {

            $alert = "<div class='alert alert-danger'>
                        Error: " . $conn->error . "
                      </div>";
        }
    }
}
?>



<?php
if (isset($_POST['delete'])) {
    $id_petugas = $_POST['id_petugas'];

    // Ambil semua id_lelang yang dikerjakan petugas ini
    $qLelang = mysqli_query($conn, 
        "SELECT id_lelang FROM tb_lelang WHERE id_petugas = '$id_petugas'"
    );

    // Hapus history dan lelang satu per satu
    while ($row = mysqli_fetch_assoc($qLelang)) {
        $id_lelang = $row['id_lelang'];

        // Hapus history lelang sesuai lelang ini
        mysqli_query($conn, 
            "DELETE FROM tb_history_lelang WHERE id_lelang = '$id_lelang'"
        );

        // Hapus lelang ini
        mysqli_query($conn, 
            "DELETE FROM tb_lelang WHERE id_lelang = '$id_lelang'"
        );
    }

    // Setelah semua lelang 
    $hasildelete = mysqli_query($conn,
        "DELETE FROM tb_petugas WHERE id_petugas = '$id_petugas'"
    );

    if ($hasildelete) {
        echo "<div class='alert alert-success'>
                Data petugas berhasil dihapus.
              </div>";
    } else {
        echo "<div class='alert alert-danger'>
                Data petugas tidak berhasil dihapus.
              </div>";
    }
}
?>

<section class="ftco-section">
    <?= $alert; ?>
    <div class="container-xxl flex-grow-1 container-p-y">
        <h4 class="fw-bold py-3 mb-4 ">
            <span class="text-muted fw-light">Data Master / </span> Petugas
        </h4>

        <!-- <div class="container-xxl ">
            <div class="row justify-content-center">
                <div class="col-lg-12"> -->
                    <div class="card shadow-sm mb-4">
                        <div class="card-body">

                            <h5 class="card-title mb-4">Data Petugas</h5>

                            <!-- Tombol Tambah -->
                            <a href="../petugas/create-petugas.php"class="btn btn-primary m-2"><i class="bx bx-plus"></i>Tambah data </a>

                            <div class="card">
                                <div class="table-responsive text-nowrap">

                                    <table class="table table-bordered" id="dataTable">
                                        <thead>
                                            <tr>
                                                <th>No</th>
                                                <th>Nama Petugas</th>
                                                <th>Username</th>
                                                <th>Level</th>
                                                <th>Aksi</th>
                                            </tr>
                                        </thead>

                                        <tbody id="tableBody" class="table-border-bottom-0">
                                        <?php
                                            $no = 1;
                                            $q = mysqli_query($conn, " SELECT tb_petugas.id_petugas, tb_petugas.nama_petugas, tb_petugas.username, 
                                                                        tb_petugas.id_level,tb_level.level 
                                                                        FROM tb_petugas 
                                                                        INNER JOIN tb_level ON tb_petugas.id_level = tb_level.id_level
                                                                        ORDER BY tb_petugas.id_petugas DESC;
                                            ");

                                            while ($row = mysqli_fetch_assoc($q)) {
                                         ?>
                                        <tr>
                                            <td><?= $no ?></td>
                                            <td><?= htmlspecialchars($row['nama_petugas']) ?></td>
                                            <td><?= htmlspecialchars($row['username']) ?></td>
                                            <td><?= htmlspecialchars($row['level']) ?></td>

                                            <td>
                                                <a href="#" 
                                                    class="btn btn-outline-primary btn-sm editBtn"
                                                    data-id="<?= $row['id_petugas'] ?>"
                                                    data-nama="<?= htmlspecialchars($row['nama_petugas']) ?>"
                                                    data-username="<?= htmlspecialchars($row['username']) ?>"
                                                    data-level="<?= htmlspecialchars($row['id_level']) ?>"
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#editmodal">
                                                    <i class="bx bx-edit"></i>
                                                </a>

                                                <a href="#" 
                                                    class="btn btn-outline-danger btn-sm deleteBtn"
                                                    data-id="<?= $row['id_petugas'] ?>"
                                                    data-nama="<?= htmlspecialchars($row['nama_petugas']) ?>"
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#deletemodal">
                                                    <i class="bx bx-trash"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php
                                        $no++;  }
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
                <h5 class="modal-title text-white" id="editmodalLabel">Edit Data Petugas</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="../petugas/petugas.php" method="post">
                    <input type="hidden" name="id_petugas" id="edit_id">

                        <input type="text" name="nama_petugas" id="edit_nama" class="form-control mb-2" required>

                        <input type="text" name="username" id="edit_username" class="form-control mb-2" required>

                        <input type="text" name="password" id="edit_password" class="form-control mb-2" >

                        <select class="form-select" id="edit_level" name="level" required>
                            <option value="1">Administrator</option>
                            <option value="2">Petugas</option>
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
                <h5 class="modal-title text-white">Hapus Data Petugas</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <form action="../petugas/petugas.php" method="post">
                    <input type="hidden" name="id_petugas" id="delete_id">
                    <p>Yakin ingin menghapus data ini?</p>
                    <p>Data Petugas <strong id="delete_nama"> </strong> yang dihapus tidak dapat dikembalikan</p>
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
document.addEventListener("DOMContentLoaded", () => {

    // Tombol EDIT
    document.querySelectorAll(".editBtn").forEach(btn => {
        btn.addEventListener("click", () => {
            document.getElementById("edit_id").value = btn.dataset.id;
            document.getElementById("edit_nama").value = btn.dataset.nama;
            document.getElementById("edit_username").value = btn.dataset.username;
            document.getElementById("edit_level").value = btn.dataset.level;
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
