<?php
include '../config/auth_user.php';
include '../components/user/header.php';
include '../components/user/sidebar_user.php';
include '../config/koneksi.php';

$id = $_GET['id'];

$data = mysqli_fetch_assoc(
    mysqli_query($conn,"
        SELECT
            b.*,
            k.no_surat,
            k.judul_kontrak,
            k.tanggal_kontrak
        FROM bast b
        JOIN kontrak k
            ON b.id_kontrak = k.id
        WHERE b.id='$id'
    ")
);
?>

<link rel="stylesheet" href="../assets/css/buat_kontrak.css?v=101">

<div class="content">
<div class="kontrak-card">

<?php
$pageTitle = "Edit BAST";
include '../components/user/topbar.php';
?>

<form method="POST" action="update_bast.php">

<input type="hidden" name="id" value="<?= $data['id'] ?>">

<div class="form-section">

    <h3>Informasi Kontrak</h3>

    <div class="form-row">
        <label>No Surat Pesanan</label>
        <input
            type="text"
            value="<?= $data['no_surat'] ?>"
            readonly>
    </div>

    <div class="form-row">
        <label>Judul Kontrak</label>
        <input
            type="text"
            value="<?= $data['judul_kontrak'] ?>"
            readonly>
    </div>

    <div class="form-row">
        <label>Tanggal Kontrak</label>
        <input
            type="text"
            value="<?= date('d/m/Y', strtotime($data['tanggal_kontrak'])) ?>"
            readonly>
    </div>

    <h3>Informasi BAST</h3>

    <div class="form-row">
        <label>Tanggal BAST</label>
        <input
            type="date"
            name="tanggal"
            value="<?= $data['tanggal_bast'] ?>"
            required>
    </div>

    <div class="form-row">
        <label>Judul BAST</label>
        <input
            type="text"
            name="judul"
            value="<?= $data['judul_bast'] ?>"
            required>
    </div>

</div>

<div class="save-box">
    <button type="submit" class="btn-simpan">
        UPDATE
    </button>
</div>

</form>

</div>
</div>

<?php include '../components/user/footer.php'; ?>

<div class="save-box">
    <button type="submit" class="btn-simpan">
        UPDATE
    </button>
</div>

</form>

</div>
</div>

<?php include '../components/user/footer.php'; ?>