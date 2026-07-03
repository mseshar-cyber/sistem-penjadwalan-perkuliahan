<?php
include "../config/koneksi.php";

$id = $_GET['id'];
$data = mysqli_query($conn,"SELECT * FROM dosen WHERE id_dosen='$id'");
$d = mysqli_fetch_array($data);

if(isset($_POST['update'])){
    mysqli_query($conn,"UPDATE dosen SET 
        nama_dosen='$_POST[nama]',
        nidn='$_POST[nidn]'
        WHERE id_dosen='$id'
    ");

    header("location:index.php");
}
?>

<link rel="stylesheet" href="../css/style.css">

<?php include "../includes/sidebar.php"; ?>

<div class="content">

<?php include "../includes/topbar.php"; ?>

<form method="POST">
    <label>Nama Dosen</label>
    <input type="text" name="nama" value="<?= $d['nama_dosen'] ?>">

    <label>NIDN</label>
    <input type="text" name="nidn" value="<?= $d['nidn'] ?>">

    <button class="btn btn-edit" name="update">Update</button>
    <a href="index.php" class="btn btn-back">Kembali</a>
</form>

</div>