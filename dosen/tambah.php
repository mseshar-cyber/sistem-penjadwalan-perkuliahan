<?php
include "../config/koneksi.php";

if (isset($_POST['simpan'])) {
    $nama = $_POST['nama'];
    $nidn = $_POST['nidn'];
    $nidn = $_POST['nidn'];

    $cek = mysqli_query($conn, "
SELECT *
FROM dosen
WHERE nidn='$nidn'
");

    if (mysqli_num_rows($cek) > 0) {

        echo "
    <script>
        alert('NIDN sudah terdaftar!');
        window.location='tambah.php';
    </script>
    ";

        exit;
    }
    mysqli_query($conn, "INSERT INTO dosen(nama_dosen,nidn) VALUES('$nama','$nidn')");

    header("location:index.php");
}
?>

<link rel="stylesheet" href="../css/style.css">

<?php include "../includes/sidebar.php"; ?>

<div class="content">

    <?php include "../includes/topbar.php"; ?>

    <form method="POST">
        <label>Nama Dosen</label>
        <input type="text" name="nama" required>

        <label>NIDN</label>
        <input type="text" name="nidn">

        <button class="btn btn-add" name="simpan">Simpan</button>
        <a href="index.php" class="btn btn-back">Kembali</a>
    </form>

</div>