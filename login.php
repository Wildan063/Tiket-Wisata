<?php
session_start();
include 'koneksi.php';

if (isset($_POST['login'])) {
  $email = $_POST['email'];
  $pass  = $_POST['password'];

  $query = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
  $user  = mysqli_fetch_assoc($query);

  if ($user && password_verify($pass, $user['password'])) {
    $_SESSION['user'] = $user;
    header("Location: index.php");
    exit;
  } else {
    $error = "Email atau password salah!";
  }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Login User</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <style>
    * {
      box-sizing: border-box;
    }

    body {
      margin: 0;
      height: 100vh;
      font-family: Poppins, Arial, sans-serif;
      background: linear-gradient(135deg, #0b4bed, #1e90ff);
      display: flex;
      justify-content: center;
      align-items: center;
    }

    .login-box {
      width: 100%;
      max-width: 400px;
      background: #fff;
      padding: 30px;
      border-radius: 14px;
      box-shadow: 0 10px 30px rgba(0,0,0,0.25);
    }

    .login-box h2 {
      text-align: center;
      margin-bottom: 25px;
      color: #0b4bed;
    }

    .error {
      background: #ffe0e0;
      color: #c00;
      padding: 10px;
      border-radius: 8px;
      margin-bottom: 15px;
      text-align: center;
      font-size: 14px;
    }

    .login-box input {
      width: 100%;
      padding: 12px;
      margin-bottom: 15px;
      border-radius: 8px;
      border: 1px solid #ccc;
      font-size: 15px;
    }

    .login-box input:focus {
      outline: none;
      border-color: #1e90ff;
      box-shadow: 0 0 5px rgba(30,144,255,0.5);
    }

    .login-box button {
      width: 100%;
      padding: 12px;
      border: none;
      border-radius: 8px;
      background: #1e90ff;
      color: white;
      font-size: 16px;
      cursor: pointer;
      transition: 0.3s;
    }

    .login-box button:hover {
      background: #0b63c7;
    }

    .login-box .footer-text {
      margin-top: 15px;
      text-align: center;
      font-size: 14px;
      color: #555;
    }
  </style>
</head>

<body>

<div class="login-box">
  <h2>Login User</h2>

  <?php if (isset($error)) : ?>
    <div class="error"><?= $error ?></div>
  <?php endif; ?>

  <form method="POST">
    <input type="email" name="email" placeholder="Email" required>
    <input type="password" name="password" placeholder="Password" required>
    <button type="submit" name="login">Login</button>
  </form>

  <div class="footer-text">
    Belum punya akun? <b>Daftar dulu</b>
  </div>
</div>

</body>
</html>
