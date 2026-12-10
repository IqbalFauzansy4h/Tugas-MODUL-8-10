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
    $no_service = mysqli_real_escape_string($koneksi, $_GET['no_service']);
    $query_mysql = mysqli_query($koneksi, "SELECT * FROM service WHERE no_service='$no_service'") or die(mysqli_error($koneksi));
    while ($data = mysqli_fetch_array($query_mysql)) {
    ?>
    <form action="update.php" method="post">
        <table>
            <tr>
                <td>No Service</td>
                <td><input type="text" name="no_service" value="<?php echo $data['no_service'] ?>"></td>
            </tr>
            <tr>
                <td>Nama Pelanggan</td>
                <td><input type="text" name="nama_pelanggan" value="<?php echo $data['nama_pelanggan'] ?>"></td>
            </tr>
            <tr>
                <td>Plat Nomor</td>
                <td><input type="text" name="plat_nomor" value="<?php echo $data['plat_nomor'] ?>"></td>
            </tr>
            <tr>
                <td>Jenis Service</td>
                <td><input type="text" name="jenis_service" value="<?php echo $data['jenis_service'] ?>"></td>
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
