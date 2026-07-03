<?php include "../config/koneksi.php"; ?>

<link rel="stylesheet" href="../css/style.css">

<?php include "../includes/sidebar.php"; ?>

<div class="content">

<?php include "../includes/topbar.php"; ?>

<a href="tambah.php" class="btn btn-add">+ Tambah Ruangan</a>
<br><br>

<table>
<tr>
    <th>No</th>
    <th>Nama Ruangan</th>
    <th>Kapasitas</th>
    <th>Aksi</th>
</tr>

<?php
$no=1;
$data=mysqli_query($conn,"SELECT * FROM ruangan");

while($d=mysqli_fetch_array($data)){
?>

<tr>
    <td><?= $no++ ?></td>
    <td><?= $d['nama_ruangan'] ?></td>
    <td><?= $d['kapasitas'] ?></td>
    <td>
        <a href="edit.php?id=<?= $d['id_ruangan'] ?>" class="btn btn-edit">Edit</a>
        <a href="hapus.php?id=<?= $d['id_ruangan'] ?>" class="btn btn-delete" onclick="return confirm('Hapus data?')">Hapus</a>
    </td>
</tr>

<?php } ?>

</table>

</div>