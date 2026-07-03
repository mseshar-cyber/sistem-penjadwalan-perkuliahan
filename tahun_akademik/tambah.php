<?php
include "../config/koneksi.php";

if (isset($_POST['simpan'])) {
    $tahun = $_POST['tahun'];
    $semester = $_POST['semester'];
    $status = $_POST['status'];

    /* Cek Tahun + Semester */
    $cek = mysqli_query($conn, "SELECT * FROM tahun_akademik WHERE tahun='$tahun' AND semester='$semester'");

    if (mysqli_num_rows($cek) > 0) {

        echo "
    <script>
        alert('Tahun Akademik tersebut sudah ada!');
        window.location='tambah.php';
    </script>
    ";

        exit;
    }

    if ($status == "Aktif") {

        $cekAktif = mysqli_query($conn, "SELECT * FROM tahun_akademik WHERE status='Aktif'");

        if (mysqli_num_rows($cekAktif) > 0) {

            echo "
        <script>
            alert('Sudah ada Tahun Akademik yang Aktif!');
            window.location='tambah.php';
        </script>
        ";

            exit;
        }
    }

    mysqli_query($conn, "INSERT INTO tahun_akademik(tahun,semester,status) VALUES('$tahun','$semester','$status')");

    echo "
<script>
    alert('Data berhasil ditambahkan');
    window.location='index.php';
</script>";
    exit;

    mysqli_query($conn, "INSERT INTO tahun_akademik(tahun,semester,status)
    VALUES('$_POST[tahun]','$_POST[semester]','Tidak Aktif')");

    header("location:index.php");
}
?>

<link rel="stylesheet" href="../css/style.css">
<?php include "../includes/sidebar.php"; ?>

<div class="content">
    <?php include "../includes/topbar.php"; ?>

    <form method="POST">

        <label>Tahun Akademik</label>
        <input type="text" name="tahun">

        <label>Semester</label>
        <select name="semester">
            <option>Ganjil</option>
            <option>Genap</option>
        </select>

        <button class="btn btn-add" name="simpan">Simpan</button>
        <a href="index.php" class="btn btn-back">Kembali</a>

    </form>

</div>