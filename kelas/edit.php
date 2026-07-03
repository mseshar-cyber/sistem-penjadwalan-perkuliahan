<?php
include "../config/koneksi.php";

$id = $_GET['id'];

$data = mysqli_fetch_array(mysqli_query($conn,"
SELECT *
FROM kelas
WHERE id_kelas='$id'
"));

if(isset($_POST['update'])){

    $nama = trim($_POST['nama_kelas']);

    // Validasi nama kelas
    $cek = mysqli_query($conn,"
        SELECT *
        FROM kelas
        WHERE nama_kelas='$nama'
        AND id_kelas != '$id'
    ");

    if(mysqli_num_rows($cek) > 0){

        echo "
        <script>
            alert('Nama kelas sudah digunakan!');
            window.location='edit.php?id=$id';
        </script>
        ";

        exit;
    }

    mysqli_query($conn,"
        UPDATE kelas
        SET nama_kelas='$nama'
        WHERE id_kelas='$id'
    ");

    echo "
    <script>
        alert('Data berhasil diubah');
        window.location='index.php';
    </script>";
    exit;
}
?>

<link rel="stylesheet" href="../css/style.css">

<?php include "../includes/sidebar.php"; ?>

<div class="content">

<?php include "../includes/topbar.php"; ?>

<h2>Edit Kelas</h2>

<form method="POST">

    <label>Nama Kelas</label>

    <input
        type="text"
        name="nama_kelas"
        value="<?= $data['nama_kelas']; ?>"
        required
    >

    <br><br>

    <button class="btn btn-edit" name="update">
        Update
    </button>

    <a href="index.php" class="btn btn-back">
        Kembali
    </a>

</form>

</div>