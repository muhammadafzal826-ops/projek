<?php
session_start();
include '../koneksi.php';

// Pastikan user sudah login
if (!isset($_SESSION['login']) || $_SESSION['role'] != 'user') { 
    header("Location: ../index.php"); 
    exit; 
}

// Ambil data ID User dari session dan ID Program dari URL
$id_user = $_SESSION['user_id']; 
$id_program = $_GET['id'];

// SINKRONISASI: Menggunakan nama kolom yang sesuai dengan database kamu (id_user)
$cek = mysqli_query($conn, "SELECT * FROM transaksi_program WHERE id_user = '$id_user' AND id_program = '$id_program'");

if (!$cek) {
    die("Query Gagal: " . mysqli_error($conn));
}

if (mysqli_num_rows($cek) == 0) {
    // Memasukkan data pendaftaran baru ke dalam tabel transaksi_program
    $insert = mysqli_query($conn, "INSERT INTO transaksi_program (id_user, id_program, status) VALUES ('$id_user', '$id_program', 'pending')");
    
    if ($insert) {
        echo "<script>alert('Pendaftaran berhasil dikirim! Menunggu konfirmasi Coach.'); window.location='program_latihan.php';</script>";
    } else {
        echo "<script>alert('Gagal mengirim pendaftaran: " . mysqli_error($conn) . "'); window.location='program_latihan.php';</script>";
    }
} else {
    // Pesan singkat tanpa teks abu-abu tambahan di belakangnya
    echo "<script>alert('Kamu sudah mendaftar program ini sebelumnya!'); window.location='program_latihan.php';</script>";
}
?>