<?php
include '../config/auth_user.php';
include '../components/user/header.php';
include '../components/user/sidebar_user.php';
include '../config/koneksi.php';

$peserta = mysqli_query($conn, "SELECT * FROM peserta");
$jabatan = mysqli_query($conn, "SELECT * FROM jabatan");
$satuan  = mysqli_query($conn, "SELECT * FROM satuan");
$dipa = mysqli_query($conn,"SELECT *FROM dipa ORDER BY tanggal DESC");
?>

<link rel="stylesheet" href="../assets/css/buat_kontrak.css?v=100">

<div class="content">
<div class="kontrak-card">

   <?php
$pageTitle = "Buat Kontrak";
include '../components/user/topbar.php';
?>

    <!-- FORM -->
    <form method="POST" action="simpan_kontrak.php">

        <!-- FORM ATAS -->
        <div class="form-section">

        <div class="form-row">
    <label>DIPA</label>

    <select name="id_dipa" required>

        <option value="">-- Pilih DIPA --</option>

        <?php while($d = mysqli_fetch_assoc($dipa)){ ?>

        <option value="<?= $d['id']; ?>">

            <?= $d['no_dipa']; ?>

        </option>

        <?php } ?>

    </select>

</div>

            <div class="form-row">
                <label>No Surat Pesanan</label>
                <input type="text" name="no_surat">
            </div>

            <div class="form-row">
                <label>Tanggal Kontrak</label>
                <input type="date" name="tanggal">
            </div>

            <div class="form-row">
                <label>Judul Kontrak</label>
                <input type="text" name="judul">
            </div>

            <div class="form-row">
                <label>Tanggal Mulai Kontrak</label>
                <input type="date" name="mulai">
            </div>

            <div class="form-row">
                <label>Tanggal Selesai Kontrak</label>
                <input type="date" name="selesai">
            </div>

        </div>

        <!-- BESARAN HONOR -->
        <h3>Besaran Honor</h3>

        <table class="table-kontrak" id="tabel">

            <tr>
                <th>Jabatan</th>
                <th>Jenis Dokumen</th>
                <th>Nilai (Rp)</th>
                <th>Satuan</th>
            </tr>

            <tr>
                <td>
                    <select name="id_jabatan[]">
                        <?php while($j = mysqli_fetch_assoc($jabatan)) { ?>
                        <option value="<?= $j['id'] ?>">
                            <?= $j['nama_jabatan'] ?>
                        </option>
                        <?php } ?>
                    </select>
                </td>

                <td>
                    <input type="text" name="jenis_dokumen[]">
                </td>

                <td>
                    <input type="number" name="nilai[]">
                </td>

                <td>
                    <select name="id_satuan[]">
                        <?php while($s = mysqli_fetch_assoc($satuan)) { ?>
                        <option value="<?= $s['id'] ?>">
                            <?= $s['nama_satuan'] ?>
                        </option>
                        <?php } ?>
                    </select>
                </td>
            </tr>

        </table>

        <!-- BUTTON TAMBAH -->
        <button type="button" onclick="tambahBaris()" class="btn-tambah">
            ⊕ Tambah Baris
        </button>

        <!-- BUTTON SIMPAN -->
        <div class="save-box">
            <button type="submit" class="btn-simpan">
                SIMPAN
            </button>
        </div>

    </form>

</div>
</div>

<?php include '../components/user/footer.php'; ?>

<script>
function tambahBaris() {
    let table = document.getElementById("tabel");
    let row = table.rows[1].cloneNode(true);
    table.appendChild(row);
}
</script>