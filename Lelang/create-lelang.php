<?php
session_start();
include '../header.php';
?>
<section class="ftco-section">
    <div class="container-xxl flex-grow-1 container-p-y">

        <h4 class="fw-bold py-3 mb-4">
            <span class="text-muted fw-light">Tambah Data Master / </span> Lelang
        </h4>
<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-12">
            <div class="card shadow-sm mb-4">
                <div class="card-body ">
                    <form action="../Lelang/create-lelang.php" method="post">
                    <label for="nama_barang">Nama barang</label>
                       <input type="text" name="nama_barang" id="nama_barang" placeholder="Masukkan barang ..."class="form form-control" required>
                        <div class="mt-2"></div>
                    <label for="gambar">Gambar</label>
                        <input type="file" class="form-control" name="gambar" accept="image/*" >   
                        <div class="mt-2"></div>
                    <label for="tgl_lelang">Tanggal Lelang</label>
                        <input type="date" name="tgl_lelang"  id="tgl_lelang" placeholder="Masukkan tgl_lelang..." class="form form-control" required min="<?= date('Y-m-d') ?>">
                        <div class="mt-2"></div>
                    <label for="harga_awal">Harga Awal</label>
                        <input type="text" name="harga_awal"  id="harga_awal" placeholder="Masukkan harga_akhir..." class="form form-control" required>
                        <div class="mt-2"></div>
                    <label for="harga_akhir">Harga Akhir</label>
                        <input type="text" name="harga_akhir"  id="harga_akhir" placeholder="Masukkan harga_akhir..." class="form form-control" required>
                        <div class="mt-2"></div>
                    <label for="nama_lengkap">Nama Masyarakat</label>
                        <input type="text" name="nama_lengkap"  id="nama_lengkap" placeholder="Masukkan Telepon..." class="form form-control" required>
                        <div class="mt-2"></div>            
                    <label for="nama_petugas">Nama Petugas</label>
                        <input type="text" name="nama_petugas"  id="nama_petugas" placeholder="Masukkan Telepon..." class="form form-control" required>            
                        <div class="mt-2"></div>
                    <label for="status" class="form-label">status</label>
                        <select class="form-select" id="status" name="status" required>
                            <option value="dibuka">dibuka</option>
                            <option value="ditutup">ditutup</option>
                        </select>
                        <div class="mt-2"></div>                          
                        <div class="mt-4" style="text-align: right;">
                    <a href="../Lelang/lelang.php" class="btn btn-primary"><i class="fa fa-chevron-circle-left"></i>Batalkan</a>
                    <button type = "submit" name="tambah" id ="tambah" class= "btn btn-primary" value="tambah">
                        <i class="fa fa-save"></i>Simpan 
                    </button>
                        </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</div>
</section>
<?php
include '../footer.php';
?>