<?php
include "../config/koneksi.php";

/* ambil id jadwal */
$id = $_GET['id'];

/* hapus data jadwal */
mysqli_query($conn,"
DELETE FROM jadwal
WHERE id_jadwal='$id'
");

/* kembali ke halaman utama */
echo "
<script>
    alert('Jadwal berhasil dihapus');
    window.location='index.php';
</script>
";
?>