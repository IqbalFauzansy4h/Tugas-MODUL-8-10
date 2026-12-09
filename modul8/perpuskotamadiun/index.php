<!DOCTYPE html>
<html>
<head>
    <title>Membuat Database dan Menampilkan data dari database dengan PHP</title>
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
    <div class="judul">
        <h1>Perpustakaan Kota Madiun</h1>
        <h2>Menampilkan data dari database</h2>
        <h3>www.unipma.ac.id</h3>
    </div>
    <br/>

    <br/>

    <h3>Data Anggota</h3>
    <table border="1" class="table">
        <tr>
            <th>No Anggota</th>
            <th>Nama</th>
            <th>Alamat</th>
            <th>No HP</th>
        </tr>
        <?php
        include "koneksi.php";
        $query_mysql = mysql_query("SELECT * FROM anggota") or die(mysql_error());
        $nomor = 1;
        while ($data = mysql_fetch_array($query_mysql)) {
        ?>
        <tr>
            <td><?php echo $data['no_anggota']; ?></td>
            <td><?php echo $data['nama']; ?></td>
            <td><?php echo $data['alamat']; ?></td>
            <td><?php echo $data['no_hp']; ?></td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>
