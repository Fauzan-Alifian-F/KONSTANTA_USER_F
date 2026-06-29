<?php
include '../config/auth_user.php';
include '../components/user/header.php';
include '../components/user/sidebar_user.php';
include '../config/koneksi.php';

/*
ambil data bast + hitung jumlah petugas bast
*/
$data = mysqli_query($conn,"
SELECT
    b.*,
    k.no_surat,
    COUNT(bp.id) AS jumlah_bast_petugas
FROM bast b

LEFT JOIN kontrak k
ON b.id_kontrak = k.id

LEFT JOIN bast_petugas bp
ON bp.id_bast = b.id

GROUP BY
b.id,
b.id_kontrak,
b.tanggal_bast,
b.judul_bast,
k.no_surat
");
?>

<link rel="stylesheet" href="../assets/css/kontrak.css?v=103">

<div class="content">
<div class="kontrak-card">

   <?php
$pageTitle = "Buat BAST";
include '../components/user/topbar.php';
?>

    <!-- BUTTON -->
    <div class="action-top">
        <a href="tambah_bast.php" class="btn-tambah">
            ⊕ Tambah BAST
        </a>
    </div>

    <!-- TABLE -->
    <table class="table-kontrak">

        <thead>
            <tr>
                <th>No</th>
                <th>Nomor Surat Pesanan</th>
                <th>Tanggal BAST</th>
                <th>Judul BAST</th>
                <th>Jumlah BAST Petugas</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
        <?php $no=1; while($b=mysqli_fetch_assoc($data)) { ?>
            <tr>

                <td><?= $no++ ?></td>
                <td><?= $b['no_surat'] ?></td>
                <td><?= $b['tanggal_bast'] ?></td>
                <td><?= $b['judul_bast'] ?></td>

                <!-- jumlah petugas otomatis -->
                <td><?= $b['jumlah_bast_petugas'] ?></td>

                <td>
                    <div class="aksi">

                        <a href="tambah_pebast.php?id=<?= $b['id'] ?>" class="btn-plus">
                            <i class="fas fa-plus-circle"></i>
                        </a>

                        <a href="edit_bast.php?id=<?= $b['id'] ?>" class="btn-edit">
                            <i class="fas fa-pen-to-square"></i>
                        </a>

                        <a href="hapus_bast.php?id=<?= $b['id'] ?>"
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