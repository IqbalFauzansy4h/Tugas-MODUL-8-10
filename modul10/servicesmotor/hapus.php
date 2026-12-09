<?php
include 'koneksi.php';
$no_service = $_GET['no_service'];
mysql_query("DELETE FROM service WHERE no_service='$no_service'") or die(mysql_error());

header("location:index.php?pesan=hapus");
?>
