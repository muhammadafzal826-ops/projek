<?php
session_start();
include '../koneksi.php';

if (!isset($_SESSION['login']) || $_SESSION['role'] != 'user') { 
    header("Location: ../index.php"); 
    exit; 
}

$id_user = $_SESSION['user_id'];
$query = mysqli_query($conn, "SELECT * FROM program_latihan");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Program Coach - Workout Home</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>

<div class="dashboard-container">
    <div class="sidebar">
        <h2 class="side-logo">WORKOUT <span>HOME</span></h2>
        <nav class="menu">
            <a href="profil.php">Profil</a>
            <a href="beranda.php">Beranda</a>
            <a href="tambah.php">Catat Latihan</a>
            <a href="riwayat.php">Riwayat Saya</a>
            <a href="baca_artikel.php">Tips Kesehatan</a>
            <a href="program_latihan.php" class="active">Program Coach</a>
            <a href="../logout.php" class="logout-btn">Logout</a>
        </nav>
    </div>

    <div class="main-content">
        <h1 class="judul-halaman">Program <span>Coach</span></h1>

        <div class="grid-artikel">
            <?php 
            if ($query) {
                while($row = mysqli_fetch_assoc($query)) : 
                    $id_program = $row['id_program']; 
                    
                    $cek_status = mysqli_query($conn, "SELECT status FROM transaksi_program WHERE id_user = '$id_user' AND id_program = '$id_program'");
                    
                    $data_status = null;
                    if ($cek_status) {
                        $data_status = mysqli_fetch_assoc($cek_status);
                    }
            ?>
                <div class="card-artikel card-program-latihan">
                    <div>
                        <small class="tgl-artikel">PROGRAM COACH</small>
                        
                        <h3 class="judul-artikel"><?= $row['judul_program']; ?></h3>
                        
                        <div class="isi-artikel">
                            <?php if ($data_status && $data_status['status'] == 'approved') : ?>
                                <p><?= nl2br($row['deskripsi']); ?></p>
                            <?php else : ?>
                                <p style="color: #666; font-style: italic;">🔒 Konten Terkunci. Silahkan ajukan pendaftaran ke Coach untuk membuka program latihan ini.</p>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="aksi-container">
                        <?php if (!$data_status) : ?>
                            <a href="request.php?id=<?= $id_program; ?>" class="btn-ikut-card" style="background: #00ffff; color: #000;">
                                Daftar Program
                            </a>
                        <?php elseif ($data_status['status'] == 'pending') : ?>
                            <span class="btn-ikut-card" style="background: #334e4e; color: #ffaa00; cursor: not-allowed;">
                                Menunggu Acc...
                            </span>
                        <?php elseif ($data_status['status'] == 'approved') : ?>
                            <a href="daily.php?id=<?= $id_program; ?>" class="btn-ikut-card" style="background: #00ff00; color: #000;">
                                Mulai Latihan &rarr;
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            <?php 
                endwhile; 
            } else {
                echo "<p style='color: red;'>Gagal memuat data program: " . mysqli_error($conn) . "</p>";
            }
            ?>
        </div>
    </div>
</div>

</body>
</html>
