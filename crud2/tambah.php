<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    
    <h3><b>Tambah Data Mahasiswa</b></h3>

    <br>

    <form method="post" action="tambah_aksi.php">
        <fieldset>
            <legend>Form Input</legend>
            <table>
                <tr>
                    <td>Kode Mahasiswa</td>
                    <td><input type="text" name="kode"></td>
                </tr>
                <tr>
                    <td>Nama Mahasiswa</td>
                    <td><input type="text" name="nama"></td>
                </tr>
                <tr>
                    <td>NIM</td>
                    <td><input type="number" name="nim"></td>
                </tr>
                <tr>
                    <td>JURUSAN</td>
                    <td><input type="text" name="jurusan"></td>
                </tr>
                <tr>
                    <td>ALAMAT</td>
                    <td><input type="text" name="alamat"></td>
                </tr>
                <tr>
                    <td></td>
                    <td><input type="submit" value="Submit"></td>
                </tr>
            </table>
        </fieldset>
    </form>

    <br>
    
    <a href="index.php" class="kembali">Kembali</a>
    
</body>
</html>