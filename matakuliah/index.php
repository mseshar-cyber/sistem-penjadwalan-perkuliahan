<?php
include "../config/koneksi.php";
?>

<link rel="stylesheet" href="../css/style.css?v=2">

<?php include "../includes/sidebar.php"; ?>

<div class="content">

<?php include "../includes/topbar.php"; ?>

<div class="table-card">
    <div class="table-header">
        <h2>Data Mata Kuliah</h2>
        <a href="tambah.php" class="btn btn-add">+ Tambah Mata Kuliah</a>
    </div>

    <div class="table-card-body">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kode</th>
                    <th>Nama MK</th>
                    <th>SKS</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>

<?php
$no=1;
$data=mysqli_query($conn,"SELECT * FROM matakuliah");

while($d=mysqli_fetch_array($data)){
?>

<tr>
    <td><?= $no++ ?></td>
    <td><?= $d['kode_mk'] ?></td>
    <td><?= $d['nama_mk'] ?></td>
    <td><?= $d['sks'] ?></td>
    <td>
        <a href="edit.php?id=<?= $d['id_mk'] ?>" class="btn btn-edit">Edit</a>
        <a href="hapus.php?id=<?= $d['id_mk'] ?>" class="btn btn-delete" onclick="return confirm('Hapus data?')">Hapus</a>
    </td>
</tr>

<?php } ?>
            </tbody>
        </table>
    </div>
</div>

</div>