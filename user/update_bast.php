<?php
include '../config/koneksi.php';

mysqli_query($conn,"
UPDATE bast SET

tanggal_bast='".$_POST['tanggal']."',
judul_bast='".$_POST['judul']."'

WHERE id='".$_POST['id']."'
");

header("Location: bast.php");
exit;
?>