<?php
include '../config/koneksi.php';

/* UPDATE DATA KONTRAK */
mysqli_query($conn,"
UPDATE kontrak SET
    no_surat='".$_POST['no_surat']."',
    tanggal_kontrak='".$_POST['tanggal']."',
    judul_kontrak='".$_POST['judul']."',
    tanggal_mulai='".$_POST['mulai']."',
    tanggal_selesai='".$_POST['selesai']."'
WHERE id='".$_POST['id']."'
");

/* UPDATE BESARAN HONOR */
foreach($_POST['id_honor'] as $i => $id_honor){

    $jenis_dokumen = $_POST['jenis_dokumen'][$i];

    /* bersihkan angka */
    $nilai = preg_replace('/[^0-9]/', '', $_POST['nilai'][$i]);

    mysqli_query($conn,"
    UPDATE kontrak_petugas SET
        jenis_dokumen='$jenis_dokumen',
        nilai='$nilai'
    WHERE id='$id_honor'
    ");
}

header("Location: kontrak.php");
?>
