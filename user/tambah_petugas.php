<?php
include '../config/auth_user.php';
include '../components/user/header.php';
include '../components/user/sidebar_user.php';
include '../config/koneksi.php';

$id_kontrak = $_GET['id'];

$kontrak = mysqli_fetch_assoc(
    mysqli_query($conn,"SELECT * FROM kontrak WHERE id='$id_kontrak'")
);

$peserta = mysqli_query($conn,"SELECT * FROM peserta");
$jabatan = mysqli_query($conn,"SELECT * FROM jabatan");
?>

<link rel="stylesheet" href="../assets/css/petugas.css?v=99">

<div class="content">
<div class="petugas-card">

   <?php
$pageTitle = "Buat Kontrak";
include '../components/user/topbar.php';
?>
    <!-- JUDUL KONTRAK -->
    <div class="judul-kontrak">
        <?= $kontrak['judul_kontrak'] ?>
    </div>

    <!-- FORM -->
    <form method="POST" action="simpan_petugas.php">

        <input type="hidden" name="id_kontrak" value="<?= $id_kontrak ?>">

        <div class="form-area">

            <!-- NAMA PETUGAS -->
            <div class="form-row">
                <label>Nama Petugas</label>
                <select name="id_peserta[]">
                    <?php while($p = mysqli_fetch_assoc($peserta)){ ?>
                    <option value="<?= $p['id'] ?>">
                        <?= $p['nama'] ?>
                    </option>
                    <?php } ?>
                </select>
            </div>

            <!-- JABATAN -->
            <div class="form-row">
                <label>Jabatan Petugas</label>
                <select name="id_jabatan[]">
                    <?php while($j = mysqli_fetch_assoc($jabatan)){ ?>
                    <option value="<?= $j['id'] ?>">
                        <?= $j['nama_jabatan'] ?>
                    </option>
                    <?php } ?>
                </select>
            </div>

            <!-- DOKUMEN -->
            <div class="form-row">
                <label>Jenis Dokumen 1</label>
                <input type="text" name="jenis_dokumen[]">
            </div>

            <div class="form-row">
                <label>Jenis Dokumen 2</label>
                <input type="text" name="jenis_dokumen[]">
            </div>

            <div class="form-row">
                <label>Jenis Dokumen 3</label>
                <input type="text" name="jenis_dokumen[]">
            </div>

            <div class="form-row">
                <label>Jenis Dokumen 4</label>
                <input type="text" name="jenis_dokumen[]">
            </div>

            <div class="form-row">
                <label>Jenis Dokumen 5</label>
                <input type="text" name="jenis_dokumen[]">
            </div>

            <div class="form-row">
                <label>Jenis Dokumen 6</label>
                <input type="text" name="jenis_dokumen[]">
            </div>

        </div>

        <!-- hidden default -->
        <input type="hidden" name="nilai[]" value="0">
        <input type="hidden" name="id_satuan[]" value="1">

        <!-- BUTTON -->
        <div class="save-box">
            <button type="submit" class="btn-simpan">
                SIMPAN
            </button>
        </div>

    </form>

</div>
</div>

<?php include '../components/user/footer.php'; ?>