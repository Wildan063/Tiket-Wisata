<?php include "auth.php"; ?>
<!DOCTYPE html>
<html>
<head><title>Dashboard Admin</title></head>
<body>

<h1>Dashboard Admin</h1>
<p>Selamat datang, <?= $_SESSION['admin']; ?></p>

<a href="logout.php">Logout</a>

</body>
</html>
    