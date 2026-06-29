<?php
include '../config/auth_user.php';
include '../components/user/header.php';
include '../components/user/sidebar_user.php';
include '../config/koneksi.php';

/* hitung kontrak */
$kontrak = mysqli_fetch_assoc(
    mysqli_query($conn,"SELECT COUNT(*) as total FROM kontrak")
);

/* hitung bast */
$bast = mysqli_fetch_assoc(
    mysqli_query($conn,"SELECT COUNT(*) as total FROM bast")
);

/* hitung petugas kontrak */
$petugas_kontrak = mysqli_fetch_assoc(
    mysqli_query($conn,"
        SELECT COUNT(DISTINCT id_peserta) AS total
        FROM kontrak_petugas
    ")
);
/* hitung petugas bast */
$petugas_bast = mysqli_fetch_assoc(
    mysqli_query($conn,"
        SELECT COUNT(DISTINCT kp.id_peserta) AS total
        FROM bast_petugas bp
        JOIN kontrak_petugas kp
            ON bp.id_kontrak_petugas = kp.id
    ")
);
?>

<link rel="stylesheet" href="../assets/css/user.css?v=100">

<div class="content">
<div class="dashboard-card">

<?php
$pageTitle = "Dashboard";
include '../components/user/topbar.php';
?>
    

    <div class="dashboard-grid">

    <!-- Total Kontrak -->
    <div class="info-box kontrak-card" onclick="location.href='kontrak.php'">

        <div class="card-icon">
            <i class="fas fa-file-signature"></i>
        </div>

        <div class="card-title">
            Total Kontrak
        </div>

        <div class="card-value">
            <?= $kontrak['total'] ?>
        </div>

        <div class="card-link">
            Lihat Data <i class="fas fa-arrow-right"></i>
        </div>

    </div>

    <!-- Total BAST -->
    <div class="info-box bast-card" onclick="location.href='bast.php'">

        <div class="card-icon">
            <i class="fas fa-clipboard-list"></i>
        </div>

        <div class="card-title">
            Total BAST
        </div>

        <div class="card-value">
            <?= $bast['total'] ?>
        </div>

        <div class="card-link">
            Lihat Data <i class="fas fa-arrow-right"></i>
        </div>

    </div>

    <!-- Petugas Kontrak -->
    <div class="info-box petugas-kontrak-card" onclick="location.href='kontrak.php'">

        <div class="card-icon">
            <i class="fas fa-users"></i>
        </div>

        <div class="card-title">
            Petugas Kontrak
        </div>

        <div class="card-value">
            <?= $petugas_kontrak['total'] ?>
        </div>

        <div class="card-link">
            Lihat Data <i class="fas fa-arrow-right"></i>
        </div>

    </div>

    <!-- Petugas BAST -->
    <div class="info-box petugas-bast-card" onclick="location.href='bast.php'">

        <div class="card-icon">
            <i class="fas fa-users"></i>
        </div>

        <div class="card-title">
            Petugas BAST
        </div>

        <div class="card-value">
            <?= $petugas_bast['total'] ?>
        </div>

        <div class="card-link">
            Lihat Data <i class="fas fa-arrow-right"></i>
        </div>

    </div>

</div>

<?php include '../components/user/footer.php'; ?>