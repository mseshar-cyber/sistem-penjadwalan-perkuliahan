<?php
include "../config/koneksi.php";

$id=$_GET['id'];
$d=mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM matakuliah WHERE id_mk='$id'"));

if(isset($_POST['update'])){
    mysqli_query($conn,"UPDATE matakuliah SET 
    kode_mk='$_POST[kode]',
    nama_mk='$_POST[nama]',
    sks='$_POST[sks]'
    WHERE id_mk='$id'
    ");

    header("location:index.php");
}
?>

<link rel="stylesheet" href="../css/style.css">

<?php include "../includes/sidebar.php"; ?>

<div class="content">

<?php include "../includes/topbar.php"; ?>

<form method="POST">

<label>Kode MK</label>
<input type="text" name="kode" value="<?= $d['kode_mk'] ?>">

<label>Nama MK</label>
<input type="text" name="nama" value="<?= $d['nama_mk'] ?>">

<label>SKS</label>
<input type="number" name="sks" value="<?= $d['sks'] ?>">

<button class="btn btn-edit" name="update">Update</button>
<a href="index.php" class="btn btn-back">Kembali</a>

</form>

</div>