<?php
include '../config/auth_user.php';
include '../components/user/header.php';
include '../components/user/sidebar_user.php';
include '../config/koneksi.php';

$id_bast     = $_POST['id_bast'];
$id_template = $_POST['id_template'];

$bast = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT *
FROM bast
WHERE id='$id_bast'
"));

if(!$bast){
    die("Data BAST tidak ditemukan.");
}

/* TEMPLATE YANG DIPILIH USER */
$template = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT *
FROM template
WHERE id='$id_template'
"));

if(!$template){
    die("Template BAST tidak ditemukan.");
}

/* PETUGAS BAST */
$data = mysqli_query($conn,"
SELECT
    bp.id,
    bp.jenis_dokumen,
    bp.target,
    bp.realisasi,
    p.nama,
    j.nama_jabatan
FROM bast_petugas bp
JOIN kontrak_petugas kp
    ON bp.id_kontrak_petugas = kp.id
JOIN peserta p
    ON kp.id_peserta = p.id
JOIN jabatan j
    ON kp.id_jabatan = j.id
WHERE bp.id_bast='$id_bast'
");
?>

<link rel="stylesheet" href="../assets/css/ct.css?v=100">

<div class="content">
<div class="cetak-card">

<?php
$pageTitle = "CETAK BAST";
include '../components/user/topbar.php';
?>

<form method="POST" action="print_bast.php">

    <input
    type="hidden"
    name="id_bast"
    value="<?= $id_bast ?>">

    <input
    type="hidden"
    name="id_template"
    value="<?= $id_template ?>">

    <!-- TEMPLATE TERPILIH -->
    <div class="judul-box">
        Template : <b><?= $template['judul']; ?></b>
    </div>

    <br>

    <table class="table-petugas">

        <thead>
            <tr>
                <th>No</th>
                <th>Nama Petugas</th>
                <th>Jabatan</th>
                <th>Pilih</th>
            </tr>
        </thead>

        <tbody>

        <?php
        $no=1;
        while($d=mysqli_fetch_assoc($data)){
        ?>

        <tr>

            <td><?= $no++ ?></td>

            <td><?= $d['nama'] ?></td>

            <td><?= $d['nama_jabatan'] ?></td>

            <td>
                <input
                type="checkbox"
                name="petugas[]"
                value="<?= $d['id'] ?>"
                class="check-pilih">
            </td>

        </tr>

        <?php } ?>

        </tbody>

    </table>

    <div class="print-box">

        <button
        type="submit"
        class="btn-print">

            PRINT

        </button>

    </div>

</form>

</div>
</div>

<?php include '../components/user/footer.php'; ?>