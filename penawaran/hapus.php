<?php
include "../config/koneksi.php";

$id = $_GET['id'];

mysqli_query($conn,"DELETE FROM penawaran WHERE id_penawaran='$id'");

header("location:index.php");
?>