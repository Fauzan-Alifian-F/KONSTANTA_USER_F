<?php
include '../config/koneksi.php';

$id_bast = $_POST['id_bast'];

foreach ($_POST['id_kontrak_petugas'] as $i => $petugas) {

    mysqli_query($conn,"
    INSERT INTO bast_petugas
    (
        id_bast,
        jenis_dokumen,
        target,
        realisasi,
        id_kontrak_petugas
    )
    VALUES
    (
        '$id_bast',
        '".$_POST['jenis_dokumen'][$i]."',
        '".$_POST['target'][$i]."',
        '".$_POST['realisasi'][$i]."',
        '$petugas'
    )
    ");

}

header("Location: bast.php");
exit;
?>