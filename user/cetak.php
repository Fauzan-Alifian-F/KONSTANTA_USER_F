<?php
include '../config/auth_user.php';
include '../components/user/header.php';
include '../components/user/sidebar_user.php';
?>

<link rel="stylesheet" href="../assets/css/cetak.css?v=99">

<div class="content">
<div class="cetak-card">

   <?php
$pageTitle = "Cetak";
include '../components/user/topbar.php';
?>

    <!-- BUTTON CETAK -->
    <div class="cetak-menu">

        <a href="cetak_kontrak.php" class="btn-cetak-menu">
            CETAK KONTRAK
        </a>

        <a href="cetak_bast.php" class="btn-cetak-menu">
            CETAK BAST
        </a>

    </div>

</div>
</div>

<?php include '../components/user/footer.php'; ?> 
