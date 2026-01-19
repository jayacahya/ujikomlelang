<?php
session_start();
include '../header.php';
?>
<section class="ftco-section">
    <div class="container-xxl flex-grow-1 container-p-y">

        <h4 class="fw-bold py-3 mb-4">
            <span class="text-muted fw-light">Tambah Data Master / </span> Petugas
        </h4>
<!-- <div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-12"> -->
            <div class="card shadow-sm mb-4">
                <div class="card-body ">
                    <form action="../petugas/petugas.php" method="post">
                    <label for="nama_petugas">Nama Petugas</label>
                       <input type="text" name="nama_petugas" id="nama_petugas" placeholder="Masukkan Petugas ..."class="form form-control" required>
                        <div class="mt-2"></div>
                    <label for="username">Username</label>
                        <input type="text" name="username" id="username" placeholder="Masukkan Username..."class="form form-control" required>
                        <div class="mt-2"></div>
                    <label for="password">Password</label>
                        <input type="text" name="password"  id="password" placeholder="Masukkan Password..." class="form form-control" required>
                        <div class="mt-2"></div>
                    <label for="level" class="form-label">Level</label>
                        <select class="form-select" id="level" name="level" required>
                            <option value="1">Administrator</option>
                            <option value="2">Petugas</option>
                        </select>
                        <div class="mt-2"></div>                        
                        <div class="mt-4" style="text-align: right;" >
                    <a href="../petugas/petugas.php" class="btn btn-primary"><i class="fa fa-chevron-circle-left"></i>Batalkan</a>
                    <button type = "submit" name="tambah" id ="tambah" class= "btn btn-primary" value="tambah">
                        <i class="fa fa-save"></i>Simpan 
                    </button>
                        </div>
                        </div>
                    </form>
                </div>
            <!-- </div>
        </div>
    </div> -->
</div>
</div>
</section>
<?php
include '../footer.php';
?>