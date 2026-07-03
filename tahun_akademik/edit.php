<?php
include "../config/koneksi.php";

$id = $_GET['id'];

$cek = mysqli_query($conn, "SELECT * FROM tahun_akademik WHERE tahun='$tahun' AND semester='$semester' AND id_tahun != '$id'");

if (mysqli_num_rows($cek) > 0) {

    echo "
    <script>
        alert('Tahun Akademik tersebut sudah ada!');
        window.location='edit.php?id=$id';
    </script>
    ";

    exit;
}

if ($status == "Aktif") {

    $cekAktif = mysqli_query($conn, "SELECT * FROM tahun_akademik WHERE status='Aktif' AND id_tahun != '$id'");

    if (mysqli_num_rows($cekAktif) > 0) {

        echo "
        <script>
            alert('Hanya boleh ada satu Tahun Akademik yang Aktif!');
            window.location='edit.php?id=$id';
        </script>
        ";

        exit;
    }
}

if (isset($_POST['update'])) {
    mysqli_query($conn, "UPDATE tahun_akademik SET
    tahun='$_POST[tahun]',
    semester='$_POST[semester]'
    WHERE id_tahun='$id'
    ");

    header("location:index.php");
}
?>

<link rel="stylesheet" href="../css/style.css">
<?php include "../includes/sidebar.php"; ?>

<div class="content">
    <?php include "../includes/topbar.php"; ?>

    <form method="POST">

        <label>Tahun Akademik</label>
        <input type="text" name="tahun" value="<?= $d['tahun'] ?>">

        <label>Semester</label>
        <select name="semester">
            <option <?= $d['semester'] == "Ganjil" ? "selected" : "" ?>>Ganjil</option>
            <option <?= $d['semester'] == "Genap" ? "selected" : "" ?>>Genap</option>
        </select>

        <button class="btn btn-edit" name="update">Update</button>
        <a href="index.php" class="btn btn-back">Kembali</a>

    </form>

</div>