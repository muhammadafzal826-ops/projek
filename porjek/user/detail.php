<?php
session_start();
include '../koneksi.php';
if (!isset($_SESSION['role'])) { header("Location:../index.php"); exit; }

$id = $_GET['id'];
$query = mysqli_query($conn, "SELECT * FROM artikel WHERE id = '$id'");
$data = mysqli_fetch_assoc($query);

if (!$data) { header("Location: baca_artikel.php"); exit; }
?>

<!DOCTYPE html>
<html>
<head>
    <title><?php echo $data['judul']; ?> - Workout Home</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>

<div class="dashboard-container">
    <div class="sidebar">
        <h2>WORKOUT <span>HOME</span></h2>
        <a href="profil.php">Profil</a>
        <a href="beranda.php" class="active">Beranda</a>
        <a href="tambah.php">Catat Latihan</a>
        <a href="riwayat.php">Riwayat Saya</a>
        <a href="baca_artikel.php">Tips Kesehatan</a>
        <a href="program_latihan.php">Program Coach</a>
        <a href="../logout.php" class="logout-btn">Logout</a>
    </div>

    <div class="main-content main-content-detail">
        <a href="baca_artikel.php" class="detail-back-link">&larr; Kembali</a>
        
        <h1 class="detail-judul"><?php echo $data['judul']; ?></h1>
        
        <?php if(!empty($data['foto']) && file_exists("../img/".$data['foto'])) { ?>
            <div class="detail-foto-wrapper">
                <img src="../img/<?php echo $data['foto']; ?>">
            </div>
        <?php } ?>

        <div class="detail-isi">
            <?php echo nl2br($data['isi']); ?>
        </div>
    </div>
</div>

</body>
</html>
