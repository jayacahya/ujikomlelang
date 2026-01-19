<?php
session_start();
include '../connection.php';
include '../header-login.php';

$error = "";
$success = "";

if(isset($_POST['submit'])){
    $username = trim($_POST['username']);
    $new_password = trim($_POST['new_password']);
    $confirm_password = trim($_POST['confirm_password']);

    if($new_password !== $confirm_password){
        $error = "Password baru dan konfirmasi tidak sama!";
    } else {
        // Cek apakah username admin ada
        $stmt = $conn->prepare("
            SELECT p.*, l.level 
            FROM tb_petugas p 
            INNER JOIN tb_level l ON p.id_level = l.id_level 
            WHERE username = ? AND l.level = 'Administrator'
            LIMIT 1
        ");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        $admin = $result->fetch_assoc();

        if($admin){
            $hashed = password_hash($new_password, PASSWORD_DEFAULT);
            $update = $conn->prepare("UPDATE tb_petugas SET password = ? WHERE id_petugas = ?");
            $update->bind_param("si", $hashed, $admin['id_petugas']);
            if($update->execute()){
                $success = "Password berhasil diubah!";
            } else {
                $error = "Gagal mengubah password: " . $conn->error;
            }
        } else {
            $error = "Username tidak ditemukan atau bukan Administrator!";
        }
    }
}
?>

<div class="container mt-5">
    <div class="card mx-auto" style="max-width: 400px; padding: 20px;">
        <h4 class="text-center mb-3">Reset Password Administrator</h4>

        <?php if($error): ?>
            <div class="alert alert-danger"><?= $error ?></div>
        <?php endif; ?>
        <?php if($success): ?>
            <div class="alert alert-success"><?= $success ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="mb-3">
                <label>Username Administrator</label>
                <input type="text" name="username" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Password Baru</label>
                <input type="password" name="new_password" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Konfirmasi Password Baru</label>
                <input type="password" name="confirm_password" class="form-control" required>
            </div>
            <div class="d-grid">
                <button type="submit" name="submit" class="btn btn-primary" style="background-color:#136ba2;">Reset Password</button>
            </div>
        </form>
        <p class="mt-3 text-center"><a href="../Login-Register/login.php">Kembali ke Login</a></p>
    </div>
</div>

<?php include '../footer-login.php'; ?>
