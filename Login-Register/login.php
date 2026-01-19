<?php
session_start();
include '../connection.php';
include '../header-login.php';

if(isset($_POST['login'])){
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    // CEK PETUGAS / ADMIN
    $stmt = $conn->prepare("
        SELECT p.*, l.level 
        FROM tb_petugas p
        INNER JOIN tb_level l ON p.id_level = l.id_level
        WHERE username = ?
        LIMIT 1
    ");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    $data = $result->fetch_assoc();

    if($data && password_verify($password, $data['password'])){
        $_SESSION['id_petugas'] = $data['id_petugas'];
        $_SESSION['nama_petugas'] = $data['nama_petugas'];
        // fleksibel: admin bisa 'admin' atau 'administrator'
        $_SESSION['level'] = strtolower(trim($data['level']));
        $_SESSION['login'] = true;

        header("Location: ../dashboard/dashboard.php");
        exit;
    }

    // CEK MASYARAKAT
    $stmt2 = $conn->prepare("SELECT * FROM tb_masyarakat WHERE username=? LIMIT 1");
    $stmt2->bind_param("s", $username);
    $stmt2->execute();
    $result2 = $stmt2->get_result();
    $dataM = $result2->fetch_assoc();

    if($dataM && password_verify($password, $dataM['password'])){
        if($dataM['status'] == "diblokir"){
            $_SESSION['error'] = "Akun diblokir!";
            header("Location: ../Login-Register/login.php");
            exit;
        }

        $_SESSION['login'] = true;
        $_SESSION['id_user'] = $dataM['id_user'];
        $_SESSION['username'] = $dataM['username'];
        $_SESSION['nama'] = $dataM['nama_lengkap'];
        $_SESSION['status'] = "masyarakat";

        header("Location: ../Masyarakat/dashboard-masyarakat.php");
        exit;
    }

    $_SESSION['error'] = "Username atau password salah!";
    header("Location: ../Login-Register/login.php");
    exit;
}
?>
<?php
if(isset($_SESSION['id_petugas'])){
    header("Location: ../dashboard/dashboard.php");
    exit;
}

if(isset($_SESSION['status']) && $_SESSION['status'] == 'masyarakat'){
    header("Location: ../Masyarakat/dashboard-masyarakat.php");
    exit;
}
?>

<?php
$hak = $_SESSION['level'] ?? ''; // administrator atau petugas atau masyarakat
$nama_user = $_SESSION['nama_petugas'] ?? $_SESSION['nama'] ?? '';
?>


<style>
  * {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
    font-family: Arial, sans-serif;
  }

  body, html {
    height: 100%;
    width: 100%;
  }

  .login-container {
    display: flex;
    height: 100vh;
    width: 100%;
  }

  /* Kiri: gambar */
  .login-left {
    flex: 1;
    background-image: url('../assets/img/bg.png'); /* path gambar */
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
  }

  /* Kanan: form login */
  .login-right {
    flex: 1;
    display: flex;
    justify-content: center;
    align-items: center;
    background-color: #f5f5f9;
    padding: 0 50px;
  }

  .login-right .card {
    background-color: rgba(255, 255, 255, 0.95);
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 0 15px rgba(0,0,0,0.2);
    width: 100%;
    max-width: 400px;
  }

  .login-right h4 {
    margin-bottom: 15px;
    text-align: center;
  }

  .login-right p {
    text-align: center;
    margin-bottom: 25px;
    color: #555;
  }

  @media (max-width: 992px) {
    .login-container {
      flex-direction: column;
    }
    .login-left, .login-right {
      flex: none;
      width: 100%;
      height: 50vh;
    }
  }
</style>

<div class="login-container">
  <!-- Kiri: gambar -->
  <div class="login-left"></div>

  <!-- Kanan: form login -->
  <div class="login-right">
    <div class="card">
      <!-- Logo -->
      <div class="app-brand justify-content-center">
        <a href="#" class="app-brand-link gap-2">
          <img src="../assets/img/b.png" alt="" style="height:160px;">
        </a>
      </div>
      <h4 class="mb-2">Selamat Datang</h4>
      <p class="mb-4">Silakan mengisi data Anda yang telah terdaftar.</p>

      <form id="user" class="mb-3" action="" method="POST">
        <div class="mb-3">
          <label for="username" class="form-label">Username</label>
          <input type="text" class="form-control" id="username" name="username" placeholder="Masukkan username" autofocus required />
        </div>
        <div class="mb-3 form-password-toggle">
          <label class="form-label" for="pass" id="pass">Password</label>
          <div class="input-group input-group-merge">
            <input type="password" id="password" class="form-control" name="password" placeholder="********" required />
            <!-- <span class="input-group-text cursor-pointer"><i class="bx bx-hide"></i></span> -->
          </div>
        </div>
        <div class="mb-3">
          <button class="btn btn-primary d-grid w-100" name="login" type="submit">Masuk</button>
        </div>
        <?php if (isset($_SESSION['error'])): ?>
               <div class="alert alert-danger" style="text-align: center;"><?php echo $_SESSION['error']; unset($_SESSION['error']); ?></div>
        <?php endif; ?>                 
      </form>

      <p class="text-center">
        <span>Belum Punya Akun?</span>
        <a href="../Login-Register/Register.php">
          <span>Daftar</span>
        </a>
      </p>
      <?php if (!empty($_SESSION['success'])): ?>
        <div class="alert alert-success text-center">
        <?= $_SESSION['success']; unset($_SESSION['success']); ?>
        </div>
      <?php endif; ?>
      <!-- <div class="mb-3 text-center">
    <a href="../Login-Register/lupa-password.php">Lupa Kata Sandi?</a>
      </div> -->
    </div>
  </div>
</div>


<?php 
include '../footer-login.php';
?>
