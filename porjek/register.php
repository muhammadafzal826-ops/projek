<?php
session_start();
include 'koneksi.php';

$pesan_error = "";

if (isset($_POST['register'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];
    $confirm  = $_POST['confirm_password'];

    $cek_user = mysqli_query($conn, "SELECT username FROM users WHERE username = '$username'");
    
    if (mysqli_num_rows($cek_user) > 0) {
        $pesan_error = "Username sudah terdaftar!";
    } else {
        if ($password === $confirm) {
            $password_secure = password_hash($password, PASSWORD_DEFAULT);
            $query = "INSERT INTO users (username, password, role) VALUES ('$username', '$password_secure', 'user')";
            
            if (mysqli_query($conn, $query)) {
                echo "<script>alert('Registrasi Berhasil! Silakan Login.'); window.location='index.php';</script>";
                exit;
            } else {
                $pesan_error = "Terjadi kesalahan pendaftaran.";
            }
        } else {
            $pesan_error = "Konfirmasi password tidak cocok!";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Register - Workout Home</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="box-form">
        <h1 class="login-title">
            WORKOUT <span>HOME</span>
        </h1>

        <form action="" method="POST">
            <label>Username</label>
            <input type="text" name="username" placeholder="Pilih username" required autocomplete="off">

            <label>Password</label>
            <input type="password" name="password" placeholder="Buat password" required>

            <label>Konfirmasi Password</label>
            <input type="password" name="confirm_password" placeholder="Ulangi password" required>

            <?php if ($pesan_error != ""): ?>
                <p class="error-msg"><?= $pesan_error; ?></p>
            <?php endif; ?>

            <button type="submit" name="register" class="btn-full">Daftar</button>

            <p class="login-footer">
                Sudah punya akun? <a href="index.php">Login</a>
            </p>
        </form>
    </div>

</body>
</html>
