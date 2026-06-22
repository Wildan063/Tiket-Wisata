<?php
session_start();
include 'koneksi.php';

if (isset($_POST['register'])) {

    $nama  = mysqli_real_escape_string($conn, $_POST['nama']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $pass  = $_POST['password'];

    // Cek email sudah terdaftar
    $cek = mysqli_query($conn, "SELECT id FROM users WHERE email='$email'");
    if (mysqli_num_rows($cek) > 0) {
        $error = "Email sudah terdaftar!";
    } else {

        // Enkripsi password
        $passwordHash = password_hash($pass, PASSWORD_DEFAULT);

        // Simpan ke database
        $simpan = mysqli_query($conn, "INSERT INTO users (nama, email, password)
                                       VALUES ('$nama', '$email', '$passwordHash')");

        if ($simpan) {
            $_SESSION['success'] = "Akun berhasil dibuat, silakan login!";
            header("Location: login.php");
            exit;
        } else {
            $error = "Gagal membuat akun!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Register User</title>
<style>
body {
    font-family: Arial;
    background: #f4f6f8;
}
form {
    width: 300px;
    margin: 80px auto;
    background: #fff;
    padding: 20px;
}
input, button {
    width: 100%;
    padding: 10px;
    margin-top: 10px;
}
button {
    background: #0b4bed;
    color: #fff;
    border: none;
}
</style>
</head>

<body>

<form method="POST">
  <h2>Daftar Akun</h2>

  <?php if (isset($error)) echo "<p style='color:red'>$error</p>"; ?>

  <input type="text" name="nama" placeholder="Nama Lengkap" required>
  <input type="email" name="email" placeholder="Email" required>
  <input type="password" name="password" placeholder="Password" required minlength="6">

  <button name="register">Daftar</button>

  <p style="margin-top:10px;">
    Sudah punya akun? <a href="login.php">Login</a>
  </p>
</form>

</body>
</html>
