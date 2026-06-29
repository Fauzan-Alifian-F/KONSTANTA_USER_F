<?php
include '../config/koneksi.php';

$id = $_GET['id'];

mysqli_query($conn,"
DELETE FROM bast
WHERE id='$id'
");

header("Location: bast.php");
?>