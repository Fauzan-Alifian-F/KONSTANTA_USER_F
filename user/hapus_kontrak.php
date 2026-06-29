<?php
include '../config/koneksi.php';

$id = $_GET['id'];

mysqli_query($conn, "DELETE FROM kontrak WHERE id='$id'");

header("Location: kontrak.php");
exit;