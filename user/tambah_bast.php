<?php
include '../config/auth_user.php';
include '../components/user/header.php';
include '../components/user/sidebar_user.php';
include '../config/koneksi.php';

$kontrak = mysqli_query($conn, "SELECT * FROM kontrak ORDER BY tanggal_kontrak DESC");
?>

<link rel="stylesheet" href="../assets/css/buat_kontrak.css?v=100">

<div class="content">
<div class="kontrak-card">

<?php
$pageTitle = "Buat BAST";
include '../components/user/topbar.php';
?>

<form method="POST" action="simpan_bast.php">

<div class="form-row">
    <label>Pilih Kontrak</label>
    <select name="id_kontrak" required>
        <option value="">-- Pilih Kontrak --</option>
        <?php while($k = mysqli_fetch_assoc($kontrak)){ ?>
            <option value="<?= $k['id'] ?>">
                <?= $k['no_surat'] ?> - <?= $k['judul_kontrak'] ?>
            </option>
        <?php } ?>
    </select>
</div>

<div class="form-section">

    

    <div class="form-row">
        <label>Tanggal BAST</label>
        <input type="date" name="tanggal_bast">
    </div>

    <div class="form-row">
        <label>Judul BAST</label>
        <input type="text" name="judul_bast">
    </div>

</div>

<div class="save-box">
    <button type="submit" class="btn-simpan">
        SIMPAN
    </button>
</div>

</form>

</div>
</div>

<?php include '../components/user/footer.php'; ?>