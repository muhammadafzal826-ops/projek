<?php
session_start();
include '../koneksi.php';

$user_id = $_SESSION['user_id'];
$id_user = $user_id;

$query = mysqli_query($conn, "SELECT * FROM users WHERE id = '$user_id'");
$u = mysqli_fetch_assoc($query); 

$total_query = mysqli_query($conn, "SELECT SUM(repetisi) as total_semua FROM workouts WHERE user_id = '$user_id'");
$total_data = mysqli_fetch_assoc($total_query);
$total_semua = $total_data['total_semua'] ?? 0;

if ($total_semua <= 60) {
    $global_rank = "PEMULA"; 
    $global_warna = "#ff4e4e"; 
    $global_next = 60;
} elseif ($total_semua <= 200) {
    $global_rank = "RATA-RATA"; 
    $global_warna = "#ffaa00"; 
    $global_next = 200;
} elseif ($total_semua <= 500) {
    $global_rank = "MASTER"; 
    $global_warna = "#00f2ff"; 
    $global_next = 500;
} elseif ($total_semua <= 750) {
    $global_rank = "SUHU"; 
    $global_warna = "#a04ef6"; 
    $global_next = 750;
} else {
    $global_rank = "SEPUH"; 
    $global_warna = "#00ff66"; 
    $global_next = $total_semua;
}

$global_persen = ($total_semua / ($global_next ?? 1)) * 100;
if($global_persen > 100 || $total_semua > 750) $global_persen = 100;

$stats_query = mysqli_query($conn, "SELECT nama_aktivitas, SUM(repetisi) as total_reps FROM workouts WHERE user_id = '$user_id' GROUP BY nama_aktivitas");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Workout Home</title>
    <link rel="stylesheet" href="../style.css">
</head>

<body>
<div class="dashboard-container">

    <div class="sidebar">
        <h2 class="side-logo">WORKOUT <span>HOME</span></h2>
            <nav class="menu">
                <a href="profil.php">profil</a>
                <a href="beranda.php" class="active">Beranda</a>
                <a href="tambah.php">Catat Latihan</a>
                <a href="riwayat.php">Riwayat Saya</a>
                <a href="baca_artikel.php">Tips Kesehatan</a>
                <a href="program_latihan.php">Program Coach</a>
                <a href="../logout.php" class="logout-btn">Logout</a>
            </nav>
    </div>

    <div class="main-content scrollable-content">
        <div class="profile-wrapper">
            
            <div class="profile-header">
                <h2 class="profile-title"> STATUS USER</h2>
                <p class="profile-subtitle">Selamat datang kembali, ksatria <strong><?= htmlspecialchars($u['username']); ?></strong>!</p>
            </div>

            <div class="profile-grid">
                
                <div>
                    <div class="rank-card" style="--theme-color: <?= $global_warna; ?>;">
                        <span class="card-label">RANK AKUN GLOBAL</span>
                        <h1 class="rank-name"><?= $global_rank; ?></h1>
                        
                        <div class="stats-total">
                            <p class="stats-label">Total Seluruh Repetisi:</p>
                            <h2 class="stats-count"><?= $total_semua; ?> <span>Reps</span></h2>
                        </div>
                        
                        <?php if ($global_rank != "SEPUH") : ?>
                            <div class="progress-info">
                                <span>Menuju Rank Selanjutnya</span>
                                <span><?= $total_semua; ?> / <?= $global_next; ?> Reps</span>
                            </div>
                            <div class="custom-progress-bg">
                                <div class="progress-bar" style="width: <?= $global_persen; ?>%;"></div>
                            </div>
                        <?php else : ?>
                            <p class="max-level-alert"> LEVEL MAKSIMAL CAPAIAN!</p>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="movement-section">
                    <h3 class="section-title">Progres Level Gerakan</h3>
                    
                    <div class="level-container">
                        <?php 
                        if(mysqli_num_rows($stats_query) > 0) :
                            while($row = mysqli_fetch_assoc($stats_query)) : 
                                $reps = $row['total_reps'];
                                $nama_olahraga = strtoupper($row['nama_aktivitas']);

                                if ($reps <= 20) { $rank = "Pemula"; $target = 20; $warna = "#ff4e4e"; }
                                elseif ($reps <= 50) { $rank = "Rata-rata"; $target = 50; $warna = "#ffaa00"; }
                                elseif ($reps <= 100) { $rank = "Master"; $target = 100; $warna = "#00f2ff"; }
                                elseif ($reps <= 200) { $rank = "Suhu"; $target = 200; $warna = "#a04ef6"; }
                                else { $rank = "Sepuh"; $target = $reps; $warna = "#00ff66"; }

                                $persen = ($reps / $target) * 100;
                                if($persen > 100) $persen = 100;
                        ?>
                            <div class="movement-card" style="--theme-color: <?= $warna; ?>;">
                                <div class="movement-header">
                                    <strong class="movement-name"><?= htmlspecialchars($nama_olahraga); ?></strong>
                                    <span class="badge-rank"><?= $rank; ?></span>
                                </div>
                                <div class="movement-info">
                                    <span>Repetisi Terkumpul</span>
                                    <span><strong class="highlight-reps"><?= $reps; ?></strong> / <?= $target; ?> Reps</span>
                                </div>
                                <div class="custom-progress-bg">
                                    <div class="progress-bar" style="width: <?= $persen; ?>%;"></div>
                                </div>
                            </div>
                        <?php 
                            endwhile;
                        else : 
                        ?>
                            <p class="empty-data">Belum ada data latihan individu.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html