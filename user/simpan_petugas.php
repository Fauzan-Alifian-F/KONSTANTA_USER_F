```php id="simpan_petugas_fix2"
<?php
include '../config/koneksi.php';

$id_kontrak = $_POST['id_kontrak'];

foreach ($_POST['id_peserta'] as $i => $id_peserta) {

    $id_jabatan = $_POST['id_jabatan'][$i];

    /* cari data kontrak yang peserta masih kosong */
    $ambil = mysqli_fetch_assoc(
        mysqli_query($conn,"
        SELECT id
        FROM kontrak_petugas
        WHERE id_kontrak='$id_kontrak'
        AND id_peserta IS NULL
        LIMIT 1
        ")
    );

    if($ambil){

        /* isi slot kosong */
        mysqli_query($conn,"
        UPDATE kontrak_petugas SET
            id_peserta='$id_peserta',
            id_jabatan='$id_jabatan'
        WHERE id='".$ambil['id']."'
        ");

    } else {

        /* kalau tidak ada slot kosong, insert baru */
        mysqli_query($conn,"
        INSERT INTO kontrak_petugas
        (
            id_kontrak,
            id_peserta,
            id_jabatan
        )
        VALUES
        (
            '$id_kontrak',
            '$id_peserta',
            '$id_jabatan'
        )
        ");
    }
}

header("Location: tambah_pegawai.php?id=".$id_kontrak);
?>
```
