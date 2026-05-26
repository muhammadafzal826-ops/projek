<?php
session_start();
include '../koneksi.php';

if (!isset($_SESSION['role'])) { 
    header("Location: ../index.php"); 
    exit; 
}

if (isset($_POST['simpan_aktivitas'])) {
    $username_aktif = $_SESSION['username']; 
    $jenis_olahraga = $_POST['jenis_olahraga'];
    $repetisi = $_POST['repetisi'];
    
    $query = mysqli_query($conn, "INSERT INTO workouts (user_id, nama_aktivitas, repetisi, tanggal) 
                                  VALUES ((SELECT id FROM users WHERE username = '$username_aktif'), '$jenis_olahraga', '$repetisi', NOW())");
    
    if ($query) {
        echo "<script>alert('Aktivitas latihan berhasil dicatat!'); window.location='riwayat.php';</script>";
    } else {
        $error_mysql = mysqli_error($conn);
        echo "<script>alert('Gagal menyimpan! Pesan Error: $error_mysql');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Catat Latihan - Workout Home</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>

<div class="dashboard-container">
    <div class="sidebar">
        <h2 class="side-logo">WORKOUT <span>HOME</span></h2>
        <div class="menu">
            <a href="profil.php">Profil</a>
            <a href="beranda.php">Beranda</a>
            <a href="tambah.php" class="active">Catat Latihan</a>
            <a href="riwayat.php">Riwayat Saya</a>
            <a href="baca_artikel.php">Tips Kesehatan</a>
            <a href="program_latihan.php">Program Coach</a>
            <a href="../logout.php" class="logout-btn">Logout</a>
        </div>
    </div>
    
    <div class="main-content">    
        <div class="tambah-box">
            
            <h2 class="tambah-title">CATAT <span>LATIHAN</span></h2>
            
            <form action="" method="POST">
                
                <div class="tambah-group">
                    <label class="tambah-label">Jenis Olahraga</label>
                    <select name="jenis_olahraga" required class="tambah-select">
                        <option value="" disabled selected>-- Pilih Jenis Olahraga --</option>
                        <option value="Push Up">Push Up</option>
                        <option value="Sit Up">Sit Up</option>
                        <option value="Pull Up">Pull Up</option>
                        <option value="Squat">Squat</option>
                    </select>
                </div>
                
                <div class="tambah-group-last">
                    <label class="tambah-label">Jumlah Repetisi</label>
                    <input type="number" name="repetisi" placeholder="Masukkan jumlah (misal: 15)" required class="tambah-input">
                </div>
                
                <button type="submit" name="simpan_aktivitas" class="tambah-btn">
                    SIMPAN AKTIVITAS
                </button>

            </form>
        </div>
    </div>
</div>

</body>
</html>
