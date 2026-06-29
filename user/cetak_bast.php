<?php
include '../config/auth_user.php';
include '../components/user/header.php';
include '../components/user/sidebar_user.php';
include '../config/koneksi.php';

/* ambil data bast */
$bast = mysqli_query($conn,"
SELECT
    b.*,
    k.no_surat
FROM bast b
JOIN kontrak k
ON b.id_kontrak = k.id
ORDER BY b.tanggal_bast DESC
");

/* ambil template BAST */
$template = mysqli_query($conn,"
SELECT *
FROM template
WHERE kelompok='BAST'
ORDER BY judul ASC
");
?>

<link rel="stylesheet" href="../assets/css/ck.css?v=101">

<div class="content">
<div class="cetak-card">

<?php
$pageTitle = "Cetak BAST";
include '../components/user/topbar.php';
?>

<div class="judul-box">
    CETAK BAST
</div>

<form method="POST" action="pilih_pebast.php">

    <div class="form-area">

        <!-- PILIH BAST -->
        <div class="form-row">

            <label>No Surat Pesanan</label>

            <select name="id_bast" required>

                <option value="">
                    -- Pilih BAST --
                </option>

                <?php while($b=mysqli_fetch_assoc($bast)){ ?>

                <option value="<?= $b['id']; ?>">

                    <?= $b['no_surat']; ?>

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