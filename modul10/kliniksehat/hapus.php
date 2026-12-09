<?php
include 'koneksi.php';
$no_pasien = $_GET['no_pasien'];
mysql_query("DELETE FROM pasien WHERE no_pasien='$no_pasien'") or die(mysql_error());

header("location:index.php?pesan=hapus");
?>
