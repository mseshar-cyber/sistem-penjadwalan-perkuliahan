<?php
include "../config/koneksi.php";

if(isset($_POST['simpan'])){

    $kode = trim($_POST['kode']);
    $nama = trim($_POST['nama']);
    $sks  = $_POST['sks'];

    // CEK KODE MK
    $cekKode = mysqli_query($conn,"
        SELECT *
        FROM matakuliah
        WHERE kode_mk='$kode'
    ");

    if(mysqli_num_rows($cekKode) > 0){
        echo "
        <script>
            alert('Kode Mata Kuliah sudah digunakan!');
            window.location='tambah.php';
        </script>";
        exit;
    }

    // CEK NAMA MK
    $cekNama = mysqli_query($conn,"
        SELECT *
        FROM matakuliah
        WHERE nama_mk='$nama'
    ");

    if(mysqli_num_rows($cekNama) > 0){
        echo "
        <script>
            alert('Nama Mata Kuliah sudah digunakan!');
            window.location='tambah.php';
        </script>";
        exit;
    }

    // SIMPAN
    mysqli_query($conn,"
        INSERT INTO matakuliah(kode_mk,nama_mk,sks)
        VALUES('$kode','$nama','$sks')
    ");

    echo "
    <script>
        alert('Data berhasil ditambahkan');
        window.location='index.php';
    </script>";
}
?>

<link rel="stylesheet" href="../css/style.css">

<?php include "../includes/sidebar.php"; ?>

<div class="content">

    <?php include "../includes/topbar.php"; ?>

    <form method="POST">
        <label>Kode MK</label>
        <input type="text" name="kode">

        <label>Nama Mata Kuliah</label>
        <input type="text" name="nama">

        <label>SKS</label>
        <input type="number" name="sks">

        <button class="btn btn-add" name="simpan">Simpan</button>
        <a href="index.php" class="btn btn-back">Kembali</a>
    </form>

</div>