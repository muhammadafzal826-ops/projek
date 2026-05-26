<?php
date_default_timezone_set('Asia/Jakarta');

session_start();
include '../koneksi.php';

if (!isset($_SESSION['login']) || $_SESSION['role'] != 'user') { 
    header("Location: ../index.php"); 
    exit; 
}

$id_program = $_GET['id'];
$id_user = $_SESSION['user_id'];

$query_program = mysqli_query($conn, "SELECT * FROM program_latihan WHERE id_program = '$id_program'");
$program = mysqli_fetch_assoc($query_program);

$daftar_quest = explode('|', $program['deskripsi']);

if (isset($_POST['selesai_quest'])) {
    $day_quest = $_POST['day_quest'];
    $nama_aktivitas = mysqli_real_escape_string($conn, $program['judul_program'] . " (" . $day_quest . ")");
    $tanggal_sekarang = date('Y-m-d H:i:s');

    $insert_log = mysqli_query($conn, "INSERT INTO workouts (user_id, nama_aktivitas, repetisi, tanggal, kategori) 
                                       VALUES ('$id_user', '$nama_aktivitas', 1, '$tanggal_sekarang', 'coach')");

    if ($insert_log) {
        echo "<script>alert('Quest " . $day_quest . " berhasil diselesaikan!'); window.location='riwayat.php';</script>";
        exit;
    } else {
        echo "<script>alert('Gagal menyimpan aktivitas: " . mysqli_error($conn) . "'); window.location='daily.php?id=" . $id_program . "';</script>";
        exit;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Daily Quest - Workout Home</title>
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

    <div class="main-content main-content-daily">
        <h1 class="daily-title">Daily Quest: <span><?= htmlspecialchars($program['judul_program']); ?></span></h1>
        <p class="daily-subtitle">Selesaikan misi harian dari Coach!</p>

        <div class="quest-container">
            <?php 
            foreach ($daftar_quest as $index => $misi_latihan) : 
                $hari_ke = $index + 1;
                if (trim($misi_latihan) == '') continue; 
            ?>
            <form action="" method="POST" class="quest-card">
                <input type="hidden" name="day_quest" value="Day <?= $hari_ke; ?>">
                
                <div>
                    <h3 class="quest-day-title">🔥 DAY <?= $hari_ke; ?></h3>
                    <p class="quest-misi">Misi: <?= htmlspecialchars(trim($misi_latihan)); ?></p>
                </div>
                
                <button type="submit" name="selesai_quest" class="quest-btn-selesai">
                    ✔ TANDAI SELESAI
                </button>
            </form>
            <?php endforeach; ?>
        </div>
    </div>
</div>
</body>
</html>
