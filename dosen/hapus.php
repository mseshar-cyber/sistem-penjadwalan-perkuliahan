<?php
include "../config/koneksi.php";

$id = $_GET['id'];

mysqli_query($conn,"DELETE FROM dosen WHERE id_dosen='$id'");

header("location:index.php");
?>