<?php
session_start();
include '../koneksi.php';
if ($_SESSION['role'] != 'admin') { header("Location: ../index.php"); exit; }

if (isset($_GET['aksi']) && $_GET['aksi'] == 'setuju') {
    $id_transaksi = $_GET['id'];
    mysqli_query($conn, "UPDATE transaksi_program SET status='approved' WHERE id_transaksi='$id_transaksi'");
    echo "<script>alert('Akses program disetujui!'); window.location='acc.php';</script>";
}

$query = mysqli_query($conn, "SELECT transaksi_program.*, program_latihan.judul_program, users.username 
                              FROM transaksi_program 
                              JOIN program_latihan ON transaksi_program.id_program = program_latihan.id_program 
                              JOIN users ON transaksi_program.id_user = users.id
                              WHERE transaksi_program.status = 'pending'");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Konfirmasi Program - Admin</title>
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
        <h1>Permintaan Akses Program Coach</h1>
        <table class="acc-table">
            <thead>
                <tr>
                    <th>Username User</th>
                    <th>Program Latihan</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (mysqli_num_rows($query) == 0) : ?>
                    <tr><td colspan="4" class="acc-empty">Tidak ada pendaftaran baru yang menunggu.</td></tr>
                <?php endif; ?>
                
                <?php while($row = mysqli_fetch_assoc($query)) : ?>
                <tr>
                    <td class="acc-username"><?= htmlspecialchars($row['username']); ?></td>
                    <td><?= $row['judul_program']; ?></td>
                    <td class="acc-status"><?= $row['status']; ?></td>
                    <td>
                        <a href="acc.php?id=<?= $row['id_transaksi']; ?>&aksi=setuju" class="acc-setuju-link" onclick="return confirm('Berikan izin akses ke program latihan untuk user ini?')">✔ Setujui Akses</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>
