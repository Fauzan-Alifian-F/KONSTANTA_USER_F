<?php
include '../config/koneksi.php';

$id = $_POST['id_bast'];
$id_template = $_POST['id_template'];

$b = mysqli_fetch_assoc(mysqli_query($conn, "
SELECT * FROM bast WHERE id='$id'
"));

// JOIN bast_petugas
$petugas = mysqli_query($conn, "
SELECT 
p.nama,
bp.target,
bp.realisasi

FROM bast_petugas bp
JOIN kontrak_petugas kp ON bp.id_kontrak_petugas = kp.id
JOIN peserta p ON kp.id_peserta = p.id

WHERE bp.id_bast = '$id'
");

// template
$t = mysqli_fetch_assoc(mysqli_query($conn, "
SELECT * FROM template WHERE id='$id_template'
"));

$file = "../uploads/".$t['file_template'];
$isi = file_get_contents($file);

// isi data
$isi = str_replace("{{judul}}", $b['judul_bast'], $isi);

// tabel
$html="";
$no=1;

while($p = mysqli_fetch_assoc($petugas)) {
$html .= "
<tr>
<td>$no</td>
<td>$p[nama]</td>
<td>$p[target]</td>
<td>$p[realisasi]</td>
</tr>";
$no++;
}

$isi = str_replace("{{tabel_petugas}}", $html, $isi);

echo $isi;
?>

<button onclick="window.print()">PRINT</button>

echo "<style>
@media print {
    button { display: none; }
}
</style>";