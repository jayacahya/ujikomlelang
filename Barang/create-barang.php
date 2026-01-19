<?php
session_start();
include '../header.php';
?>
<section class="ftco-section">
    <div class="container-xxl flex-grow-1 container-p-y">

        <h4 class="fw-bold py-3 mb-4">
            <span class="text-muted fw-light">Tambah Data Master / </span> Barang
        </h4>
<!-- <div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-12"> -->
            <div class="card shadow-sm mb-4">
                <div class="card-body ">
                    <form action="../Barang/barang.php" method="post"enctype="multipart/form-data">
                    <label for="nama_barang">Nama Barang</label>
                       <input type="text" name="nama_barang" id="nama_barang" placeholder="Masukkan Barang ..."class="form form-control" required> 

                        <div class="mt-2"></div>
                        <label for="gambar">Gambar</label>
                        <input type="file" class="form-control" name="gambar" accept="image/*" required>   

                        <div class="mt-2"></div>
                    <label for="tgl_barang">Tanggal Barang</label>
                        <input type="date" name="tgl_barang" id="tgl_barang" required min="<?= date('Y-m-d') ?>" placeholder="Masukkan Tanggal Masuk ..."class="form form-control">

                        <div class="mt-2"></div>
                    <label for="harga_awal">Harga Awal</label>
                        <input type="number" name="harga_awal"  id="harga_awal"  placeholder="Masukkan Harga Awal..." class="form form-control" required>
                        
                        <div class="mt-2"></div>   
                    <label for="deskripsi_barang">Deskripsi Barang</label> 
                        <textarea name="deskripsi_barang" id="deskripsi_barang" rows="3" class="form form-control" placeholder="Masukkan deskripsi..." required></textarea>                        
                        <div class="mt-2"></div>                        
                        <div class="mt-4" style="text-align: right;">
                    <a href="../Barang/barang.php" class="btn btn-primary"><i class="fa fa-chevron-circle-left"></i>Batalkan</a>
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