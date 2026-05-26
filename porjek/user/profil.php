<?php 
session_start();
include '../koneksi.php'; 

if (!isset($_SESSION['user_id'])) { 
    header("Location: ../index.php"); 
    exit; 
}

$user_id = $_SESSION['user_id'];
$sukses = "";
$error = "";

if (isset($_POST['update_profil'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $umur = intval($_POST['umur']);
    $tinggi_badan = intval($_POST['tinggi_badan']);
    $berat_badan = intval($_POST['berat_badan']);

    $update_query = "UPDATE users SET 
                    username = '$username', 
                    umur = '$umur', 
                    tinggi_badan = '$tinggi_badan', 
                    berat_badan = '$berat_badan' 
                    WHERE id = '$user_id'";

    if (mysqli_query($conn, $update_query)) {
        $sukses = "Data profil ksatria berhasil diperbarui!";
    } else {
        $error = "Gagal memperbarui data: " . mysqli_error($conn);
    }
}

$user_query = mysqli_query($conn, "SELECT * FROM users WHERE id = '$user_id'");
$user_data = mysqli_fetch_assoc($user_query);

$umur = $user_data['umur'] ?? 0;
$tb = $user_data['tinggi_badan'] ?? 0;
$bb = $user_data['berat_badan'] ?? 0;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Profil & Status Karakter</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <div class="dashboard-container">
        
        <div class="sidebar">
            <h2 class="side-logo">WORKOUT <span>HOME</span></h2>
            <nav class="menu">
                <a href="profil.php" class="active">Profil</a>
                <a href="beranda.php">Beranda</a>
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
                    <h2 class="profile-title">PROFIL KSATRIA</h2>
                    <p class="profile-subtitle">Atur dan pantau perkembangan status fisik latihanmu.</p>
                </div>

                <?php if ($sukses): ?>
                    <div class="profil-success-alert"><?= $sukses; ?></div>
                <?php endif; ?>

                <div class="profile-grid-system">
                    
                    <div class="rpg-profile-card">
                        <span class="card-label">DATA CURRENT STATUS</span>
                        <h2 class="profil-data-title">STATUS AKTIF</h2>
                        
                        <div class="rpg-info-item">
                            <span class="stats-label">Username / Nama</span>
                            <p class="highlight-cyan-text"><?= htmlspecialchars($user_data['username']); ?></p>
                        </div>
                        
                        <div class="rpg-info-item">
                            <span class="stats-label">Umur Skg</span>
                            <h3 class="profil-stat-value"><?= $umur; ?> <span class="profil-stat-unit">Tahun</span></h3>
                        </div>
                        
                        <div class="rpg-info-item">
                            <span class="stats-label">Tinggi Badan</span>
                            <h3 class="profil-stat-value"><?= $tb; ?> <span class="profil-stat-unit">cm</span></h3>
                        </div>
                        
                        <div class="rpg-info-item">
                            <span class="stats-label">Berat Badan</span>
                            <h3 class="profil-stat-value"><?= $bb; ?> <span class="profil-stat-unit">kg</span></h3>
                        </div>
                    </div>

                    <div class="rpg-profile-card edit-mode">
                        <span class="card-label rpg-label-purple">MODIFIKASI STATUS</span>
                        <h2 class="profil-status-title">EDIT DATA FISIK</h2>
                        
                        <form action="" method="POST">
                            <div class="input-group">
                                <label class="stats-label">Username</label>
                                <input type="text" name="username" class="rpg-input-dark" value="<?= htmlspecialchars($user_data['username']); ?>" required>
                            </div>
                            
                            <div class="input-group">
                                <label class="stats-label">Umur (Tahun)</label>
                                <input type="number" name="umur" class="rpg-input-dark" value="<?= $umur; ?>" min="1" required>
                            </div>
                            
                            <div class="input-group">
                                <label class="stats-label">Tinggi Badan (cm)</label>
                                <input type="number" name="tinggi_badan" class="rpg-input-dark" value="<?= $tb; ?>" min="1" required>
                            </div>
                            
                            <div class="input-group">
                                <label class="stats-label">Berat Badan (kg)</label>
                                <input type="number" name="berat_badan" class="rpg-input-dark" value="<?= $bb; ?>" min="1" required>
                            </div>
                            
                            <button type="submit" name="update_profil" class="rpg-btn-submit">Simpan Perubahan</button>
                        </form>
                    </div>

                </div>
            </div>
        </div>
    </div>
</body>
</html>
