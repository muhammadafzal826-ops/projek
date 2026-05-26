<?php
include '../koneksi.php';

$id = $_GET['id']; 

$query = "DELETE FROM users WHERE id = '$id'";
$hasil = mysqli_query($conn, $query);

if($hasil){
    header("location:kel_user.php");
} else {
    echo "Gagal menghapus: " . mysqli_error($conn);
}
?>