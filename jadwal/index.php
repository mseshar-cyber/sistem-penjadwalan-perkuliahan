<?php
include "../config/koneksi.php";

$hari = isset($_GET['hari']) ? $_GET['hari'] : '';
$dosen = isset($_GET['dosen']) ? $_GET['dosen'] : '';
$kelas = isset($_GET['kelas']) ? $_GET['kelas'] : '';
$ruangan = isset($_GET['ruangan']) ? $_GET['ruangan'] : '';

$query = "
SELECT 
jadwal.*,
matakuliah.nama_mk,
dosen.nama_dosen,
kelas.nama_kelas,
ruangan.nama_ruangan,
jam_kuliah.jam_mulai,
jam_kuliah.jam_selesai

FROM jadwal

JOIN penawaran ON jadwal.id_penawaran = penawaran.id_penawaran
JOIN matakuliah ON penawaran.id_mk = matakuliah.id_mk
JOIN dosen ON jadwal.id_dosen = dosen.id_dosen
JOIN kelas ON jadwal.id_kelas = kelas.id_kelas
JOIN ruangan ON jadwal.id_ruangan = ruangan.id_ruangan
JOIN jam_kuliah ON jadwal.id_jam = jam_kuliah.id_jam

WHERE 1=1
";

if ($hari != '') {
    $query .= " AND jadwal.hari='$hari'";
}

if ($dosen != '') {
    $query .= " AND jadwal.id_dosen='$dosen'";
}

if ($kelas != '') {
    $query .= " AND jadwal.id_kelas='$kelas'";
}

if ($ruangan != '') {
    $query .= " AND jadwal.id_ruangan='$ruangan'";
}

$query .= " ORDER BY FIELD(jadwal.hari,'Senin','Selasa','Rabu','Kamis','Jumat'), jam_mulai";

$data = mysqli_query($conn, $query);
?>

<link rel="stylesheet" href="../css/style.css">

<?php include "../includes/sidebar.php"; ?>

<div class="content">

    <?php include "../includes/topbar.php"; ?>

    <a href="tambah.php" class="btn btn-add">+ Tambah Jadwal</a>

    <br><br>

    <form method="GET" style="margin-bottom:20px;">

        <select name="hari">
            <option value="">-- Hari --</option>
            <option value="Senin">Senin</option>
            <option value="Selasa">Selasa</option>
            <option value="Rabu">Rabu</option>
            <option value="Kamis">Kamis</option>
            <option value="Jumat">Jumat</option>
        </select>

        <select name="dosen">
            <option value="">-- Dosen --</option>
            <?php
            $dosen = mysqli_query($conn, "SELECT * FROM dosen");
            while ($d = mysqli_fetch_array($dosen)) {
                ?>
                <option value="<?= $d['id_dosen'] ?>">
                    <?= $d['nama_dosen'] ?>
                </option>
            <?php } ?>
        </select>

        <select name="kelas">
            <option value="">-- Kelas --</option>
            <?php
            $kelas = mysqli_query($conn, "SELECT * FROM kelas");
            while ($k = mysqli_fetch_array($kelas)) {
                ?>
                <option value="<?= $k['id_kelas'] ?>">
                    <?= $k['nama_kelas'] ?>
                </option>
            <?php } ?>
        </select>

        <select name="ruangan">
            <option value="">-- Ruangan --</option>
            <?php
            $ruangan = mysqli_query($conn, "SELECT * FROM ruangan");
            while ($r = mysqli_fetch_array($ruangan)) {
                ?>
                <option value="<?= $r['id_ruangan'] ?>">
                    <?= $r['nama_ruangan'] ?>
                </option>
            <?php } ?>
        </select>

        <button class="btn btn-edit">Filter</button>
        <a href="index.php" class="btn btn-back">Reset</a>

    </form>

    <br>

    <table>
        <tr>
            <th>No</th>
            <th>Hari</th>
            <th>Jam</th>
            <th>Mata Kuliah</th>
            <th>Dosen</th>
            <th>Kelas</th>
            <th>Ruangan</th>
            <th>Aksi</th>
        </tr>

        <?php
        $no = 1;
        while ($d = mysqli_fetch_array($data)) {
            ?>

            <tr>
                <td><?= $no++ ?></td>
                <td><?= $d['hari'] ?></td>
                <td>
                    <?= date('H:i', strtotime($d['jam_mulai'])) ?> -
                    <?= date('H:i', strtotime($d['jam_selesai'])) ?>
                </td>
                <td><?= $d['nama_mk'] ?></td>
                <td><?= $d['nama_dosen'] ?></td>
                <td>
                    <?= $d['nama_kelas']; ?>
                </td>
                <td><?= $d['nama_ruangan'] ?></td>
                <td>
                    <a href="edit.php?id=<?= $d['id_jadwal'] ?>" class="btn btn-edit">Edit</a>
                    <a href="hapus.php?id=<?= $d['id_jadwal'] ?>" class="btn btn-delete"
                        onclick="return confirm('Hapus jadwal?')">Hapus</a>
                    </a>
                </td>
            </tr>

        <?php } ?>

    </table>

</div>