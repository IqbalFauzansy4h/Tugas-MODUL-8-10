<?php
include 'koneksi.php';
$no_pasien = mysqli_real_escape_string($koneksi, $_GET['no_pasien']);
mysqli_query($koneksi, "DELETE FROM pasien WHERE no_pasien='$no_pasien'") or die(mysqli_error($koneksi));

header("location:index.php?pesan=hapus");
?>
