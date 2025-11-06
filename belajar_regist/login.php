<?php


session_start();//
include 'koneksi.php';//


if(isset($_POST['login'])){
    $username = $_POST['username'];
    $password = $_POST['password'];


    $query = "SELECT * FROM user WHERE username='$username'";
    $result = mysqli_query($koneksi, $query);
    $user = mysqli_fetch_assoc($result);


    if($user && password_verify($password, $user['password'])){
        $_SESSION['username'] = $user['username'];
        $_SESSION['nama_lengkap'] = $user['nama_lengkap'];
        header("Location: home.php");
    } else {
        echo "<script>alert('Username atau password salah!');</script>";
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
        <p><b>Login</b></p>
        <form action="" method="post">
            <table>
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
                    <td>
                        <button type="submit" name="login">Login</button>
                    </td>
                </tr>
            </table>
            <p>Create Account | <a href="register.php">Daftar di sini</a></p>
        </form>
    </div>
</body>
</html>