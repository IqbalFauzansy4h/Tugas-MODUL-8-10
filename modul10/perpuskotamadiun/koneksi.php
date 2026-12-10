<?php
// isi nama host, username mysql, password mysql, dan nama database anda
$koneksi = mysqli_connect("localhost", "root", "", "perpuskotamadiun");

// cek koneksi
if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
?>
