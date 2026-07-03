<?php
include "config/koneksi.php";

/* STATISTIK */
$dosen = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM dosen"));
$mk = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM matakuliah"));
$ruangan = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM ruangan"));
$jadwal = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM jadwal"));

$aktif = mysqli_fetch_array(mysqli_query($conn,"
SELECT * FROM tahun_akademik WHERE status='Aktif' LIMIT 1
"));
?>

<link rel="stylesheet" href="css/style.css?v=2">

<?php include "includes/sidebar.php"; ?>

<div class="content">

<?php include "includes/topbar.php"; ?>

<h2>Dashboard</h2>
<p style="color:#666">Sistem Penjadwalan Perkuliahan</p>

<br>

<div class="card-container">

    <div class="card">
        <h3>👨‍🏫 DOSEN</h3>
        <h1><?= $dosen ?></h1>
    </div>

    <div class="card">
        <h3>📚 MATA KULIAH</h3>
        <h1><?= $mk ?></h1>
    </div>

    <div class="card">
        <h3>🏫 RUANGAN</h3>
        <h1><?= $ruangan ?></h1>
    </div>

    <div class="card">
        <h3>🗓 JADWAL</h3>
        <h1><?= $jadwal ?></h1>
    </div>

</div>

<br>

<div class="card">
    <h3>🎓 TAHUN AKADEMIK AKTIF</h3>
    <h2>
        <?= $aktif ? $aktif['tahun']." - ".$aktif['semester'] : "Belum diatur" ?>
    </h2>
</div>

</div>