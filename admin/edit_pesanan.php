<?php
session_start();

// Cek login admin
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

include "../koneksi.php";

// Validasi ID
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("ID tidak valid");
}

$id = (int) $_GET['id'];

// Ambil data pesanan
$data = mysqli_query($conn, "SELECT * FROM pemesanan WHERE id=$id");

if (mysqli_num_rows($data) == 0) {
    die("Data tidak ditemukan");
}

$d = mysqli_fetch_assoc($data);

// Proses update
if (isset($_POST['update'])) {

    $nama      = mysqli_real_escape_string($conn, $_POST['nama']);
    $destinasi = mysqli_real_escape_string($conn, $_POST['destinasi']);
    $jumlah    = (int) $_POST['jumlah'];
    $tanggal   = mysqli_real_escape_string($conn, $_POST['tanggal']);

    $update = mysqli_query($conn, "UPDATE pemesanan SET
        nama='$nama',
        destinasi='$destinasi',
        jumlah_tiket=$jumlah,
        tanggal_kunjungan='$tanggal'
        WHERE id=$id
    ");

    if ($update) {
        header("Location: data_pesanan.php");
        exit;
    } else {
        $error = "Gagal memperbarui data: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Edit Pesanan</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
body {
    font-family: Poppins, Arial, sans-serif;
    background: #f4f6f8;
    padding: 20px;
}

.container {
    max-width: 400px;
    background: #fff;
    padding: 20px;
    border-radius: 8px;
}

h2 {
    margin-top: 0;
    color: #333;
}

input, select, button {
    width: 100%;
    padding: 10px;
    margin-top: 8px;
}

button {
    background: #0b4bed;
    color: white;
    border: none;
    cursor: pointer;
}

button:hover {
    background: #0838b5;
}

.error {
    color: red;
    margin-bottom: 10px;
}
</style>
</head>

<body>

<div class="container">
<h2>Edit Pesanan</h2>

<?php if (isset($error)) { ?>
<div class="error"><?= $error ?></div>
<?php } ?>

<form method="POST">
    <label>Nama</label>
    <input type="text" name="nama" 
           value="<?= htmlspecialchars($d['nama']) ?>" required>

    <label>Destinasi</label>
    <select name="destinasi" required>
        <option value="Taman Nasional Komodo" 
            <?= $d['destinasi']=="Taman Nasional Komodo" ? "selected" : "" ?>>
            Taman Nasional Komodo
        </option>
        <option value="Pulau Padar"
            <?= $d['destinasi']=="Pulau Padar" ? "selected" : "" ?>>
            Pulau Padar
        </option>
        <option value="Pink Beach"
            <?= $d['destinasi']=="Pink Beach" ? "selected" : "" ?>>
            Pink Beach
        </option>
    </select>

    <label>Jumlah Tiket</label>
    <input type="number" name="jumlah" min="1"
           value="<?= (int)$d['jumlah_tiket'] ?>" required>

    <label>Tanggal Kunjungan</label>
    <input type="date" name="tanggal"
           value="<?= htmlspecialchars($d['tanggal_kunjungan']) ?>" required>

    <button type="submit" name="update">Update</button>
</form>
</div>

</body>
</html>
