<?php
include 'koneksi.php';
$no_anggota = $_GET['no_anggota'];
mysql_query("DELETE FROM anggota WHERE no_anggota='$no_anggota'") or die(mysql_error());

header("location:index.php?pesan=hapus");
?>
