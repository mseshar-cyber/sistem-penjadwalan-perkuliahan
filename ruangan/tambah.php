<?php
include "../config/koneksi.php";

if (isset($_POST['simpan'])) {
    $nama = $_POST['nama'];

    $cek = mysqli_query($conn, "SELECT * FROM ruangan WHERE nama_ruangan='$nama'");

    if (mysqli_num_rows($cek) > 0) {

        echo "
    <script>
        alert('Ruangan sudah ada!');
        window.location='tambah.php';
    </script>
    ";

        exit;
    }
    mysqli_query($conn, "INSERT INTO ruangan(nama_ruangan,kapasitas)
    VALUES('$_POST[nama]','$_POST[kapasitas]')");

    header("location:index.php");
}
?>

<link rel="stylesheet" href="../css/style.css">
<?php include "../includes/sidebar.php"; ?>

<div class="content">
    <?php include "../includes/topbar.php"; ?>

    <form method="POST">

        <label>Nama Ruangan</label>
        <input type="text" name="nama">

        <label>Kapasitas</label>
        <input type="number" name="kapasitas">

        <button class="btn btn-add" name="simpan">Simpan</button>
        <a href="index.php" class="btn btn-back">Kembali</a>

    </form>

</div>