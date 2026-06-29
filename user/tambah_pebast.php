<?php
include '../config/auth_user.php';
include '../components/user/header.php';
include '../components/user/sidebar_user.php';
include '../config/koneksi.php';

$id_bast = $_GET['id'];

$bast = mysqli_fetch_assoc(
    mysqli_query($conn,"
    SELECT b.*, k.judul_kontrak
    FROM bast b
    JOIN kontrak k ON b.id_kontrak = k.id
    WHERE b.id='$id_bast'
    ")
);

$data = mysqli_query($conn,"
SELECT 
kp.id,
p.nama,
kp.jenis_dokumen
FROM kontrak_petugas kp
JOIN peserta p ON kp.id_peserta = p.id
WHERE kp.id_kontrak='".$bast['id_kontrak']."'
");
?>

<link rel="stylesheet" href="../assets/css/pebast.css?v=99">

<div class="content">
<div class="pegawai-card">

   <?php
$pageTitle = "Buat BAST";
include '../components/user/topbar.php';
?>

    <!-- JUDUL -->
    <div class="judul-kontrak">
        <?= $bast['judul_bast'] ?>
    </div>

    <!-- FORM -->
    <form method="POST" action="simpan_pebast.php">

        <input type="hidden" name="id_bast" value="<?= $id_bast ?>">

        <table class="table-petugas">

            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Petugas</th>
                    <th>Jenis Dokumen</th>
                    <th>Target</th>
                    <th>Realisasi</th>
                </tr>
            </thead>

            <tbody>
            <?php $no=1; while($d=mysqli_fetch_assoc($data)) { ?>
                <tr>

                    <td><?= $no++ ?></td>

                    <td>
                        <?= $d['nama'] ?>

                        <input type="hidden"
                        name="id_kontrak_petugas[]"
                        value="<?= $d['id'] ?>">
                    </td>

                    <td>
                        <?= $d['jenis_dokumen'] ?>

                            <input type="hidden"
                            name="jenis_dokumen[]"
                            value="<?= $d['jenis_dokumen'] ?>">
                        </td>

                    <td>
                        <input type="number"
                        name="target[]"
                        required>
                    </td>

                    <td>
                        <input type="number"
                        name="realisasi[]"
                        required>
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