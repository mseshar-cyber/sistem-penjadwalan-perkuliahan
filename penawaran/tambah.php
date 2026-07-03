<?php
include "../config/koneksi.php";

if(isset($_POST['simpan'])){
    mysqli_query($conn,"INSERT INTO penawaran(id_mk,id_tahun)
    VALUES('$_POST[mk]','$_POST[tahun]')");

    header("location:index.php");
}
?>

<link rel="stylesheet" href="../css/style.css">
<?php include "../includes/sidebar.php"; ?>

<div class="content">
<?php include "../includes/topbar.php"; ?>

<form method="POST">

<label>Mata Kuliah</label>

<select name="matakuliah" required>

<option value="">-- Pilih Mata Kuliah --</option>

<?php 
$matakuliah = mysqli_query($conn,"
SELECT *
FROM matakuliah
WHERE id_mk NOT IN (
    SELECT id_mk
    FROM penawaran
)
ORDER BY nama_mk ASC
");
while($mk = mysqli_fetch_array($matakuliah)){ ?>

<option value="<?= $mk['id_mk']; ?>">
    <?= $mk['kode_mk']; ?> - <?= $mk['nama_mk']; ?>
</option>

<?php } ?>

</select>

<label>Tahun Akademik</label>

<select name="tahun" required>

<option value="">-- Pilih Tahun Akademik --</option>

<?php 
$tahun = mysqli_query($conn,"
SELECT *
FROM tahun_akademik
WHERE status='Aktif'
");
while($t=mysqli_fetch_array($tahun)){ ?>

<option value="<?= $t['id_tahun'] ?>">
    <?= $t['tahun'] ?> - <?= $t['semester'] ?>
</option>

<?php } ?>

</select>

<button class="btn btn-add" name="simpan">Simpan</button>
<a href="index.php" class="btn btn-back">Kembali</a>

</form>

</div>