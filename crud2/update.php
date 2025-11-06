<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Document</title>
</head>
<body>
    <a href="index.php">KEMBALI</a>
    <br>
    <br>
    <center>
    <h2>Edit Data Mahasiswa</h2>
    </center>

    <?php
    include 'koneksi.php';
    $kode = $_GET['id'];
    $crud2 = mysqli_query($koneksi, "select * from mahasiswa where kode_mahasiswa='$kode'");
    while($c = mysqli_fetch_array($crud2)){
    ?>
    <form method="post" action="ubah.php">
        <fieldset>
            <table>
            <tr>
                <td> Kode Mahasiswa</td>
                <td>
                    <input type="text" name="kode" value="<?php echo $c['kode_mahasiswa']; ?>">
                </td>
            </tr>
            <tr>
                <td> Nama Mahasiswa</td>
                <td>
                    <input type="text" name="nama" value="<?php echo $c['nama_mahasiswa']; ?>">
                </td>
            </tr>
            <tr>
                <td>NIM</td>
                <td><input type="number" name="nim" value="<?php echo $c['NIM']; ?>"></td>
            </tr>
            <tr>
                <td>JURUSAN</td>
                <td><input type="text" name="jurusan" value="<?php echo $c['JURUSAN']; ?>"></td>
            </tr>
            <tr>
                <td>ALAMAT</td>
                <td><input type="text" name="alamat" value="<?php echo $c['ALAMAT']; ?>"></td>
            </tr>            
            <tr>
                <td></td>
                <td>
                    <input type="submit" value="SIMPAN">
                </td>
            </tr>
            </table>        
        </fieldset>
    </form>
    <?php
    }
    ?>
</body>
</html>
