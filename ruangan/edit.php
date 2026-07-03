<?php
include "../config/koneksi.php";

$id = $_GET['id'];
$d = mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM ruangan WHERE id_ruangan='$id'"));

if(isset($_POST['update'])){
    mysqli_query($conn,"UPDATE ruangan SET 
    nama_ruangan='$_POST[nama]',
    kapasitas='$_POST[kapasitas]'
    WHERE id_ruangan='$id'
    ");

    header("location:index.php");
}
?>

<link rel="stylesheet" href="../css/style.css">
<?php include "../includes/sidebar.php"; ?>

<div class="content">
<?php include "../includes/topbar.php"; ?>

<form method="POST">

<label>Nama Ruangan</label>
<input type="text" name="nama" value="<?= $d['nama_ruangan'] ?>">

<label>Kapasitas</label>
<input type="number" name="kapasitas" value="<?= $d['kapasitas'] ?>">

<button class="btn btn-edit" name="update">Update</button>
<a href="index.php" class="btn btn-back">Kembali</a>

</form>

</div>