<?php
include '../config/auth_user.php';
include '../components/user/header.php';
include '../components/user/sidebar_user.php';
include '../config/koneksi.php';

$id_kontrak  = $_POST['id_kontrak'];
$id_template = $_POST['id_template'];

/* ===========================
   AMBIL DATA KONTRAK
=========================== */
$kontrak = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT *
FROM kontrak
WHERE id='$id_kontrak'
"));

if(!$kontrak){
    die("Data kontrak tidak ditemukan.");
}

/* ===========================
   AMBIL TEMPLATE TERPILIH
=========================== */
$template = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT *
FROM template
WHERE id='$id_template'
"));

if(!$template){
    die("Template tidak ditemukan.");
}

/* ===========================
   AMBIL PETUGAS
=========================== */
$data = mysqli_query($conn,"
SELECT
    kp.id,
    p.nama,
    j.nama_jabatan
FROM kontrak_petugas kp
JOIN peserta p
    ON kp.id_peserta = p.id
JOIN jabatan j
    ON kp.id_jabatan = j.id
WHERE kp.id_kontrak='$id_kontrak'
");
?>

<link rel="stylesheet" href="../assets/css/ct.css?v=102">

<div class="content">
<div class="cetak-card">

<?php
$pageTitle = "CETAK KONTRAK";
include '../components/user/topbar.php';
?>

<form method="POST" action="print_kontrak.php">

    <!-- Hidden -->
    <input
        type="hidden"
        name="id_kontrak"
        value="<?= $id_kontrak ?>">

    <input
        type="hidden"
        name="id_template"
        value="<?= $id_template ?>">

    <!-- INFO TEMPLATE -->
    <div class="judul-box">
        Template : <b><?= $template['judul']; ?></b>
    </div>

    <br>

    <!-- TABEL PETUGAS -->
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

            <td><?= $no++; ?></td>

            <td><?= $d['nama']; ?></td>

            <td><?= $d['nama_jabatan']; ?></td>

            <td>
                <input
                    type="checkbox"
                    name="petugas[]"
                    value="<?= $d['id']; ?>"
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