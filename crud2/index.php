<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="link">
        <a href="tambah.php">+TAMBAH SISWA</a>
    </div>

    <br>
    <br>
    <table border="1px">
        <tr>
            <th>Kode Mahasiswa</th>
            <th>Nama Mahasiswa</th>
            <th>NIM</th>
            <th>Jurusan</th>
            <th>Alamat</th>
            <th>Opsi</th>
        </tr>
        <?php
        include 'koneksi.php';
        $crud2 = mysqli_query($koneksi, "select * from mahasiswa");
        while($c = mysqli_fetch_array($crud2)){
            ?>
            <tr>
                <td><?php echo $c['kode_mahasiswa']?></td>
                <td><?php echo $c['nama_mahasiswa']?></td>
                <td><?php echo $c['NIM']?></td>
                <td><?php echo $c['JURUSAN']?></td>
                <td><?php echo $c['ALAMAT']?></td>
                <td>
                    <a href="update.php?id=<?php echo $c['kode_mahasiswa']; ?>">UPDATE</a>
                    <a href="delete.php?id=<?php echo $c['kode_mahasiswa']; ?>">DELETE</a>
                </td>
            </tr>
            <?php
        }
        ?>
    </table>
</body>
</html>