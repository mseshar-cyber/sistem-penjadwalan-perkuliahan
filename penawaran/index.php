<?php include "../config/koneksi.php"; ?>

<link rel="stylesheet" href="../css/style.css">

<?php include "../includes/sidebar.php"; ?>

<div class="content">

    <?php include "../includes/topbar.php"; ?>

    <a href="tambah.php" class="btn btn-add">+ Tambah Penawaran</a>
    <br><br>

    <table>
        <tr>
            <th>No</th>
            <th>Mata Kuliah</th>
            <th>Tahun Akademik</th>
            <th>Aksi</th>
        </tr>

        <?php
        $no = 1;

        $data = mysqli_query($conn, "
SELECT penawaran.*, matakuliah.nama_mk, tahun_akademik.tahun, tahun_akademik.semester
FROM penawaran
JOIN matakuliah ON penawaran.id_mk = matakuliah.id_mk
JOIN tahun_akademik ON penawaran.id_tahun = tahun_akademik.id_tahun
");

        while ($d = mysqli_fetch_array($data)) {
            ?>

            <tr>
                <td><?= $no++ ?></td>
                <td><?= $d['nama_mk'] ?></td>
                <td><?= $d['tahun'] . " - " . $d['semester'] ?></td>
                <td>
                    <a href="hapus.php?id=<?= $d['id_penawaran'] ?>" class="btn btn-delete"
                        onclick="return confirm('Hapus data?')">Hapus</a>
                </td>
            </tr>



        <?php } ?>
    </table>

</div>