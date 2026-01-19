<?php
session_start();
include '../header-login.php';
include '../connection.php';


if(isset($_POST['register'])) {

    $nama_lengkap = trim($_POST['nama_lengkap']);
    $username     = trim($_POST['username']);
    $password     = $_POST['password'];
    $password_confirm = $_POST['password_confirm'];
    $alamat       = trim($_POST['alamat']);
    $telepon      = trim($_POST['telp']);

    // Pastikan NIK 16 digit
    if(strlen($username) != 16){
        $_SESSION['error'] = "NIK harus 16 karakter!";
        header("Location: ../Login-Register/register.php");
        exit;
    }

    // Opsional: Pastikan hanya angka
    if(!ctype_digit($username)){
        $_SESSION['error'] = "NIK harus berupa angka!";
        header("Location: ../Login-Register/register.php");
        exit;
    }

    // Pastikan 12 digit
    if(strlen($telepon) != 12 || !ctype_digit($telepon)){
        $_SESSION['error'] = "Nomor telepon harus 12 digit angka!";
        header("Location: ../Login-Register/register.php");
        exit;
    }

    
    if($password !== $password_confirm){
        $_SESSION['error'] = "Password dan konfirmasi tidak sama!";
        header("Location: ../Login-Register/register.php");
        exit;
    }

    
    $cek = mysqli_query($conn, "SELECT * FROM tb_masyarakat WHERE username='$username'");
    if(mysqli_num_rows($cek) > 0){
        $_SESSION['error'] = "Username sudah digunakan!";
        header("Location: ../Login-Register/register.php");
        exit;
    }

    
    $hash = password_hash($password, PASSWORD_DEFAULT);

    
    $insert = mysqli_query($conn, "INSERT INTO tb_masyarakat(nama_lengkap, username, password, alamat, telp, status) 
                                   VALUES('$nama_lengkap', '$username', '$hash', '$alamat', '$telepon', 'aktif')");

    if($insert){
        $_SESSION['success'] = "Buat akun berhasil! Silakan login.";
        header("Location: ../Login-Register/login.php");
        exit;
    } else {
        $_SESSION['error'] = "Gagal buat akun: ".mysqli_error($conn);
        header("Location: ../Login-Register/register.php");
        exit;
    }
}

?>
<style>
    /* Background full layar */
    body {
      margin: 0;
      padding: 0;
      height: 100vh;
      width: 100vw;
      background-image: url('../assets/img/bhd.jpeg'); /* pastikan path benar */
      background-size: cover;       /* menutupi seluruh layar */
      background-position: center;  /* posisikan di tengah */
      background-repeat: no-repeat; /* jangan diulang */
      display: flex;
      justify-content: center;
      align-items: center;
      font-family: Arial, sans-serif;
    }

    /* Card form agar lebih menonjol */
    .authentication-card {
      background-color: rgba(255, 255, 255, 0.9); /* putih transparan */
      padding: 30px;
      border-radius: 12px;
      box-shadow: 0 0 15px rgba(0,0,0,0.2);
      max-width: 400px;
      width: 100%;
    }
  </style>

<div class="container-xxl">
  <div class="authentication-wrapper authentication-basic container-p-y" >
    <div class="authentication-inner">
      <!-- Register Card -->
      <div class="card">
        <div class="card-body">
          <!-- Logo --> 
          <!-- <div class="app-brand justify-content-center">
            <a href="#" class="app-brand-link gap-2">
              <span class="app-brand-logo demo">
                <img src="../assets/img/logo.png" alt="Zona12" style="height:160px;">
              </span>
            </a>
          </div> -->
          <!-- /Logo -->
          <h3 class="mb-2 text-center">Daftar Akun</h3>
          <p class="mb-4 text-center">Silahkan Daftar Akun Terlebih Dahulu</p>

          <form id="formAuthentication" class="mb-3" action="" method="POST">
            <div class="mb-3">
              <label for="username" class="form-label">Nomor induk kependudukkan</label>
              <input type="text" class="form-control" id="username" name="username" maxlength="16" required />
          </div>
            <div class="mb-3">
              <label for="nama_lengkap" class="form-label">Nama Lengkap</label>
              <input type="text" class="form-control" id="nama_lengkap" name="nama_lengkap" required  />
            </div>
            <div class="mb-3">
              <label class="form-label" for="alamat">Alamat</label>
              <input type="alamat" id="alamat" class="form-control" name="alamat" required />
            </div>
            <div class="mb-3">
              <label class="form-label" for="telp">Telepon</label>
              <input type="tel" id="telp" class="form-control" name="telp" required maxlength="12" pattern="\d{12}" title="Nomor telepon harus 12 digit"/>
            </div>
            <div class="mb-3">
              <label class="form-label" for="password">Password</label>
              <input type="password" id="password" class="form-control" name="password" required />
            </div>
            <div class="mb-3">
              <label class="form-label" for="password">Konfirmasi Password</label>
              <input type="password" id="password" class="form-control" name="password_confirm" required />
            </div>
            <button class="btn btn-primary d-grid w-100" name="register" id="register" type="submit">Buat</button>
          </form>
          <?php if (!empty($_SESSION['error'])): ?>
              <div class="alert alert-danger text-center">
                <?= $_SESSION['error']; unset($_SESSION['error']); ?>
              </div>
            <?php endif; ?>
          <p class="text-center">
            <a href="../Login-Register/login.php">
              <span>Masuk</span>
            </a>
          </p>
        </div>
      </div>
      <!-- Register Card -->
    </div>
  </div>
</div>

<!-- / Content -->


<?php
include '../footer-login.php';
?>