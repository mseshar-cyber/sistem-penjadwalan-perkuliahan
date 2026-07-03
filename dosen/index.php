<?php
include "../config/koneksi.php";
?>

<link rel="stylesheet" href="../css/style.css?v=2">

<?php include "../includes/sidebar.php"; ?>

<div class="content">

<?php include "../includes/topbar.php"; ?>

<a href="tambah.php" class="btn btn-add">+ Tambah Dosen</a>
<br><br>

<table>
    <tr>
        <th>No</th>
        <th>Nama Dosen</th>
        <th>NIDN</th>
        <th>Aksi</th>
    </tr>

    <?php
    $no = 1;
    $data = mysqli_query($conn, "SELECT * FROM dosen");

    while($d = mysqli_fetch_array($data)){
    ?>

    <tr>
        <td><?= $no++ ?></td>
        <td><?= $d['nama_dosen'] ?></td>
        <td><?= $d['nidn'] ?></td>
        <td>
            <a href="edit.php?id=<?= $d['id_dosen'] ?>" class="btn btn-edit">Edit</a>
            <a href="hapus.php?id=<?= $d['id_dosen'] ?>" class="btn btn-delete" onclick="return confirm('Hapus data?')">Hapus</a>
        </td>
    </tr>

    <?php } ?>
</table>

</div>