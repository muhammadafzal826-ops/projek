<?php
session_start();
include '../koneksi.php';
if ($_SESSION['role'] != 'admin') { header("Location: ../index.php"); exit; }

$query = mysqli_query($conn, "SELECT * FROM artikel ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Kelola Artikel</title>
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
        <h1>Tambah Artikel</h1>
        <div class="box-form">
            <form action="tambah_artikel.php" method="POST" enctype="multipart/form-data">
                <label>Judul Artikel</label>
                <input type="text" name="judul" required>
                
                <label>Isi Artikel</label>
                <textarea name="isi" rows="5" required></textarea>
                
                <label>Foto Artikel</label>
                <input type="file" name="foto" accept="image/*" class="input-file">
                
                <button type="submit">Publish</button>
            </form>
        </div>

        <h1>Daftar Artikel</h1>
        <table>
            <thead>
                <tr>
                    <th>Foto</th>
                    <th>Judul</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = mysqli_fetch_assoc($query)) { ?>
                <tr>
                    <td>
                        <?php if(!empty($row['foto'])) { ?>
                            <img src="../img/<?php echo $row['foto']; ?>" width="80" style="border-radius: 4px;">
                        <?php } else { echo "No Photo"; } ?>
                    </td>
                    <td><?php echo $row['judul']; ?></td>
                    <td>
                        <a href="edit_artikel.php?id=<?php echo $row['id']; ?>" class="btn-edit">Edit</a>
                        <a href="hapus_artikel.php?id=<?php echo $row['id']; ?>" class="btn-remove" onclick="return confirm('Yakin hapus artikel ini?')">Hapus</a>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>
