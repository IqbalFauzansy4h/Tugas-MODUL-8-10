<?php
include 'koneksi.php';
$no_service = mysqli_real_escape_string($koneksi, $_GET['no_service']);
mysqli_query($koneksi, "DELETE FROM service WHERE no_service='$no_service'") or die(mysqli_error($koneksi));

header("location:index.php?pesan=hapus");
?>
