<?php include "../config/koneksi.php"; ?>

<link rel="stylesheet" href="../css/style.css">

<?php include "../includes/sidebar.php"; ?>

<div class="content">

    <?php include "../includes/topbar.php"; ?>

    <a href="tambah.php" class="btn btn-add">+ Tambah Tahun Akademik</a>
    <br><br>

    <table>
        <tr>
            <th>No</th>
            <th>Tahun</th>
            <th>Semester</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>

        <?php
        $no = 1;
        $data = mysqli_query($conn, "SELECT * FROM tahun_akademik");

        while ($d = mysqli_fetch_array($data)) {
            ?>

            <tr>
                <td><?= $no++ ?></td>
                <td><?= $d['tahun'] ?></td>
                <td><?= $d['semester'] ?></td>
                <td><?= $d['status'] ?></td>
                <td>
                    <?php if ($d['status'] != 'Aktif') { ?>
                        <div class="table-actions">
                            <a href="aktif.php?id=<?= $d['id_tahun'] ?>" class="btn btn-edit">Aktifkan</a>
                            <a href="edit.php?id=<?= $d['id_tahun'] ?>" class="btn btn-edit">Edit</a>
                        </div>
                    <?php } else { ?>
                        <a href="edit.php?id=<?= $d['id_tahun'] ?>" class="btn btn-edit">Edit</a>
                    <?php } ?>
                </td>
            </tr>

        <?php } ?>
    </table>

</div>