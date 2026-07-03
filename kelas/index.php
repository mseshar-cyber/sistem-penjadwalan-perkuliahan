<?php
include "../config/koneksi.php";

$data = mysqli_query($conn, "
SELECT *
FROM kelas
ORDER BY nama_kelas ASC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Kelas</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<?php include "../includes/sidebar.php"; ?>

<div class="content">

    <?php include "../includes/topbar.php"; ?>

    <div class="page-header">
        <h2>Data Kelas</h2>

        <a href="tambah.php" class="btn btn-add">
            + Tambah Kelas
        </a>
    </div>

    <table>
        <thead>
            <tr>
                <th width="60">No</th>
                <th>Nama Kelas</th>
                <th width="180">Aksi</th>
            </tr>
        </thead>

        <tbody>

        <?php

        if(mysqli_num_rows($data) > 0){

            $no = 1;

            while($d = mysqli_fetch_array($data)){

        ?>

            <tr>

                <td align="center">
                    <?= $no++; ?>
                </td>

                <td>
                    <?= $d['nama_kelas']; ?>
                </td>

                <td align="center">

                    <a href="edit.php?id=<?= $d['id_kelas']; ?>"
                    class="btn btn-edit">
                        Edit
                    </a>

                    <a href="hapus.php?id=<?= $d['id_kelas']; ?>"
                    class="btn btn-delete"
                    onclick="return confirm('Yakin ingin menghapus kelas ini?')">
                        Hapus
                    </a>

                </td>

            </tr>

        <?php

            }

        }else{

        ?>

            <tr>

                <td colspan="3" align="center">
                    Belum ada data kelas.
                </td>

            </tr>

        <?php

        }

        ?>

        </tbody>

    </table>

</div>

</body>
</html>