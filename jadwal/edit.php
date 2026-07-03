<?php
include "../config/koneksi.php";

$id = $_GET['id'];

/* DATA JADWAL YANG AKAN DIEDIT */
$jadwal = mysqli_fetch_array(mysqli_query($conn, "
SELECT * FROM jadwal WHERE id_jadwal='$id'
"));

/* DATA DROPDOWN */
$penawaran = mysqli_query($conn, "
SELECT penawaran.id_penawaran, matakuliah.nama_mk
FROM penawaran
JOIN matakuliah ON penawaran.id_mk = matakuliah.id_mk
JOIN tahun_akademik ON penawaran.id_tahun = tahun_akademik.id_tahun
WHERE tahun_akademik.status='Aktif'
");

$dosen = mysqli_query($conn, "SELECT * FROM dosen");
$ruangan = mysqli_query($conn, "SELECT * FROM ruangan");
$jam = mysqli_query($conn, "SELECT * FROM jam_kuliah");

if (isset($_POST['update'])) {

    $id_penawaran = $_POST['penawaran'];
    $id_dosen = $_POST['dosen'];
    $id_ruangan = $_POST['ruangan'];
    $id_jam = $_POST['jam'];
    $kelas = $_POST['kelas'];
    $hari = $_POST['hari'];

    /* VALIDASI BENTROK RUANGAN (KECUALI DATA SENDIRI) */
    $cek = mysqli_query($conn, "
        SELECT * FROM jadwal
        WHERE hari='$hari'
        AND id_jam='$id_jam'
        AND id_ruangan='$id_ruangan'
        AND id_jadwal != '$id'
    ");

    if (mysqli_num_rows($cek) > 0) {
        echo "
        <script>
            alert('Gagal! Ruangan sudah dipakai di jadwal lain.');
            window.location='edit.php?id=$id';
        </script>
        ";
        exit;
    }

    /* VALIDASI BENTROK DOSEN */
    $cekDosen = mysqli_query($conn,"
    SELECT *
    FROM jadwal
    WHERE hari='$hari'
    AND id_jam='$id_jam'
    AND id_dosen='$id_dosen'
    AND id_jadwal != '$id'
    ");
    
    if(mysqli_num_rows($cekDosen)>0){
        echo "
        <script>
        alert('Dosen sudah memiliki jadwal pada hari dan jam tersebut!');
        window.location='edit.php?id=$id';
        </script>";
        exit;
    }

    $cekKelas = mysqli_query($conn,"
SELECT *
FROM jadwal
WHERE hari='$hari'
AND id_jam='$id_jam'
AND id_kelas='$id_kelas'
");

if(mysqli_num_rows($cekKelas)>0){

    echo "
    <script>
        alert('Kelas sudah memiliki jadwal pada hari dan jam tersebut!');
        window.location='tambah.php';
    </script>";

    exit;
}

    mysqli_query($conn, "
        UPDATE jadwal SET
            id_penawaran='$id_penawaran',
            id_dosen='$id_dosen',
            id_ruangan='$id_ruangan',
            id_jam='$id_jam',
            kelas='$kelas',
            hari='$hari'
        WHERE id_jadwal='$id'
    ");

    echo "
    <script>
        alert('Jadwal berhasil diupdate');
        window.location='index.php';
    </script>
    ";
}
?>

<link rel="stylesheet" href="../css/style.css">

<?php include "../includes/sidebar.php"; ?>

<div class="content">

    <?php include "../includes/topbar.php"; ?>

    <h3>Edit Jadwal</h3>

    <form method="POST">

        <label>Mata Kuliah</label>
        <select name="penawaran" required>
            <?php while ($p = mysqli_fetch_array($penawaran)) { ?>
                <option value="<?= $p['id_penawaran'] ?>" <?= $p['id_penawaran'] == $jadwal['id_penawaran'] ? 'selected' : '' ?>>
                    <?= $p['nama_mk'] ?>
                </option>
            <?php } ?>
        </select>

        <label>Dosen</label>
        <select name="dosen" required>
            <?php while ($d = mysqli_fetch_array($dosen)) { ?>
                <option value="<?= $d['id_dosen'] ?>" <?= $d['id_dosen'] == $jadwal['id_dosen'] ? 'selected' : '' ?>>
                    <?= $d['nama_dosen'] ?>
                </option>
            <?php } ?>
        </select>

        <label>Ruangan</label>
        <select name="ruangan" required>
            <?php while ($r = mysqli_fetch_array($ruangan)) { ?>
                <option value="<?= $r['id_ruangan'] ?>" <?= $r['id_ruangan'] == $jadwal['id_ruangan'] ? 'selected' : '' ?>>
                    <?= $r['nama_ruangan'] ?>
                </option>
            <?php } ?>
        </select>

        <label>Hari</label>
        <select name="hari">
            <?php
            $hariList = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'];
            foreach ($hariList as $h) {
                ?>
                <option value="<?= $h ?>" <?= $jadwal['hari'] == $h ? 'selected' : '' ?>>
                    <?= $h ?>
                </option>
            <?php } ?>
        </select>

        <label>Jam</label>
        <select name="jam">
            <?php while ($j = mysqli_fetch_array($jam)) { ?>
                <option value="<?= $j['id_jam'] ?>" <?= $j['id_jam'] == $jadwal['id_jam'] ? 'selected' : '' ?>>
                    <?= date('H:i', strtotime($j['jam_mulai'])) ?> -
                    <?= date('H:i', strtotime($j['jam_selesai'])) ?>
                </option>
            <?php } ?>
        </select>

        <label>Kelas</label>
        <select name="kelas">

            <?php while ($k = mysqli_fetch_array($kelas)) { ?>

                <option value="<?= $k['id_kelas']; ?>" <?= $jadwal['id_kelas'] == $k['id_kelas'] ? 'selected' : ''; ?>
                    >

                    <?= $k['nama_kelas']; ?>

                </option>

            <?php } ?>

        </select>

        <br><br>

        <button class="btn btn-edit" name="update">Update</button>
        <a href="index.php" class="btn btn-back">Kembali</a>

    </form>

</div>