<?php
include "../config/koneksi.php";

/* AMBIL PENAWARAN (MATA KULIAH SESUAI SEMESTER AKTIF) */
$penawaran = mysqli_query($conn, "
SELECT
    penawaran.id_penawaran,
    matakuliah.nama_mk,
    tahun_akademik.tahun,
    tahun_akademik.semester
FROM penawaran
JOIN matakuliah
    ON penawaran.id_mk = matakuliah.id_mk
JOIN tahun_akademik
    ON penawaran.id_tahun = tahun_akademik.id_tahun
WHERE tahun_akademik.status='Aktif'
ORDER BY matakuliah.nama_mk
");

/* DOSEN */
$dosen = mysqli_query($conn, "SELECT * FROM dosen");

/* RUANGAN */
$ruangan = mysqli_query($conn, "SELECT * FROM ruangan");

/* JAM */
$jam = mysqli_query($conn, "SELECT * FROM jam_kuliah");

if (isset($_POST['simpan'])) {

    $id_penawaran = $_POST['penawaran'];
    $id_dosen = $_POST['dosen'];
    $id_ruangan = $_POST['ruangan'];
    $id_jam = $_POST['jam'];
    $id_kelas = $_POST['kelas'];
    $hari = $_POST['hari'];

    /* VALIDASI BENTROK RUANGAN */
    $cek = mysqli_query($conn, "
        SELECT * FROM jadwal
        WHERE hari='$hari'
        AND id_jam='$id_jam'
        AND id_ruangan='$id_ruangan'
    ");

    if (mysqli_num_rows($cek) > 0) {
        echo "
        <script>
            alert('Gagal! Ruangan sudah digunakan pada hari dan jam tersebut.');
            window.location='tambah.php';
        </script>
        ";
        exit;
    }

    /* VALIDASI BENTROK DOSEN */
    $cekDosen = mysqli_query($conn, "
SELECT *
FROM jadwal
WHERE hari='$hari'
AND id_jam='$id_jam'
AND id_dosen='$id_dosen'
");

    if (mysqli_num_rows($cekDosen) > 0) {

        echo "
    <script>
        alert('Dosen sudah memiliki jadwal mengajar pada hari dan jam tersebut!');
        window.location='tambah.php';
    </script>";

        exit;
    }

    $cekKelas = mysqli_query($conn, "
SELECT *
FROM jadwal
WHERE hari='$hari'
AND id_jam='$id_jam'
AND id_kelas='$id_kelas'
");

    if (mysqli_num_rows($cekKelas) > 0) {

        echo "
    <script>
        alert('Kelas sudah memiliki jadwal pada hari dan jam tersebut!');
        window.location='tambah.php';
    </script>";

        exit;
    }

    /* SIMPAN */
    mysqli_query($conn, "
    INSERT INTO jadwal(
    id_penawaran,
id_dosen,
id_ruangan,
id_jam,
id_kelas,
hari

)
VALUES(

'$id_penawaran',
'$id_dosen',
'$id_ruangan',
'$id_jam',
'$id_kelas',
'$hari'

)
    ");

    echo "
    <script>
        alert('Jadwal berhasil ditambahkan');
        window.location='index.php';
    </script>
    ";
}
?>

<link rel="stylesheet" href="../css/style.css">

<?php include "../includes/sidebar.php"; ?>

<div class="content">

    <?php include "../includes/topbar.php"; ?>

    <h3>Tambah Jadwal</h3>

    <form method="POST">

        <label>Mata Kuliah</label>
        <select name="penawaran" required>
            <option value="">-- Pilih Mata Kuliah --</option>

            <?php while ($p = mysqli_fetch_array($penawaran)) { ?>

                <option value="<?= $p['id_penawaran'] ?>">
                    <?= $p['nama_mk']; ?>
                    (<?= $p['tahun']; ?> - <?= $p['semester']; ?>)
                </option>

            <?php } ?>

        </select>

        <label>Dosen</label>
        <select name="dosen" required>
            <option value="">-- Pilih Dosen --</option>
            <?php while ($d = mysqli_fetch_array($dosen)) { ?>
                <option value="<?= $d['id_dosen'] ?>">
                    <?= $d['nama_dosen'] ?>
                </option>
            <?php } ?>
        </select>

        <label>Ruangan</label>
        <select name="ruangan" required>
            <option value="">-- Pilih Ruangan --</option>
            <?php while ($r = mysqli_fetch_array($ruangan)) { ?>
                <option value="<?= $r['id_ruangan'] ?>">
                    <?= $r['nama_ruangan'] ?>
                </option>
            <?php } ?>
        </select>

        <label>Hari</label>
        <select name="hari" required>
            <option>Senin</option>
            <option>Selasa</option>
            <option>Rabu</option>
            <option>Kamis</option>
            <option>Jumat</option>
        </select>

        <label>Jam</label>
        <select name="jam" required>
            <?php while ($j = mysqli_fetch_array($jam)) { ?>
                <option value="<?= $j['id_jam'] ?>">
                    <?= date('H:i', strtotime($j['jam_mulai'])) ?> -
                    <?= date('H:i', strtotime($j['jam_selesai'])) ?>
                </option>
            <?php } ?>
        </select>

        <label>Kelas</label>
        <?php

        $kelas = mysqli_query($conn, "
SELECT *
FROM kelas
ORDER BY nama_kelas
");

        ?>

        <label>Kelas</label>

        <select name="kelas" required>

            <option value="">-- Pilih Kelas --</option>

            <?php while ($k = mysqli_fetch_array($kelas)) { ?>

                <option value="<?= $k['id_kelas'] ?>">
                    <?= $k['nama_kelas'] ?>
                </option>

            <?php } ?>

        </select>

        <br><br>

        <button class="btn btn-add" name="simpan">Simpan</button>
        <a href="index.php" class="btn btn-back">Kembali</a>

    </form>

</div>