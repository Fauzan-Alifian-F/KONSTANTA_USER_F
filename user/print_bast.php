<?php

require '../vendor/autoload.php';

session_start();

use PhpOffice\PhpWord\TemplateProcessor;

include '../config/koneksi.php';

if (!isset($_POST['petugas'])) {
    die("Pilih minimal satu petugas.");
}

$idBast = $_POST['id_bast'];
$petugas   = $_POST['petugas'];

$bast = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT *
FROM bast
WHERE id='$idBast'
"));

if(!$bast){
    die("Data BAST tidak ditemukan.");
}

$kontrak = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT *
FROM kontrak
WHERE id='".$bast['id_kontrak']."'
"));

if(!$kontrak){
    die("Data kontrak tidak ditemukan.");
}

$dipa = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT *
FROM dipa
WHERE id='".$kontrak['id_dipa']."'
"));

if(!$dipa){
    die("Data DIPA tidak ditemukan.");
}

$kodePengguna = $_SESSION['kode'];

$idTemplate = $_POST['id_template'];

$template = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT *
FROM template
WHERE id='$idTemplate'
"));

if(!$template){
    die("Template BAST tidak ditemukan.");
}

$templatePath =
__DIR__ .
"/../admin/kelola_master/template/uploads/" .
$template['file_template'];

if(!file_exists($templatePath)){
    die("File template tidak ditemukan.");
}



$tempFolder = __DIR__ . "/../temp/";

if(!is_dir($tempFolder)){
    mkdir($tempFolder,0777,true);
}

$fileHasil = [];

$hariArray = [
    'Sunday' => 'Minggu',
    'Monday' => 'Senin',
    'Tuesday' => 'Selasa',
    'Wednesday' => 'Rabu',
    'Thursday' => 'Kamis',
    'Friday' => 'Jumat',
    'Saturday' => 'Sabtu'
];

$bulanArray = [
    1=>"Januari",
    2=>"Februari",
    3=>"Maret",
    4=>"April",
    5=>"Mei",
    6=>"Juni",
    7=>"Juli",
    8=>"Agustus",
    9=>"September",
    10=>"Oktober",
    11=>"November",
    12=>"Desember"
];

$hari = $hariArray[date('l',strtotime($bast['tanggal_bast']))];

$tanggal = date('d',strtotime($bast['tanggal_bast']));

$bulan = $bulanArray[(int)date('m',strtotime($bast['tanggal_bast']))];

$tahun = date('Y',strtotime($bast['tanggal_bast']));

foreach($petugas as $idPetugas){

    $word = new TemplateProcessor($templatePath);

    $d = mysqli_fetch_assoc(mysqli_query($conn,"
        SELECT

        bp.*,

        b.id AS id_bast,
        b.tanggal_bast,
        b.judul_bast,

        k.id AS id_kontrak,
        k.no_surat,

        kp.nilai,

        p.nama,
        p.nip,
        p.alamat,
        p.kecamatan,
        p.kelurahan,

        j.nama_jabatan,

        s.nama_satuan

        FROM bast_petugas bp

        JOIN bast b
        ON bp.id_bast=b.id

        JOIN kontrak k
        ON b.id_kontrak=k.id

        JOIN kontrak_petugas kp
        ON bp.id_kontrak_petugas=kp.id

        JOIN peserta p
        ON kp.id_peserta=p.id

        JOIN jabatan j
        ON kp.id_jabatan=j.id

        JOIN satuan s
        ON kp.id_satuan=s.id

        WHERE bp.id='$idPetugas'
        "));

        $word->setValue(
        'Survei',
        $bast['judul_bast']
    );

    $word->setValue(
        'SurveiBesar',
        strtoupper($bast['judul_bast'])
    );

    $word->setValue(
        'NoKontrak',
        $d['no_surat']
    );

    $word->setValue(
    'NamaPPK',
    $dipa['nama_ppk']
    );

    $word->setValue(
    'NoDipa',
    $dipa['no_dipa']
    );

    $word->setValue(
    'NipPPK',
    $dipa['nip_ppk']
    );

    $word->setValue(
    'KodePengguna',
    $kodePengguna
    );

    $word->setValue('Nama',$d['nama']);

$word->setValue('NamaBesar',strtoupper($d['nama']));

$word->setValue('NIK',$d['nip']);

$word->setValue(
'Alamat',
$d['alamat'].", ".$d['kelurahan'].", ".$d['kecamatan']
);

$word->setValue(
'Survei',
$bast['judul_bast']
);

$word->setValue(
'NamaSurveiBesar',
strtoupper($bast['judul_bast'])
);

$word->setValue(
'NoBAST',
$d['no_surat']
);

$word->setValue(
'Target',
$d['target']
);

$word->setValue(
'Realisasi',
$d['realisasi']
);

$word->setValue(
'Satuan',
$d['nama_satuan']
);

$word->setValue(
'Bentuk',
$d['jenis_dokumen']
);

$word->setValue(
'Nu',
$d['id_kontrak']
);

$word->setValue(
'BlnAngka',
date('m',strtotime($bast['tanggal_bast']))
);

$word->setValue(
'BlnAngkaKontrak',
date('m',strtotime($bast['tanggal_bast']))
);

$word->setValue(
'Hari',
$hari
);

$word->setValue(
'TglHuruf',
$tanggal
);

$word->setValue(
'BlnHuruf',
$bulan
);

$word->setValue(
'ThnHuruf',
$tahun
);

        $judul = preg_replace(
        '/[^A-Za-z0-9 ]/',
        '',
        $bast['judul_bast']
        );

        $nama = preg_replace(
        '/[^A-Za-z0-9 ]/',
        '',
        $d['nama']
        );

        $namaFile =
        "BAST ".
        $judul.
        " - ".
        $nama.
        ".docx";

    $lokasi =
        $tempFolder.
        $namaFile;

    $word->saveAs($lokasi);

    $fileHasil[] = $lokasi;

}
if(count($fileHasil)==1){

    $file = $fileHasil[0];

    header("Content-Description: File Transfer");
    header("Content-Type: application/vnd.openxmlformats-officedocument.wordprocessingml.document");
    header("Content-Disposition: attachment; filename=\"".basename($file)."\"");
    header("Content-Length: ".filesize($file));

    readfile($file);

    unlink($file);

    exit;

}
/* =====================================
   JIKA LEBIH DARI 1 PETUGAS
===================================== */

$zipName =
$tempFolder.
preg_replace(
'/[^A-Za-z0-9 ]/',
'',
$bast['judul_bast']
).
".zip";

$zip = new ZipArchive();

if($zip->open($zipName, ZipArchive::CREATE | ZipArchive::OVERWRITE)!==TRUE){

    die("Gagal membuat ZIP.");

}

foreach($fileHasil as $file){

    $zip->addFile(
        $file,
        basename($file)
    );

}

$zip->close();

header("Content-Type: application/zip");

header(
'Content-Disposition: attachment; filename="'.basename($zipName).'"'
);

header(
'Content-Length: '.filesize($zipName)
);

readfile($zipName);

foreach($fileHasil as $file){

    if(file_exists($file)){

        unlink($file);

    }

}

unlink($zipName);

exit;