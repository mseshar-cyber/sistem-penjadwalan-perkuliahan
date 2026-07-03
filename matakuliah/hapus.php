<?php
include "../config/koneksi.php";

$id=$_GET['id'];

mysqli_query($conn,"DELETE FROM matakuliah WHERE id_mk='$id'");

header("location:index.php");
?>