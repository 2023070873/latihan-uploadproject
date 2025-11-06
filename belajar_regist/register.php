<?php
    include 'koneksi.php';

    if(isset($_POST['register'])){
        $username = $_POST['username'];
        $nama = $_POST['nama_lengkap'];
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

        $query = "INSERT INTO user (username, password, nama_lengkap) VALUES ('$username', '$password', '$nama')";
        $result = mysqli_query($koneksi, $query);

        if($result){ 
            echo "<script> alert('Registrasi berhasil! Silahkan login.');
            window.location='login.php';</script>";
        } else {
            echo "Gagal mendaftar! Error: "; 
        }
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="edit.css">
</head>
<body>
    <div class="conlog">
        <p><b>Register</b></p>
        <form action="" method="post">
            <table>
                <tr>
                    <td>
                        <input type="text" name="nama_lengkap" placeholder="Masukkan nama" required>
                    </td>
                </tr>
                <tr>
                    <td>
                        <input type="text" name="username" placeholder="Masukkan username" required>
                    </td>
                </tr>
                <tr>
                    <td>
                        <input type="password" name="password" placeholder="Masukkan password" required>
                    </td>
                </tr>
                <tr>
                    <td colspan="2" style="text-align: center">
                        <button type="submit" name="register">Sign in</button>
                    </td>
                </tr>
            </table>
        </form>
        <p>Create Account | <a href="Login.php">Login di sini</a></p>
    </div>
</body>
</html>