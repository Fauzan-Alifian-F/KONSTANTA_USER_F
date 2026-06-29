<?php
include '../config/auth_user.php';
include '../components/user/header.php';
include '../components/user/sidebar_user.php';
include '../config/koneksi.php';

$id_kontrak = $_GET['id'];

$kontrak = mysqli_fetch_assoc(
    mysqli_query($conn,"SELECT * FROM kontrak WHERE id='$id_kontrak'")
);

$data = mysqli_query($conn,"
SELECT 
kp.*,
p.nama,
j.nama_jabatan
FROM kontrak_petugas kp
JOIN peserta p ON kp.id_peserta = p.id
JOIN jabatan j ON kp.id_jabatan = j.id
WHERE kp.id_kontrak='$id_kontrak'
");
?>

<link rel="stylesheet" href="../assets/css/pegawai.css?v=102">

<div class="content">
<div class="pegawai-card">

   <?php
$pageTitle = "Buat Kontrak";
include '../components/user/topbar.php';
?>

    <!-- JUDUL KONTRAK -->
    <div class="judul-kontrak">
        <?= $kontrak['judul_kontrak'] ?>
    </div>

    <!-- ACTION -->
    <div class="top-action">

        <a href="tambah_petugas.php?id=<?= $id_kontrak ?>" class="btn-tambah">
            ⊕ Tambah Petugas
        </a>

    </div>

    <form method="POST" action="kontrak.php">
    <input type="hidden" name="id_kontrak" value="<?= $id_kontrak ?>">

    <!-- TABLE -->
    <table class="table-petugas">

    <colgroup>
        <col style="width:10%">
        <col style="width:40%">
        <col style="width:30%">
        <col style="width:20%">
    </colgroup>

    <thead>
        <tr>
            <th>No</th>
            <th>Nama Petugas</th>
            <th>Jabatan</th>
            <th>Aksi</th>
        </tr>
    </thead>

    <tbody>
    <?php $no=1; while($d = mysqli_fetch_assoc($data)) { ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= $d['nama'] ?></td>
            <td><?= $d['nama_jabatan'] ?></td>

            <td>
                <div class="aksi">
                    <a href="edit_petugas.php?id=<?= $d['id'] ?>" class="btn-edit">✏</a>

                    <a href="hapus_petugas.php?id=<?= $d['id'] ?>"
                    onclick="return confirm('Yakin hapus?')"
                    class="btn-hapus">🗑</a>
                </div>
            </td>
        </tr>
    <?php } ?>
    </tbody>

</table>
 <div class="save-box">
            <button type="submit" class="btn-simpan">
                SIMPAN
            </button>
        </div>
</form>
</div>
</div>

<?php include '../components/user/footer.php'; ?>