<?php
include "../config/koneksi.php";

$id = $_GET['id'];

/* nonaktifkan semua */
mysqli_query($conn,"UPDATE tahun_akademik SET status='Tidak Aktif'");

/* aktifkan yang dipilih */
mysqli_query($conn,"UPDATE tahun_akademik SET status='Aktif' WHERE id_tahun='$id'");

header("location:index.php");
?>