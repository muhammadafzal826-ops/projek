<?php
session_start();
include '../koneksi.php';
if ($_SESSION['role'] != 'admin') { header("Location: ../index.php"); exit; }

$id = $_GET['id'];

$query = mysqli_query($conn, "SELECT * FROM program_latihan WHERE id_program = '$id'");
$data = mysqli_fetch_assoc($query);

if (isset($_POST['update'])) {
    $judul = $_POST['judul_program'];
    $deskripsi = $_POST['deskripsi'];

    $update = mysqli_query($conn, "UPDATE program_latihan SET judul_program='$judul', deskripsi='$deskripsi' WHERE id_program='$id'");

    if ($update) {
        echo "<script>alert('Program berhasil diubah!'); window.location='kel_program.php';</script>";
    } else {
        echo "<script>alert('Gagal mengubah data!');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Program</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="dashboard-container">
    <div class="sidebar">
        <h2>WORKOUT <span>HOME</span></h2>
        <a href="dashboard.php" class="active">Beranda</a>
        <a href="kel_user.php">Mengelola User</a>
        <a href="kel_program.php">Mengelola Program</a>
        <a href="kel_artikel.php">Mengelola Artikel</a>
        <a href="acc.php">Konfirmasi User</a>
        <a href="../logout.php" class="logout-btn">Logout</a>
    </div>

    <div class="main-content">
        <h1>Edit Program</h1>
        <div class="box-form">
            <form action="" method="POST">
                <label>Judul Program</label>
                <input type="text" name="judul_program" value="<?php echo $data['judul_program']; ?>" required>
                
                <label>Deskripsi Program</label>
                <textarea name="deskripsi" rows="5" required><?php echo $data['deskripsi']; ?></textarea>
                
                <div class="form-btn-group">
                    <button type="submit" name="update">Simpan Perubahan</button>
                    <a href="kel_program.php" class="btn-kembali">Kembali</a>
                </div>
            </form>
        </div>
    </div>
</div>

</body>
</html>
