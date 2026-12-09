<!DOCTYPE html>
<html>
<head>
    <title>Membuat Database dan Menampilkan data dari database dengan PHP</title>
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
    <div class="judul">
        <h1>Service Motor</h1>
        <h2>Menampilkan data dari database</h2>
        <h3>www.unipma.ac.id</h3>
    </div>
    <br/>

    <br/>

    <h3>Data Service</h3>
    <table border="1" class="table">
        <tr>
            <th>No Service</th>
            <th>Nama Pelanggan</th>
            <th>Plat Nomor</th>
            <th>Jenis Service</th>
        </tr>
        <?php
        include "koneksi.php";
        $query_mysql = mysql_query("SELECT * FROM service") or die(mysql_error());
        $nomor = 1;
        while ($data = mysql_fetch_array($query_mysql)) {
        ?>
        <tr>
            <td><?php echo $data['no_service']; ?></td>
            <td><?php echo $data['nama_pelanggan']; ?></td>
            <td><?php echo $data['plat_nomor']; ?></td>
            <td><?php echo $data['jenis_service']; ?></td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>
