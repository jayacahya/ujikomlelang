<?php
session_start();
include '../header.php';
?>
<section class="ftco-section">
    <div class="container-xxl flex-grow-1 container-p-y">

        <h4 class="fw-bold py-3 mb-4">
            <span class="text-muted fw-light">Tambah Data Master / </span> History
<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-12">
            <div class="card shadow-sm mb-4">
                <div class="card-body ">
                    <form action="../Lelang/create-history.php" method="post">
                    <label for="tgl_lelang">Tanggal Lelang</label>
                        <input type="date" name="tgl_lelang"  id="tgl_lelang" value="<?= date('Y-m-d') ?>" placeholder="Masukkan tgl_lelang..." class="form form-control" required>
                        <div class="mt-2"></div>
                    <label for="nama_barang">Nama barang</label>
                       <input type="text" name="nama_barang" id="nama_barang" placeholder="Masukkan barang ..."class="form form-control" required>
                        <div class="mt-2"></div>
                    <label for="gambar">Gambar</label>
                        <input type="file" class="form-control" name="gambar" accept="image/*" >   
                        <div class="mt-2"></div>
                    <label for="nama_lengkap">Nama Masyarakat</label>
                        <input type="text" name="nama_lengkap"  id="nama_lengkap" placeholder="Masukkan Nama Masyarakat..." class="form form-control" required>
                        <div class="mt-2"></div>
                    <label for="penawaran_harga">Penawaran Harga</label>
                        <input type="text" name="penawaran_harga"  id="penawaran_harga" placeholder="Masukkan Penawaran..." class="form form-control" required>            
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