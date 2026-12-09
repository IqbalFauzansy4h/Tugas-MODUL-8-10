<?php
include 'koneksi.php';
$no_anggota = $_POST['no_anggota'];
$nama = $_POST['nama'];
$alamat = $_POST['alamat'];
$no_hp = $_POST['no_hp'];

mysql_query("UPDATE anggota SET nama='$nama', alamat='$alamat', no_hp='$no_hp' WHERE no_anggota='$no_anggota'");

header("location:index.php?pesan=update");
?>
