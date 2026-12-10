<!DOCTYPE html>
<html>
<head>
    <title>Update Data di Database dengan PHP</title>
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
    <div class="judul">
        <h1>Update Data di Database dengan PHP</h1>
        <h2>Update data dari database</h2>
        <h3>www.unipma.ac.id</h3>
    </div>
    <br/>
    <a href="index.php">Lihat Semua Data</a>
    <br/>
    <h3>Edit data</h3>

    <?php
    include "koneksi.php";
    $no_pasien = mysqli_real_escape_string($koneksi, $_GET['no_pasien']);
    $query_mysql = mysqli_query($koneksi, "SELECT * FROM pasien WHERE no_pasien='$no_pasien'") or die(mysqli_error($koneksi));
    while ($data = mysqli_fetch_array($query_mysql)) {
    ?>
    <form action="update.php" method="post">
        <table>
            <tr>
                <td>No Pasien</td>
                <td><input type="text" name="no_pasien" value="<?php echo $data['no_pasien'] ?>"></td>
            </tr>
            <tr>
                <td>Nama</td>
                <td><input type="text" name="nama" value="<?php echo $data['nama'] ?>"></td>
            </tr>
            <tr>
                <td>Alamat</td>
                <td><input type="text" name="alamat" value="<?php echo $data['alamat'] ?>"></td>
            </tr>
            <tr>
                <td>Keluhan</td>
                <td><input type="text" name="keluhan" value="<?php echo $data['keluhan'] ?>"></td>
            </tr>
            <tr>
                <td></td>
                <td><input type="submit" value="Simpan"></td>
            </tr>
        </table>
    </form>
    <?php } ?>
</body>
</html>
