<?php
include "../config/koneksi.php";

$id = $_GET['id'];

/*
CEK APAKAH KELAS MASIH DIGUNAKAN
DI TABEL JADWAL
*/

$cek = mysqli_query($conn,"
SELECT *
FROM jadwal
WHERE id_kelas='$id'
");

if(mysqli_num_rows($cek) > 0){

    echo "
    <script>
        alert('Kelas masih digunakan pada jadwal sehingga tidak dapat dihapus!');
        window.location='index.php';
    </script>";

    exit;
}

/* HAPUS DATA */

mysqli_query($conn,"
DELETE FROM kelas
WHERE id_kelas='$id'
");

echo "
<script>
    alert('Data kelas berhasil dihapus');
    window.location='index.php';
</script>";