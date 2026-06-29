<?php
include '../config/koneksi.php';

$id = $_GET['id'];

$data = mysqli_fetch_assoc(
    mysqli_query($conn,"
    SELECT id_kontrak 
    FROM kontrak_petugas 
    WHERE id='$id'
    ")
);

mysqli_query($conn,"
DELETE FROM kontrak_petugas 
WHERE id='$id'
");

header("Location: tambah_pegawai.php?id=".$data['id_kontrak']);
?>