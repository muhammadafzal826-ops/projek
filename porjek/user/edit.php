<?php 
session_start();
include '../koneksi.php'; 

if (!isset($_SESSION['login'])) { header("Location: ../index.php"); exit; }

$id = $_GET['id'];

$result = mysqli_query($conn, "SELECT * FROM workouts WHERE id = '$id'");
$data = mysqli_fetch_assoc($result);

if (isset($_POST['update'])) {
    if ($data['kategori'] == 'coach') {
        $nama_aktivitas = $data['nama_aktivitas'];
        $repetisi = $_POST['repetisi'];
    } else {
        $nama_aktivitas = $_POST['nama_aktivitas'];
        $repetisi = $_POST['repetisi'];
    }

    $sql = "UPDATE workouts SET nama_aktivitas = '$nama_aktivitas', repetisi = '$repetisi' WHERE id = '$id'";
    $query = mysqli_query($conn, $sql);

    if ($query) {
        echo "<script>alert('Data berhasil diperbarui!'); window.location='riwayat.php';</script>";
    } else {
        echo "<script>alert('Gagal memperbarui data!');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Aktivitas</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <div class="dashboard-container">
        <aside class="sidebar">
            <h2 class="side-logo">WORKOUT <span>HOME</span></h2>
            <nav class="menu">
                <a href="profil.php">Profil</a>
                <a href="beranda.php">Beranda</a>
                <a href="tambah.php">Catat Latihan</a>
                <a href="riwayat.php">Riwayat Saya</a>
                <a href="baca_artikel.php">Tips Kesehatan</a>
                <a href="program_latihan.php">Program Coach</a>
                <a href="../logout.php" class="logout-btn">Logout</a>
            </nav>
        </aside>

        <div class="main-content">
            <div class="form-center-container">
                
                <div class="box-form">
                    <h2>EDIT <span>AKTIVITAS</span></h2>
                    
                    <form action="" method="POST">
                        
                        <?php if ($data['kategori'] == 'coach') : ?>
                            <div class="input-group">
                                <label>Nama Program Coach (Terkunci)</label>
                                <input type="text" value="<?= $data['nama_aktivitas']; ?>" readonly>
                            </div>
                            
                            <div class="input-group">
                                <label>Status Tugas</label>
                                <select name="repetisi" class="edit-select" required>
                                    <option value="1" <?= ($data['repetisi'] == 1) ? 'selected' : ''; ?>>SELESAI</option>
                                    <option value="0" <?= ($data['repetisi'] == 0) ? 'selected' : ''; ?>>BELUM SELESAI / BATAL</option>
                                </select>
                            </div>

                        <?php else : ?>
                            <div class="input-group">
                                <label>Jenis Olahraga</label>
                                <select name="nama_aktivitas" class="edit-select" required>
                                    <option value="PUSH UP" <?= ($data['nama_aktivitas'] == 'PUSH UP') ? 'selected' : ''; ?>>PUSH UP</option>
                                    <option value="SIT UP" <?= ($data['nama_aktivitas'] == 'SIT UP') ? 'selected' : ''; ?>>SIT UP</option>
                                    <option value="PULL UP" <?= ($data['nama_aktivitas'] == 'PULL UP') ? 'selected' : ''; ?>>PULL UP</option>
                                    <option value="PLANK" <?= ($data['nama_aktivitas'] == 'PLANK') ? 'selected' : ''; ?>>PLANK</option>
                                    <option value="SQUAT" <?= ($data['nama_aktivitas'] == 'SQUAT') ? 'selected' : ''; ?>>SQUAT</option>
                                </select>
                            </div>
                            
                            <div class="input-group">
                                <label>Jumlah Repetisi</label>
                                <input type="number" name="repetisi" value="<?= $data['repetisi']; ?>" required>
                            </div>
                        <?php endif; ?>
                        
                        <div class="edit-action-group">
                            <button type="submit" name="update" class="btn-submit">UPDATE DATA</button>
                            <a href="riwayat.php" class="edit-cancel-link">Batal</a>
                        </div>
                    </form>
                </div>
                
            </div>
            <div class="character-area">
                <img src="../karakter.png" class="character-img" alt="Karakter">
            </div>
        </div>
    </div>
</body>
</html>
