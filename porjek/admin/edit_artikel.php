<?php
session_start();
include '../koneksi.php';
if ($_SESSION['role'] != 'admin') { header("Location: ../index.php"); exit; }

$id = $_GET['id'];

$query = mysqli_query($conn, "SELECT * FROM artikel WHERE id = '$id'");
$data = mysqli_fetch_assoc($query);

if (isset($_POST['update'])) {
    $judul = $_POST['judul'];
    $isi = $_POST['isi'];
    
    $nama_foto = $_FILES['foto']['name'];
    $tmp_foto = $_FILES['foto']['tmp_name'];

    if (!empty($nama_foto)) {
        $foto_baru = date('dmYHis') . '_' . $nama_foto;
        $path = "../img/" . $foto_baru;

        if (move_uploaded_file($tmp_foto, $path)) {
            if(file_exists("../img/".$data['foto']) && !empty($data['foto'])) {
                unlink("../img/".$data['foto']);
            }
            $update = mysqli_query($conn, "UPDATE artikel SET judul='$judul', isi='$isi', foto='$foto_baru' WHERE id='$id'");
        }
    } else {
        $update = mysqli_query($conn, "UPDATE artikel SET judul='$judul', isi='$isi' WHERE id='$id'");
    }

    if ($update) {
        echo "<script>alert('Artikel berhasil diubah!'); window.location='kel_artikel.php';</script>";
    } else {
        echo "<script>alert('Gagal mengubah artikel!');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Artikel</title>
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
        <h1>Edit Artikel</h1>
        <div class="box-form">
            <form action="" method="POST" enctype="multipart/form-data">
                <label>Judul Artikel</label>
                <input type="text" name="judul" value="<?php echo $data['judul']; ?>" required>
                
                <label>Isi Artikel</label>
                <textarea name="isi" rows="5" required><?php echo $data['isi']; ?></textarea>
                
                <label>Foto Saat Ini</label>
                <div class="foto-preview">
                    <img src="../img/<?php echo $data['foto']; ?>" width="150">
                </div>

                <label>Ganti Foto *(Kosongkan jika tidak ingin diubah)</label>
                <input type="file" name="foto" accept="image/*" class="input-file">
                
                <div class="form-btn-group">
                    <button type="submit" name="update">Simpan Perubahan</button>
                    <a href="kel_artikel.php" class="btn-kembali">Kembali</a>
                </div>
            </form>
        </div>
    </div>
</div>

</body>
</html>
