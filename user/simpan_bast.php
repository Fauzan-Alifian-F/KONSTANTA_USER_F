<?php
include '../config/koneksi.php';

$id_kontrak   = $_POST['id_kontrak'];
$tanggal_bast = $_POST['tanggal_bast'];
$judul_bast   = $_POST['judul_bast'];

mysqli_query($conn,"
INSERT INTO bast
(id_kontrak, tanggal_bast, judul_bast)
VALUES
(
'$id_kontrak',
'$tanggal_bast',
'$judul_bast'
)
");

header("Location: bast.php");
exit;
?>