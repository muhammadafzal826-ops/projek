<?php
session_start();
include '../koneksi.php';
$query = mysqli_query($conn, "SELECT * FROM artikel ORDER BY tanggal DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Baca Artikel</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>

<div class="dashboard-container">
    <div class="sidebar">
        <h2 class="side-logo">WORKOUT <span>HOME</span></h2>
        <div class="menu">
            <a href="profil.php">Profil</a>
            <a href="beranda.php">Beranda</a>
            <a href="tambah.php">Catat Latihan</a>
            <a href="riwayat.php">Riwayat Saya</a>
            <a href="baca_artikel.php" class="active">Tips Kesehatan</a>
            <a href="program_latihan.php">Program Coach</a>
            <a href="../logout.php" class="logout-btn">Logout</a>
        </div>
    </div>
    
    <div class="main-content">    
        <h1 class="judul-halaman">Tips <span>Kesehatan</span></h1>
        
        <div class="grid-artikel">
            <?php while($row = mysqli_fetch_assoc($query)) : ?>
                <div class="card-artikel">
                    
                    <div class="foto-container">
                        <?php if(!empty($row['foto']) && file_exists("../img/".$row['foto'])) { ?>
                            <img src="../img/<?php echo $row['foto']; ?>">
                        <?php } else { ?>
                            <div class="no-image-text">No Image</div>
                        <?php } ?>
                    </div>

                    <div class="card-body-artikel">
                        <small class="tgl-artikel"><?= $row['tanggal']; ?></small>
                        <h3 class="judul-artikel"><?= $row['judul']; ?></h3>
                        
                        <div class="isi-artikel">
                            <p><?= substr($row['isi'], 0, 80) . '...'; ?></p>
                        </div>
                        
                        <div class="btn-detail-container">
                            <a href="detail.php?id=<?= $row['id']; ?>" class="btn-detail-link">Lihat Detail &rarr;</a>
                        </div>
                    </div>

                </div>
            <?php endwhile; ?>
        </div>
    </div>
</div>

</body>
</html>
