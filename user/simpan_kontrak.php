<?php
include '../config/koneksi.php';

/* AMBIL DATA FORM */
$id_dipa  = $_POST['id_dipa'];
$no_surat = $_POST['no_surat'];
$tanggal  = $_POST['tanggal'];
$judul    = $_POST['judul'];
$mulai    = $_POST['mulai'];
$selesai  = $_POST['selesai'];

/* SIMPAN DATA KONTRAK */
mysqli_query($conn,"
INSERT INTO kontrak
(
    id_dipa,
    no_surat,
    tanggal_kontrak,
    judul_kontrak,
    tanggal_mulai,
    tanggal_selesai
)
VALUES
(
    '$id_dipa',
    '$no_surat',
    '$tanggal',
    '$judul',
    '$mulai',
    '$selesai'
)");

/* AMBIL ID KONTRAK TERAKHIR */
$id_kontrak = mysqli_insert_id($conn);

/* SIMPAN BESARAN HONOR */
foreach ($_POST['id_jabatan'] as $i => $jabatan) {

    $jenis_dokumen = $_POST['jenis_dokumen'][$i];
    $nilai = preg_replace('/[^0-9]/', '', $_POST['nilai'][$i]);
    $id_satuan = $_POST['id_satuan'][$i];

    mysqli_query($conn,"
    INSERT INTO kontrak_petugas
    (
        id_kontrak,
        id_peserta,
        id_jabatan,
        jenis_dokumen,
        nilai,
        id_satuan
    )
    VALUES
    (
        '$id_kontrak',
        NULL,
        '$jabatan',
        '$jenis_dokumen',
        '$nilai',
        '$id_satuan'
    )");
}

header("Location: kontrak.php");
exit;
?>