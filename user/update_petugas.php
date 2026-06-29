<?php
include '../config/koneksi.php';

mysqli_query($conn,"
UPDATE kontrak_petugas SET
    id_peserta='".$_POST['id_peserta']."',
    id_jabatan='".$_POST['id_jabatan']."'
WHERE id='".$_POST['id']."'
");

header("Location: tambah_pegawai.php?id=".$_POST['id_kontrak']);
?>