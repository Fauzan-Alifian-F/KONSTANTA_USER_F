 <?php
include '../config/auth_user.php';
include '../components/user/header.php';
include '../components/user/sidebar_user.php';
include '../config/koneksi.php';

$id = $_GET['id'];

$data = mysqli_fetch_assoc(
    mysqli_query($conn,"
    SELECT * FROM kontrak_petugas 
    WHERE id='$id'
    ")
);

$peserta = mysqli_query($conn,"SELECT * FROM peserta");
$jabatan = mysqli_query($conn,"SELECT * FROM jabatan");
?>

<link rel="stylesheet" href="../assets/css/petugas.css?v=100">

<div class="content">
<div class="petugas-card">

<?php
$pageTitle = "Edit Petugas";
include '../components/user/topbar.php';
?>

<form method="POST" action="update_petugas.php">

<input type="hidden" name="id" value="<?= $data['id'] ?>">
<input type="hidden" name="id_kontrak" value="<?= $data['id_kontrak'] ?>">

<div class="form-area">

<div class="form-row">
<label>Nama Petugas</label>

<select name="id_peserta">
<?php while($p=mysqli_fetch_assoc($peserta)){ ?>
<option value="<?= $p['id'] ?>"
<?= $data['id_peserta']==$p['id'] ? 'selected' : '' ?>>
<?= $p['nama'] ?>
</option>
<?php } ?>
</select>
</div>

<div class="form-row">
<label>Jabatan</label>

<select name="id_jabatan">
<?php while($j=mysqli_fetch_assoc($jabatan)){ ?>
<option value="<?= $j['id'] ?>"
<?= $data['id_jabatan']==$j['id'] ? 'selected' : '' ?>>
<?= $j['nama_jabatan'] ?>
</option>
<?php } ?>
</select>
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
