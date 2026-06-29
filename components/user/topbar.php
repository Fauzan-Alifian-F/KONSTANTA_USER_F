<div class="topbar">

    <div class="page-title">
        <h2><?= strtoupper($pageTitle) ?></h2>
    </div>

    <div class="topbar-right">

        <div class="user-box">
            <i class="fas fa-user-circle"></i>
            <?= $_SESSION['nama']; ?>
        </div>

        <button class="btn-back" onclick="history.back()">
            <i class="fas fa-arrow-left"></i>
            Kembali
        </button>

    </div>

</div>