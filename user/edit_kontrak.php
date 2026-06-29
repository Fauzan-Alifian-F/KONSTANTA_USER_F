<?php
include '../config/auth_user.php';
include '../components/user/header.php';
include '../components/user/sidebar_user.php';
include '../config/koneksi.php';

$id = $_GET['id'];

/* DATA KONTRAK */
$data = mysqli_fetch_assoc(
    mysqli_query($conn,"
    SELECT * FROM kontrak
    WHERE id='$id'
    ")
);

/* DATA BESARAN HONOR */
$honor = mysqli_query($conn,"
SELECT 
    kp.*,
    j.nama_jabatan,
    s.nama_satuan
FROM kontrak_petugas kp
JOIN jabatan j ON kp.id_jabatan = j.id
JOIN satuan s ON kp.id_satuan = s.id
WHERE kp.id_kontrak='$id'
");
?>

<link rel="stylesheet" href="../assets/css/buat_kontrak.css?v=100">

<div class="content">
<div class="kontrak-card">

   <?php
$pageTitle = "Edit Kontrak";
include '../components/user/topbar.php';
?>

    <!-- FORM -->
    <form method="POST" action="update_kontrak.php">

        <input type="hidden" name="id" value="<?= $data['id'] ?>">

        <!-- DATA KONTRAK -->
        <div class="form-section">

            <div class="form-row">
                <label>No Surat Pesanan</label>
                <input type="text"
                name="no_surat"
                value="<?= $data['no_surat'] ?>">
            </div>

            <div class="form-row">
                <label>Tanggal Kontrak</label>
                <input type="date"
                name="tanggal"
                value="<?= $data['tanggal_kontrak'] ?>">
            </div>

            <div class="form-row">
                <label>Judul Kontrak</label>
                <input type="text"
                name="judul"
                value="<?= $data['judul_kontrak'] ?>">
            </div>

            <div class="form-row">
                <label>Tanggal Mulai Kontrak</label>
                <input type="date"
                name="mulai"
                value="<?= $data['tanggal_mulai'] ?>">
            </div>

            <div class="form-row">
                <label>Tanggal Selesai Kontrak</label>
                <input type="date"
                name="selesai"
                value="<?= $data['tanggal_selesai'] ?>">
            </div>

        </div>

        <!-- BESARAN HONOR -->
        <h3>Besaran Honor</h3>

        <table class="table-kontrak">

            <tr>
                <th>Jabatan</th>
                <th>Jenis Dokumen</th>
                <th>Nilai (Rp)</th>
                <th>Satuan</th>
            </tr>

            <?php while($h=mysqli_fetch_assoc($honor)){ ?>
            <tr>

                <td>
                    <?= $h['nama_jabatan'] ?>
                </td>

                <td>
                    <input type="text"
                    name="jenis_dokumen[]"
                    value="<?= $h['jenis_dokumen'] ?>">
                </td>

                <td>
                    <input type="number"
                    name="nilai[]"
                    value="<?= $h['nilai'] ?>">
                </td>

                <td>
                    <?= $h['nama_satuan'] ?>
                </td>

                <input type="hidden"
                name="id_honor[]"
                value="<?= $h['id'] ?>">

            </tr>
            <?php } ?>

        </table>

        <!-- BUTTON -->
        <div class="save-box">
            <button type="submit" class="btn-simpan">
                UPDATE
            </button>
        </div>

    </form>

</div>
</div>

<?php include '../components/user/footer.php'; ?>
