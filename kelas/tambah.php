<?php
include "../config/koneksi.php";

if(isset($_POST['simpan'])){

    $nama = trim($_POST['nama_kelas']);

    // Validasi nama kelas
    $cek = mysqli_query($conn,"
        SELECT *
        FROM kelas
        WHERE nama_kelas='$nama'
    ");

    if(mysqli_num_rows($cek) > 0){

        echo "
        <script>
            alert('Nama kelas sudah ada!');
            window.location='tambah.php';
        </script>
        ";

        exit;
    }

    mysqli_query($conn,"
        INSERT INTO kelas(nama_kelas)
        VALUES('$nama')
    ");

    echo "
    <script>
        alert('Data kelas berhasil ditambahkan');
        window.location='index.php';
    </script>";
    exit;
}
?>

<link rel="stylesheet" href="../css/style.css">

<?php include "../includes/sidebar.php"; ?>

<div class="content">

<?php include "../includes/topbar.php"; ?>

<h2>Tambah Kelas</h2>

<form method="POST">

    <label>Nama Kelas</label>
    <input type="text" name="nama_kelas" required>

    <br><br>

    <button class="btn btn-add" name="simpan">
        Simpan
    </button>

    <a href="index.php" class="btn btn-back">
        Kembali
    </a>

</form>

</div>