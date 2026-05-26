<?php
session_start();
include '../koneksi.php';
if ($_SESSION['role'] != 'admin') { header("Location: ../index.php"); exit; }

$judul = $_POST['judul'];
$isi = $_POST['isi'];

// Mengambil data file yang diupload
$nama_foto = $_FILES['foto']['name'];
$tmp_foto = $_FILES['foto']['tmp_name'];

// Mengubah nama foto agar unik (mencegah nama file kembar)
$foto_baru = date('dmYHis') . '_' . $nama_foto;

// Jalur folder tempat menyimpan foto (buat folder 'img' di luar folder admin kamu)
$path = "../img/" . $foto_baru;

// Proses upload dan simpan data
if (move_uploaded_file($tmp_foto, $path)) {
    // Jika upload berhasil, masukkan nama file foto baru ke database
    $query = mysqli_query($conn, "INSERT INTO artikel (judul, isi, foto) VALUES ('$judul', '$isi', '$foto_baru')");

    if ($query) {
        echo "<script>alert('Artikel berhasil ditambahkan!'); window.location='kel_artikel.php';</script>";
    } else {
        echo "<script>alert('Gagal menyimpan ke database!'); window.location='kel_artikel.php';</script>";
    }
} else {
    echo "<script>alert('Gagal mengupload foto!'); window.location='kel_artikel.php';</script>";
}
?>