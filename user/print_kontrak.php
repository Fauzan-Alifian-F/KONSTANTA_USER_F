<?php

require '../vendor/autoload.php';
session_start();
use PhpOffice\PhpWord\TemplateProcessor;

include '../config/koneksi.php';

if (!isset($_POST['petugas'])) {
    die("Pilih minimal satu petugas.");
}

$idKontrak = $_POST['id_kontrak'];
$petugas   = $_POST['petugas'];

$kontrak = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT *
FROM kontrak
WHERE id='$idKontrak'
"));

if(!$kontrak){
    die("Data kontrak tidak ditemukan.");
}

$idTemplate = $_POST['id_template'];

$template = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT *
FROM template
WHERE id='$idTemplate'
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

$dipa = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT *
FROM dipa
WHERE id='".$kontrak['id_dipa']."'
"));

if(!$dipa){
    die("Data DIPA tidak ditemukan.");
}

$kodePengguna =  $_SESSION['kode'];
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

$hari = $hariArray[date('l',strtotime($kontrak['tanggal_kontrak']))];

$tanggal = date('d',strtotime($kontrak['tanggal_kontrak']));

$bulan = $bulanArray[(int)date('m',strtotime($kontrak['tanggal_kontrak']))];

$tahun = date('Y',strtotime($kontrak['tanggal_kontrak']));

foreach($petugas as $idPetugas){

    $word = new TemplateProcessor($templatePath);

    $d = mysqli_fetch_assoc(mysqli_query($conn,"
    SELECT
        kp.*,
        p.nama,
        p.nip,
        p.alamat,
        p.kecamatan,
        p.kelurahan,
        j.nama_jabatan,
        s.nama_satuan
    FROM kontrak_petugas kp
    JOIN peserta p
        ON kp.id_peserta=p.id
    JOIN jabatan j
        ON kp.id_jabatan=j.id
    JOIN satuan s
        ON kp.id_satuan=s.id
    WHERE kp.id='$idPetugas'
    "));

        $word->setValue(
        'Survei',
        $kontrak['judul_kontrak']
    );

    $word->setValue(
        'SurveiBesar',
        strtoupper($kontrak['judul_kontrak'])
    );

    $word->setValue(
        'NoKontrak',
        $kontrak['no_surat']
    );

    $word->setValue(
        'NamaPPK',
        $dipa['nama_ppk']
    );

    $word->setValue(
    'KodePengguna',
    $kodePengguna
);

    $word->setValue(
        'Nama',
        $d['nama']
    );

    $word->setValue(
        'NamaBesar',
        strtoupper($d['nama'])
    );

    $word->setValue(
        'NIK',
        $d['nip']
    );

    $word->setValue(
        'Alamat',
        $d['alamat'].", ".$d['kelurahan'].", ".$d['kecamatan']
    );

    $word->setValue(
        'Honor',
        "Rp ".number_format($d['nilai'],0,",",".")
    );

    $word->setValue(
        'JabatanLengkap',
        $d['nama_jabatan']
    );

    $word->setValue(
        'TanggalMulai',
        $kontrak['tanggal_mulai']
    );

    $word->setValue(
        'TanggalSelesai',
        $kontrak['tanggal_selesai']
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

    $word->setValue(
        'BlnAngka',
        date(
            'm',
            strtotime($kontrak['tanggal_kontrak'])
        )
    );

    $word->setValue(
        'Nu',
        $kontrak['id']
    );

        $judul = preg_replace(
    '/[^A-Za-z0-9 ]/',
    '',
    $kontrak['judul_kontrak']
);

$nama = preg_replace(
    '/[^A-Za-z0-9 ]/',
    '',
    $d['nama']
);

$namaFile =
    $judul .
    " - " .
    $nama .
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
$kontrak['judul_kontrak']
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