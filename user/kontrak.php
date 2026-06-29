<?php
include '../config/auth_user.php';
include '../components/user/header.php';
include '../components/user/sidebar_user.php';
include '../config/koneksi.php';


$data = mysqli_query($conn,"
SELECT 
    k.*,
    GROUP_CONCAT(kp.jenis_dokumen SEPARATOR ', ') AS jenis_dokumen,
    COUNT(
        CASE 
            WHEN kp.id_peserta IS NOT NULL 
            THEN 1 
        END
    ) AS jumlah_petugas
FROM kontrak k
LEFT JOIN kontrak_petugas kp 
    ON kp.id_kontrak = k.id
GROUP BY k.id
");


?>

<link rel="stylesheet" href="../assets/css/kontrak.css?v=103">

<div class="content">
<div class="kontrak-card">

   <?php
$pageTitle = "Buat Kontrak";
include '../components/user/topbar.php';
?>

    <!-- BUTTON TAMBAH -->
    <div class="action-top">
        <a href="tambah_kontrak.php" class="btn-tambah">
            ⊕ Tambah Kontrak
        </a>
    </div>

    <!-- TABLE -->
    <table class="table-kontrak">

        <thead>
            <tr>
                <th>No</th>
                <th>Nomor Surat Pesanan</th>
                <th>Tanggal Kontrak</th>
                <th>Judul Kontrak</th>
                <th>Jenis Dokumen</th>
                <th>Jumlah Petugas</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
        <?php $no=1; while($k = mysqli_fetch_assoc($data)) { ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= $k['no_surat'] ?></td>
                <td><?= $k['tanggal_kontrak'] ?></td>
                <td><?= $k['judul_kontrak'] ?></td>
                <td><?= $k['jenis_dokumen'] ?: '-' ?></td>
                <td><?= $k['jumlah_petugas'] ?? '0' ?></td>

                <td>
                     <div class="aksi">

                        <a href="tambah_pegawai.php?id=<?= $k['id'] ?>" class="btn-plus">
                            <i class="fas fa-plus-circle"></i>
                        </a>

                

                        <a href="edit_kontrak.php?id=<?= $k['id'] ?>" class="btn-edit">
                            <i class="fas fa-pen-to-square"></i>
                        </a>

                        <a href="hapus_kontrak.php?id=<?= $k['id'] ?>"
                        onclick="return confirm('Yakin hapus?')"
                        class="btn-hapus">
                            <i class="fas fa-trash"></i>
                        </a>

                    </div>
                </td>
            </tr>
        <?php } ?>
        </tbody>

    </table>

</div>
</div>

<?php include '../components/user/footer.php'; ?>