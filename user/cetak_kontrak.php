<?php
include '../config/auth_user.php';
include '../components/user/header.php';
include '../components/user/sidebar_user.php';
include '../config/koneksi.php';

/* ambil kontrak */
$kontrak = mysqli_query($conn,"
SELECT *
FROM kontrak
ORDER BY no_surat ASC
");

/* ambil template kontrak */
$template = mysqli_query($conn,"
SELECT *
FROM template
WHERE kelompok='Kontrak'
ORDER BY judul ASC
");
?>

<link rel="stylesheet" href="../assets/css/ck.css?v=101">

<div class="content">
<div class="cetak-card">

<?php
$pageTitle = "Cetak Kontrak";
include '../components/user/topbar.php';
?>

<div class="judul-box">
    CETAK KONTRAK
</div>

<form method="POST" action="pilih_pk.php">

    <div class="form-area">

        <!-- PILIH KONTRAK -->
        <div class="form-row">

            <label>No Surat Pesanan</label>

            <select name="id_kontrak" required>

                <option value="">
                    -- Pilih Kontrak --
                </option>

                <?php while($k=mysqli_fetch_assoc($kontrak)){ ?>

                <option value="<?= $k['id']; ?>">

                    <?= $k['no_surat']; ?>

                </option>

                <?php } ?>

            </select>

        </div>

        <!-- PILIH TEMPLATE -->
        <div class="form-row">

            <label>Pilih Template</label>

            <select name="id_template" required>

                <option value="">
                    -- Pilih Template --
                </option>

                <?php while($t=mysqli_fetch_assoc($template)){ ?>

                <option value="<?= $t['id']; ?>">

                    <?= $t['judul']; ?>

                </option>

                <?php } ?>

            </select>

        </div>

    </div>

    <div class="save-box">

        <button
            type="submit"
            class="btn-simpan">

            LANJUT

        </button>

    </div>

</form>

</div>
</div>

<?php include '../components/user/footer.php'; ?>