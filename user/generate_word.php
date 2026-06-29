<?php

require '../vendor/autoload.php';

use PhpOffice\PhpWord\TemplateProcessor;

include '../config/koneksi.php';

$id_kontrak = $_POST['id_kontrak'];
$id_mitra   = $_POST['id_mitra'];

$petugas = $_POST['petugas'];

if(empty($petugas)){
    die("Pilih minimal satu petugas.");
}

$kontrak = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT *
FROM kontrak
WHERE id='$id_kontrak'
"));

if(!$kontrak){
    die("Data kontrak tidak ditemukan.");
}

$template = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT *
FROM template
WHERE judul='".$kontrak['judul_kontrak']."'
AND kelompok='Kontrak'
LIMIT 1
"));

if(!$template){
    die("Template tidak ditemukan.");
}

$templatePath =
__DIR__ .
"/../admin/kelola_master/template/uploads/" .
$template['file_template'];

if(!file_exists($templatePath)){
    die("File template tidak ditemukan.");
}

$pihakPertama = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT *
FROM peserta
WHERE id='$id_mitra'
"));

if(!$pihakPertama){
    die("Data pihak pertama tidak ditemukan.");
}

$hari_array = [
'Sunday'=>'Minggu',
'Monday'=>'Senin',
'Tuesday'=>'Selasa',
'Wednesday'=>'Rabu',
'Thursday'=>'Kamis',
'Friday'=>'Jumat',
'Saturday'=>'Sabtu'
];

$bulan_array = [
1=>'Januari',
2=>'Februari',
3=>'Maret',
4=>'April',
5=>'Mei',
6=>'Juni',
7=>'Juli',
8=>'Agustus',
9=>'September',
10=>'Oktober',
11=>'November',
12=>'Desember'
];

$hari = $hari_array[
date('l',strtotime($kontrak['tanggal_kontrak']))
];

$tanggal = date(
'd',
strtotime($kontrak['tanggal_kontrak'])
);

$bulan = $bulan_array[
(int)date(
'm',
strtotime($kontrak['tanggal_kontrak'])
)
];

$tahun = date(
'Y',
strtotime($kontrak['tanggal_kontrak'])
);