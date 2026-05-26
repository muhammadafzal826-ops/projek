<?php 
session_start();
include '../koneksi.php'; 

if (!isset($_SESSION['login'])) { 
    header("Location: ../index.php"); 
    exit; 
}

$user_id = $_SESSION['user_id'];

$query_mandiri = mysqli_query($conn, "SELECT * FROM workouts WHERE user_id = '$user_id' AND kategori = 'mandiri' ORDER BY id DESC");
$query_coach = mysqli_query($conn, "SELECT * FROM workouts WHERE user_id = '$user_id' AND kategori = 'coach' ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Riwayat Aktivitas</title>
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
                <a href="riwayat.php" class="active">Riwayat Saya</a>
                <a href="baca_artikel.php">Tips Kesehatan</a>
                <a href="program_latihan.php">Program Coach</a>
                <a href="../logout.php" class="logout-btn">Logout</a>
            </nav>
        </div>

        <div class="main-content">    
            <div class="riwayat-wrapper">
                <h1 class="judul-halaman">Log <span>Aktivitas</span></h1>

                <h2 class="riwayat-section-title-mandiri">🏃‍♂️ LATIHAN MANDIRI</h2>
                <div class="table-container-futuristic" style="margin-bottom: 40px;">
                    <table class="program-table">
                        <thead>
                            <tr>
                                <th>NO</th>
                                <th>AKTIVITAS</th>
                                <th>REPETISI</th>
                                <th>WAKTU & TANGGAL</th>
                                <th class="text-center">AKSI</th>
                            </tr>
                        </thead>
                        <tbody>      
                            <?php 
                            $no = 1;
                            if (mysqli_num_rows($query_mandiri) == 0) {
                                echo "<tr><td colspan='5' style='text-align: center; color: #557777; font-style: italic;'>Belum ada data latihan mandiri.</td></tr>";
                            }
                            while($row = mysqli_fetch_assoc($query_mandiri)) : ?>
                            <tr>
                                <td class="text-dim"><?= $no++; ?></td>
                                <td class="highlight-cyan"><?= strtoupper($row['nama_aktivitas']); ?></td>
                                <td><span class="badge-reps"><?= $row['repetisi']; ?> Reps</span></td>
                                <td class="text-dim">
                                    <?php 
                                        $tgl_mentah = $row['tanggal'];
                                        if(!$tgl_mentah || $tgl_mentah == "0000-00-00 00:00:00") {
                                            echo "<span style='color: #444;'>NOT_RECORDED</span>";
                                        } else {
                                            echo date('d M Y | H:i', strtotime($tgl_mentah)); 
                                        }
                                    ?>
                                </td>
                                <td class="text-center">
                                    <a href="edit.php?id=<?= $row['id']; ?>" class="btn-action edit">EDIT</a>
                                    <a href="hapus.php?id=<?= $row['id']; ?>" class="btn-action hapus" onclick="return confirm('Hapus data aktivitas ini dari sistem?')">HAPUS</a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>

                <h2 class="riwayat-section-title-coach">📋 PROGRAM COACH</h2>
                <div class="table-container-futuristic">
                    <table class="program-table">
                        <thead>
                            <tr>
                                <th>NO</th>
                                <th>AKTIVITAS PROGRAM</th>
                                <th>STATUS</th>
                                <th>WAKTU & TANGGAL</th>
                                <th class="text-center">AKSI</th>
                            </tr>
                        </thead>
                        <tbody>      
                            <?php 
                            $no = 1;
                            if (mysqli_num_rows($query_coach) == 0) {
                                echo "<tr><td colspan='5' style='text-align: center; color: #557777; font-style: italic;'>Belum ada program coach yang diselesaikan.</td></tr>";
                            }
                            while($row = mysqli_fetch_assoc($query_coach)) : ?>
                            <tr>
                                <td class="text-dim"><?= $no++; ?></td>
                                <td style="color: #00ff00; font-weight: bold;"><?= strtoupper($row['nama_aktivitas']); ?></td>
                                <td><span class="badge-selesai">Selesai</span></td>               
                                <td class="text-dim">
                                    <?php 
                                        $tgl_mentah = $row['tanggal'];
                                        if(!$tgl_mentah || $tgl_mentah == "0000-00-00 00:00:00") {
                                            echo "<span style='color: #444;'>NOT_RECORDED</span>";
                                        } else {
                                            echo date('d M Y | H:i', strtotime($tgl_mentah)); 
                                        }
                                    ?>
                                </td>
                                <td class="text-center">
                                    <a href="edit.php?id=<?= $row['id']; ?>" class="btn-action edit">EDIT</a>
                                    <a href="hapus.php?id=<?= $row['id']; ?>" class="btn-action hapus" onclick="return confirm('Hapus data aktivitas ini dari sistem?')">HAPUS</a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
</body>
</html>
